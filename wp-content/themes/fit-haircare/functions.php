<?php
/**
 * FIT Haircare theme bootstrap.
 *
 * @package Fit_Haircare
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FIT_HAIRCARE_VERSION', '2.0.0' );
define( 'FIT_HAIRCARE_DIR', trailingslashit( get_template_directory() ) );
define( 'FIT_HAIRCARE_URI', trailingslashit( get_template_directory_uri() ) );

require_once FIT_HAIRCARE_DIR . 'inc/catalog.php';
require_once FIT_HAIRCARE_DIR . 'inc/cart.php';
require_once FIT_HAIRCARE_DIR . 'inc/template-tags.php';
require_once FIT_HAIRCARE_DIR . 'inc/woocommerce.php';
require_once FIT_HAIRCARE_DIR . 'inc/seo-fallback.php';

/**
 * Optional sibling modules (fit365 workstreams). Actual loader paths:
 * - fit-interactions ships inside the theme at inc/fit-interactions/ (commit 48b81d7).
 * - fit-pages ships at the theme root fit-pages/ (inner-page templates/patterns).
 * - fit-shop ships at the theme root fit-shop/ (fit/products block + commerce).
 * Missing modules are skipped silently so classic templates keep working.
 */
foreach (
	array(
		'inc/fit-interactions/bootstrap.php',
		'fit-pages/bootstrap.php',
		'fit-shop/bootstrap.php',
	) as $fit_module_bootstrap
) {
	$fit_bootstrap = FIT_HAIRCARE_DIR . $fit_module_bootstrap;
	if ( file_exists( $fit_bootstrap ) ) {
		require_once $fit_bootstrap;
	}
}
unset( $fit_module_bootstrap, $fit_bootstrap );

function fit_haircare_setup() {
	load_theme_textdomain( 'fit-haircare', FIT_HAIRCARE_DIR . 'languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_editor_style( array( 'assets/css/theme.css', 'assets/css/home.css' ) );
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
		$home_style_file    = FIT_HAIRCARE_DIR . 'assets/css/home.css';
		$home_style_version = file_exists( $home_style_file ) ? (string) filemtime( $home_style_file ) : FIT_HAIRCARE_VERSION;
		wp_enqueue_style( 'fit-haircare-home', FIT_HAIRCARE_URI . 'assets/css/home.css', array( 'fit-haircare-theme' ), $home_style_version );
		$slider_file    = FIT_HAIRCARE_DIR . 'assets/js/hero-slider.js';
		$slider_version = file_exists( $slider_file ) ? (string) filemtime( $slider_file ) : FIT_HAIRCARE_VERSION;
		wp_enqueue_script( 'fit-hero-slider', FIT_HAIRCARE_URI . 'assets/js/hero-slider.js', array(), $slider_version, true );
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

function fit_account_url() {
	if ( function_exists( 'wc_get_page_permalink' ) ) {
		$url = wc_get_page_permalink( 'myaccount' );
		if ( $url ) {
			return $url;
		}
	}
	return fit_page_url( 'tai-khoan' );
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
		'phone' => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2Z"/></svg>',
		'chat'  => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M4 5h16v11H9l-5 4V5Z"/><path d="M8 10h8M8 13h5"/></svg>',
		'pin'   => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 21s7-6.2 7-12a7 7 0 0 0-14 0c0 5.8 7 12 7 12Z"/><circle cx="12" cy="9" r="2.5"/></svg>',
		'globe' => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.5 2.7 3.8 5.7 3.8 9s-1.3 6.3-3.8 9c-2.5-2.7-3.8-5.7-3.8-9S9.5 5.7 12 3Z"/></svg>',
		'drop'  => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 3s6 6.4 6 11a6 6 0 0 1-12 0c0-4.6 6-11 6-11Z"/></svg>',
		'leaf'  => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 19C5 10 10 5 20 4c0 10-5 15-14 15"/><path d="M5 19 13 11"/></svg>',
		'check' => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg>',
		'box'   => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M3 7.5 12 3l9 4.5v9L12 21l-9-4.5v-9Z"/><path d="m3 7.5 9 4.5 9-4.5M12 12v9"/></svg>',
		'facebook' => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M14 8h3V4h-3a4 4 0 0 0-4 4v2H7v4h3v7h4v-7h3l1-4h-4V8Z"/></svg>',
		'instagram' => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><rect x="3.5" y="3.5" width="17" height="17" rx="5"/><circle cx="12" cy="12" r="4"/><path d="M17.2 6.8h.01"/></svg>',
		'zoom'  => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M14 4h6v6M10 20H4v-6M20 4l-7 7M4 20l7-7"/></svg>',
		'user'  => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><circle cx="12" cy="8" r="4"/><path d="M4 21c1.5-4 4.5-6 8-6s6.5 2 8 6"/></svg>',
	);
	return isset( $icons[ $name ] ) ? $icons[ $name ] : '';
}

function fit_primary_nav_fallback() {
	$links = array(
		'Cửa hàng' => fit_shop_url(),
		'Liệu trình' => home_url( '/#lieu-trinh' ),
		'Kiến thức' => fit_page_url( 'kien-thuc' ),
		'Giới thiệu' => fit_page_url( 've-fit' ),
		'Liên hệ' => fit_page_url( 'lien-he' ),
	);
	$current = untrailingslashit( home_url( add_query_arg( array(), $GLOBALS['wp']->request ?? '' ) ) );
	echo '<ul class="fit-nav__list">';
	foreach ( $links as $label => $url ) {
		$is_current = untrailingslashit( $url ) === $current;
		echo '<li' . ( $is_current ? ' class="current-menu-item"' : '' ) . '><a href="' . esc_url( $url ) . '"' . ( $is_current ? ' aria-current="page"' : '' ) . '>' . esc_html( $label ) . '</a></li>';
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
	if ( is_page() && ! is_front_page() ) {
		$classes[] = 'fit-page-' . sanitize_html_class( get_post_field( 'post_name', get_queried_object_id() ) );
	}
	return $classes;
}
add_filter( 'body_class', 'fit_haircare_body_classes' );

function fit_excerpt_length( $length ) {
	return 24;
}
add_filter( 'excerpt_length', 'fit_excerpt_length', 99 );

/** Product gallery, variation swatches, quantity steppers and article table of contents. */
function fit_haircare_collection_script() {
	if ( ! is_singular( array( 'product', 'post', 'page' ) ) && ! ( function_exists( 'is_cart' ) && is_cart() ) ) {
		return;
	}
	$rel  = 'assets/js/collection.js';
	$deps = array( 'jquery' );
	if ( is_singular( 'product' ) ) {
		$deps[] = 'wc-add-to-cart-variation';
	}
	wp_enqueue_script( 'fit-collection', FIT_HAIRCARE_URI . $rel, $deps, (string) filemtime( FIT_HAIRCARE_DIR . $rel ), true );
}
add_action( 'wp_enqueue_scripts', 'fit_haircare_collection_script', 100 );

/** Editorial art for the three launch stories. Other posts use the editor's featured image. */
function fit_journal_photo( $story, $eager = false ) {
	$art = array(
		'gung-hay-tram-cho-lan-goi-dau-ngay' => array( 'scent', 'Gừng tươi và gỗ trầm trong ánh nắng', 1280, 853 ),
		'co-gi-trong-bo-ba-fit-haircare' => array( 'textures', 'Minh họa ba kết cấu gel, kem và serum', 900, 900 ),
		'cach-so-sanh-gia-mua-le-va-gia-bo-fit' => array( 'pair', 'Minh họa hai chai chăm sóc tóc trên đá tự nhiên', 900, 900 ),
	);
	$photo   = $art[ $story->post_name ] ?? null;
	$loading = $eager ? 'eager' : 'lazy';
	if ( ! $photo && has_post_thumbnail( $story ) ) {
		$attr = array( 'loading' => $loading );
		if ( $eager ) {
			$attr['fetchpriority'] = 'high';
		}
		return get_the_post_thumbnail( $story, 'full', $attr );
	}
	$photo = $photo ? $photo : array( 'textures', '', 900, 900 );
	return sprintf(
		'<img src="%s" alt="%s" width="%d" height="%d" loading="%s" decoding="async"%s>',
		esc_url( fit_asset_url( 'images/journal-' . $photo[0] . '.webp' ) ),
		esc_attr( $photo[1] ),
		(int) $photo[2],
		(int) $photo[3],
		esc_attr( $loading ),
		$eager ? ' fetchpriority="high"' : ''
	);
}

/** Pattern category for the editable homepage homepage patterns. */
function fit_haircare_register_pattern_category() {
	if ( function_exists( 'register_block_pattern_category' ) ) {
		register_block_pattern_category(
			'fit-home',
			array(
				'label'       => 'FIT — Trang chủ',
				'description' => 'Các khối trang chủ FIT sửa được trong trình soạn thảo Gutenberg.',
			)
		);
	}
}
add_action( 'init', 'fit_haircare_register_pattern_category' );

/**
 * Register homepage patterns explicitly so template pattern references
 * (fit-haircare/home-hero, fit-haircare/home-follicle) always resolve.
 * Pattern files return their block markup string (URLs via theme files).
 */
function fit_haircare_register_home_patterns() {
	if ( ! function_exists( 'register_block_pattern' ) ) {
		return;
	}
	$patterns = array(
		'fit-haircare/home-hero'     => array(
			'title'       => 'FIT — Hero trang chủ',
			'description' => 'Hero toàn chiều rộng cho trang chủ — ảnh chiến dịch, tiêu đề và CTA tới liệu trình.',
			'file'        => 'patterns/fit-home-hero.php',
		),
		'fit-haircare/home-follicle' => array(
			'title'       => 'FIT — Hiểu về nang tóc',
			'description' => 'Khối kiến thức nang tóc nền băng sáng, nằm giữa trắc nghiệm và quy trình.',
			'file'        => 'patterns/fit-home-follicle.php',
		),
	);
	foreach ( $patterns as $slug => $pattern ) {
		$content = include FIT_HAIRCARE_DIR . $pattern['file'];
		if ( ! is_string( $content ) || '' === $content ) {
			continue;
		}
		register_block_pattern(
			$slug,
			array(
				'title'       => $pattern['title'],
				'description' => $pattern['description'],
				'content'     => $content,
				'categories'  => array( 'fit-home' ),
				'blockTypes'  => array( 'core/post-content' ),
			)
		);
	}
}
add_action( 'init', 'fit_haircare_register_home_patterns' );

/**
 * Block bindings source for shared contact details (single source of truth:
 * fit_contact_details() in inc/template-tags.php). Used by parts/footer.html
 * so phone/Zalo/social values never duplicate as literals that can drift.
 */
function fit_haircare_register_contact_bindings() {
	if ( ! function_exists( 'register_block_bindings_source' ) ) {
		return;
	}
	register_block_bindings_source(
		'fit/contact-details',
		array(
			'label'             => 'Liên hệ FIT',
			'get_value_callback' => function ( $source_args ) {
				$key      = isset( $source_args['key'] ) ? (string) $source_args['key'] : '';
				$contacts = fit_contact_details();
				return isset( $contacts[ $key ] ) ? $contacts[ $key ] : '';
			},
		)
	);
}
add_action( 'init', 'fit_haircare_register_contact_bindings' );

/** Back-to-top button shown after scrolling (behaviour in assets/js/theme.js). */
function fit_back_to_top_button() {
	echo '<button type="button" class="fit-back-to-top" data-fit-back-to-top aria-label="' . esc_attr__( 'Lên đầu trang', 'fit-haircare' ) . '" title="' . esc_attr__( 'Lên đầu trang', 'fit-haircare' ) . '"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 19V5M5 12l7-7 7 7"/></svg></button>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}
add_action( 'wp_footer', 'fit_back_to_top_button' );
