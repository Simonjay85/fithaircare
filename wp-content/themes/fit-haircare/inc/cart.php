<?php
/**
 * WooCommerce live cart drawer and quantity endpoint.
 *
 * @package Fit_Haircare
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function fit_cart_count_markup() {
	$count = 0;
	if ( function_exists( 'WC' ) && WC()->cart ) {
		$count = (int) WC()->cart->get_cart_contents_count();
	}
	return '<span class="fit-cart-count" aria-label="' . esc_attr( sprintf( 'Có %d sản phẩm trong giỏ', $count ) ) . '" aria-live="polite" aria-atomic="true"' . ( $count ? '' : ' hidden' ) . '>' . esc_html( (string) $count ) . '</span>';
}

function fit_cart_content_markup() {
	ob_start();
	get_template_part( 'template-parts/cart-drawer-content' );
	return (string) ob_get_clean();
}

function fit_cart_fragments( $fragments ) {
	$fragments['#fit-cart-content'] = fit_cart_content_markup();
	$fragments['.fit-cart-count'] = fit_cart_count_markup();
	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'fit_cart_fragments' );

function fit_ajax_update_cart_item() {
	if ( ! check_ajax_referer( 'fit-cart-update', 'nonce', false ) ) {
		wp_send_json_error( array( 'message' => 'Phiên giỏ hàng đã hết hạn. Hãy tải lại trang.' ), 403 );
	}
	if ( ! function_exists( 'WC' ) ) {
		wp_send_json_error( array( 'message' => 'Giỏ hàng hiện chưa sẵn sàng.' ), 503 );
	}
	if ( function_exists( 'wc_load_cart' ) && ! WC()->cart ) {
		wc_load_cart();
	}
	$cart_key = isset( $_POST['cart_key'] ) ? sanitize_text_field( wp_unslash( $_POST['cart_key'] ) ) : '';
	$quantity = isset( $_POST['quantity'] ) ? absint( wp_unslash( $_POST['quantity'] ) ) : null;
	if ( ! preg_match( '/^[a-f0-9]{32}$/i', $cart_key ) || null === $quantity || ! WC()->cart ) {
		wp_send_json_error( array( 'message' => 'Không thể cập nhật sản phẩm này.' ), 400 );
	}
	$items = WC()->cart->get_cart();
	if ( ! isset( $items[ $cart_key ] ) ) {
		wp_send_json_error( array( 'message' => 'Sản phẩm không còn trong giỏ hàng.' ), 404 );
	}
	WC()->cart->set_quantity( $cart_key, $quantity, true );
	WC()->cart->maybe_set_cart_cookies();
	wp_send_json_success(
		array(
			'markup' => fit_cart_content_markup(),
			'count'  => fit_cart_count_markup(),
		)
	);
}
add_action( 'wp_ajax_fit_update_cart_item', 'fit_ajax_update_cart_item' );
add_action( 'wp_ajax_nopriv_fit_update_cart_item', 'fit_ajax_update_cart_item' );
