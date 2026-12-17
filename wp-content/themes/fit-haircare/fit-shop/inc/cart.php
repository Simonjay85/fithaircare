<?php
/**
 * Live cart fragments, drawer markup and the quantity endpoint.
 *
 * Same wire contract as the live storefront: AJAX action
 * `fit_update_cart_item`, nonce `fit-cart-update`, fragment selectors
 * `#fit-cart-content` and `.fit-cart-count`, and the `fit:cart-updated`
 * document event dispatched by assets/js/shop.js. If the lead theme
 * (fit-haircare) already registers the endpoint, this module stays
 * silent to avoid double handling.
 *
 * @package Fit_Shop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'fit_shop_cart_count_markup' ) ) {
	function fit_shop_cart_count_markup() {
		$count = 0;
		if ( function_exists( 'WC' ) && WC()->cart ) {
			$count = (int) WC()->cart->get_cart_contents_count();
		}
		return '<span class="fit-cart-count fs-cart-count" aria-label="' . esc_attr( sprintf( 'Có %d sản phẩm trong giỏ', $count ) ) . '" aria-live="polite" aria-atomic="true"' . ( $count ? '' : ' hidden' ) . '>' . esc_html( (string) $count ) . '</span>';
	}
}

if ( ! function_exists( 'fit_shop_cart_content_markup' ) ) {
	function fit_shop_cart_content_markup() {
		ob_start();
		// Prefer this theme's drawer content; fall back to the lead theme's part.
		$local = FIT_SHOP_DIR . 'template-parts/cart-drawer-content.php';
		if ( file_exists( $local ) ) {
			include $local;
		} else {
			get_template_part( 'template-parts/cart-drawer-content' );
		}
		$markup = (string) ob_get_clean();
		// Normalize the legacy wrapper id/quantity hooks our JS listens to as well.
		return $markup;
	}
}

if ( ! function_exists( 'fit_shop_cart_fragments' ) ) {
	function fit_shop_cart_fragments( $fragments ) {
		$fragments['#fit-cart-content'] = fit_shop_cart_content_markup();
		$fragments['.fit-cart-count']   = fit_shop_cart_count_markup();
		return $fragments;
	}
	if ( ! function_exists( 'fit_cart_fragments' ) ) {
		add_filter( 'woocommerce_add_to_cart_fragments', 'fit_shop_cart_fragments' );
	}
}

if ( ! function_exists( 'fit_ajax_update_cart_item' ) && ! function_exists( 'fit_shop_ajax_update_cart_item' ) ) {
	/**
	 * AJAX quantity update (also used for removal with quantity 0).
	 * Validates live stock through WooCommerce and bundle component stock
	 * through fit-commerce when available. Never creates an order.
	 */
	function fit_shop_ajax_update_cart_item() {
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
		if ( $quantity > 0 ) {
			$product = $items[ $cart_key ]['data'];
			$maximum = $product->get_max_purchase_quantity();
			$valid   = ( $maximum < 0 || $quantity <= $maximum ) && $product->is_in_stock() && $product->has_enough_stock( $quantity );
			if ( $valid && function_exists( 'fit_commerce_validate_component_lines' ) ) {
				$lines = array();
				foreach ( $items as $key => $item ) {
					$lines[] = array(
						'sku' => $item['data']->get_sku(),
						'qty' => $key === $cart_key ? $quantity : (int) $item['quantity'],
					);
				}
				$valid = fit_commerce_validate_component_lines( $lines, false );
			}
			if ( ! $valid || ! apply_filters( 'woocommerce_update_cart_validation', true, $cart_key, $items[ $cart_key ], $quantity ) ) {
				wp_send_json_error( array( 'message' => 'Vui lòng kiểm tra lại số lượng còn hàng của từng sản phẩm.' ), 409 );
			}
		}
		if ( ! WC()->cart->set_quantity( $cart_key, $quantity, true ) ) {
			wp_send_json_error( array( 'message' => 'Không thể cập nhật giỏ hàng.' ), 409 );
		}
		WC()->cart->maybe_set_cart_cookies();
		wp_send_json_success(
			array(
				'markup' => fit_shop_cart_content_markup(),
				'count'  => fit_shop_cart_count_markup(),
			)
		);
	}
	add_action( 'wp_ajax_fit_update_cart_item', 'fit_shop_ajax_update_cart_item' );
	add_action( 'wp_ajax_nopriv_fit_update_cart_item', 'fit_shop_ajax_update_cart_item' );
}
