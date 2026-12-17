<?php
/**
 * WooCommerce presentation adjustments. Display only: prices, stock levels,
 * SKUs and checkout logic are untouched.
 *
 * @package Fit_Haircare
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Show "Còn hàng" / "Tạm hết hàng" instead of raw stock counts such as
 * "Còn 999 trong kho" (seed placeholder quantities).
 */
function fit_availability_text( $text, $product ) {
	if ( ! $product ) {
		return $text;
	}
	if ( ! $product->is_in_stock() ) {
		return 'Tạm hết hàng';
	}
	if ( $product->managing_stock() && $product->is_on_backorder( 1 ) ) {
		return $text;
	}
	return 'Còn hàng';
}
add_filter( 'woocommerce_get_availability_text', 'fit_availability_text', 20, 2 );

/** Vietnamese label for the shipping row (the bundled translation says "Shipment"). */
function fit_shipping_package_name( $name, $index ) {
	return $index > 0 ? sprintf( 'Giao hàng %d', $index + 1 ) : 'Giao hàng';
}
add_filter( 'woocommerce_shipping_package_name', 'fit_shipping_package_name', 20, 2 );

/** Per-SKU photo in the cart table instead of the shared collage thumbnail. */
function fit_cart_item_thumbnail( $thumbnail, $cart_item ) {
	if ( empty( $cart_item['data'] ) ) {
		return $thumbnail;
	}
	$plate = fit_product_thumb( $cart_item['data'] );
	return $plate ? $plate : $thumbnail;
}
add_filter( 'woocommerce_cart_item_thumbnail', 'fit_cart_item_thumbnail', 20, 2 );

/** Primary button label on the cart page. */
function fit_proceed_to_checkout_label() {
	remove_action( 'woocommerce_proceed_to_checkout', 'woocommerce_button_proceed_to_checkout', 20 );
	add_action( 'woocommerce_proceed_to_checkout', 'fit_button_proceed_to_checkout', 20 );
}
add_action( 'wp', 'fit_proceed_to_checkout_label' );

function fit_button_proceed_to_checkout() {
	echo '<a href="' . esc_url( wc_get_checkout_url() ) . '" class="checkout-button button alt wc-forward fit-button fit-button--full">' . esc_html__( 'Tiến hành thanh toán', 'fit-haircare' ) . fit_icon( 'arrow' ) . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

/** Theme styles everything WooCommerce's colour sheet did; keep layout + small-screen sheets. */
function fit_woocommerce_styles( $styles ) {
	unset( $styles['woocommerce-general'] );
	return $styles;
}
add_filter( 'woocommerce_enqueue_styles', 'fit_woocommerce_styles' );

/** Variation swatch labels used by the product page script. */
function fit_variation_script_data() {
	if ( ! function_exists( 'is_product' ) || ! is_product() ) {
		return;
	}
	$contact = fit_contact_details();
	wp_localize_script(
		'fit-collection',
		'FIT_PRODUCT',
		array(
			'labels'      => array(
				'ginger'  => 'Gừng · Ginger',
				'oudwood' => 'Trầm · Oudwood',
			),
			'soldOut'     => 'Tạm hết hàng',
			'chooseScent' => 'Vui lòng chọn hương trước khi thêm vào giỏ.',
			'allSoldOut'  => 'Sản phẩm đang tạm hết hàng. Nhắn FIT qua Zalo hoặc Facebook để được báo khi có hàng.',
			'scentSoldOut'=> 'Hương này đang tạm hết hàng. Bạn có thể chọn hương còn lại.',
			'zalo'        => $contact['zalo'],
		)
	);
}
add_action( 'wp_enqueue_scripts', 'fit_variation_script_data', 120 );

/** Product tab labels matching the storefront wording. */
function fit_product_tab_titles( $tabs ) {
	if ( isset( $tabs['description'] ) ) {
		$tabs['description']['title'] = __( 'Thông tin sản phẩm', 'fit-haircare' );
	}
	if ( isset( $tabs['additional_information'] ) ) {
		$tabs['additional_information']['title'] = __( 'Thông tin thêm', 'fit-haircare' );
	}
	return $tabs;
}
add_filter( 'woocommerce_product_tabs', 'fit_product_tab_titles' );
