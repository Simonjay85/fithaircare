<?php
/**
 * FIT Haircare theme bootstrap.
 *
 * @package Fit_Haircare
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FIT_HAIRCARE_VERSION', '1.0.0' );
define( 'FIT_HAIRCARE_DIR', trailingslashit( get_template_directory() ) );
define( 'FIT_HAIRCARE_URI', trailingslashit( get_template_directory_uri() ) );

require_once FIT_HAIRCARE_DIR . 'inc/catalog.php';
require_once FIT_HAIRCARE_DIR . 'inc/cart.php';

function fit_haircare_setup() {
	load_theme_textdomain( 'fit-haircare', FIT_HAIRCARE_DIR . 'languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/theme.css' );
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'script',
			'style',
		)
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 180,
			'width'       => 180,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	add_theme_support(
		'editor-color-palette',
		array(
			array( 'name' => 'Xanh đêm FIT', 'slug' => 'fit-navy', 'color' => '#031629' ),
			array( 'name' => 'Xanh biển', 'slug' => 'fit-blue', 'color' => '#315d79' ),
			array( 'name' => 'Kem sáng', 'slug' => 'fit-cream', 'color' => '#faf9f6' ),
			array( 'name' => 'Nâu ấm', 'slug' => 'fit-brown', 'color' => '#815c3a' ),
		)
	);
	add_theme_support( 'editor-font-sizes', array() );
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
add_action( 'after_setup_theme', 'fit_haircare_setup' );

function fit_haircare_assets() {
	$style_file = FIT_HAIRCARE_DIR . 'assets/css/theme.css';
	$script_file = FIT_HAIRCARE_DIR . 'assets/js/theme.js';
	$style_version = file_exists( $style_file ) ? (string) filemtime( $style_file ) : FIT_HAIRCARE_VERSION;
	$script_version = file_exists( $script_file ) ? (string) filemtime( $script_file ) : FIT_HAIRCARE_VERSION;
	$script_dependencies = array();

	wp_enqueue_style( 'fit-haircare-base', get_stylesheet_uri(), array(), FIT_HAIRCARE_VERSION );
	wp_enqueue_style( 'fit-haircare-theme', FIT_HAIRCARE_URI . 'assets/css/theme.css', array( 'fit-haircare-base' ), $style_version );
	if ( is_front_page() ) {
		wp_enqueue_script( 'fit-gsap', FIT_HAIRCARE_URI . 'assets/vendor/gsap.min.js', array(), '3.15.1', true );
		$script_dependencies[] = 'fit-gsap';
	}

	if ( function_exists( 'is_product' ) && is_product() ) {
		wp_enqueue_script( 'wc-add-to-cart-variation' );
	}
	if ( function_exists( 'WC' ) ) {
		wp_enqueue_script( 'wc-add-to-cart' );
		wp_enqueue_script( 'wc-cart-fragments' );
		$script_dependencies[] = 'wc-add-to-cart';
		$script_dependencies[] = 'wc-cart-fragments';
	}

	wp_enqueue_script( 'fit-haircare-theme', FIT_HAIRCARE_URI . 'assets/js/theme.js', $script_dependencies, $script_version, true );
	wp_localize_script(
		'fit-haircare-theme',
		'FIT_THEME',
		array(
			'ajaxUrl'     => admin_url( 'admin-ajax.php' ),
			'cartNonce'   => wp_create_nonce( 'fit-cart-update' ),
			'cartUrl'     => fit_cart_url(),
			'checkoutUrl' => fit_checkout_url(),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'fit_haircare_assets' );

function fit_page_url( $slug ) {
	return home_url( '/' . trim( (string) $slug, '/' ) . '/' );
}

function fit_shop_url() {
	if ( function_exists( 'wc_get_page_id' ) ) {
		$page_id = wc_get_page_id( 'shop' );
		if ( $page_id && $page_id > 0 ) {
			return get_permalink( $page_id );
		}
	}
	return fit_page_url( 'cua-hang' );
}

function fit_cart_url() {
	if ( function_exists( 'wc_get_cart_url' ) ) {
		return wc_get_cart_url();
	}
	return fit_page_url( 'gio-hang' );
}

function fit_checkout_url() {
	if ( function_exists( 'wc_get_checkout_url' ) ) {
		return wc_get_checkout_url();
	}
	return fit_page_url( 'thanh-toan' );
}

function fit_asset_url( $path ) {
	return FIT_HAIRCARE_URI . 'assets/' . ltrim( (string) $path, '/' );
}

function fit_icon( $name ) {
	$icons = array(
		'arrow' => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg>',
		'bag'   => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 8h14l1 13H4L5 8Z"/><path d="M9 9V6a3 3 0 0 1 6 0v3"/></svg>',
		'down'  => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="m6 9 6 6 6-6"/></svg>',
		'close' => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="m6 6 12 12M18 6 6 18"/></svg>',
		'minus' => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h14"/></svg>',
		'menu'  => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M3 7h18M3 12h18M3 17h18"/></svg>',
		'next'  => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="m9 18 6-6-6-6"/></svg>',
		'pause' => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M8 5v14M16 5v14"/></svg>',
		'play'  => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="m8 5 11 7-11 7V5Z"/></svg>',
		'plus'  => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 5v14M5 12h14"/></svg>',
		'prev'  => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="m15 18-6-6 6-6"/></svg>',
		'search'=> '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 5 5"/></svg>',
	);
	return isset( $icons[ $name ] ) ? $icons[ $name ] : '';
}

function fit_primary_nav_fallback() {
	$links = array(
		'Sản phẩm' => fit_shop_url(),
		'Gừng & Trầm' => fit_page_url( 'so-sanh' ),
		'Kiến thức' => fit_page_url( 'kien-thuc' ),
		'Về FIT' => fit_page_url( 've-fit' ),
	);
	echo '<ul class="fit-nav__list">';
	foreach ( $links as $label => $url ) {
		echo '<li><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
	}
	echo '</ul>';
}

function fit_footer_nav_fallback() {
	$links = array(
		'Liên hệ' => fit_page_url( 'lien-he' ),
		'Thành phần' => fit_page_url( 'thanh-phan' ),
		'Tra cứu đơn hàng' => fit_page_url( 'tra-cuu-don-hang' ),
	);
	echo '<ul class="fit-footer-nav">';
	foreach ( $links as $label => $url ) {
		echo '<li><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
	}
	echo '</ul>';
}

function fit_haircare_body_classes( $classes ) {
	$classes[] = 'fit-haircare-site';
	if ( is_front_page() ) {
		$classes[] = 'fit-home';
	}
	return $classes;
}
add_filter( 'body_class', 'fit_haircare_body_classes' );

function fit_excerpt_length( $length ) {
	return 24;
}
add_filter( 'excerpt_length', 'fit_excerpt_length', 99 );

add_action('wp_enqueue_scripts', function(){
    foreach (['css','js'] as $ext) {
        $rel = "assets/$ext/collection.$ext";
        $version = filemtime(FIT_HAIRCARE_DIR.$rel);
        if ($ext === 'css') wp_enqueue_style('fit-collection', FIT_HAIRCARE_URI.$rel, ['fit-haircare-theme'], $version);
        elseif (is_singular(['product','post'])) wp_enqueue_script('fit-collection', FIT_HAIRCARE_URI.$rel, (is_singular('product') ? ['jquery','wc-add-to-cart-variation'] : ['jquery']), $version, true);
    }
}, 100);

/** Editorial art for the three launch stories. Other posts use the editor's featured image. */
function fit_journal_photo($story, $eager=false){
    $art = [
        'gung-hay-tram-cho-lan-goi-dau-ngay' => ['scent','Gừng tươi và gỗ trầm trong ánh nắng'],
        'co-gi-trong-bo-ba-fit-haircare' => ['textures','Minh họa ba kết cấu gel, kem và serum'],
        'cach-so-sanh-gia-mua-le-va-gia-bo-fit' => ['pair','Minh họa hai chai chăm sóc tóc trên đá tự nhiên'],
    ];
    $photo = $art[$story->post_name] ?? null;
    $loading = $eager ? 'eager' : 'lazy';
    if (!$photo && has_post_thumbnail($story)) return get_the_post_thumbnail($story,'full',['loading'=>$loading]);
    $photo = $photo ?: ['textures',''];
    return sprintf('<img src="%s" alt="%s" loading="%s" decoding="async">',esc_url(fit_asset_url('images/journal-'.$photo[0].'.webp')),esc_attr($photo[1]),$loading);
}
