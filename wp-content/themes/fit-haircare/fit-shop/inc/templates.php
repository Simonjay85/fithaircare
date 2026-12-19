<?php
/**
 * Commerce template selection for the active fit-haircare theme.
 *
 * The lead theme owns generic routes (404, search, pages, homepage).
 * This module only claims WooCommerce commerce routes, via the
 * `template_include` filter, and its templates reuse the shared
 * get_header()/get_footer() of the active theme. If a template file is
 * missing, the active theme's resolved template is kept untouched.
 *
 * @package Fit_Shop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'fit_shop_template_include' ) ) {
	function fit_shop_template_include( $template ) {
		$file = '';
		if ( function_exists( 'is_product' ) && is_product() ) {
			$file = 'single-product.php';
		} elseif ( function_exists( 'is_shop' ) && is_shop() ) {
			$file = 'archive-product.php';
		} elseif ( function_exists( 'is_product_category' ) && is_product_category() ) {
			$file = 'archive-product.php';
		} elseif ( function_exists( 'is_product_tag' ) && is_product_tag() ) {
			$file = 'archive-product.php';
		} elseif ( function_exists( 'is_cart' ) && is_cart() ) {
			$file = 'cart.php';
		} elseif ( function_exists( 'is_checkout' ) && is_checkout() ) {
			$file = 'checkout.php';
		} elseif ( function_exists( 'is_account_page' ) && is_account_page() ) {
			$file = 'account.php';
		}
		if ( '' === $file ) {
			return $template;
		}
		$candidate = FIT_SHOP_DIR . 'templates/' . $file;
		return file_exists( $candidate ) ? $candidate : $template;
	}
	add_filter( 'template_include', 'fit_shop_template_include', 20 );
}

// NOTE — product-card part (verified against WP core, wp-includes/general-template.php):
// get_template_part() fires do_action("get_template_part_{$slug}", ...) and
// do_action('get_template_part', $slug, $name, $templates, $args), then loads
// locate_template($templates). Both hooks are ACTIONS: callbacks receive
// $templates by value, so no action/filter can swap the file that loads, and
// locate_template() has no filter. The working override is therefore a
// delegation shim at the top of the active theme's
// template-parts/product-card.php (lead file, integrated separately): when
// fit-shop/template-parts/product-card.php exists it includes that file and
// returns, leaving the legacy card below untouched as fallback. This module
// intentionally registers NO get_template_part callbacks.

// WooCommerce registers a virtual single-product block template. When it
// resolves, WP includes it directly in template-loader.php and the
// template_include filter above never fires, so the fit-shop PHP template
// can never win. Take over single-product rendering at template_redirect
// (which fires before template-loader) when our template exists.
add_action( 'template_redirect', static function () {
	if ( ( function_exists( 'wp_is_block_theme' ) && wp_is_block_theme() ) || ! function_exists( 'is_product' ) || ! is_product() ) {
		return;
	}
	$candidate = FIT_SHOP_DIR . 'templates/single-product.php';
	if ( file_exists( $candidate ) ) {
		include $candidate;
		exit;
	}
}, 0 );
