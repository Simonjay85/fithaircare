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

if ( ! function_exists( 'fit_shop_get_template_part' ) ) {
	/**
	 * Route the shared product-card part to this module's card.
	 *
	 * Active-theme templates and the fit-pages search template call
	 * get_template_part('template-parts/product-card', ...), which resolves
	 * under the theme root — where the legacy lead card lives. The shop
	 * module owns the commerce card (Woo-first media, fit_shop_* helpers),
	 * so redirect that one part to fit-shop/template-parts/product-card.php.
	 * Every other part keeps the active theme's resolution untouched.
	 */
	function fit_shop_get_template_part( $template, $slug, $name = null, $args = array() ) {
		if ( 'template-parts/product-card' !== $slug || '' !== (string) $name ) {
			return $template;
		}
		$candidate = FIT_SHOP_DIR . 'template-parts/product-card.php';
		return file_exists( $candidate ) ? $candidate : $template;
	}
	add_filter( 'get_template_part', 'fit_shop_get_template_part', 20, 4 );
	// Specific filter actually applied by get_template_part() in WordPress.
	add_filter( 'get_template_part_template-parts/product-card', 'fit_shop_get_template_part', 20, 4 );
}
