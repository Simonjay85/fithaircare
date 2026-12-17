<?php
/** Offline regression coverage for FIT bundle availability, cart quantities and voucher refunds. */

define( 'ABSPATH', __DIR__ . '/' );

$fit_test_products_by_id  = array();
$fit_test_products_by_sku = array();
$fit_test_notices         = array();
$fit_test_manage_stock    = 'yes';
$fit_test_wc              = null;

class Fit_Commerce_Test_Product {
	public function __construct( private int $id, private string $sku, private int $stock ) {}
	public function get_id(): int { return $this->id; }
	public function get_sku(): string { return $this->sku; }
	public function managing_stock(): bool { return true; }
	public function get_stock_quantity(): int { return $this->stock; }
}

class Fit_Commerce_Test_Cart {
	public array $items = array();
	public function get_cart(): array { return $this->items; }
}

class Fit_Commerce_Test_Order_Item {
	public function __construct( private Fit_Commerce_Test_Product $product ) {}
	public function get_product(): Fit_Commerce_Test_Product { return $this->product; }
}

class Fit_Commerce_Test_Order {
	public function __construct( private array $items ) {}
	public function get_item( int $id ): ?Fit_Commerce_Test_Order_Item { return $this->items[ $id ] ?? null; }
}

function absint( $value ): int { return abs( (int) $value ); }
function wc_get_product_id_by_sku( $sku ): int { return (int) ( $GLOBALS['fit_test_products_by_sku'][ $sku ]->get_id() ?? 0 ); }
function wc_get_product( $id ) { return $GLOBALS['fit_test_products_by_id'][ (int) $id ] ?? false; }
function get_option( $name, $default = false ) { return $GLOBALS['fit_test_manage_stock']; }
function wc_add_notice( $message, $type = 'success' ): void { $GLOBALS['fit_test_notices'][] = array( $message, $type ); }
function WC() { return $GLOBALS['fit_test_wc']; }

require_once dirname( __DIR__ ) . '/includes/catalog.php';
require_once dirname( __DIR__ ) . '/includes/seed.php';
require_once dirname( __DIR__ ) . '/includes/stock.php';

function fit_regression_assert( bool $condition, string $message ): void {
	if ( ! $condition ) {
		throw new RuntimeException( $message );
	}
}

$component_stock = array(
	'FIT-SH-GIN-250' => 2,
	'FIT-SH-OUD-250' => 0,
	'FIT-CO-GIN-250' => 5,
	'FIT-CO-OUD-250' => 0,
	'FIT-KT-250'     => 1,
);
$next_id = 100;
foreach ( fit_commerce_catalog() as $group ) {
	$skus = 'simple' === $group['type'] ? array( $group['sku'] ) : array_keys( $group['variations'] );
	foreach ( $skus as $sku ) {
		$id = ++$next_id;
		$product = new Fit_Commerce_Test_Product( $id, $sku, $component_stock[ $sku ] ?? 0 );
		$fit_test_products_by_id[ $id ] = $product;
		$fit_test_products_by_sku[ $sku ] = $product;
	}
}

$fit_test_wc = (object) array( 'cart' => new Fit_Commerce_Test_Cart() );

fit_regression_assert( 9 === count( $fit_test_products_by_sku ), 'The fixture covers all nine catalog SKUs.' );
fit_regression_assert( 2 === fit_commerce_bundle_stock_quantity_for_sku( 'FIT-DUO-GIN' ), 'Duo availability is bounded by its lowest stocked component.' );
fit_regression_assert( 1 === fit_commerce_bundle_stock_quantity_for_sku( 'FIT-TRIO-GIN' ), 'Trio availability includes serum inventory.' );
fit_regression_assert( 0 === fit_commerce_bundle_stock_quantity_for_sku( 'FIT-DUO-OUD' ), 'An out-of-stock scent makes its bundle unavailable.' );

$duo_gin_id  = $fit_test_products_by_sku['FIT-DUO-GIN']->get_id();
$trio_gin_id = $fit_test_products_by_sku['FIT-TRIO-GIN']->get_id();
$fit_test_wc->cart->items = array(
	array( 'data' => $fit_test_products_by_sku['FIT-DUO-GIN'], 'quantity' => 1 ),
);
fit_regression_assert(
	fit_commerce_validate_add_to_cart( true, $trio_gin_id, 1, $trio_gin_id ),
	'Adding one Trio beside one Duo passes when the combined component quantities exactly fit stock.'
);

$fit_test_wc->cart->items[] = array( 'data' => $fit_test_products_by_sku['FIT-TRIO-GIN'], 'quantity' => 1 );
fit_regression_assert(
	! fit_commerce_validate_add_to_cart( true, $duo_gin_id, 1, $duo_gin_id ),
	'Adding another bundle is rejected when the combined Shampoo quantity exceeds stock.'
);
fit_regression_assert( 'error' === end( $fit_test_notices )[1], 'An over-stock bundle quantity adds a checkout error notice.' );

$fit_test_wc->cart->items = array(
	array( 'data' => $fit_test_products_by_sku['FIT-DUO-GIN'], 'quantity' => 1 ),
	array( 'data' => $fit_test_products_by_sku['FIT-SH-GIN-250'], 'quantity' => 1 ),
);
fit_regression_assert(
	! fit_commerce_validate_add_to_cart( true, $trio_gin_id, 1, $trio_gin_id ),
	'A direct component already in the cart counts against bundle component availability.'
);

$mixed_requirements = fit_commerce_aggregate_requirements(
	array(
		array( 'sku' => 'FIT-DUO-GIN', 'qty' => 2 ),
		array( 'sku' => 'FIT-TRIO-GIN', 'qty' => 1 ),
		array( 'sku' => 'FIT-SH-GIN-250', 'qty' => 1 ),
	)
);
fit_regression_assert(
	$mixed_requirements === array( 'FIT-CO-GIN-250' => 3, 'FIT-KT-250' => 1, 'FIT-SH-GIN-250' => 4 ),
	'Bundle and direct-product quantities aggregate to component units across cart lines.'
);

$order = new Fit_Commerce_Test_Order(
	array(
		41 => new Fit_Commerce_Test_Order_Item( $fit_test_products_by_sku['FIT-DUO-GIN'] ),
		42 => new Fit_Commerce_Test_Order_Item( $fit_test_products_by_sku['FIT-SH-GIN-250'] ),
	)
);
$voucher_discounted_refund = fit_commerce_refund_bundle_requirements(
	$order,
	array(
		41 => array( 'qty' => -1, 'refund_total' => 1000000 ),
		42 => array( 'qty' => -1, 'refund_total' => 450000 ),
	)
);
fit_regression_assert(
	$voucher_discounted_refund === array( 'FIT-CO-GIN-250' => 1, 'FIT-SH-GIN-250' => 1 ),
	'A voucher-discounted partial refund restocks one bundle unit from refunded quantity and does not restock the separately refunded simple item here.'
);
fit_regression_assert(
	empty( fit_commerce_refund_bundle_requirements( $order, array( 41 => array( 'qty' => 0, 'refund_total' => -500000 ) ) ) ),
	'A money-only refund with no refunded bundle quantity does not return bundle components.'
);

fwrite( STDOUT, "FIT commerce bundle, cart quantity and voucher-refund checks passed.\n" );
