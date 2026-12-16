<?php
/** WP-CLI commands for local catalog and stock operations. */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function fit_commerce_register_cli(): void {
	if ( ! defined( 'WP_CLI' ) || ! WP_CLI || ! class_exists( 'WP_CLI' ) ) {
		return;
	}
	WP_CLI::add_command( 'fit-commerce seed', 'fit_commerce_cli_seed' );
	WP_CLI::add_command( 'fit-commerce retry-stock', 'fit_commerce_cli_retry_stock' );
}

function fit_commerce_cli_seed( array $args, array $assoc_args ): void {
	$apply  = isset( $assoc_args['apply'] );
	$result = fit_commerce_seed_catalog( $apply );

	WP_CLI::log( $apply ? 'Seed FIT đã chạy ở chế độ ghi.' : 'Chế độ xem trước; chưa ghi dữ liệu. Dùng --apply để tạo phần còn thiếu.' );
	foreach ( $result['created'] as $item ) {
		WP_CLI::log( 'Tạo: ' . $item );
	}
	foreach ( $result['existing'] as $item ) {
		WP_CLI::log( 'Đã có: ' . $item );
	}
	foreach ( $result['images'] as $item ) {
		WP_CLI::log( 'Ảnh: ' . $item );
	}
	foreach ( $result['errors'] as $error ) {
		WP_CLI::warning( $error );
	}
	if ( ! empty( $result['errors'] ) ) {
		WP_CLI::halt( 1, 'Seed chưa hoàn tất; đọc lỗi ở trên trước khi thử lại.' );
	}
}

function fit_commerce_cli_retry_stock( array $args, array $assoc_args ): void {
	$order_id = isset( $args[0] ) ? absint( $args[0] ) : 0;
	if ( ! $order_id ) {
		WP_CLI::error( 'Cú pháp: wp fit-commerce retry-stock <order-id> --apply' );
	}
	if ( ! isset( $assoc_args['apply'] ) ) {
		WP_CLI::log( 'Chế độ xem trước; thêm --apply để thử trừ tồn lại cho đơn.' );
		return;
	}

	$order = wc_get_order( $order_id );
	if ( ! $order ) {
		WP_CLI::error( 'Không tìm thấy đơn hàng.' );
	}
	if ( 'yes' !== $order->get_meta( '_fit_component_stock_error', true ) ) {
		WP_CLI::error( 'Đơn này không có lỗi trừ tồn thành phần cần thử lại.' );
	}
	if ( ! function_exists( 'wc_update_order_stock_reduced' ) ) {
		WP_CLI::error( 'Phiên bản WooCommerce hiện tại không có API cập nhật trạng thái tồn đơn hàng.' );
	}

	$order->delete_meta_data( '_fit_component_stock_error' );
	$order->save_meta_data();
	fit_commerce_reset_failed_stock_operation( 'order:' . $order_id . ':reduce' );
	wc_update_order_stock_reduced( $order_id, false );
	wc_maybe_reduce_stock_levels( $order_id );

	$order = wc_get_order( $order_id );
	if ( 'yes' === $order->get_meta( '_fit_component_stock_error', true ) ) {
		WP_CLI::error( 'Tồn thành phần vẫn chưa đủ; đơn tiếp tục bị giữ để xử lý thủ công.' );
	}
	WP_CLI::success( 'Đã thử trừ tồn lại bằng WooCommerce cho đơn #' . $order_id . '.' );
}
