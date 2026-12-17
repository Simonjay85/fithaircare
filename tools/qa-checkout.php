<?php
/**
 * Staging-only reversible checkout voucher-math check (run via WP-CLI eval-file).
 *
 * Complements tools/staging-order-test.php, which owns the bundle stock
 * lifecycle (reduce, partial refund, cancel). This script instead covers
 * coupon (voucher) discount math on simple, component and bundle orders
 * for both staging payment methods (cod, bacs).
 *
 * Everything runs in one database transaction that is always rolled back:
 * test coupons and orders never persist, stock is never changed, payment
 * is never completed, transactional email is disabled, and the MotoHub
 * sync queue hooks are removed for the run. Orders are also marked
 * _fit_sync_test/_fit_qa_checkout_test so any payload built elsewhere
 * stays flagged as a test.
 *
 * Run on staging only: wp eval-file tools/qa-checkout.php
 * Assumes the tools/setup.php staging configuration (VND whole units,
 * no tax rates, cod + bacs enabled). Exact-total assertions fail loudly
 * if tax rates are enabled later. Coupon amounts divide evenly; odd
 * per-line rounding follows WooCommerce and is not asserted here.
 */

if (!defined('WP_CLI') || !WP_CLI || wp_get_environment_type() !== 'staging' || home_url() !== 'https://fithaircare.vn' || !file_exists(WPMU_PLUGIN_DIR . '/fit-preview.php')) {
	echo "FAIL qa-checkout guard: WP-CLI on staging https://fithaircare.vn with fit-preview mu-plugin is required.\n";
	exit(1);
}
if (!class_exists('WooCommerce') || !class_exists('WC_Coupon') || !function_exists('wc_create_order')) {
	echo "FAIL qa-checkout guard: WooCommerce is not active.\n";
	exit(1);
}

function fit_qa_check(bool $yes, string $msg): void {
	if (!$yes) {
		throw new Exception($msg);
	}
	echo "PASS $msg\n";
}

function fit_qa_vnd($amount): int {
	return (int) round((float) $amount);
}

function fit_qa_product(string $suffix) {
	$sku     = 'FIT-' . $suffix;
	$id      = wc_get_product_id_by_sku($sku);
	$product = $id ? wc_get_product($id) : false;
	fit_qa_check($product !== false && $product !== null, $sku . ' exists');
	return $product;
}

function fit_qa_make_coupon(string $code, string $type, float $amount): void {
	fit_qa_check(0 === (int) wc_get_coupon_id_by_code($code), 'coupon ' . $code . ' does not pre-exist');
	$coupon = new WC_Coupon($code);
	$coupon->set_code($code);
	$coupon->set_discount_type($type);
	$coupon->set_amount($amount);
	$coupon->save();
	fit_qa_check((int) wc_get_coupon_id_by_code($code) > 0, 'coupon ' . $code . ' created in transaction');
	$GLOBALS['fit_qa_coupon_codes'][] = $code;
}

function fit_qa_make_order(array $lines, string $payment, ?string $coupon_code = null, bool $with_shipping = false) {
	$order = wc_create_order(['created_via' => 'fit-qa-checkout']);
	fit_qa_check($order && !is_wp_error($order), 'qa order created (' . $payment . ')');
	$order->update_meta_data('_fit_qa_checkout_test', 'yes');
	$order->update_meta_data('_fit_sync_test', 'yes');
	foreach ($lines as $suffix => $qty) {
		$order->add_product(fit_qa_product($suffix), $qty);
	}
	if ($with_shipping) {
		$shipping = new WC_Order_Item_Shipping();
		$shipping->set_shipping_rate(new WC_Shipping_Rate('fit_qa_flat', 'QA flat rate', 30000, [], 'flat_rate'));
		$order->add_item($shipping);
	}
	if ($coupon_code !== null) {
		$applied = $order->apply_coupon($coupon_code);
		fit_qa_check(!is_wp_error($applied) && $applied !== false, 'coupon ' . $coupon_code . ' applied');
	}
	$order->set_payment_method(WC()->payment_gateways()->payment_gateways()[$payment]);
	$order->calculate_totals();
	$order->save();
	$GLOBALS['fit_qa_order_ids'][] = (int) $order->get_id();
	return $order;
}

function fit_qa_check_totals($order, string $label, int $subtotal, int $discount, int $shipping): void {
	fit_qa_check(fit_qa_vnd($order->get_subtotal()) === $subtotal, $label . ' subtotal VND ' . $subtotal);
	fit_qa_check(fit_qa_vnd($order->get_discount_total()) === $discount, $label . ' voucher discount VND ' . $discount);
	fit_qa_check(fit_qa_vnd($order->get_shipping_total()) === $shipping, $label . ' shipping VND ' . $shipping);
	fit_qa_check(array_sum(array_map(static fn($line) => fit_qa_vnd($line->get_discount()), $order->get_items('coupon'))) === $discount, $label . ' per-line voucher amounts sum to discount');
	fit_qa_check(fit_qa_vnd($order->get_total()) === $subtotal - $discount + $shipping, $label . ' total VND ' . ($subtotal - $discount + $shipping));
	fit_qa_check('' !== (string) $order->get_payment_method_title(), $label . ' payment method title present');
	fit_qa_check(!$order->is_paid(), $label . ' not paid (no real payment)');
}

$GLOBALS['fit_qa_order_ids']    = [];
$GLOBALS['fit_qa_coupon_codes'] = [];

// No sync queue writes, no email, no stock reduction during voucher-math checks.
if (function_exists('fit_motohub_connector_queue_order')) {
	remove_action('woocommerce_new_order', 'fit_motohub_connector_queue_order', 30);
	remove_action('woocommerce_checkout_order_processed', 'fit_motohub_connector_queue_order', 30);
	remove_action('woocommerce_order_status_changed', 'fit_motohub_connector_queue_order', 30);
	remove_action('woocommerce_order_refunded', 'fit_motohub_connector_queue_order', 30);
}
add_filter('pre_wp_mail', '__return_true', 999);
add_filter('woocommerce_email_enabled', static function () {
	return false;
}, 999);
add_filter('woocommerce_can_reduce_order_stock', '__return_false', 999);

global $wpdb;
$failure = null;
fit_qa_check(!defined('FIT_SYNC_SECRET') && !wp_using_ext_object_cache(), 'isolated preview without external cache or sync');
fit_qa_check(false !== $wpdb->query('START TRANSACTION'), 'transaction started');
try {
	$gateways = WC()->payment_gateways()->payment_gateways();
	fit_qa_check(isset($gateways['cod'], $gateways['bacs']) && $gateways['cod']->enabled === 'yes' && $gateways['bacs']->enabled === 'yes', 'cod and bacs gateways available');

	// Price preflight against the seeded catalog values in tools/setup.php.
	fit_qa_check(fit_qa_vnd(fit_qa_product('KT-250')->get_price()) === 1500000, 'FIT-KT-250 price VND 1500000');
	fit_qa_check(fit_qa_vnd(fit_qa_product('SH-GIN-250')->get_price()) === 535000, 'FIT-SH-GIN-250 price VND 535000');
	fit_qa_check(fit_qa_vnd(fit_qa_product('TRIO-GIN')->get_price()) === 2400000, 'FIT-TRIO-GIN sale price VND 2400000');

	// Component expansion is read-only here; stock mutation is covered by staging-order-test.php.
	if (function_exists('fit_commerce_aggregate_requirements')) {
		fit_qa_check(
			fit_commerce_aggregate_requirements([['sku' => 'FIT-TRIO-GIN', 'qty' => 1]]) === ['FIT-CO-GIN-250' => 1, 'FIT-KT-250' => 1, 'FIT-SH-GIN-250' => 1],
			'trio expands to one of each component (read-only)'
		);
	} else {
		echo "SKIP component expansion (fit-commerce inactive)\n";
	}

	$qa_stock_before = [];
	foreach (['SH-GIN-250', 'CO-GIN-250', 'KT-250'] as $qa_suffix) {
		$qa_stock_before[$qa_suffix] = (int) fit_qa_product($qa_suffix)->get_stock_quantity();
	}

	fit_qa_make_coupon('FITQA150K', 'fixed_cart', 150000);
	fit_qa_make_coupon('FITQAPCT10', 'percent', 10);
	fit_qa_make_coupon('FITQA200K', 'fixed_cart', 200000);

	// Simple product + fixed voucher + bank transfer.
	$simple = fit_qa_make_order(['KT-250' => 1], 'bacs', 'FITQA150K');
	fit_qa_check_totals($simple, 'simple+bacs', 1500000, 150000, 0);
	fit_qa_check($simple->get_payment_method() === 'bacs', 'simple order payment method bacs');

	// Bundle (component) order + percent voucher + cash on delivery.
	$bundle = fit_qa_make_order(['TRIO-GIN' => 1], 'cod', 'FITQAPCT10');
	fit_qa_check_totals($bundle, 'trio+cod', 2400000, 240000, 0);
	fit_qa_check($bundle->get_payment_method() === 'cod', 'trio order payment method cod');

	// Mixed component lines + fixed voucher; the shipping charge is not discounted.
	$mixed = fit_qa_make_order(['KT-250' => 1, 'SH-GIN-250' => 1], 'cod', 'FITQA200K', true);
	fit_qa_check_totals($mixed, 'mixed+cod+shipping', 2035000, 200000, 30000);
	fit_qa_check($mixed->get_payment_method() === 'cod', 'mixed order payment method cod');

	foreach ($qa_stock_before as $qa_suffix => $qa_qty) {
		fit_qa_check((int) fit_qa_product($qa_suffix)->get_stock_quantity() === $qa_qty, 'stock unchanged for FIT-' . $qa_suffix);
	}
} catch (Throwable $e) {
	$failure = $e;
}
fit_qa_check(false !== $wpdb->query('ROLLBACK'), 'rollback succeeded');
wp_cache_flush();

if ($failure !== null) {
	echo 'FAIL qa-checkout: ' . $failure->getMessage() . "\n";
	exit(1);
}

foreach ($GLOBALS['fit_qa_order_ids'] as $qa_order_id) {
	fit_qa_check(wc_get_order($qa_order_id) === false, 'rollback removed qa order #' . $qa_order_id);
}
foreach ($GLOBALS['fit_qa_coupon_codes'] as $qa_code) {
	fit_qa_check(0 === (int) wc_get_coupon_id_by_code($qa_code), 'rollback removed qa coupon ' . $qa_code);
}
echo "DONE qa-checkout: voucher math verified for cod and bacs; transaction rolled back.\n";
