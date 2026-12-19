<?php
/** Native block template routing and request-local WooCommerce view models. */
defined( 'ABSPATH' ) || exit;

function fit_native_views() {
	static $views;
	return $views ??= json_decode( file_get_contents( __DIR__ . '/views.json' ), true );
}

/** Delimit sections without reparsing or serialising WooCommerce forms or user blocks. */
function fit_native_cut( $slot ) {
	if ( ! empty( $GLOBALS['fit_native_boundary'] ) ) {
		echo $GLOBALS['fit_native_boundary'] . $slot . '|';
	}
}

function fit_native_capture( $route ) {
	$views = fit_native_views();
	if ( ! isset( $views[ $route ] ) ) {
		return array();
	}
	$part = in_array( $route, array( 'header', 'footer' ), true );
	$frame = $part ? $route : 'main';
	$separator = '<!--' . wp_generate_uuid4() . '-->';
	$GLOBALS['fit_native_boundary'] = $separator;
	ob_start();
	try {
		// Only bundled renderers are selectable. Never include a block-supplied path.
		( static function ( $path ) {
			global $post, $product, $wp_query;
			include $path;
		} )( FIT_HAIRCARE_DIR . $views[ $route ]['file'] );
		$html = ob_get_contents();
	} finally {
		ob_end_clean();
		unset( $GLOBALS['fit_native_boundary'] );
	}
	$tail = '';
	if ( ! $part ) {
		$pos = strrpos( $html, '</main>' );
		if ( false !== $pos ) {
			$tail = substr( $html, $pos );
			$html = substr( $html, 0, $pos );
		}
		if ( ! str_contains( $html, $separator ) && preg_match( '/^.*?<main\b[^>]*>/s', $html, $opening ) ) {
			$html = $opening[0] . $separator . 'primary|' . substr( $html, strlen( $opening[0] ) );
		}
	}
	$pieces = explode( $separator, $html );
	$slots = array( '+' . $frame => array_shift( $pieces ), '-' . $frame => $tail );
	foreach ( $pieces as $piece ) {
		list( $name, $body ) = explode( '|', $piece, 2 );
		$slots[ $name ] = ( $slots[ $name ] ?? '' ) . $body;
	}
	return $slots;
}

function fit_native_model( $route ) {
	static $cache = array();
	if ( ! empty( $GLOBALS['fit_native_boundary'] ) ) { return array(); }
	if ( isset( $cache[ $route ] ) ) {
		return $cache[ $route ];
	}
	if ( ! in_array( $route, array( 'header', 'footer' ), true ) && $route !== ( $GLOBALS['fit_native_route'] ?? '' ) ) {
		return array();
	}
	return $cache[ $route ] = fit_native_capture( $route );
}

function fit_native_frame( $attrs, $content ) {
	$area = $attrs['area'];
	$route = in_array( $area, array( 'header', 'footer', 'columns' ), true ) ? ( 'columns' === $area ? 'footer' : $area ) : ( $GLOBALS['fit_native_route'] ?? '' );
	$parts = fit_native_model( $route );
	if ( 'main' === $area && isset( $parts['primary'] ) ) {
		// Password-protected and non-catalog entries retain their native fallback.
		$content = $parts['primary'];
	}
	return ( $parts[ '+' . $area ] ?? '' ) . $content . ( $parts[ '-' . $area ] ?? '' );
}

function fit_native_section( $attrs ) {
	$route = $attrs['route'];
	$key   = $attrs['area'];
	$html = fit_native_model( $route )[ $key ] ?? '';
	if ( ! $html || empty( $attrs['changes'] ) ) {
		return $html;
	}
	return fit_native_fields( $html, $route, $key, $attrs['changes'] )['html'];
}

function fit_native_route( $file ) {
	if ( is_front_page() ) { return 'front-page'; }
	if ( is_page() && $file === ABSPATH . WPINC . '/template-canvas.php' && get_page_template_slug() && ! str_ends_with( get_page_template_slug(), '.php' ) ) {
		return '';
	}
	if ( fit_is_product_search() ) { return 'fit-product-search'; }
	if ( function_exists( 'is_product' ) && is_product() ) { return 'single-product'; }
	if ( function_exists( 'is_shop' ) && ( is_shop() || is_product_taxonomy() ) ) { return 'archive-product'; }
	if ( is_page( 'so-sanh' ) ) { return 'page-so-sanh'; }
	if ( FIT_HAIRCARE_DIR . 'fit-pages/templates/fit-pages-page.php' === $file ) { return 'fit-guide'; }
	foreach ( fit_native_views() as $slug => $view ) {
		if ( FIT_HAIRCARE_DIR . $view['file'] === $file ) { return $slug; }
	}
	if ( is_page() && ( ! get_page_template_slug() || str_ends_with( get_page_template_slug(), '.php' ) ) ) {
		return 'page';
	}
	return '';
}

function fit_native_canvas( $file ) {
	global $_wp_current_template_id, $_wp_current_template_content;
	if ( is_embed() || is_feed() || ! wp_is_block_theme() ) { return $file; }
	$route = fit_native_route( $file );
	if ( ! $route ) { return $file; }
	$tpl = get_block_template( get_stylesheet() . '//' . $route );
	if ( ! $tpl || ! $tpl->content ) { return $file; }
	$GLOBALS['fit_native_route'] = $route;
	$_wp_current_template_id = $tpl->id;
	$_wp_current_template_content = $tpl->content;
	if ( ! has_action( 'wp_head', '_block_template_viewport_meta_tag' ) ) {
		add_action( 'wp_head', '_block_template_viewport_meta_tag', 0 );
	}
	// Materialise the dynamic data once, before core enters the singular loop.
	if ( has_block( 'fit/frame', $tpl->content ) ) {
		fit_native_model( $route );
	}
	fit_native_preview( $route );
	return ABSPATH . WPINC . '/template-canvas.php';
}
add_filter( 'template_include', 'fit_native_canvas', 999 );

require_once __DIR__ . '/fields.php';
require_once __DIR__ . '/editor.php';

// FIT keeps WooCommerce's native reviews and rating control in the product template.
add_action( 'wp_enqueue_scripts', static function () {
	if ( function_exists( 'is_product' ) && is_product() ) {
		wp_enqueue_script( 'wc-single-product' );
	}
}, 30 );
