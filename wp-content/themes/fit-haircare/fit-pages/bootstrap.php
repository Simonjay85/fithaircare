<?php
/**
 * FIT Pages — non-commerce inner pages module.
 *
 * Self-contained bootstrap for the fit-pages/ module. The site lead loads it
 * with a single require from the theme functions.php (see README.md in this
 * folder for the exact integration line and rollback steps). Loading this
 * file replaces ONLY non-shop templates (article, archives, journal listing,
 * search, 404 and editorial pages) with the fit-pages/ PHP templates and
 * registers the fit-pages/* Gutenberg patterns plus fit-pages block
 * templates. Front page, header/footer and every shop/commerce template are
 * delegated back to their existing files untouched.
 *
 * URLs, post content and SEO meta are never written by this module.
 * One exception: the contact page request form (fit_pages_contact_request()
 * below) mails the site admin via wp_mail(); submissions are never stored.
 *
 * Kill switch: define FIT_PAGES_DISABLE before this file loads, or filter
 * 'fit_pages_enabled' to false. Rollback without editing code: remove the
 * require line added by the lead.
 *
 * @package Fit_Haircare
 * @subpackage Fit_Pages
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'FIT_PAGES_DIR' ) ) {
	define( 'FIT_PAGES_DIR', trailingslashit( __DIR__ ) );
}
if ( ! defined( 'FIT_PAGES_URI' ) ) {
	define( 'FIT_PAGES_URI', trailingslashit( get_template_directory_uri() ) . 'fit-pages/' );
}
if ( ! defined( 'FIT_PAGES_VERSION' ) ) {
	define( 'FIT_PAGES_VERSION', '1.0.0' );
}

if ( file_exists( FIT_PAGES_DIR . 'inc/fit-ingredients-data.php' ) ) {
	require_once FIT_PAGES_DIR . 'inc/fit-ingredients-data.php';
}

/**
 * Whether the fit-pages templates are active.
 */
function fit_pages_enabled() {
	if ( defined( 'FIT_PAGES_DISABLE' ) && FIT_PAGES_DISABLE ) {
		return false;
	}
	return (bool) apply_filters( 'fit_pages_enabled', true );
}

/**
 * Page slugs that use the generic FIT Pages editorial template when the
 * module is loaded. Slugs keep their existing URLs; only the template that
 * renders them changes. Legal slugs are drafts in tools/setup.php — the
 * template renders whatever the editor published, it invents no policy copy.
 */
function fit_pages_generic_slugs() {
	return array(
		've-fit',
		'so-sanh',
		'chon-san-pham',
		'tra-cuu-don-hang',
		'lieu-trinh',
		'giao-hang',
		'chinh-sach-thanh-toan',
		'chinh-sach-bao-mat',
		'bao-mat',
		'doi-tra',
		'dieu-khoan',
	);
}

/**
 * Legal/policy slugs subset of fit_pages_generic_slugs().
 */
function fit_pages_legal_slugs() {
	return array( 'giao-hang', 'chinh-sach-thanh-toan', 'chinh-sach-bao-mat', 'bao-mat', 'doi-tra', 'dieu-khoan' );
}

/**
 * True for WooCommerce shop/commerce contexts owned by the shop module.
 * The fit-pages module must never take over these templates.
 */
function fit_pages_is_commerce_context() {
	if ( function_exists( 'is_shop' ) && is_shop() ) {
		return true;
	}
	if ( function_exists( 'is_product' ) && is_product() ) {
		return true;
	}
	if ( function_exists( 'is_post_type_archive' ) && is_post_type_archive( 'product' ) ) {
		return true;
	}
	if ( function_exists( 'is_tax' ) && ( is_tax( 'product_cat' ) || is_tax( 'product_tag' ) ) ) {
		return true;
	}
	if ( function_exists( 'is_cart' ) && is_cart() ) {
		return true;
	}
	if ( function_exists( 'is_checkout' ) && is_checkout() ) {
		return true;
	}
	if ( function_exists( 'is_account_page' ) && is_account_page() ) {
		return true;
	}
	return false;
}

/**
 * Resolve which fit-pages template (if any) serves the current request.
 * Returns a short template key or '' when the request stays on the
 * theme's existing template hierarchy.
 */
function fit_pages_template_key() {
	if ( ! fit_pages_enabled() ) {
		return '';
	}
	if ( fit_pages_is_commerce_context() ) {
		return '';
	}
	// The front page belongs to the active theme (block front-page.html or
	// classic front-page.php) in BOTH front modes. is_home() is also true
	// for a posts front page, so front-page delegation must win first.
	if ( is_front_page() ) {
		return '';
	}
	if ( is_404() ) {
		return '404';
	}
	if ( is_search() ) {
		return 'search';
	}
	if ( is_home() ) {
		return 'home';
	}
	if ( is_singular( 'post' ) ) {
		return 'article';
	}
	if ( is_page() ) {
		$slug     = (string) get_post_field( 'post_name', get_queried_object_id() );
		$template = (string) get_post_meta( get_queried_object_id(), '_wp_page_template', true );
		if ( 'lien-he' === $slug || 'fit-pages/templates/fit-pages-contact.php' === $template ) {
			return 'contact';
		}
		if ( 'thanh-phan' === $slug || 'fit-pages/templates/fit-pages-ingredients.php' === $template ) {
			return 'ingredients';
		}
		if ( 'lieu-trinh' === $slug || 'fit-pages/templates/fit-pages-ritual.php' === $template ) {
			return 'ritual';
		}
		if ( in_array( $slug, array( 'dht-blocker-la-gi', 'dht-la-gi' ), true ) || 'fit-pages/templates/fit-pages-dht.php' === $template ) {
			return 'dht';
		}
		if ( 'minoxidil-la-gi' === $slug || 'fit-pages/templates/fit-pages-minoxidil.php' === $template ) {
			return 'minoxidil';
		}
		if ( 'minoxidil-va-cham-soc-nang-toc' === $slug || 'fit-pages/templates/fit-pages-minoxidil-compare.php' === $template ) {
			return 'minoxidil-compare';
		}
		// Ingredient detail pages are child pages of /thanh-phan/ — one
		// data-driven template renders whichever ingredient the slug names.
		$fp_parent_id = (int) get_post_field( 'post_parent', get_queried_object_id() );
		if ( $fp_parent_id > 0 && 'thanh-phan' === (string) get_post_field( 'post_name', $fp_parent_id ) ) {
			return 'ingredient';
		}
		if ( 'fit-pages/templates/fit-pages-page.php' === $template || in_array( $slug, fit_pages_generic_slugs(), true ) ) {
			return 'page';
		}
		return '';
	}
	if ( is_archive() ) {
		return 'archive';
	}
	return '';
}

/**
 * Whether fit-pages assets/styles apply to the current request.
 */
function fit_pages_is_context() {
	return '' !== fit_pages_template_key();
}

/**
 * Absolute path for a fit-pages PHP template key.
 */
function fit_pages_template_path( $key ) {
	$map = array(
		'404'         => 'fit-pages-404.php',
		'search'      => 'fit-pages-search.php',
		'home'        => 'fit-pages-home.php',
		'article'     => 'fit-pages-article.php',
		'archive'     => 'fit-pages-archive.php',
		'page'        => 'fit-pages-page.php',
		'contact'     => 'fit-pages-contact.php',
		'ingredients' => 'fit-pages-ingredients.php',
		'ritual'      => 'fit-pages-ritual.php',
		'dht'         => 'fit-pages-dht.php',
		'minoxidil'   => 'fit-pages-minoxidil.php',
		'minoxidil-compare' => 'fit-pages-minoxidil-compare.php',
		'ingredient'  => 'fit-pages-ingredient.php',
	);
	if ( ! isset( $map[ $key ] ) ) {
		return '';
	}
	return FIT_PAGES_DIR . 'templates/' . $map[ $key ];
}

/**
 * Swap the resolved template in for non-commerce requests only.
 */
function fit_pages_template_include( $template ) {
	$key = fit_pages_template_key();
	if ( '' === $key ) {
		return $template;
	}
	$path = fit_pages_template_path( $key );
	return file_exists( $path ) ? $path : $template;
}
add_filter( 'template_include', 'fit_pages_template_include', 9 );

/**
 * Advertise the selectable page templates in the editor. Files live under
 * fit-pages/templates/, outside the folders WordPress scans by default, so
 * they are merged here instead of relying on Template Name discovery.
 */
function fit_pages_page_templates( $templates ) {
	$templates['fit-pages/templates/fit-pages-page.php']        = 'FIT Pages — Trang nội dung';
	$templates['fit-pages/templates/fit-pages-contact.php']     = 'FIT Pages — Liên hệ';
	$templates['fit-pages/templates/fit-pages-ingredients.php'] = 'FIT Pages — Thành phần';
	$templates['fit-pages/templates/fit-pages-ritual.php']      = 'FIT Pages — Liệu trình';
	$templates['fit-pages/templates/fit-pages-dht.php']         = 'FIT Pages — DHT blocker';
	$templates['fit-pages/templates/fit-pages-minoxidil.php']   = 'FIT Pages — Minoxidil';
	return $templates;
}
add_filter( 'theme_page_templates', 'fit_pages_page_templates' );

/**
 * Scope class so fit-pages.css can never restyle the front page, header,
 * footer or shop templates owned by the other modules.
 */
function fit_pages_body_class( $classes ) {
	if ( fit_pages_is_context() ) {
		$classes[] = 'fit-pages';
	}
	return $classes;
}
add_filter( 'body_class', 'fit_pages_body_class' );

/**
 * Front-end assets, enqueued only on fit-pages contexts.
 */
function fit_pages_assets() {
	if ( ! fit_pages_is_context() ) {
		return;
	}
	$css      = FIT_PAGES_DIR . 'assets/css/fit-pages.css';
	$js       = FIT_PAGES_DIR . 'assets/js/fit-pages.js';
	$css_ver  = file_exists( $css ) ? (string) filemtime( $css ) : FIT_PAGES_VERSION;
	$js_ver   = file_exists( $js ) ? (string) filemtime( $js ) : FIT_PAGES_VERSION;
	$deps_css = function_exists( 'wp_style_is' ) ? array( 'fit-haircare-theme' ) : array();
	wp_enqueue_style( 'fit-pages', FIT_PAGES_URI . 'assets/css/fit-pages.css', $deps_css, $css_ver );
	wp_enqueue_script( 'fit-pages', FIT_PAGES_URI . 'assets/js/fit-pages.js', array( 'fit-haircare-theme' ), $js_ver, true );

	// Science/ingredient contexts carry their own scoped assets. Each file
	// is enqueued only when it exists, so partial deploys degrade cleanly.
	$fp_extra = array(
		'ingredients'       => array( 'fit-atlas' ),
		'ingredient'        => array( 'fit-ingredient' ),
		'dht'               => array( 'fit-science' ),
		'minoxidil'         => array( 'fit-minoxidil' ),
		'minoxidil-compare' => array( 'fit-minoxidil' ),
	);
	$fp_key   = fit_pages_template_key();
	if ( isset( $fp_extra[ $fp_key ] ) ) {
		foreach ( $fp_extra[ $fp_key ] as $fp_handle ) {
			$fp_css = FIT_PAGES_DIR . 'assets/css/' . $fp_handle . '.css';
			$fp_js  = FIT_PAGES_DIR . 'assets/js/' . $fp_handle . '.js';
			if ( file_exists( $fp_css ) ) {
				wp_enqueue_style( $fp_handle, FIT_PAGES_URI . 'assets/css/' . $fp_handle . '.css', array( 'fit-pages' ), (string) filemtime( $fp_css ) );
			}
			if ( file_exists( $fp_js ) ) {
				wp_enqueue_script( $fp_handle, FIT_PAGES_URI . 'assets/js/' . $fp_handle . '.js', array( 'fit-pages' ), (string) filemtime( $fp_js ), true );
			}
		}
	}
}
add_action( 'wp_enqueue_scripts', 'fit_pages_assets', 20 );

/**
 * Block-editor canvas styles for the fit-pages patterns.
 */
function fit_pages_editor_assets() {
	$css = FIT_PAGES_DIR . 'assets/css/fit-pages-editor.css';
	if ( ! file_exists( $css ) ) {
		return;
	}
	wp_enqueue_style( 'fit-pages-editor', FIT_PAGES_URI . 'assets/css/fit-pages-editor.css', array(), (string) filemtime( $css ) );
}
add_action( 'enqueue_block_editor_assets', 'fit_pages_editor_assets' );

/**
 * Merge the FIT Pages palette into the editor palette without dropping the
 * four colours the base theme already declares in functions.php.
 */
function fit_pages_editor_palette() {
	$existing = get_theme_support( 'editor-color-palette' );
	$palette  = array();
	if ( is_array( $existing ) && isset( $existing[0] ) && is_array( $existing[0] ) ) {
		$palette = $existing[0];
	}
	$slugs = wp_list_pluck( $palette, 'slug' );
	$extra = array(
		array( 'name' => 'Xanh FIT Pages', 'slug' => 'fit-pages-green', 'color' => '#082B25' ),
		array( 'name' => 'Champagne FIT Pages', 'slug' => 'fit-pages-cyan', 'color' => '#D7C49E' ),
		array( 'name' => 'Băng FIT Pages', 'slug' => 'fit-pages-ice', 'color' => '#E2EBF0' ),
		array( 'name' => 'Champagne Gold FIT Pages', 'slug' => 'fit-pages-gold', 'color' => '#D7C49E' ),
	);
	foreach ( $extra as $item ) {
		if ( ! in_array( $item['slug'], $slugs, true ) ) {
			$palette[] = $item;
		}
	}
	add_theme_support( 'editor-color-palette', $palette );
}
add_action( 'after_setup_theme', 'fit_pages_editor_palette', 20 );

/**
 * True when a post's saved content already contains a block, so templates
 * never insert the same interactive block twice (duplicate quiz ids would
 * break the single-instance quiz script in assets/js/theme.js).
 */
function fit_pages_content_has_block( $post_id, $block_name ) {
	$content = (string) get_post_field( 'post_content', $post_id );
	return false !== strpos( $content, '<!-- wp:' . $block_name );
}

/**
 * Post IDs of published posts for a related-posts query, shared by the
 * article template. Mirrors the original single.php query exactly.
 */
function fit_pages_related_posts_query() {
	return new WP_Query(
		array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'post__not_in'        => array( get_the_ID() ),
			'posts_per_page'      => 3,
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		)
	);
}
/* --------------------------------------------------------------------------
 * fit/hair-quiz, fit/ritual, fit/faq and fit/faq-item are owned and
 * registered by the interactive module (inc/fit-interactions/bootstrap.php,
 * loaded by the lead). This module NEVER registers them: templates and
 * patterns only insert the blocks, and fit/faq always carries editable
 * fit/faq-item children (see fit_pages_faq_block_markup()). Test-only
 * fallback renders live in tests/fixture.php and are never registered in
 * production.
 * -------------------------------------------------------------------------- */

/**
 * Block markup for the shared FAQ (three editable fit/faq-item children).
 * Question/answer copy mirrors the homepage FAQ section in front-page.php.
 */
function fit_pages_faq_block_markup() {
	$items = array(
		array( 'Phyto Boost dùng khi nào?', 'Serum Phyto Boost dùng sáng và tối, massage nhẹ nhàng lên da đầu sau bước gội và xả. Đây là bước thứ ba trong quy trình, không thay thế dầu gội và dầu xả.' ),
		array( 'Dùng cho tóc dầu được không?', 'Được. Dầu gội và dầu xả Active có công thức tự điều chỉnh theo mọi loại tóc và dùng hằng ngày được. Serum Phyto Boost thoa trực tiếp lên da đầu, không cần xả lại. Nếu da đầu đang ngứa rát hoặc kích ứng, hãy nhắn FIT tư vấn trước khi dùng.' ),
		array( 'Nên kết hợp những sản phẩm nào?', 'Quy trình đầy đủ gồm ba bước: dầu gội Active để làm sạch, dầu xả Active để dưỡng thân tóc và serum Phyto Boost để chăm sóc da đầu. Bạn có thể bổ sung đúng bước còn thiếu, hoặc chọn bộ ba để dùng đủ ba bước với giá tiết kiệm hơn mua lẻ.' ),
	);
	$markup = '<!-- wp:fit/faq {"heading":"Câu hỏi thường gặp","intro":"Chưa thấy câu trả lời bạn cần? Đội ngũ FIT sẽ giúp bạn đối chiếu sản phẩm và cách dùng.","contactLabel":"Liên hệ FIT","contactUrl":"/lien-he/"} -->';
	foreach ( $items as $item ) {
		$markup .= '<!-- wp:fit/faq-item {"question":' . wp_json_encode( $item[0], JSON_UNESCAPED_UNICODE ) . '} -->'
			. '<!-- wp:paragraph --><p>' . esc_html( $item[1] ) . '</p><!-- /wp:paragraph -->'
			. '<!-- /wp:fit/faq-item -->';
	}
	$markup .= '<!-- /wp:fit/faq -->';
	return $markup;
}

/**
 * Register Gutenberg patterns from fit-pages/patterns/*.php.
 */
function fit_pages_register_patterns() {
	if ( ! function_exists( 'register_block_pattern' ) || ! function_exists( 'register_block_pattern_category' ) ) {
		return;
	}
	register_block_pattern_category(
		'fit-pages',
		array(
			'label'       => 'FIT Pages — Trang nội dung',
			'description' => 'Khối dựng trang nội dung FIT Haircare: hero, liệu trình, thành phần, liên hệ và trợ giúp.',
		)
	);
	$files = glob( FIT_PAGES_DIR . 'patterns/*.php' );
	if ( ! is_array( $files ) ) {
		return;
	}
	sort( $files );
	foreach ( $files as $file ) {
		$pattern = include $file;
		if ( ! is_array( $pattern ) || empty( $pattern['slug'] ) || empty( $pattern['content'] ) ) {
			continue;
		}
		register_block_pattern(
			(string) $pattern['slug'],
			array(
				'title'       => isset( $pattern['title'] ) ? (string) $pattern['title'] : (string) $pattern['slug'],
				'description' => isset( $pattern['description'] ) ? (string) $pattern['description'] : '',
				'categories'  => array( 'fit-pages' ),
				'content'     => (string) $pattern['content'],
			)
		);
	}
}
add_action( 'init', 'fit_pages_register_patterns', 21 );

/**
 * Register Gutenberg block templates for the future block-theme migration.
 * In the current classic theme these are inert editor artefacts; the PHP
 * templates above are what actually serve requests today.
 */
function fit_pages_register_block_templates() {
	if ( ! function_exists( 'register_block_template' ) ) {
		return;
	}
	$map = array(
		'fit-pages/article'     => 'FIT Pages — Bài viết',
		'fit-pages/archive'     => 'FIT Pages — Lưu trữ kiến thức',
		'fit-pages/home'        => 'FIT Pages — Kiến thức chăm sóc tóc',
		'fit-pages/search'      => 'FIT Pages — Tìm kiếm',
		'fit-pages/not-found'   => 'FIT Pages — Không tìm thấy trang',
		'fit-pages/page'        => 'FIT Pages — Trang nội dung',
		'fit-pages/contact'     => 'FIT Pages — Liên hệ',
		'fit-pages/ingredients' => 'FIT Pages — Thành phần',
		'fit-pages/ritual'      => 'FIT Pages — Liệu trình',
	);
	foreach ( $map as $slug => $title ) {
		$file = FIT_PAGES_DIR . 'block-templates/' . str_replace( 'fit-pages/', 'fit-pages-', $slug ) . '.html';
		if ( ! file_exists( $file ) ) {
			continue;
		}
		// WP core expects "{stylesheet}//{slug}" template IDs.
		$template_id = get_stylesheet() . '//' . $slug;
		register_block_template(
			$template_id,
			array(
				'title'       => $title,
				'description' => 'Mẫu trang nội dung FIT Pages (không gồm cửa hàng).',
				'content'     => (string) file_get_contents( $file ), // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
			)
		);
	}
}
// Site Editor templates are provided by the theme's templates directory.

/**
 * Contact request form handler (/lien-he/, template-parts/contact-experience.php).
 *
 * Validates nonce + honeypot + fields, then wp_mail()s the site admin with
 * Reply-To set to the customer. Nothing is stored in the database. Always
 * redirects back to the contact page with a fit_contact=sent|error flag.
 * Registered unconditionally so the page-lien-he.php fallback form keeps
 * working even if the fit-pages templates are disabled.
 */
function fit_pages_contact_request() {
	$redirect = wp_get_referer();
	if ( ! $redirect ) {
		$redirect = function_exists( 'fit_page_url' ) ? fit_page_url( 'lien-he' ) : home_url( '/lien-he/' );
	}
	$redirect = remove_query_arg( 'fit_contact', $redirect );

	$fail = static function () use ( $redirect ) {
		wp_safe_redirect( add_query_arg( 'fit_contact', 'error', $redirect ) . '#gui-yeu-cau' );
		exit;
	};

	if ( ! isset( $_POST['fit_contact_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['fit_contact_nonce'] ) ), 'fit_contact_request' ) ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- nonce verified after sanitize_key.
		$fail();
	}

	// Honeypot: bots fill the hidden "website" field; pretend success.
	if ( ! empty( $_POST['fit_contact_website'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce verified above.
		wp_safe_redirect( add_query_arg( 'fit_contact', 'sent', $redirect ) . '#gui-yeu-cau' );
		exit;
	}

	$topics = array(
		'tu-van-san-pham' => 'Tư vấn sản phẩm',
		'ho-tro-don-hang' => 'Hỗ trợ đơn hàng',
		'gop-y-san-pham'  => 'Góp ý sản phẩm',
		'khac'            => 'Khác',
	);
	$name    = isset( $_POST['fit_contact_name'] ) ? sanitize_text_field( wp_unslash( $_POST['fit_contact_name'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce verified above.
	$email   = isset( $_POST['fit_contact_email'] ) ? sanitize_email( wp_unslash( $_POST['fit_contact_email'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce verified above.
	$topic   = isset( $_POST['fit_contact_topic'] ) ? sanitize_key( wp_unslash( $_POST['fit_contact_topic'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce verified above.
	$message = isset( $_POST['fit_contact_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['fit_contact_message'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce verified above.

	if ( '' === $name || '' === $message || ! is_email( $email ) || ! isset( $topics[ $topic ] ) ) {
		$fail();
	}
	$name    = mb_substr( $name, 0, 120 );
	$message = mb_substr( $message, 0, 4000 );

	$admin_email = get_option( 'admin_email' );
	if ( ! $admin_email || ! is_email( $admin_email ) ) {
		$fail();
	}

	$subject = sprintf( '[FIT Haircare] Yêu cầu liên hệ: %s', $topics[ $topic ] );
	$body    = implode(
		"\n",
		array(
			'Khách hàng gửi yêu cầu từ trang Liên hệ (fithaircare.vn/lien-he/):',
			'',
			'Họ và tên: ' . $name,
			'Email: ' . $email,
			'Chủ đề: ' . $topics[ $topic ],
			'',
			'Lời nhắn:',
			$message,
		)
	);
	$headers = array(
		'Content-Type: text/plain; charset=UTF-8',
		sprintf( 'Reply-To: %s <%s>', $name, $email ),
	);

	if ( ! wp_mail( $admin_email, $subject, $body, $headers ) ) {
		$fail();
	}

	wp_safe_redirect( add_query_arg( 'fit_contact', 'sent', $redirect ) . '#gui-yeu-cau' );
	exit;
}
add_action( 'admin_post_fit_contact_request', 'fit_pages_contact_request' );
add_action( 'admin_post_nopriv_fit_contact_request', 'fit_pages_contact_request' );

/* ==========================================================================
 * Guide + Return policy pages (appended block, 2026-12-19).
 * Additive only: routing, asset enqueue, FAQ markup helper and the return
 * request handler for fit-pages-thinning-guide.php (slug cham-soc-toc-thua)
 * and fit-pages-return-policy.php (slug doi-tra). Nothing above this block
 * is modified; deleting this block rolls the two pages back to the generic
 * fit-pages template. Return-policy terms in the template are marked
 * [Cần xác nhận: …] placeholders until the owner confirms official terms.
 * ========================================================================== */

/**
 * Which guide/policy template (if any) serves the current request.
 * Returns 'thinning-guide', 'return-policy' or ''.
 */
function fit_gp_template_key() {
	if ( ! fit_pages_enabled() || fit_pages_is_commerce_context() || ! is_page() ) {
		return '';
	}
	$slug     = (string) get_post_field( 'post_name', get_queried_object_id() );
	$template = (string) get_post_meta( get_queried_object_id(), '_wp_page_template', true );
	if ( 'cham-soc-toc-thua' === $slug || 'fit-pages/templates/fit-pages-thinning-guide.php' === $template ) {
		return 'thinning-guide';
	}
	if ( 'doi-tra' === $slug || 'fit-pages/templates/fit-pages-return-policy.php' === $template ) {
		return 'return-policy';
	}
	return '';
}

/**
 * Route the two pages to their templates. Priority 10 runs after
 * fit_pages_template_include() (9), so doi-tra wins over the generic
 * editorial template without editing the existing routing above.
 */
function fit_gp_template_include( $template ) {
	$key = fit_gp_template_key();
	if ( '' === $key ) {
		return $template;
	}
	$path = FIT_PAGES_DIR . 'templates/fit-pages-' . $key . '.php';
	return file_exists( $path ) ? $path : $template;
}
add_filter( 'template_include', 'fit_gp_template_include', 10 );

/**
 * Advertise the two selectable page templates in the editor.
 */
function fit_gp_page_templates( $templates ) {
	$templates['fit-pages/templates/fit-pages-thinning-guide.php'] = 'FIT Pages — Chăm sóc tóc thưa';
	$templates['fit-pages/templates/fit-pages-return-policy.php']  = 'FIT Pages — Chính sách đổi trả';
	return $templates;
}
add_filter( 'theme_page_templates', 'fit_gp_page_templates' );

/**
 * Scoped stylesheet for the guide + return policy pages only.
 */
function fit_haircare_guide_policy_assets() {
	if ( '' === fit_gp_template_key() ) {
		return;
	}
	$css = trailingslashit( get_template_directory() ) . 'assets/css/pages-guide-policy.css';
	if ( ! file_exists( $css ) ) {
		return;
	}
	wp_enqueue_style(
		'fit-haircare-guide-policy',
		trailingslashit( get_template_directory_uri() ) . 'assets/css/pages-guide-policy.css',
		array( 'fit-haircare-theme' ),
		(string) filemtime( $css )
	);
}
add_action( 'wp_enqueue_scripts', 'fit_haircare_guide_policy_assets', 21 );

/**
 * Block markup for a fit/faq with editable fit/faq-item children.
 * $items: array of array( question, answer ) plain-text pairs.
 */
function fit_gp_faq_markup( $heading, $items ) {
	$markup = '<!-- wp:fit/faq {"heading":' . wp_json_encode( (string) $heading, JSON_UNESCAPED_UNICODE )
		. ',"intro":"Chưa thấy câu trả lời bạn cần? Đội ngũ FIT sẽ hỗ trợ bạn.","contactLabel":"Liên hệ FIT","contactUrl":"/lien-he/"} -->';
	foreach ( (array) $items as $item ) {
		$markup .= '<!-- wp:fit/faq-item {"question":' . wp_json_encode( (string) $item[0], JSON_UNESCAPED_UNICODE ) . '} -->'
			. '<!-- wp:paragraph --><p>' . esc_html( (string) $item[1] ) . '</p><!-- /wp:paragraph -->'
			. '<!-- /wp:fit/faq-item -->';
	}
	$markup .= '<!-- /wp:fit/faq -->';
	return $markup;
}

/**
 * Return request form handler (fit-pages-return-policy.php, #gui-yeu-cau-doi-tra).
 *
 * Mirrors fit_pages_contact_request(): validates nonce + honeypot + fields,
 * then wp_mail()s the site admin with Reply-To set to the customer. Nothing
 * is stored in the database. Always redirects back with a
 * fit_return=sent|error flag. A dedicated handler (instead of reusing the
 * contact one) keeps the order code as a first-class field and lets support
 * filter return mail by subject.
 */
function fit_gp_return_request() {
	$redirect = wp_get_referer();
	if ( ! $redirect ) {
		$redirect = function_exists( 'fit_page_url' ) ? fit_page_url( 'doi-tra' ) : home_url( '/doi-tra/' );
	}
	$redirect = remove_query_arg( 'fit_return', $redirect );

	$fail = static function () use ( $redirect ) {
		wp_safe_redirect( add_query_arg( 'fit_return', 'error', $redirect ) . '#gui-yeu-cau-doi-tra' );
		exit;
	};

	if ( ! isset( $_POST['fit_return_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['fit_return_nonce'] ) ), 'fit_return_request' ) ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- nonce verified after sanitize_key.
		$fail();
	}

	// Honeypot: bots fill the hidden "website" field; pretend success.
	if ( ! empty( $_POST['fit_return_website'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce verified above.
		wp_safe_redirect( add_query_arg( 'fit_return', 'sent', $redirect ) . '#gui-yeu-cau-doi-tra' );
		exit;
	}

	$name    = isset( $_POST['fit_return_name'] ) ? sanitize_text_field( wp_unslash( $_POST['fit_return_name'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce verified above.
	$email   = isset( $_POST['fit_return_email'] ) ? sanitize_email( wp_unslash( $_POST['fit_return_email'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce verified above.
	$order   = isset( $_POST['fit_return_order'] ) ? sanitize_text_field( wp_unslash( $_POST['fit_return_order'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce verified above.
	$message = isset( $_POST['fit_return_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['fit_return_message'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce verified above.

	if ( '' === $name || '' === $order || '' === $message || ! is_email( $email ) ) {
		$fail();
	}
	$name    = mb_substr( $name, 0, 120 );
	$order   = mb_substr( $order, 0, 60 );
	$message = mb_substr( $message, 0, 4000 );

	$admin_email = get_option( 'admin_email' );
	if ( ! $admin_email || ! is_email( $admin_email ) ) {
		$fail();
	}

	$subject = sprintf( '[FIT Haircare] Yêu cầu đổi trả — đơn %s', $order );
	$body    = implode(
		"\n",
		array(
			'Khách hàng gửi yêu cầu đổi trả từ trang Chính sách đổi trả (fithaircare.vn/doi-tra/):',
			'',
			'Họ và tên: ' . $name,
			'Email: ' . $email,
			'Mã đơn hàng: ' . $order,
			'',
			'Nội dung yêu cầu:',
			$message,
		)
	);
	$headers = array(
		'Content-Type: text/plain; charset=UTF-8',
		sprintf( 'Reply-To: %s <%s>', $name, $email ),
	);

	if ( ! wp_mail( $admin_email, $subject, $body, $headers ) ) {
		$fail();
	}

	wp_safe_redirect( add_query_arg( 'fit_return', 'sent', $redirect ) . '#gui-yeu-cau-doi-tra' );
	exit;
}
add_action( 'admin_post_fit_return_request', 'fit_gp_return_request' );
add_action( 'admin_post_nopriv_fit_return_request', 'fit_gp_return_request' );
/* ===== End guide + return policy appended block ===== */
