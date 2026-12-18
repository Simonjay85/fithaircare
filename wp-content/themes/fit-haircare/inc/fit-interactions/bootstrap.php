<?php
/**
 * FIT Interactions — self-contained Gutenberg blocks module.
 *
 * Lead integration (one line in the theme's functions.php, after the
 * existing inc/ requires):
 *
 *     require_once FIT_HAIRCARE_DIR . 'inc/fit-interactions/bootstrap.php';
 *
 * Everything else (block registration, assets, editor support) is handled
 * here. The module works with or without WooCommerce/catalog helpers:
 * product names and links fall back to the shop page when the catalog
 * helpers are unavailable. No tracking, no storage, no external calls.
 *
 * @package Fit_Haircare
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( defined( 'FIT_INTERACTIONS_LOADED' ) ) {
	return;
}
define( 'FIT_INTERACTIONS_LOADED', true );
define( 'FIT_INTERACTIONS_VERSION', '1.0.0' );

/** Absolute path of this module directory, with trailing slash. */
function fit_interactions_dir() {
	return trailingslashit( dirname( __FILE__ ) );
}

/** URL of this module directory, with trailing slash. */
function fit_interactions_uri() {
	$theme_dir = dirname( dirname( dirname( dirname( __FILE__ ) ) ) );
	$base      = function_exists( 'get_template_directory' ) ? get_template_directory() : $theme_dir;
	$suffix    = str_replace( '\\', '/', substr( dirname( __FILE__ ), strlen( $base ) ) );
	$uri_base  = function_exists( 'get_template_directory_uri' ) ? get_template_directory_uri() : '';
	return trailingslashit( $uri_base . $suffix );
}

function fit_interactions_asset_version( $relative ) {
	$file = fit_interactions_dir() . $relative;
	return file_exists( $file ) ? (string) filemtime( $file ) : FIT_INTERACTIONS_VERSION;
}

/**
 * Real product link/name for a catalog group key.
 *
 * Uses the theme catalog helpers when present so links always point at the
 * real WooCommerce products. Falls back to the shop URL and the published
 * product names; prices are only ever taken from WooCommerce itself.
 *
 * @param string $group_key shampoo|conditioner|serum|duo|trio
 * @return array{url:string,name:string,price_html:string}
 */
function fit_interactions_product( $group_key ) {
	$defaults = array(
		'shampoo'     => 'Active Shampoo',
		'conditioner' => 'Active Conditioner',
		'serum'       => 'Serum FIT Phyto Boost',
		'duo'         => 'Bộ đôi Active Gội + Xả',
		'trio'        => 'Bộ ba chăm sóc tóc FIT',
	);
	$name = isset( $defaults[ $group_key ] ) ? $defaults[ $group_key ] : 'FIT Haircare';
	$url  = function_exists( 'fit_shop_url' ) ? fit_shop_url() : home_url( '/cua-hang/' );
	$price_html = '';

	if ( function_exists( 'fit_group_product_url' ) ) {
		$url = fit_group_product_url( $group_key );
	}
	if ( function_exists( 'fit_catalog_product' ) ) {
		$product = fit_catalog_product( $group_key );
		if ( $product ) {
			if ( method_exists( $product, 'get_name' ) && $product->get_name() ) {
				$name = $product->get_name();
			}
			if ( method_exists( $product, 'get_price_html' ) ) {
				$price_html = $product->get_price_html();
			}
		}
	}
	return array(
		'url'        => $url,
		'name'       => $name,
		'price_html' => $price_html,
	);
}

function fit_interactions_register_assets() {
	$css = 'assets/css/fit-interactions.css';
	$js  = 'assets/js/fit-interactions.js';
	$editor_js = 'assets/js/fit-interactions-editor.js';

	wp_register_style( 'fit-interactions', fit_interactions_uri() . $css, array(), fit_interactions_asset_version( $css ) );
	wp_register_script( 'fit-interactions-view', fit_interactions_uri() . $js, array(), fit_interactions_asset_version( $js ), true );
	wp_register_script(
		'fit-interactions-editor',
		fit_interactions_uri() . $editor_js,
		array( 'wp-blocks', 'wp-element', 'wp-components', 'wp-block-editor', 'wp-server-side-render' ),
		fit_interactions_asset_version( $editor_js ),
		true
	);
	wp_set_script_translations( 'fit-interactions-view', 'fit-haircare' );
	wp_set_script_translations( 'fit-interactions-editor', 'fit-haircare' );
}
add_action( 'init', 'fit_interactions_register_assets', 5 );

/** Enqueue frontend assets once per request (also declared in block.json). */
function fit_interactions_enqueue_view_assets() {
	global $fit_interactions_view_enqueued;
	if ( $fit_interactions_view_enqueued ) {
		return;
	}
	$fit_interactions_view_enqueued = true;
	wp_enqueue_style( 'fit-interactions' );
	wp_enqueue_script( 'fit-interactions-view' );
}

function fit_interactions_block_categories( $categories ) {
	$categories[] = array(
		'slug'  => 'fit-interactions',
		'title' => __( 'FIT Interactions', 'fit-haircare' ),
		'icon'  => 'grid-view',
	);
	return $categories;
}
add_filter( 'block_categories_all', 'fit_interactions_block_categories' );

function fit_interactions_register_blocks() {
	$blocks = array(
		'hair-quiz' => 'fit_interactions_render_hair_quiz',
		'ritual'    => 'fit_interactions_render_ritual',
		'faq'       => 'fit_interactions_render_faq',
		'faq-item'  => 'fit_interactions_render_faq_item',
	);
	foreach ( $blocks as $slug => $callback ) {
		$metadata_file = fit_interactions_dir() . 'blocks/' . $slug . '/block.json';
		if ( ! file_exists( $metadata_file ) ) {
			continue;
		}
		register_block_type_from_metadata(
			$metadata_file,
			array(
				'render_callback' => function ( $attributes, $content, $block ) use ( $slug, $callback ) {
					fit_interactions_enqueue_view_assets();
					ob_start();
					include fit_interactions_dir() . 'blocks/' . $slug . '/render.php';
					return ob_get_clean();
				},
			)
		);
	}
}
add_action( 'init', 'fit_interactions_register_blocks', 10 );
