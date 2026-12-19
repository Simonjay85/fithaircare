<?php
/**
 * FIT Haircare theme bootstrap.
 *
 * @package Fit_Haircare
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FIT_HAIRCARE_VERSION', '3.0.0' );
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
		'Sản phẩm' => fit_shop_url(),
		'Liệu trình' => home_url( '/#lieu-trinh' ),
		'Khoa học' => fit_page_url( 'khoa-hoc' ),
		'Kiến thức' => fit_page_url( 'kien-thuc' ),
		'Về FIT' => fit_page_url( 've-fit' ),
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

/**
 * Phase 4 additive Gutenberg components (DESIGN.md): component stylesheet,
 * pattern category and reusable patterns in patterns/*.php.
 * Appended as one self-contained block so it can be deployed or rolled back
 * surgically without touching existing theme behavior. Pattern files return
 * their block markup string, following patterns/fit-home-*.php.
 */
function fit_haircare_component_assets() {
	$components_file = FIT_HAIRCARE_DIR . 'assets/css/components.css';
	if ( ! file_exists( $components_file ) ) {
		return;
	}
	wp_enqueue_style(
		'fit-haircare-components',
		FIT_HAIRCARE_URI . 'assets/css/components.css',
		array( 'fit-haircare-theme' ),
		(string) filemtime( $components_file )
	);
}
add_action( 'wp_enqueue_scripts', 'fit_haircare_component_assets', 20 );

function fit_haircare_component_editor_style() {
	add_editor_style( 'assets/css/components.css' );
}
add_action( 'after_setup_theme', 'fit_haircare_component_editor_style', 20 );

function fit_haircare_register_component_patterns() {
	if ( function_exists( 'register_block_pattern_category' ) ) {
		register_block_pattern_category(
			'fit-components',
			array(
				'label'       => 'FIT — Thành phần',
				'description' => 'Các khối Gutenberg tái sử dụng của FIT theo DESIGN.md (hero, quy trình, thành phần, FAQ, CTA).',
			)
		);
	}
	if ( ! function_exists( 'register_block_pattern' ) ) {
		return;
	}
	$patterns = array(
		'fit-haircare/hero-collection'         => array( 'FIT — Hero bộ sưu tập', 'patterns/hero-collection.php' ),
		'fit-haircare/value-props'             => array( 'FIT — Giá trị cốt lõi', 'patterns/value-props.php' ),
		'fit-haircare/shop-by-concern'         => array( 'FIT — Chọn theo nhu cầu', 'patterns/shop-by-concern.php' ),
		'fit-haircare/routine-3-steps'         => array( 'FIT — Quy trình 3 bước', 'patterns/routine-3-steps.php' ),
		'fit-haircare/science-section'         => array( 'FIT — Khoa học FIT', 'patterns/science-section.php' ),
		'fit-haircare/ingredient-cards'        => array( 'FIT — Thẻ thành phần', 'patterns/ingredient-cards.php' ),
		'fit-haircare/comparison-table'        => array( 'FIT — Bảng so sánh quy trình', 'patterns/comparison-table.php' ),
		'fit-haircare/faq-section'             => array( 'FIT — Câu hỏi thường gặp', 'patterns/faq-section.php' ),
		'fit-haircare/final-cta'               => array( 'FIT — Kêu gọi cuối trang', 'patterns/final-cta.php' ),
		'fit-haircare/product-collection-grid' => array( 'FIT — Lưới sản phẩm bộ sưu tập', 'patterns/product-collection-grid.php' ),
		'fit-haircare/questionnaire'           => array( 'FIT — Trắc nghiệm gợi ý liệu trình', 'patterns/questionnaire.php' ),
	);
	foreach ( $patterns as $slug => $pattern ) {
		$file = FIT_HAIRCARE_DIR . $pattern[1];
		if ( ! file_exists( $file ) ) {
			continue;
		}
		$content = include $file;
		if ( ! is_string( $content ) || '' === $content ) {
			continue;
		}
		register_block_pattern(
			$slug,
			array(
				'title'      => $pattern[0],
				'content'    => $content,
				'categories' => array( 'fit-components' ),
				'blockTypes' => array( 'core/post-content' ),
			)
		);
	}
}
add_action( 'init', 'fit_haircare_register_component_patterns' );

/**
 * Homepage + Shop mockup sections (additive, DESIGN.md).
 * Self-contained append block: pages-home-shop.css + seven patterns in
 * patterns/{concern-selector,featured-products,science-band,articles-latest,
 * trust-row,shop-routine-band,shop-faq}.php. Classic templates render them
 * via do_blocks( '<!-- wp:pattern ... -->' ); editors can insert them too.
 * Rollback: remove this block + the do_blocks lines in front-page.php and
 * fit-shop/templates/archive-product.php.
 */
function fit_haircare_home_shop_assets() {
	$home_shop_file = FIT_HAIRCARE_DIR . 'assets/css/pages-home-shop.css';
	if ( ! file_exists( $home_shop_file ) ) {
		return;
	}
	wp_enqueue_style(
		'fit-haircare-home-shop',
		FIT_HAIRCARE_URI . 'assets/css/pages-home-shop.css',
		array( 'fit-haircare-theme' ),
		(string) filemtime( $home_shop_file )
	);
}
add_action( 'wp_enqueue_scripts', 'fit_haircare_home_shop_assets', 30 );

function fit_haircare_home_shop_editor_style() {
	add_editor_style( 'assets/css/pages-home-shop.css' );
}
add_action( 'after_setup_theme', 'fit_haircare_home_shop_editor_style', 30 );

function fit_haircare_register_home_shop_patterns() {
	if ( ! function_exists( 'register_block_pattern' ) ) {
		return;
	}
	if ( function_exists( 'register_block_pattern_category' ) && class_exists( 'WP_Block_Pattern_Categories_Registry' ) && ! WP_Block_Pattern_Categories_Registry::get_instance()->is_registered( 'fit-components' ) ) {
		register_block_pattern_category(
			'fit-components',
			array(
				'label'       => 'FIT — Thành phần',
				'description' => 'Các khối Gutenberg tái sử dụng của FIT theo DESIGN.md.',
			)
		);
	}
	$patterns = array(
		'fit-haircare/concern-selector'  => array( 'FIT — Chọn theo vấn đề tóc', 'patterns/concern-selector.php' ),
		'fit-haircare/featured-products' => array( 'FIT — Sản phẩm nổi bật 4 thẻ', 'patterns/featured-products.php' ),
		'fit-haircare/science-band'      => array( 'FIT — Dải khoa học nền tối', 'patterns/science-band.php' ),
		'fit-haircare/articles-latest'   => array( 'FIT — Bài viết mới nhất', 'patterns/articles-latest.php' ),
		'fit-haircare/trust-row'         => array( 'FIT — Hàng tin cậy', 'patterns/trust-row.php' ),
		'fit-haircare/shop-routine-band' => array( 'FIT — Dải liệu trình cửa hàng', 'patterns/shop-routine-band.php' ),
		'fit-haircare/shop-faq'          => array( 'FIT — FAQ cửa hàng', 'patterns/shop-faq.php' ),
	);
	foreach ( $patterns as $slug => $pattern ) {
		$file = FIT_HAIRCARE_DIR . $pattern[1];
		if ( ! file_exists( $file ) ) {
			continue;
		}
		$content = include $file;
		if ( ! is_string( $content ) || '' === $content ) {
			continue;
		}
		register_block_pattern(
			$slug,
			array(
				'title'      => $pattern[0],
				'content'    => $content,
				'categories' => array( 'fit-components' ),
				'blockTypes' => array( 'core/post-content' ),
			)
		);
	}
}
add_action( 'init', 'fit_haircare_register_home_shop_patterns' );

/* ==========================================================================
 * FIT Editorial pages (brand story / science / knowledge journal / article)
 * Additive block appended 2026-12-19 from owner mockups + Catalogue FIT
 * Haircare 2027 (VI). Self-contained: routing, enqueue, helpers and pattern
 * registration live here so fit-pages/bootstrap.php and the contact page
 * stay untouched. Rollback = delete this block + the four
 * fit-pages/templates/fit-pages-{brand-story,science,journal,article-editorial}.php
 * templates, assets/css/pages-editorial.css and patterns/editorial-*.php.
 * Kill switch: filter 'fit_editorial_enabled' to false.
 * ========================================================================== */

function fit_editorial_enabled() {
	return (bool) apply_filters( 'fit_editorial_enabled', true );
}

/**
 * Which editorial template serves this request, or '' to leave routing to
 * fit-pages / the classic hierarchy. Runs at template_include priority 20,
 * after fit-pages (9), and never touches front page, shop or contact.
 */
function fit_editorial_template_key() {
	if ( ! fit_editorial_enabled() || is_front_page() ) {
		return '';
	}
	if ( function_exists( 'fit_pages_is_commerce_context' ) && fit_pages_is_commerce_context() ) {
		return '';
	}
	if ( is_singular( 'post' ) ) {
		return 'article';
	}
	if ( is_home() || is_category() ) {
		return 'journal';
	}
	if ( is_page() ) {
		$slug     = (string) get_post_field( 'post_name', get_queried_object_id() );
		$template = (string) get_post_meta( get_queried_object_id(), '_wp_page_template', true );
		if ( 'lien-he' === $slug ) {
			return '';
		}
		if ( 've-fit' === $slug || 'fit-pages/templates/fit-pages-brand-story.php' === $template ) {
			return 'brand';
		}
		if ( in_array( $slug, array( 'khoa-hoc', 'khoa-hoc-fit' ), true ) || 'fit-pages/templates/fit-pages-science.php' === $template ) {
			return 'science';
		}
		if ( 'kien-thuc' === $slug || 'fit-pages/templates/fit-pages-journal.php' === $template ) {
			return 'journal';
		}
	}
	return '';
}

function fit_editorial_template_include( $template ) {
	$map = array(
		'brand'   => 'fit-pages/templates/fit-pages-brand-story.php',
		'science' => 'fit-pages/templates/fit-pages-science.php',
		'journal' => 'fit-pages/templates/fit-pages-journal.php',
		'article' => 'fit-pages/templates/fit-pages-article-editorial.php',
	);
	$key = fit_editorial_template_key();
	if ( '' === $key || ! isset( $map[ $key ] ) ) {
		return $template;
	}
	$path = FIT_HAIRCARE_DIR . $map[ $key ];
	return file_exists( $path ) ? $path : $template;
}
add_filter( 'template_include', 'fit_editorial_template_include', 20 );

/** Make the three page templates selectable in WP admin. */
function fit_editorial_page_templates( $templates ) {
	$templates['fit-pages/templates/fit-pages-brand-story.php'] = 'FIT Editorial — Câu chuyện thương hiệu';
	$templates['fit-pages/templates/fit-pages-science.php']     = 'FIT Editorial — Khoa học FIT';
	$templates['fit-pages/templates/fit-pages-journal.php']     = 'FIT Editorial — Kiến thức (Journal)';
	return $templates;
}
add_filter( 'theme_page_templates', 'fit_editorial_page_templates' );

/**
 * Editorial stylesheet, only on editorial contexts.
 * (Function name required by the editorial workstream brief.)
 */
function fit_haircare_editorial_assets() {
	if ( '' === fit_editorial_template_key() ) {
		return;
	}
	$file = FIT_HAIRCARE_DIR . 'assets/css/pages-editorial.css';
	if ( ! file_exists( $file ) ) {
		return;
	}
	wp_enqueue_style(
		'fit-haircare-pages-editorial',
		FIT_HAIRCARE_URI . 'assets/css/pages-editorial.css',
		array( 'fit-haircare-theme' ),
		(string) filemtime( $file )
	);
	if ( 'article' === fit_editorial_template_key() ) {
		wp_enqueue_script( 'fit-article-toc', FIT_HAIRCARE_URI . 'assets/js/article-toc.js', array(), (string) filemtime( FIT_HAIRCARE_DIR . 'assets/js/article-toc.js' ), true );
	}
	if ( 'science' === fit_editorial_template_key() ) {
		wp_enqueue_style( 'fit-research', FIT_HAIRCARE_URI . 'assets/css/research.css', array( 'fit-haircare-pages-editorial' ), (string) filemtime( FIT_HAIRCARE_DIR . 'assets/css/research.css' ) );
	}
}
add_action( 'wp_enqueue_scripts', 'fit_haircare_editorial_assets', 30 );

function fit_editorial_editor_style() {
	add_editor_style( 'assets/css/pages-editorial.css' );
}
add_action( 'after_setup_theme', 'fit_editorial_editor_style', 30 );

/** Journal grid = featured + 6 cards on page 1 (mockup), so 7 per page. */
function fit_editorial_posts_per_page( $query ) {
	if ( is_admin() || ! $query->is_main_query() || ! fit_editorial_enabled() ) {
		return;
	}
	if ( $query->is_home() || $query->is_category() ) {
		$query->set( 'posts_per_page', 7 );
		// Pin within the SQL ordering, before LIMIT, instead of inserting a copy on page one.
		if ( $query->is_home() ) {
			$query->set( 'ignore_sticky_posts', true );
			$query->set( 'fit_journal_sticky', array_filter( array_map( 'absint', (array) get_option( 'sticky_posts', array() ) ) ) );
		}
	}
}
add_action( 'pre_get_posts', 'fit_editorial_posts_per_page' );

function fit_journal_pinned_order( $orderby, $query ) {
	global $wpdb;
	$ids = $query->get( 'fit_journal_sticky' );
	if ( ! $ids || ! $query->is_main_query() || ! $query->is_home() ) {
		return $orderby;
	}
	$ids = implode( ',', array_map( 'absint', $ids ) );
	$tail = $orderby ? $orderby . ', ' : '';
	return "CASE WHEN {$wpdb->posts}.ID IN ($ids) THEN 0 ELSE 1 END, " . $tail . "{$wpdb->posts}.ID DESC";
}
add_filter( 'posts_orderby', 'fit_journal_pinned_order', 10, 2 );

/** Reading time in whole minutes (~220 words/min, mirrors single.php). */
function fit_editorial_reading_minutes( $post ) {
	$text  = wp_strip_all_tags( (string) get_post_field( 'post_content', $post ) );
	$words = preg_split( '/\s+/u', trim( $text ) );
	return max( 1, (int) ceil( ( $words ? count( $words ) : 0 ) / 220 ) );
}

/**
 * Inject ids into h2/h3 headings and return a table of contents.
 * Existing heading ids are kept; duplicates get a numeric suffix.
 *
 * @param string $html Rendered post content (the_content output).
 * @return array{html:string,toc:array<int,array{level:int,id:string,label:string}>}
 */
function fit_editorial_content_with_toc( $html ) {
	$toc  = array();
	$used = array();
	$html = preg_replace_callback(
		'/<h([23])(\s[^>]*)?>(.*?)<\/h\1>/is',
		static function ( $m ) use ( &$toc, &$used ) {
			$level = (int) $m[1];
			$attrs = isset( $m[2] ) ? (string) $m[2] : '';
			$label = trim( wp_strip_all_tags( $m[3] ) );
			if ( '' === $label ) {
				return $m[0];
			}
			if ( preg_match( '/\sid=(["\'])(.*?)\1/i', $attrs, $id_match ) && '' !== $id_match[2] ) {
				$id = $id_match[2];
			} else {
				$base = sanitize_title( $label );
				$id   = $base ? $base : 'muc';
				$n    = 2;
				while ( isset( $used[ $id ] ) ) {
					$id = $base . '-' . $n;
					$n++;
				}
				$attrs .= ' id="' . esc_attr( $id ) . '"';
			}
			$used[ $id ] = true;
			$toc[]       = array(
				'level' => $level,
				'id'    => $id,
				'label' => $label,
			);
			return '<h' . $level . $attrs . '>' . $m[3] . '</h' . $level . '>';
		},
		(string) $html
	);
	return array(
		'html' => (string) $html,
		'toc'  => $toc,
	);
}

/** Register the editorial patterns (patterns/editorial-*.php). */
function fit_editorial_register_patterns() {
	if ( function_exists( 'register_block_pattern_category' ) ) {
		register_block_pattern_category(
			'fit-editorial',
			array(
				'label'       => 'FIT — Editorial',
				'description' => 'Khối editorial FIT: câu chuyện thương hiệu, khoa học, kiến thức và bài viết (theo DESIGN.md + Catalogue 2027).',
			)
		);
	}
	if ( ! function_exists( 'register_block_pattern' ) ) {
		return;
	}
	$patterns = array(
		'fit-haircare/editorial-brand-chapters'    => array( 'FIT Editorial — Chương câu chuyện thương hiệu', 'patterns/editorial-brand-chapters.php' ),
		'fit-haircare/editorial-science-principles' => array( 'FIT Editorial — Ba nguyên tắc khoa học', 'patterns/editorial-science-principles.php' ),
		'fit-haircare/editorial-journal-intro'     => array( 'FIT Editorial — Đầu trang Kiến thức + bản tin', 'patterns/editorial-journal-intro.php' ),
		'fit-haircare/editorial-article-tip'       => array( 'FIT Editorial — Hộp mẹo + bước đánh số (bài viết)', 'patterns/editorial-article-tip.php' ),
	);
	foreach ( $patterns as $slug => $pattern ) {
		$file = FIT_HAIRCARE_DIR . $pattern[1];
		if ( ! file_exists( $file ) ) {
			continue;
		}
		$content = include $file;
		if ( ! is_string( $content ) || '' === $content ) {
			continue;
		}
		register_block_pattern(
			$slug,
			array(
				'title'      => $pattern[0],
				'content'    => $content,
				'categories' => array( 'fit-editorial' ),
				'blockTypes' => array( 'core/post-content' ),
			)
		);
	}
}
add_action( 'init', 'fit_editorial_register_patterns' );

/**
 * Excerpts must never leak raw shortcodes ([ez-toc], [row][col], …) to
 * visitors on cards/listings (audit 2026-12-19, P0).
 */
function fit_clean_excerpt_text( $excerpt ) {
	$excerpt = strip_shortcodes( (string) $excerpt );
	$excerpt = preg_replace( '/\[[a-zA-Z0-9_-]+(?:\s[^\]]*)?\]/', '', $excerpt );
	return trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( $excerpt ) ) );
}
add_filter( 'get_the_excerpt', 'fit_clean_excerpt_text', 20 );
add_filter( 'the_excerpt_rss', 'fit_clean_excerpt_text', 20 );

/** Homepage mockup rebuild 2026-12-19: clean template route. */
add_filter( "template_include", static function ( $template ) {
	if ( is_front_page() ) {
		$custom = get_template_directory() . "/templates/homepage-mockup.php";
		if ( file_exists( $custom ) ) { return $custom; }
	}
	return $template;
}, 99 );
add_action( "wp_enqueue_scripts", static function () {
	if ( is_front_page() ) {
		wp_enqueue_style( "fit-homepage-mockup", get_template_directory_uri() . "/assets/css/homepage-mockup.css", array(), filemtime( get_template_directory() . "/assets/css/homepage-mockup.css" ) );
	}
}, 99 );

/** Shared storefront edition. The contact experience has its own layout. */
add_action( 'wp_enqueue_scripts', static function () {
	wp_enqueue_style( 'fit-banners', FIT_HAIRCARE_URI . 'assets/css/banners.css', array(), (string) filemtime( FIT_HAIRCARE_DIR . 'assets/css/banners.css' ) );
	if ( is_front_page() || 'science' === fit_editorial_template_key() ) {
		wp_enqueue_script( 'fit-research', FIT_HAIRCARE_URI . 'assets/js/research.js', array(), (string) filemtime( FIT_HAIRCARE_DIR . 'assets/js/research.js' ), true );
	}
	if ( is_page( array( 'contact', 'lien-he' ) ) || is_page_template( array( 'template-contact.php', 'fit-pages/templates/fit-pages-contact.php' ) ) ) {
		return;
	}
	$styles = array( 'edition' );
	if ( function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() || is_page( 'tra-cuu-don-hang' ) ) ) {
		$styles[] = 'edition-commerce';
	}
	if ( is_front_page() || is_page( 'so-sanh' ) || ( function_exists( 'is_woocommerce' ) && is_woocommerce() ) ) {
		$styles[] = 'edition-shop';
	}
	if ( function_exists( 'is_product' ) && is_product() ) {
		$styles[] = 'edition-product';
	} elseif ( ! is_front_page() ) {
		$styles[] = 'edition-editorial';
	}
	foreach ( $styles as $style ) {
		$path = '/assets/css/' . $style . '.css';
		if ( is_file( get_template_directory() . $path ) ) {
			wp_enqueue_style( 'fit-' . $style, get_template_directory_uri() . $path, array(), (string) filemtime( get_template_directory() . $path ) );
		}
	}
}, 120 );

require_once FIT_HAIRCARE_DIR . 'inc/vietnamese-store.php';
require_once FIT_HAIRCARE_DIR . 'inc/legacy-display.php';

/** Let the browser discover the main CSS campaign image before parsing stylesheets. */
add_action( 'wp_head', static function () {
	$photo = is_front_page() ? 'hero' : ( function_exists( 'is_shop' ) && is_shop() ? 'forest' : '' );
	if ( $photo ) {
		printf( '<link rel="preload" as="image" type="image/webp" fetchpriority="high" href="%s">' . "\n", esc_url( fit_asset_url( 'images/campaign/' . $photo . '.webp' ) ) );
	}
}, 2 );

require_once FIT_HAIRCARE_DIR . 'inc/native/bootstrap.php';
