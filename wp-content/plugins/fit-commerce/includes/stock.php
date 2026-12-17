<?php
/** Bundle stock, cart checks and idempotent component adjustments. */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function fit_commerce_register_hooks(): void {
	add_action( 'init', 'fit_commerce_register_attribute_taxonomy', 30 );
	add_filter( 'woocommerce_product_get_stock_quantity', 'fit_commerce_filter_stock_quantity', 20, 2 );
	add_filter( 'woocommerce_product_variation_get_stock_quantity', 'fit_commerce_filter_stock_quantity', 20, 2 );
	add_filter( 'woocommerce_product_get_stock_status', 'fit_commerce_filter_stock_status', 20, 2 );
	add_filter( 'woocommerce_product_variation_get_stock_status', 'fit_commerce_filter_stock_status', 20, 2 );
	add_filter( 'woocommerce_product_is_in_stock', 'fit_commerce_filter_is_in_stock', 20, 2 );
	add_filter( 'woocommerce_get_availability', 'fit_commerce_filter_availability', 20, 2 );
	add_filter( 'woocommerce_add_to_cart_validation', 'fit_commerce_validate_add_to_cart', 20, 6 );
	add_action( 'woocommerce_check_cart_items', 'fit_commerce_validate_cart_component_stock', 20 );
	add_filter( 'woocommerce_can_reduce_order_stock', 'fit_commerce_reduce_bundle_components_before_woo', 1, 2 );
	add_action( 'woocommerce_payment_complete', 'fit_commerce_handle_failed_bundle_reduction', 99 );
	add_action( 'woocommerce_order_status_processing', 'fit_commerce_handle_failed_bundle_reduction', 99 );
	add_action( 'woocommerce_order_status_completed', 'fit_commerce_handle_failed_bundle_reduction', 99 );
	add_action( 'woocommerce_order_status_on-hold', 'fit_commerce_handle_failed_bundle_reduction', 99 );
	add_action( 'woocommerce_restore_order_stock', 'fit_commerce_restore_bundle_components', 20 );
	add_action( 'woocommerce_order_status_cancelled', 'fit_commerce_restore_bundle_components_by_id', 20 );
	add_action( 'woocommerce_order_status_failed', 'fit_commerce_restore_bundle_components_by_id', 20 );
	add_action( 'woocommerce_order_status_pending', 'fit_commerce_restore_bundle_components_by_id', 20 );
	add_action( 'woocommerce_refund_created', 'fit_commerce_restock_refunded_bundle_components', 20, 2 );
}

function fit_commerce_register_attribute_taxonomy(): void {
	$taxonomy = function_exists( 'wc_attribute_taxonomy_name' ) ? wc_attribute_taxonomy_name( 'dong' ) : 'pa_dong';
	if ( taxonomy_exists( $taxonomy ) || ! function_exists( 'wc_get_attribute_taxonomies' ) ) {
		return;
	}

	foreach ( wc_get_attribute_taxonomies() as $attribute ) {
		if ( 'dong' !== $attribute->attribute_name ) {
			continue;
		}
		register_taxonomy( $taxonomy, array( 'product' ), array( 'hierarchical' => false, 'show_ui' => false, 'query_var' => true, 'rewrite' => false ) );
		return;
	}
}

function fit_commerce_is_bundle_sku( string $sku ): bool {
	return isset( fit_commerce_bundle_components()[ $sku ] );
}

function fit_commerce_product_bundle_sku( $product ): string {
	if ( ! is_object( $product ) || ! method_exists( $product, 'get_sku' ) ) {
		return '';
	}
	$sku = (string) $product->get_sku();
	return fit_commerce_is_bundle_sku( $sku ) ? $sku : '';
}

function fit_commerce_bundle_stock_quantity_for_sku( string $bundle_sku ): int {
	$component_skus = array_keys( fit_commerce_bundle_components()[ $bundle_sku ] ?? array() );
	$stock          = array();
	foreach ( $component_skus as $component_sku ) {
		$stock[ $component_sku ] = fit_commerce_component_available_stock( $component_sku );
	}
	return fit_commerce_bundle_available_quantity( $bundle_sku, $stock );
}

function fit_commerce_bundle_parent_stock_quantity( $parent ): int {
	if ( ! is_object( $parent ) || ! method_exists( $parent, 'get_children' ) ) {
		return 0;
	}
	$available = 0;
	foreach ( $parent->get_children() as $variation_id ) {
		$variation = wc_get_product( $variation_id );
		$sku       = fit_commerce_product_bundle_sku( $variation );
		if ( $sku ) {
			$available = max( $available, fit_commerce_bundle_stock_quantity_for_sku( $sku ) );
		}
	}
	return $available;
}

function fit_commerce_filter_stock_quantity( $quantity, $product ) {
	$sku = fit_commerce_product_bundle_sku( $product );
	if ( $sku ) {
		return fit_commerce_bundle_stock_quantity_for_sku( $sku );
	}
	if ( is_object( $product ) && method_exists( $product, 'get_type' ) && 'variable' === $product->get_type() && 'yes' === $product->get_meta( '_fit_bundle_parent', true ) ) {
		return fit_commerce_bundle_parent_stock_quantity( $product );
	}
	return $quantity;
}

function fit_commerce_filter_stock_status( $status, $product ) {
	$sku = fit_commerce_product_bundle_sku( $product );
	if ( $sku ) {
		return fit_commerce_bundle_stock_quantity_for_sku( $sku ) > 0 ? 'instock' : 'outofstock';
	}
	if ( is_object( $product ) && method_exists( $product, 'get_type' ) && 'variable' === $product->get_type() && 'yes' === $product->get_meta( '_fit_bundle_parent', true ) ) {
		return fit_commerce_bundle_parent_stock_quantity( $product ) > 0 ? 'instock' : 'outofstock';
	}
	return $status;
}

function fit_commerce_filter_is_in_stock( bool $in_stock, $product ): bool {
	$sku = fit_commerce_product_bundle_sku( $product );
	if ( $sku ) {
		return fit_commerce_bundle_stock_quantity_for_sku( $sku ) > 0;
	}
	if ( is_object( $product ) && method_exists( $product, 'get_type' ) && 'variable' === $product->get_type() && 'yes' === $product->get_meta( '_fit_bundle_parent', true ) ) {
		return fit_commerce_bundle_parent_stock_quantity( $product ) > 0;
	}
	return $in_stock;
}

function fit_commerce_filter_availability( array $availability, $product ): array {
	$sku = fit_commerce_product_bundle_sku( $product );
	if ( ! $sku ) {
		return $availability;
	}
	$quantity                   = fit_commerce_bundle_stock_quantity_for_sku( $sku );
	$availability['availability'] = $quantity > 0 ? 'Còn hàng' : 'Tạm hết hàng';
	$availability['class']        = $quantity > 0 ? 'in-stock' : 'out-of-stock';
	return $availability;
}

function fit_commerce_validate_add_to_cart( bool $passed, int $product_id, int $quantity, int $variation_id = 0, array $variation = array(), $cart_item_data = array() ): bool {
	if ( ! $passed || ! WC()->cart ) {
		return $passed;
	}
	$product = wc_get_product( $variation_id ?: $product_id );
	$sku     = fit_commerce_product_bundle_sku( $product );
	if ( ! $sku ) {
		return $passed;
	}

	$lines = fit_commerce_current_cart_fit_lines();
	$lines[] = array( 'sku' => $sku, 'qty' => $quantity );
	return fit_commerce_validate_component_lines( $lines, true );
}

function fit_commerce_validate_cart_component_stock(): void {
	if ( ! WC()->cart ) {
		return;
	}
	$lines = fit_commerce_current_cart_fit_lines();
	if ( $lines ) {
		fit_commerce_validate_component_lines( $lines, false );
	}
}

function fit_commerce_current_cart_fit_lines(): array {
	$lines      = array();
	$base_skus  = fit_commerce_component_skus();
	$bundle_skus = array_keys( fit_commerce_bundle_components() );
	foreach ( WC()->cart->get_cart() as $cart_item ) {
		$product = $cart_item['data'] ?? null;
		$sku     = is_object( $product ) ? (string) $product->get_sku() : '';
		if ( in_array( $sku, $base_skus, true ) || in_array( $sku, $bundle_skus, true ) ) {
			$lines[] = array( 'sku' => $sku, 'qty' => (int) ( $cart_item['quantity'] ?? 0 ) );
		}
	}
	return $lines;
}

function fit_commerce_component_skus(): array {
	$components = array();
	foreach ( fit_commerce_bundle_components() as $bundle ) {
		$components = array_merge( $components, array_keys( $bundle ) );
	}
	return array_values( array_unique( $components ) );
}

function fit_commerce_validate_component_lines( array $lines, bool $notice ): bool {
	if ( 'yes' !== get_option( 'woocommerce_manage_stock', 'yes' ) ) {
		if ( $notice ) {
			wc_add_notice( 'Cần bật quản lý tồn kho WooCommerce để bán an toàn các bộ sản phẩm FIT.', 'error' );
		}
		return false;
	}

	$requirements = fit_commerce_aggregate_requirements( $lines );
	$stock        = array();
	$shortages    = array();
	foreach ( $requirements as $sku => $required ) {
		$stock[ $sku ] = fit_commerce_component_available_stock( $sku );
		if ( $stock[ $sku ] < $required ) {
			$shortages[] = $sku . ' cần ' . $required . ', hiện còn ' . $stock[ $sku ];
		}
	}

	if ( empty( $shortages ) ) {
		return true;
	}
	if ( $notice ) {
		wc_add_notice( 'Số lượng trong giỏ vượt tồn kho: ' . implode( '; ', $shortages ) . '.', 'error' );
	}
	return false;
}

function fit_commerce_component_available_stock( string $sku ): int {
	$product_id = fit_commerce_existing_sku_id( $sku );
	$product    = $product_id ? wc_get_product( $product_id ) : false;
	if ( ! $product || ! $product->managing_stock() ) {
		return 0;
	}
	$quantity = $product->get_stock_quantity();
	if ( null === $quantity || ! is_numeric( $quantity ) ) {
		return 0;
	}
	$held = function_exists( 'wc_get_held_stock_quantity' ) ? (int) wc_get_held_stock_quantity( $product ) : 0;
	return max( 0, (int) floor( (float) $quantity ) - $held );
}

function fit_commerce_order_bundle_requirements( $order ): array {
	$lines = array();
	if ( ! is_object( $order ) || ! method_exists( $order, 'get_items' ) ) {
		return array();
	}
	foreach ( $order->get_items( 'line_item' ) as $item ) {
		$product = $item->get_product();
		$sku     = fit_commerce_product_bundle_sku( $product );
		if ( $sku ) {
			$lines[] = array( 'sku' => $sku, 'qty' => (int) $item->get_quantity() );
		}
	}
	return fit_commerce_aggregate_requirements( $lines );
}

/** Return the component quantities still eligible to be restocked for an order. */
function fit_commerce_remaining_component_stock( array $reduced, array $restocked ): array {
	$remaining = array();
	foreach ( $reduced as $sku => $quantity ) {
		$sku       = (string) $sku;
		$available = max( 0, (int) $quantity - max( 0, (int) ( $restocked[ $sku ] ?? 0 ) ) );
		if ( $available > 0 ) {
			$remaining[ $sku ] = $available;
		}
	}
	ksort( $remaining );
	return $remaining;
}

/** Cap this refund's requested stock return to the order's unreturned components. */
function fit_commerce_cap_component_restock( array $requested, array $remaining ): array {
	$restock = array();
	foreach ( $requested as $sku => $quantity ) {
		$allowed = min( max( 0, (int) $quantity ), max( 0, (int) ( $remaining[ $sku ] ?? 0 ) ) );
		if ( $allowed > 0 ) {
			$restock[ (string) $sku ] = $allowed;
		}
	}
	ksort( $restock );
	return $restock;
}

/** Read the exact successful component reduction for an order. */
function fit_commerce_order_reduced_component_requirements( $order ) {
	global $wpdb;
	if ( ! is_object( $order ) || ! method_exists( $order, 'get_id' ) ) {
		return new WP_Error( 'fit_order_missing', 'Không xác định được đơn hàng khi đối chiếu tồn kho.' );
	}
	$order_id = (int) $order->get_id();
	$table    = $wpdb->prefix . 'fit_commerce_stock_ops';
	$operation = $wpdb->get_row(
		$wpdb->prepare( "SELECT status, details FROM {$table} WHERE operation_key = %s LIMIT 1", 'order:' . $order_id . ':reduce' ),
		ARRAY_A
	);
	if ( $operation ) {
		if ( 'complete' !== $operation['status'] ) {
			return new WP_Error( 'fit_reduce_incomplete', 'Không thể đối chiếu lần trừ tồn thành phần chưa hoàn tất.' );
		}
		$deltas = json_decode( (string) $operation['details'], true );
		if ( ! is_array( $deltas ) ) {
			return new WP_Error( 'fit_reduce_details', 'Chi tiết lần trừ tồn thành phần không hợp lệ.' );
		}
		$requirements = array();
		foreach ( $deltas as $sku => $delta ) {
			if ( (int) $delta < 0 ) {
				$requirements[ (string) $sku ] = abs( (int) $delta );
			}
		}
		return $requirements;
	}

	if ( 'yes' === $order->get_meta( '_fit_component_stock_reduced', true ) ) {
		return fit_commerce_order_bundle_requirements( $order );
	}
	return array();
}

/** Sum all successful refund and order-restoration operations for an order. */
function fit_commerce_order_restocked_component_requirements( int $order_id ) {
	global $wpdb;
	$table = $wpdb->prefix . 'fit_commerce_stock_ops';
	$rows  = $wpdb->get_results(
		$wpdb->prepare(
			"SELECT details FROM {$table} WHERE order_id = %d AND status = %s AND operation_type IN (%s, %s)",
			$order_id,
			'complete',
			'refund-restock',
			'restore'
		),
		ARRAY_A
	);
	if ( ! is_array( $rows ) ) {
		return new WP_Error( 'fit_restock_read', 'Không đọc được nhật ký các lần nhập lại tồn kho.' );
	}
	$restocked = array();
	foreach ( $rows as $row ) {
		$deltas = json_decode( (string) ( $row['details'] ?? '' ), true );
		if ( ! is_array( $deltas ) ) {
			return new WP_Error( 'fit_restock_details', 'Chi tiết một lần nhập lại tồn kho không hợp lệ.' );
		}
		foreach ( $deltas as $sku => $delta ) {
			if ( (int) $delta > 0 ) {
				$restocked[ (string) $sku ] = ( $restocked[ (string) $sku ] ?? 0 ) + (int) $delta;
			}
		}
	}
	return $restocked;
}

function fit_commerce_reduce_bundle_components_before_woo( bool $can_reduce, $order ): bool {
	if ( ! $can_reduce || ! is_object( $order ) || ! method_exists( $order, 'get_id' ) ) {
		return $can_reduce;
	}
	$requirements = fit_commerce_order_bundle_requirements( $order );
	if ( empty( $requirements ) ) {
		return $can_reduce;
	}
	if ( 'yes' === $order->get_meta( '_fit_component_stock_reduced', true ) ) {
		return $can_reduce;
	}
	if ( 'yes' === $order->get_meta( '_fit_component_stock_error', true ) ) {
		return false;
	}

	$deltas = array_map( static fn( $quantity ) => -1 * (int) $quantity, $requirements );
	$result = fit_commerce_apply_stock_operation( 'order:' . $order->get_id() . ':reduce', 'reduce', (int) $order->get_id(), $deltas );
	if ( is_wp_error( $result ) ) {
		$order->update_meta_data( '_fit_component_stock_error', 'yes' );
		$order->add_order_note( 'Đơn được giữ vì tồn kho thành phần của combo FIT không đủ. Nạp tồn rồi thử lại bằng lệnh WP-CLI fit-commerce retry-stock.' );
		$order->save();
		return false;
	}

	$order->update_meta_data( '_fit_component_stock_reduced', 'yes' );
	$order->save_meta_data();
	return $can_reduce;
}

function fit_commerce_handle_failed_bundle_reduction( $order_id ): void {
	$order = is_object( $order_id ) ? $order_id : wc_get_order( absint( $order_id ) );
	if ( ! $order || 'yes' !== $order->get_meta( '_fit_component_stock_error', true ) ) {
		return;
	}
	if ( function_exists( 'wc_update_order_stock_reduced' ) ) {
		wc_update_order_stock_reduced( $order->get_id(), false );
	}
	if ( 'on-hold' !== $order->get_status() ) {
		$order->update_status( 'on-hold', 'Đơn đang chờ xử lý tồn kho thành phần combo FIT.', false );
	}
}

function fit_commerce_restore_bundle_components( $order ): void {
	if ( ! is_object( $order ) || ! method_exists( $order, 'get_id' ) || 'yes' !== $order->get_meta( '_fit_component_stock_reduced', true ) ) {
		return;
	}
	$reduced = fit_commerce_order_reduced_component_requirements( $order );
	$restocked = fit_commerce_order_restocked_component_requirements( (int) $order->get_id() );
	if ( is_wp_error( $reduced ) || is_wp_error( $restocked ) ) {
		$order->add_order_note( 'Không thể đối chiếu tồn kho đã nhập lại từ các lần hoàn tiền; không tự động khôi phục thêm thành phần combo.' );
		return;
	}
	$requirements = fit_commerce_remaining_component_stock( $reduced, $restocked );
	$result = fit_commerce_apply_stock_operation(
		'order:' . $order->get_id() . ':restore',
		'restore',
		(int) $order->get_id(),
		$requirements
	);
	if ( is_wp_error( $result ) ) {
		$order->add_order_note( 'Không khôi phục được tồn kho thành phần combo FIT; cần kiểm tra nhật ký fit-commerce.' );
		return;
	}
	$order->delete_meta_data( '_fit_component_stock_reduced' );
	$order->save_meta_data();
}

function fit_commerce_restore_bundle_components_by_id( $order_id ): void {
	fit_commerce_restore_bundle_components( wc_get_order( absint( $order_id ) ) );
}

/** Expand refunded bundle units into component quantities; refund amounts do not affect stock. */
function fit_commerce_refund_bundle_requirements( $order, array $refund_items ): array {
	if ( ! is_object( $order ) || ! method_exists( $order, 'get_item' ) ) {
		return array();
	}

	$lines = array();
	foreach ( $refund_items as $order_item_id => $refund_line ) {
		if ( ! is_array( $refund_line ) ) {
			continue;
		}
		$item    = $order->get_item( absint( $order_item_id ) );
		$product = $item ? $item->get_product() : false;
		$sku     = fit_commerce_product_bundle_sku( $product );
		$qty     = isset( $refund_line['qty'] ) ? absint( $refund_line['qty'] ) : 0;
		if ( $sku && $qty > 0 ) {
			$lines[] = array( 'sku' => $sku, 'qty' => $qty );
		}
	}

	return fit_commerce_aggregate_requirements( $lines );
}

function fit_commerce_restock_refunded_bundle_components( int $refund_id, array $args ): void {
	if ( empty( $args['restock_items'] ) || empty( $args['line_items'] ) || empty( $args['order_id'] ) ) {
		return;
	}
	$order = wc_get_order( absint( $args['order_id'] ) );
	if ( ! $order ) {
		return;
	}
	$reduced = fit_commerce_order_reduced_component_requirements( $order );
	if ( is_wp_error( $reduced ) ) {
		$order->add_order_note( 'Không thể đối chiếu tồn kho đã trừ trước khi nhập lại thành phần combo trong lần hoàn này.' );
		return;
	}
	if ( empty( $reduced ) ) {
		return;
	}

	$requested = fit_commerce_refund_bundle_requirements( $order, $args['line_items'] );
	if ( empty( $requested ) ) {
		return;
	}
	$restocked = fit_commerce_order_restocked_component_requirements( (int) $order->get_id() );
	if ( is_wp_error( $restocked ) ) {
		$order->add_order_note( 'Không đọc được lịch sử nhập lại tồn; không nhập thêm tồn kho thành phần cho lần hoàn này.' );
		return;
	}
	$remaining    = fit_commerce_remaining_component_stock( $reduced, $restocked );
	$requirements = fit_commerce_cap_component_restock( $requested, $remaining );
	if ( empty( $requirements ) ) {
		return;
	}
	$result = fit_commerce_apply_stock_operation( 'refund:' . $refund_id . ':restock', 'refund-restock', (int) $order->get_id(), $requirements );
	if ( is_wp_error( $result ) ) {
		$order->add_order_note( 'Không khôi phục được tồn kho thành phần combo trong lần hoàn này; cần kiểm tra nhật ký fit-commerce.' );
	}
}

function fit_commerce_apply_stock_operation( string $operation_key, string $type, int $order_id, array $deltas ) {
	global $wpdb;
	$table = $wpdb->prefix . 'fit_commerce_stock_ops';
	$existing = $wpdb->get_row( $wpdb->prepare( "SELECT status FROM {$table} WHERE operation_key = %s LIMIT 1", $operation_key ), ARRAY_A );
	if ( $existing ) {
		if ( 'complete' === $existing['status'] ) {
			return true;
		}
		if ( 'failed' === $existing['status'] ) {
			return new WP_Error( 'fit_stock_operation_failed', 'Lần điều chỉnh tồn trước đó thất bại; cần thử lại có chủ đích.' );
		}
		return new WP_Error( 'fit_stock_operation_busy', 'Lần điều chỉnh tồn này đang chạy hoặc cần kiểm tra.' );
	}

	$now = current_time( 'mysql', true );
	$inserted = $wpdb->insert(
		$table,
		array(
			'operation_key'  => $operation_key,
			'operation_type' => $type,
			'order_id'       => $order_id,
			'status'         => 'applying',
			'details'        => wp_json_encode( $deltas ),
			'last_error'     => '',
			'created_at'     => $now,
			'updated_at'     => $now,
		),
		array( '%s', '%s', '%d', '%s', '%s', '%s', '%s', '%s' )
	);
	if ( ! $inserted ) {
		$existing = $wpdb->get_row( $wpdb->prepare( "SELECT status FROM {$table} WHERE operation_key = %s LIMIT 1", $operation_key ), ARRAY_A );
		if ( $existing && 'complete' === $existing['status'] ) {
			return true;
		}
		return new WP_Error( 'fit_stock_operation_claim', 'Không thể nhận quyền điều chỉnh tồn kho cho thao tác này.' );
	}

	$applied = array();
	foreach ( $deltas as $sku => $delta ) {
		$delta = (int) $delta;
		if ( 0 === $delta ) {
			continue;
		}
		$product_id = fit_commerce_existing_sku_id( (string) $sku );
		$product    = $product_id ? wc_get_product( $product_id ) : false;
		if ( ! $product || ! $product->managing_stock() ) {
			$error = 'SKU ' . $sku . ' chưa có tồn kho quản lý được.';
			fit_commerce_compensate_stock_changes( $applied );
			fit_commerce_finish_stock_operation( $operation_key, 'failed', $deltas, 'component_not_managed' );
			return new WP_Error( 'fit_component_not_managed', $error );
		}
		$stock_id = method_exists( $product, 'get_stock_managed_by_id' ) ? absint( $product->get_stock_managed_by_id() ) : absint( $product->get_id() );
		$change   = fit_commerce_compare_and_swap_stock( $stock_id, $delta );
		if ( is_wp_error( $change ) ) {
			fit_commerce_compensate_stock_changes( $applied );
			fit_commerce_finish_stock_operation( $operation_key, 'failed', $deltas, $change->get_error_code() );
			return $change;
		}
		$applied[ $sku ] = $delta;
	}

	fit_commerce_finish_stock_operation( $operation_key, 'complete', $deltas, '' );
	return true;
}

function fit_commerce_compare_and_swap_stock( int $product_id, int $delta ) {
	global $wpdb;
	if ( $product_id < 1 ) {
		return new WP_Error( 'fit_stock_product_missing', 'Không xác định được sản phẩm thành phần.' );
	}

	for ( $attempt = 0; $attempt < 4; $attempt++ ) {
		$row = $wpdb->get_row(
			$wpdb->prepare(
				"SELECT meta_id, meta_value FROM {$wpdb->postmeta} WHERE post_id = %d AND meta_key = %s ORDER BY meta_id ASC LIMIT 1",
				$product_id,
				'_stock'
			),
			ARRAY_A
		);
		if ( ! $row || ! is_numeric( $row['meta_value'] ) ) {
			return new WP_Error( 'fit_stock_value_missing', 'SKU thành phần chưa có số lượng tồn kho hợp lệ.' );
		}
		$current = (float) $row['meta_value'];
		if ( floor( $current ) !== $current ) {
			return new WP_Error( 'fit_stock_fractional', 'Tồn kho sản phẩm phải là số nguyên để bán theo chai.' );
		}
		$new = (int) $current + $delta;
		if ( $new < 0 ) {
			return new WP_Error( 'fit_stock_insufficient', 'Không đủ tồn kho thành phần combo FIT.' );
		}
		$updated = $wpdb->query(
			$wpdb->prepare(
				"UPDATE {$wpdb->postmeta} SET meta_value = %s WHERE meta_id = %d AND meta_value = %s",
				(string) $new,
				(int) $row['meta_id'],
				(string) $row['meta_value']
			)
		);
		if ( 1 === $updated ) {
			fit_commerce_refresh_product_stock_state( $product_id, $new );
			return array( 'before' => (int) $current, 'after' => $new );
		}
	}

	return new WP_Error( 'fit_stock_contention', 'Tồn kho vừa thay đổi; thử lại sau.' );
}

function fit_commerce_refresh_product_stock_state( int $product_id, int $quantity ): void {
	wp_cache_delete( $product_id, 'post_meta' );
	clean_post_cache( $product_id );
	if ( function_exists( 'wc_update_product_stock_status' ) ) {
		wc_update_product_stock_status( $product_id, $quantity > 0 ? 'instock' : 'outofstock' );
	}
	if ( function_exists( 'wc_delete_product_transients' ) ) {
		wc_delete_product_transients( $product_id );
		$parent_id = wp_get_post_parent_id( $product_id );
		if ( $parent_id ) {
			wc_delete_product_transients( $parent_id );
		}
	}
	$product = wc_get_product( $product_id );
	if ( $product ) {
		do_action( 'woocommerce_product_set_stock', $product );
	}
}

function fit_commerce_compensate_stock_changes( array $applied ): void {
	foreach ( array_reverse( $applied, true ) as $sku => $delta ) {
		$product_id = fit_commerce_existing_sku_id( (string) $sku );
		$product    = $product_id ? wc_get_product( $product_id ) : false;
		$stock_id   = $product && method_exists( $product, 'get_stock_managed_by_id' ) ? absint( $product->get_stock_managed_by_id() ) : absint( $product_id );
		if ( $stock_id ) {
			fit_commerce_compare_and_swap_stock( $stock_id, -1 * (int) $delta );
		}
	}
}

function fit_commerce_finish_stock_operation( string $operation_key, string $status, array $details, string $error ): void {
	global $wpdb;
	$table = $wpdb->prefix . 'fit_commerce_stock_ops';
	$wpdb->update(
		$table,
		array(
			'status'     => $status,
			'details'    => wp_json_encode( $details ),
			'last_error' => sanitize_key( $error ),
			'updated_at' => current_time( 'mysql', true ),
		),
		array( 'operation_key' => $operation_key ),
		array( '%s', '%s', '%s', '%s' ),
		array( '%s' )
	);
}

function fit_commerce_reset_failed_stock_operation( string $operation_key ): void {
	global $wpdb;
	$table = $wpdb->prefix . 'fit_commerce_stock_ops';
	$wpdb->update(
		$table,
		array( 'status' => 'pending', 'last_error' => '', 'updated_at' => current_time( 'mysql', true ) ),
		array( 'operation_key' => $operation_key, 'status' => 'failed' ),
		array( '%s', '%s', '%s' ),
		array( '%s', '%s' )
	);
}
