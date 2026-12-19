<?php
/**
 * FIT Shop — commerce module bootstrap, loaded by the active fit-haircare
 * theme (`fit-haircare/functions.php` requires `fit-shop/bootstrap.php`
 * when the file exists). This folder is NOT a theme: there is no second
 * stylesheet/entry point, and template selection happens through the
 * `template_include` filter in inc/templates.php using the active theme's
 * header/footer. Safe to require twice (FIT_SHOP_BOOTSTRAPPED guard) and
 * safe alongside the lead theme's own registrations (see guards in inc/).
 *
 * Shared header contract (lead-owned header/footer, unchanged):
 *  - cart drawer hooks: [data-fit-open-cart], [data-fit-close-dialog],
 *    #fit-cart-dialog, #fit-cart-content, .fit-cart-count
 *  - AJAX action `fit_update_cart_item`, nonce key `fit-cart-update`
 *    (registered here only if the lead theme has not already done so)
 *  - document event `fit:cart-updated` dispatched after every cart change
 *  - WooCommerce fragments for #fit-cart-content and .fit-cart-count
 *
 * Prices, stock, SKUs and cart totals always come from WooCommerce and the
 * fit-commerce plugin. Nothing here hard-codes a price or a stock level;
 * SKU groups in inc/catalog.php are lookup keys only.
 *
 * @package Fit_Shop
 */

if ( defined( 'FIT_SHOP_BOOTSTRAPPED' ) ) {
	return;
}
define( 'FIT_SHOP_BOOTSTRAPPED', true );

if ( ! defined( 'FIT_SHOP_VERSION' ) ) {
	define( 'FIT_SHOP_VERSION', '1.0.0' );
}
if ( ! defined( 'FIT_SHOP_DIR' ) ) {
	define( 'FIT_SHOP_DIR', trailingslashit( __DIR__ ) );
}
if ( ! defined( 'FIT_SHOP_URI' ) ) {
	// Resolve assets against the ACTIVE theme: fit-shop lives inside it as
	// fit-haircare/fit-shop/, so the URI is the template URI plus the path
	// of this folder relative to the template directory.
	$fit_shop_uri = FIT_SHOP_DIR;
	if ( function_exists( 'get_template_directory_uri' ) && function_exists( 'get_template_directory' ) ) {
		$fit_shop_theme_dir = trailingslashit( str_replace( '\\', '/', get_template_directory() ) );
		$fit_shop_dir_norm  = trailingslashit( str_replace( '\\', '/', FIT_SHOP_DIR ) );
		$fit_shop_rel       = '';
		if ( 0 === strpos( $fit_shop_dir_norm, $fit_shop_theme_dir ) ) {
			$fit_shop_rel = substr( $fit_shop_dir_norm, strlen( $fit_shop_theme_dir ) );
		} else {
			$fit_shop_rel = basename( rtrim( $fit_shop_dir_norm, '/' ) ) . '/';
		}
		$fit_shop_uri = trailingslashit( get_template_directory_uri() ) . $fit_shop_rel;
	}
	define( 'FIT_SHOP_URI', $fit_shop_uri );
}

require_once FIT_SHOP_DIR . 'inc/catalog.php';
require_once FIT_SHOP_DIR . 'inc/template-tags.php';
require_once FIT_SHOP_DIR . 'inc/pdp-content.php';
require_once FIT_SHOP_DIR . 'inc/cart.php';
require_once FIT_SHOP_DIR . 'inc/woocommerce.php';
require_once FIT_SHOP_DIR . 'inc/block-products.php';
require_once FIT_SHOP_DIR . 'inc/templates.php';
require_once FIT_SHOP_DIR . 'inc/product-search.php';

if ( ! function_exists( 'fit_shop_editor_style' ) ) {
	/**
	 * Add the shop stylesheet to the block editor. Path is theme-relative
	 * (`fit-shop/assets/css/shop.css`) so add_editor_style resolves it
	 * against the active fit-haircare theme. Theme supports, menus and
	 * palette stay owned by the lead theme — nothing is re-registered here.
	 */
	function fit_shop_editor_style() {
		add_editor_style( 'fit-shop/assets/css/shop.css' );
	}
	add_action( 'after_setup_theme', 'fit_shop_editor_style' );
}

if ( ! function_exists( 'fit_shop_assets' ) ) {
	/**
	 * Frontend assets. Handles are namespaced `fit-shop-*`; WooCommerce
	 * script handles are shared by name, so WordPress enqueues them once
	 * even though the lead theme enqueues them too.
	 */
	function fit_shop_assets() {
		$style_file  = FIT_SHOP_DIR . 'assets/css/shop.css';
		$script_file = FIT_SHOP_DIR . 'assets/js/shop.js';
		$style_ver   = file_exists( $style_file ) ? (string) filemtime( $style_file ) : FIT_SHOP_VERSION;
		$script_ver  = file_exists( $script_file ) ? (string) filemtime( $script_file ) : FIT_SHOP_VERSION;
		$deps        = array();

		// Depend on the lead theme's base stylesheet when it is registered
		// instead of enqueueing style.css a second time under another handle.
		$style_deps = array();
		if ( function_exists( 'wp_style_is' ) && wp_style_is( 'fit-haircare-base', 'registered' ) ) {
			$style_deps = array( 'fit-haircare-base' );
		} elseif ( function_exists( 'wp_style_is' ) && wp_style_is( 'fit-haircare-theme', 'registered' ) ) {
			$style_deps = array( 'fit-haircare-theme' );
		} else {
			wp_enqueue_style( 'fit-shop-base', get_stylesheet_uri(), array(), FIT_SHOP_VERSION );
			$style_deps = array( 'fit-shop-base' );
		}
		wp_enqueue_style( 'fit-shop-theme', FIT_SHOP_URI . 'assets/css/shop.css', $style_deps, $style_ver );

		if ( function_exists( 'is_product' ) && is_product() ) {
			wp_enqueue_script( 'wc-add-to-cart-variation' );
		}
		if ( function_exists( 'WC' ) ) {
			wp_enqueue_script( 'wc-add-to-cart' );
			wp_enqueue_script( 'wc-cart-fragments' );
			$deps[] = 'wc-add-to-cart';
			$deps[] = 'wc-cart-fragments';
		}
		if ( function_exists( 'is_cart' ) && is_cart() ) {
			$deps[] = 'jquery';
		}

		wp_enqueue_script( 'fit-shop-theme', FIT_SHOP_URI . 'assets/js/shop.js', $deps, $script_ver, true );
		wp_localize_script(
			'fit-shop-theme',
			'FIT_SHOP',
			array(
				'ajaxUrl'     => admin_url( 'admin-ajax.php' ),
				'cartNonce'   => wp_create_nonce( 'fit-cart-update' ),
				'cartUrl'     => fit_shop_cart_url(),
				'checkoutUrl' => fit_shop_checkout_url(),
				'shopUrl'     => fit_shop_url(),
			)
		);
	}
	add_action( 'wp_enqueue_scripts', 'fit_shop_assets' );
}
