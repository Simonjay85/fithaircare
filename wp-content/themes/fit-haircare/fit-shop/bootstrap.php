<?php
/**
 * FIT Shop — self-contained commerce module bootstrap.
 *
 * Load once, either as the active theme (functions.php requires this file)
 * or from the lead theme (`require_once '.../fit-shop/bootstrap.php'`).
 * Safe to require twice: FIT_SHOP_BOOTSTRAPPED guards every registration.
 *
 * Contracts preserved from the live storefront so the shared header works
 * unchanged whichever theme is active:
 *  - cart drawer hooks: [data-fit-open-cart], [data-fit-close-dialog],
 *    #fit-cart-dialog, #fit-cart-content, .fit-cart-count
 *  - AJAX action `fit_update_cart_item`, nonce key `fit-cart-update`
 *  - document event `fit:cart-updated` dispatched after every cart change
 *  - WooCommerce fragments for #fit-cart-content and .fit-cart-count
 *
 * Prices, stock, SKUs and cart totals always come from WooCommerce and the
 * fit-commerce plugin. Nothing in this module hard-codes a price or a stock
 * level; SKU groups below are lookup keys only.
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
	$fit_shop_dir = __DIR__;
	if ( function_exists( 'get_template_directory' ) ) {
		$candidate = trailingslashit( get_template_directory() );
		if ( file_exists( $candidate . 'bootstrap.php' ) && realpath( $candidate . 'bootstrap.php' ) === realpath( __FILE__ ) ) {
			$fit_shop_dir = $candidate;
		} else {
			$fit_shop_dir = trailingslashit( $fit_shop_dir );
		}
	} else {
		$fit_shop_dir = trailingslashit( $fit_shop_dir );
	}
	define( 'FIT_SHOP_DIR', $fit_shop_dir );
}
if ( ! defined( 'FIT_SHOP_URI' ) ) {
	// Assets always resolve to this folder, even when the lead theme loads
	// bootstrap.php as a module: sibling of the active theme under /themes/.
	$fit_shop_folder = basename( rtrim( str_replace( '\\', '/', FIT_SHOP_DIR ), '/' ) );
	$fit_shop_themes_root = function_exists( 'get_template_directory_uri' )
		? dirname( rtrim( get_template_directory_uri(), '/' ) )
		: '';
	define( 'FIT_SHOP_URI', '' !== $fit_shop_themes_root ? $fit_shop_themes_root . '/' . $fit_shop_folder . '/' : FIT_SHOP_DIR );
}

require_once FIT_SHOP_DIR . 'inc/catalog.php';
require_once FIT_SHOP_DIR . 'inc/template-tags.php';
require_once FIT_SHOP_DIR . 'inc/cart.php';
require_once FIT_SHOP_DIR . 'inc/woocommerce.php';
require_once FIT_SHOP_DIR . 'inc/block-products.php';

if ( ! function_exists( 'fit_shop_setup' ) ) {
	/**
	 * Theme supports, menus and navigation registration.
	 */
	function fit_shop_setup() {
		load_theme_textdomain( 'fit-shop', FIT_SHOP_DIR . 'languages' );
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'align-wide' );
		add_theme_support( 'editor-styles' );
		add_editor_style( 'assets/css/shop.css' );
		add_theme_support( 'custom-logo', array( 'height' => 180, 'width' => 180, 'flex-height' => true, 'flex-width' => true ) );
		add_theme_support(
			'html5',
			array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'script', 'style' )
		);
		add_theme_support(
			'editor-color-palette',
			array(
				array( 'name' => 'Xanh đậm FIT', 'slug' => 'fit-green', 'color' => '#002D23' ),
				array( 'name' => 'Cyan FIT', 'slug' => 'fit-cyan', 'color' => '#00BFC5' ),
				array( 'name' => 'Ice blue', 'slug' => 'fit-ice', 'color' => '#E2F4FF' ),
				array( 'name' => 'Vàng nhấn', 'slug' => 'fit-gold', 'color' => '#C9A45C' ),
				array( 'name' => 'Giấy trắng', 'slug' => 'fit-paper', 'color' => '#FFFFFF' ),
			)
		);
		add_theme_support( 'woocommerce' );
		add_theme_support( 'wc-product-gallery-zoom' );
		add_theme_support( 'wc-product-gallery-lightbox' );
		add_theme_support( 'wc-product-gallery-slider' );
		register_nav_menus(
			array(
				'primary' => 'Điều hướng chính',
				'footer'  => 'Điều hướng chân trang',
			)
		);
	}
	add_action( 'after_setup_theme', 'fit_shop_setup' );
}

if ( ! function_exists( 'fit_shop_assets' ) ) {
	/**
	 * Frontend assets. Handles are namespaced `fit-shop-*` so loading this
	 * module into the lead theme never collides with its own handles.
	 */
	function fit_shop_assets() {
		$style_file  = FIT_SHOP_DIR . 'assets/css/shop.css';
		$script_file = FIT_SHOP_DIR . 'assets/js/shop.js';
		$style_ver   = file_exists( $style_file ) ? (string) filemtime( $style_file ) : FIT_SHOP_VERSION;
		$script_ver  = file_exists( $script_file ) ? (string) filemtime( $script_file ) : FIT_SHOP_VERSION;
		$deps        = array();

		wp_enqueue_style( 'fit-shop-base', get_stylesheet_uri(), array(), FIT_SHOP_VERSION );
		wp_enqueue_style( 'fit-shop-theme', FIT_SHOP_URI . 'assets/css/shop.css', array( 'fit-shop-base' ), $style_ver );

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
