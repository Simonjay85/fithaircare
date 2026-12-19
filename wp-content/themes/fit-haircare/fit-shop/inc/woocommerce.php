<?php
/**
 * WooCommerce presentation adjustments for FIT Shop. Display only:
 * prices, stock levels, SKUs, cart and checkout logic stay in WooCommerce
 * and fit-commerce. Callbacks are namespaced `fit_shop_*` so they can run
 * alongside the lead theme's filters without collisions.
 *
 * @package Fit_Shop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'fit_shop_availability_text' ) ) {
	/** "Còn hàng" / "Tạm hết hàng" instead of raw placeholder stock counts. */
	function fit_shop_availability_text( $text, $product ) {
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
	if ( ! function_exists( 'fit_availability_text' ) ) {
		add_filter( 'woocommerce_get_availability_text', 'fit_shop_availability_text', 20, 2 );
	}
}

if ( ! function_exists( 'fit_shop_shipping_package_name' ) ) {
	function fit_shop_shipping_package_name( $name, $index ) {
		return $index > 0 ? sprintf( 'Giao hàng %d', $index + 1 ) : 'Giao hàng';
	}
	if ( ! function_exists( 'fit_shipping_package_name' ) ) {
		add_filter( 'woocommerce_shipping_package_name', 'fit_shop_shipping_package_name', 20, 2 );
	}
}

if ( ! function_exists( 'fit_shop_cart_item_thumbnail' ) ) {
	function fit_shop_cart_item_thumbnail( $thumbnail, $cart_item ) {
		if ( empty( $cart_item['data'] ) ) {
			return $thumbnail;
		}
		$plate = fit_shop_product_thumb( $cart_item['data'] );
		return $plate ? $plate : $thumbnail;
	}
	if ( ! function_exists( 'fit_cart_item_thumbnail' ) ) {
		add_filter( 'woocommerce_cart_item_thumbnail', 'fit_shop_cart_item_thumbnail', 20, 2 );
	}
}

if ( ! function_exists( 'fit_shop_woocommerce_styles' ) ) {
	/** This theme styles surfaces itself; keep WooCommerce layout sheets only. */
	function fit_shop_woocommerce_styles( $styles ) {
		unset( $styles['woocommerce-general'] );
		return $styles;
	}
	if ( ! function_exists( 'fit_woocommerce_styles' ) ) {
		add_filter( 'woocommerce_enqueue_styles', 'fit_shop_woocommerce_styles' );
	}
}

if ( ! function_exists( 'fit_shop_product_tab_titles' ) ) {
	function fit_shop_product_tab_titles( $tabs ) {
		if ( isset( $tabs['description'] ) ) {
			$tabs['description']['title'] = __( 'Thông tin sản phẩm', 'fit-shop' );
		}
		if ( isset( $tabs['additional_information'] ) ) {
			$tabs['additional_information']['title'] = __( 'Thông tin thêm', 'fit-shop' );
		}
		return $tabs;
	}
	if ( ! function_exists( 'fit_product_tab_titles' ) ) {
		add_filter( 'woocommerce_product_tabs', 'fit_shop_product_tab_titles' );
	}
}

if ( ! function_exists( 'fit_shop_proceed_to_checkout_label' ) ) {
	function fit_shop_proceed_to_checkout_label() {
		remove_action( 'woocommerce_proceed_to_checkout', 'woocommerce_button_proceed_to_checkout', 20 );
		add_action( 'woocommerce_proceed_to_checkout', 'fit_shop_button_proceed_to_checkout', 20 );
	}
	if ( ! function_exists( 'fit_button_proceed_to_checkout' ) ) {
		add_action( 'wp', 'fit_shop_proceed_to_checkout_label' );
	}

	function fit_shop_button_proceed_to_checkout() {
		echo '<a href="' . esc_url( wc_get_checkout_url() ) . '" class="checkout-button button alt wc-forward fs-button fs-button--gold fs-button--full">' . esc_html__( 'Tiến hành thanh toán', 'fit-shop' ) . fit_shop_icon( 'arrow' ) . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}

if ( ! function_exists( 'fit_shop_catalog_danh_muc_query' ) ) {
	/**
	 * Server-side ?danh-muc= filtering for the shop archive.
	 * Header/category links use this route (e.g. /cua-hang/?danh-muc=serum);
	 * the contract filter keys map to the seeded product_cat slugs.
	 * Only the `serum` filter may narrow to a single group whose category
	 * slug differs from its filter key in older seeds; all other keys are
	 * already category slugs (dau-goi, dau-xa, combo).
	 */
	function fit_shop_catalog_danh_muc_query( $query ) {
		if ( is_admin() || ! $query->is_post_type_archive( 'product' ) ) {
			return;
		}
		if ( ! isset( $_GET['danh-muc'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- public catalog filter, read-only.
			return;
		}
		$filter = sanitize_title( wp_unslash( $_GET['danh-muc'] ) );
		$map    = array(
			'all'         => '',
			'dau-goi'     => 'dau-goi',
			'dau-xa'      => 'dau-xa',
			'serum'       => 'serum',
			'combo'       => 'combo',
			'khac'        => '',
		);
		if ( ! isset( $map[ $filter ] ) || '' === $map[ $filter ] ) {
			return;
		}
		$query->set( 'product_cat', $map[ $filter ] );
	}
	add_action( 'pre_get_posts', 'fit_shop_catalog_danh_muc_query' );
}

if ( ! function_exists( 'fit_shop_variation_script_data' ) ) {
	/** Labels for the PDP scent picker (assets/js/shop.js). */
	function fit_shop_variation_script_data() {
		if ( ! function_exists( 'is_product' ) || ! is_product() ) {
			return;
		}
		if ( ! wp_script_is( 'fit-collection', 'enqueued' ) ) {
			$contact = fit_shop_contact_details();
			wp_localize_script(
				'fit-shop-theme',
				'FIT_SHOP_PRODUCT',
				array(
					'labels'       => array(
						'ginger'  => 'Gừng · Ginger',
						'oudwood' => 'Trầm · Oudwood',
					),
					'soldOut'      => 'Tạm hết hàng',
					'chooseScent'  => 'Vui lòng chọn hương trước khi thêm vào giỏ.',
					'allSoldOut'   => 'Sản phẩm đang tạm hết hàng. Nhắn FIT qua Zalo hoặc Facebook để được báo khi có hàng.',
					'scentSoldOut' => 'Hương này đang tạm hết hàng. Bạn có thể chọn hương còn lại.',
					'zalo'         => $contact['zalo'],
				)
			);
		}
	}
	add_action( 'wp_enqueue_scripts', 'fit_shop_variation_script_data', 120 );
}

if ( ! function_exists( 'fit_shop_hide_skincare_from_hair_shop' ) ) {
	/**
	 * Hair shop archive shows hair products only: skincare categories are
	 * excluded from the main shop query (products stay published and their
	 * own URLs keep working). Owner decision 2026-12-19 fix list P2; the
	 * slug list is filterable once real category slugs are confirmed.
	 */
	function fit_shop_hide_skincare_from_hair_shop( $query ) {
		if ( is_admin() || ! $query->is_main_query() || ! $query->is_post_type_archive( 'product' ) ) {
			return;
		}
		$slugs = apply_filters( 'fit_shop_skincare_category_slugs', array( 'skincare', 'skin-care', 'cham-soc-da', 'cham-soc-co-the', 'da-mat', 'cham-soc-da-mat' ) );
		$tax   = (array) $query->get( 'tax_query' );
		$tax[] = array(
			'taxonomy' => 'product_cat',
			'field'    => 'slug',
			'terms'    => $slugs,
			'operator' => 'NOT IN',
		);
		$query->set( 'tax_query', $tax );
	}
	add_action( 'pre_get_posts', 'fit_shop_hide_skincare_from_hair_shop', 20 );
}
