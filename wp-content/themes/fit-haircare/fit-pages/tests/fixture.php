<?php
/**
 * Isolated local fixture for FIT Pages render tests.
 *
 * Runs the REAL theme helpers (functions.php, inc/catalog.php,
 * inc/template-tags.php, inc/woocommerce.php, inc/seo-fallback.php) and the
 * REAL fit-pages templates/patterns against minimal WordPress stubs, so the
 * templates execute end to end without a database or CMS. WooCommerce is
 * absent on purpose: prices render only from real products, so the fixture
 * proves no fake pricing is hard-coded. Header/footer chrome here is a
 * simplified stand-in (the real ones are excluded from this module).
 *
 * Usage: php -S 127.0.0.1:8931 -t wp-content/themes/fit-haircare
 *        then /fit-pages/tests/fixture.php?route=article
 *        validation: /fit-pages/tests/fixture.php?validate=1
 *
 * @package Fit_Haircare
 * @subpackage Fit_Pages_Tests
 */

error_reporting( E_ALL & ~E_DEPRECATED );
ini_set( 'display_errors', '1' );

$fp_theme_dir = dirname( __DIR__, 2 );
define( 'ABSPATH', $fp_theme_dir . '/' );

/* ------------------------------------------------------------------ stubs */
$GLOBALS['fp_hooks']      = array();
$GLOBALS['fp_registered'] = array( 'block_types' => array(), 'patterns' => array(), 'pattern_categories' => array(), 'block_templates' => array() );
$GLOBALS['fp_ctx']        = array();
$GLOBALS['fp_current']    = null;
$GLOBALS['fp_main_posts'] = array();
$GLOBALS['fp_main_index'] = 0;
$GLOBALS['fp_query_vars'] = array();

function trailingslashit( $s ) { return rtrim( (string) $s, '/' ) . '/'; }
function untrailingslashit( $s ) { return rtrim( (string) $s, '/' ); }
function get_template_directory() { return $GLOBALS['fp_theme_dir']; }
function get_template_directory_uri() { return 'http://127.0.0.1:8931'; }
function get_stylesheet() { return 'fit-haircare'; }
function home_url( $path = '' ) { return 'http://127.0.0.1:8931' . ( $path ? '/' . ltrim( (string) $path, '/' ) : '/' ); }
function admin_url( $p = '' ) { return home_url( '/wp-admin/' . $p ); }
function add_action( $hook, $cb, $prio = 10, $args = 1 ) { $GLOBALS['fp_hooks'][ $hook ][] = $cb; return true; }
function add_filter( $hook, $cb, $prio = 10, $args = 1 ) { $GLOBALS['fp_hooks'][ $hook ][] = $cb; return true; }
function add_theme_support( $f, $a = null ) { $GLOBALS['fp_theme_support'][ $f ] = $a; return true; }
function get_theme_support( $f ) { return isset( $GLOBALS['fp_theme_support'][ $f ] ) ? array( $GLOBALS['fp_theme_support'][ $f ] ) : false; }
function load_theme_textdomain() {}
function register_nav_menus( $m ) {}
function apply_filters( $hook, $value = null ) { return $value; }
function do_action( $hook ) {}
function did_action( $h ) { return 0; }
function wp_create_nonce( $a ) { return 'fixture-nonce'; }
function wp_verify_nonce( $n, $a ) { return true; }
function wp_nonce_field( $action, $name = '_wpnonce' ) { echo '<input type="hidden" name="' . htmlspecialchars( (string) $name, ENT_QUOTES, 'UTF-8' ) . '" value="fixture-nonce">'; return ''; }
function sanitize_key( $k ) { return strtolower( preg_replace( '/[^a-zA-Z0-9_\-]/', '', (string) $k ) ); }
function wp_unslash( $v ) { return is_array( $v ) ? array_map( 'wp_unslash', $v ) : stripslashes( (string) $v ); }
function wp_enqueue_style( $h, $src = '', $deps = array(), $ver = false ) { $GLOBALS['fp_enqueued']['styles'][ $h ] = $src; }
function wp_enqueue_script( $h, $src = '', $deps = array(), $ver = false, $footer = false ) { $GLOBALS['fp_enqueued']['scripts'][ $h ] = $src; }
function wp_localize_script( $h, $name, $data ) { $GLOBALS['fp_localized'][ $name ] = $data; }
function esc_html( $s ) { return htmlspecialchars( (string) $s, ENT_QUOTES, 'UTF-8' ); }
function esc_attr( $s ) { return htmlspecialchars( (string) $s, ENT_QUOTES, 'UTF-8' ); }
function esc_url( $s ) { return htmlspecialchars( (string) $s, ENT_QUOTES, 'UTF-8' ); }
function esc_html__( $s, $d = null ) { return htmlspecialchars( (string) $s, ENT_QUOTES, 'UTF-8' ); }
function esc_html_e( $s, $d = null ) { echo htmlspecialchars( (string) $s, ENT_QUOTES, 'UTF-8' ); }
function get_the_terms( $id, $tax ) { return false; }
function taxonomy_exists( $t ) { return false; }
function esc_attr__( $s, $d = null ) { return htmlspecialchars( (string) $s, ENT_QUOTES, 'UTF-8' ); }
function __( $s, $d = null ) { return (string) $s; }
function _e( $s, $d = null ) { echo $s; }
function wp_kses_post( $s ) { return strip_tags( (string) $s, '<b><strong><em><a><span><del><ins>' ); }
function wp_strip_all_tags( $s ) { return trim( preg_replace( '/\s+/', ' ', strip_tags( (string) $s ) ) ); }
function wp_trim_words( $text, $num = 55, $more = null ) {
	$words = preg_split( '/\s+/u', trim( (string) $text ) );
	if ( count( $words ) > $num ) {
		return implode( ' ', array_slice( $words, 0, $num ) ) . ( null === $more ? '…' : $more );
	}
	return implode( ' ', $words );
}
function wp_list_pluck( $list, $field ) {
	$out = array();
	foreach ( (array) $list as $item ) {
		$out[] = is_object( $item ) ? ( $item->$field ?? null ) : ( $item[ $field ] ?? null );
	}
	return $out;
}
function sanitize_html_class( $c ) { return preg_replace( '/[^A-Za-z0-9_-]/', '-', (string) $c ); }
function sanitize_title( $t ) { return trim( preg_replace( '/[^a-z0-9]+/', '-', strtolower( (string) $t ) ), '-' ); }
function absint( $i ) { return abs( (int) $i ); }
function add_query_arg( $args, $url = '' ) {
	if ( is_string( $args ) ) { $args = array( $args => func_get_arg( 2 ) ); $url = func_get_arg( 1 ); }
	$sep = false === strpos( $url, '?' ) ? '?' : '&';
	return $url . $sep . http_build_query( $args );
}
function get_option( $k, $default = false ) {
	$map = array( 'page_for_posts' => 42, 'page_on_front' => 7, 'wp_page_for_privacy_policy' => 0, 'woocommerce_shop_page_id' => 0 );
	return $map[ $k ] ?? $default;
}
function get_bloginfo( $k ) { return 'FIT Haircare Việt Nam'; }
function bloginfo( $k ) { echo get_bloginfo( $k ); }
function language_attributes() { echo 'lang="vi"'; }
function wp_head() {}
function wp_footer() {}
function wp_body_open() {}
function get_post_field( $field, $post = null ) {
	$p = fp_post_obj( $post );
	return $p ? ( $p->$field ?? '' ) : '';
}
function get_post_meta( $id, $key, $single = false ) {
	if ( '_wp_page_template' === $key && isset( $GLOBALS['fp_ctx']['page_template'] ) ) {
		return $GLOBALS['fp_ctx']['page_template'];
	}
	return '';
}
function fp_post_obj( $post = null ) {
	if ( is_object( $post ) ) return $post;
	if ( is_numeric( $post ) ) {
		foreach ( $GLOBALS['fp_all_posts'] as $p ) { if ( (int) $p->ID === (int) $post ) return $p; }
		return null;
	}
	return $GLOBALS['fp_current'];
}
function get_post( $post = null ) { return fp_post_obj( $post ); }
function get_the_ID() { $p = $GLOBALS['fp_current']; return $p ? (int) $p->ID : 0; }
function get_queried_object_id() { $p = $GLOBALS['fp_current']; return $p ? (int) $p->ID : 0; }
function get_the_title( $post = null ) { $p = fp_post_obj( $post ); return $p ? (string) $p->post_title : ''; }
function the_title() { echo esc_html( get_the_title() ); }
function get_the_content() { $p = $GLOBALS['fp_current']; return $p ? (string) $p->post_content : ''; }
function the_content() { echo get_the_content(); }
function has_excerpt( $post = null ) { $p = fp_post_obj( $post ); return $p && '' !== trim( (string) $p->post_excerpt ); }
function get_the_excerpt( $post = null ) {
	$p = fp_post_obj( $post );
	if ( ! $p ) return '';
	return '' !== trim( (string) $p->post_excerpt ) ? (string) $p->post_excerpt : wp_trim_words( wp_strip_all_tags( $p->post_content ), 26 );
}
function get_the_date( $fmt = '', $post = null ) {
	if ( 'c' === $fmt || DATE_W3C === $fmt ) return '2026-12-17T10:00:00+07:00';
	if ( 'd.m.Y' === $fmt ) return '17.12.2026';
	return '17/12/2026';
}
function get_the_modified_date( $fmt = '', $post = null ) { return get_the_date( $fmt, $post ); }
function get_the_category( $id = null ) {
	$p = fp_post_obj( $id );
	$slug = $p ? (string) $p->post_name : '';
	$map = array(
		'gung-hay-tram-cho-lan-goi-dau-ngay' => 'So sánh',
		'co-gi-trong-bo-ba-fit-haircare' => 'Hướng dẫn',
		'cach-so-sanh-gia-mua-le-va-gia-bo-fit' => 'Hướng dẫn',
	);
	$name = $map[ $slug ] ?? 'Hướng dẫn';
	return array( (object) array( 'name' => $name, 'slug' => sanitize_title( $name ) ) );
}
function get_category_link( $cat ) { return home_url( '/kien-thuc/' ); }
function has_post_thumbnail( $post = null ) { return false; }
function the_post_thumbnail( $size = '' ) { echo ''; }
function post_password_required() { return false; }
function get_the_password_form() { return '<p>Trang được bảo vệ.</p>'; }
function comments_open() { return true; }
function get_comments_number() { return 0; }
function have_comments() { return false; }
function comments_number( $a = '', $b = '', $c = '' ) { echo $a; }
function wp_list_comments( $a = array() ) {}
function previous_comments_link( $t = '' ) {}
function next_comments_link( $t = '' ) {}
function comment_form( $args = array() ) {
	echo '<form class="comment-form"><p><label for="comment">Bình luận</label><textarea id="comment" name="comment"></textarea></p><p><input type="submit" value="' . esc_attr( $args['label_submit'] ?? 'Gửi' ) . '"></p></form>';
}
function comments_template() { include get_template_directory() . '/comments.php'; }
function get_permalink( $post = null ) {
	$p = fp_post_obj( $post );
	if ( is_numeric( $post ) && 42 === (int) $post ) return home_url( '/kien-thuc/' );
	if ( ! $p ) return home_url( '/' );
	if ( 'page' === $p->post_type ) return home_url( '/' . $p->post_name . '/' );
	if ( 'product' === $p->post_type ) return home_url( '/san-pham/' . $p->post_name . '/' );
	return home_url( '/' . $p->post_name . '/' );
}
function get_page_by_path( $slug, $output = OBJECT, $type = 'page' ) {
	foreach ( $GLOBALS['fp_all_posts'] as $p ) {
		if ( $p->post_name === $slug && $p->post_type === $type ) return $p;
	}
	return null;
}
function get_post_status( $id ) { $p = fp_post_obj( $id ); return $p ? 'publish' : false; }
function get_search_query() { return isset( $GLOBALS['fp_ctx']['search_query'] ) ? (string) $GLOBALS['fp_ctx']['search_query'] : ''; }
function get_query_var( $k ) { return $GLOBALS['fp_query_vars'][ $k ] ?? ''; }
function get_post_type() { $p = $GLOBALS['fp_current']; return $p ? (string) $p->post_type : 'post'; }
function get_the_archive_title() { return isset( $GLOBALS['fp_ctx']['archive_title'] ) ? (string) $GLOBALS['fp_ctx']['archive_title'] : 'Chăm sóc tóc'; }
function the_archive_title() { echo esc_html( get_the_archive_title() ); }
function the_archive_description( $before = '', $after = '' ) { echo $before . '<p>Các bài viết trong chuyên mục này.</p>' . $after; }
function the_posts_pagination( $args = array() ) {
	echo '<nav class="nav-links" aria-label="Điều hướng bài viết"><span class="page-numbers current">1</span><a class="page-numbers" href="#">2</a><a class="page-numbers" href="#">' . esc_html( $args['next_text'] ?? 'Tiếp' ) . ' »</a></nav>';
	echo '<span class="screen-reader-text">' . esc_html( $args['prev_text'] ?? '' ) . '</span>';
}
function wp_link_pages( $args = array() ) { return ''; }
function setup_postdata( $post ) { $GLOBALS['fp_current'] = fp_post_obj( $post ); return true; }
function wp_reset_postdata() { $GLOBALS['fp_current'] = $GLOBALS['fp_main_posts'][ max( 0, $GLOBALS['fp_main_index'] - 1 ) ] ?? null; }
function have_posts() { return $GLOBALS['fp_main_index'] < count( $GLOBALS['fp_main_posts'] ); }
function the_post() { $GLOBALS['fp_current'] = $GLOBALS['fp_main_posts'][ $GLOBALS['fp_main_index'] ]; $GLOBALS['fp_main_index']++; }
function post_class( $extra = '' ) { echo 'class="' . esc_attr( trim( (string) $extra ) ) . '"'; }
if ( ! defined( 'OBJECT' ) ) { define( 'OBJECT', 'OBJECT' ); }
function is_404() { return ! empty( $GLOBALS['fp_ctx']['is_404'] ); }
function is_search() { return ! empty( $GLOBALS['fp_ctx']['is_search'] ); }
function is_home() { return ! empty( $GLOBALS['fp_ctx']['is_home'] ); }
function is_front_page() { return false; }
function is_archive() { return ! empty( $GLOBALS['fp_ctx']['is_archive'] ); }
function is_singular( $types = '' ) {
	if ( empty( $GLOBALS['fp_ctx']['singular'] ) ) return false;
	if ( '' === $types ) return true;
	return in_array( $GLOBALS['fp_ctx']['singular'], (array) $types, true );
}
function is_page( $slug = '' ) {
	if ( 'post' === ( $GLOBALS['fp_ctx']['singular'] ?? '' ) ) return false;
	if ( empty( $GLOBALS['fp_ctx']['singular'] ) ) return false;
	if ( '' === $slug || null === $slug ) return true;
	$p = $GLOBALS['fp_current'];
	return $p && $p->post_name === $slug;
}
function is_shop() { return false; }
function is_product() { return false; }
function is_cart() { return false; }
function is_checkout() { return false; }
function is_account_page() { return false; }
function is_tax( $t = '' ) { return false; }
function is_post_type_archive( $t = '' ) { return false; }
function WC() { return null; }
function wc_get_page_id( $p ) { return 0; }
function wc_get_product_id_by_sku( $sku ) { return 0; }
function wc_get_product( $id ) {
	if ( isset( $GLOBALS['fp_ctx']['product_search'] ) && $GLOBALS['fp_ctx']['product_search'] ) {
		return new FP_Fixture_Product();
	}
	return false;
}
function wc_get_cart_url() { return home_url( '/gio-hang/' ); }
function wc_get_checkout_url() { return home_url( '/thanh-toan/' ); }
function wc_price( $n ) { return number_format( (float) $n, 0, ',', '.' ) . '₫'; }
function has_shortcode( $content, $tag ) { return false !== strpos( (string) $content, '[' . $tag . ']' ); }
class FP_Fixture_Product {
	public function get_id() { return 901; }
	public function get_name() { return 'FIT Phyto Boost (fixture)'; }
	public function get_sku() { return 'FIT-KT-250'; }
	public function is_in_stock() { return true; }
	public function is_purchasable() { return true; }
	public function is_type( $t ) { return false; }
	public function is_on_sale() { return false; }
	public function get_short_description() { return ''; }
	public function get_price_html() { return ''; }
	public function get_image_id() { return 0; }
	public function get_image( $size = '', $attr = array() ) { return ''; }
	public function add_to_cart_url() { return '#fixture'; }
	public function get_parent_id() { return 0; }
	public function get_variation_attributes() { return array(); }
}
class WP_Query {
	public $posts = array();
	private $idx = 0;
	public function __construct( $args = array() ) {
		$exclude = isset( $args['post__not_in'] ) ? array_map( 'intval', (array) $args['post__not_in'] ) : array();
		$all = array();
		foreach ( $GLOBALS['fp_all_posts'] as $p ) {
			if ( 'post' === $p->post_type && ! in_array( (int) $p->ID, $exclude, true ) ) $all[] = $p;
		}
		if ( isset( $args['posts_per_page'] ) ) $all = array_slice( $all, 0, (int) $args['posts_per_page'] );
		if ( isset( $args['post_type'] ) && 'post' === $args['post_type'] ) { /* related only */ }
		$this->posts = $all;
	}
	public function have_posts() { return $this->idx < count( $this->posts ); }
	public function the_post() { $GLOBALS['fp_current'] = $this->posts[ $this->idx ]; $this->idx++; }
}
class WP_Block_Type_Registry {
	private static $inst;
	public static function get_instance() { if ( ! self::$inst ) self::$inst = new self(); return self::$inst; }
	public function get_registered( $name ) { return $GLOBALS['fp_registered']['block_types'][ $name ] ?? null; }
}
function register_block_type( $name, $args = array() ) { $GLOBALS['fp_registered']['block_types'][ $name ] = $args; return true; }
function register_block_pattern_category( $slug, $args = array() ) { $GLOBALS['fp_registered']['pattern_categories'][ $slug ] = $args; }
function register_block_pattern( $slug, $args = array() ) { $GLOBALS['fp_registered']['patterns'][ $slug ] = $args; }
function register_block_template( $slug, $args = array() ) { $GLOBALS['fp_registered']['block_templates'][ $slug ] = $args; }
function wp_json_encode( $data, $flags = 0 ) { return json_encode( $data, $flags ); }
function do_blocks( $content ) {
	$content = (string) $content;
	/* Paired fit/faq-item children -> details items (fixture fallback). */
	$content = preg_replace_callback(
		'/<!-- wp:fit\/faq-item (\{.*?\}) -->(.*?)<!-- \/wp:fit\/faq-item -->/s',
		function ( $m ) {
			$attrs = json_decode( $m[1], true );
			$q = is_array( $attrs ) && isset( $attrs['question'] ) ? (string) $attrs['question'] : 'Câu hỏi';
			$answer = preg_replace( array( '/<!-- wp:[a-z0-9\/-]+(?: \{[^}]*\})?\s*-->/', '/<!-- \/wp:[a-z0-9\/-]+ -->/' ), '', $m[2] );
			return '<details><summary>' . esc_html( $q ) . ' ' . fit_icon( 'plus' ) . '</summary>' . $answer . '</details>';
		},
		$content
	);
	/* Paired fit/faq wrapper -> FAQ section around the rendered items. */
	$content = preg_replace_callback(
		'/<!-- wp:fit\/faq(?: \{.*?\})? -->(.*?)<!-- \/wp:fit\/faq -->/s',
		function ( $m ) {
			return fp_render_faq_items( $m[1] );
		},
		$content
	);
	/* Self-closing interactive blocks -> test-only fallback renders. */
	$content = preg_replace_callback(
		'/<!-- wp:(fit\/(?:hair-quiz|ritual|faq))[^>]*\/-->/',
		function ( $m ) {
			if ( 'fit/hair-quiz' === $m[1] ) return fp_render_hair_quiz();
			if ( 'fit/ritual' === $m[1] ) return fp_render_ritual();
			$items = '<details><summary>Phyto Boost dùng khi nào? ' . fit_icon( 'plus' ) . '</summary><p>Serum Phyto Boost dùng sáng và tối.</p></details>'
				. '<details><summary>Dùng cho tóc dầu được không? ' . fit_icon( 'plus' ) . '</summary><p>Được.</p></details>'
				. '<details><summary>Nên kết hợp những sản phẩm nào? ' . fit_icon( 'plus' ) . '</summary><p>Đủ ba bước gội, xả và serum.</p></details>';
			return fp_render_faq_items( $items );
		},
		$content
	);
	$content = preg_replace( '/<!-- wp:[a-z0-9\/-]+(?: \{[^}]*\})?\s*\/-->/', '', $content );
	$content = preg_replace( '/<!-- \/wp:[a-z0-9\/-]+ -->/', '', $content );
	$content = preg_replace( '/<!-- wp:[a-z0-9\/-]+(?: \{[^}]*\})? -->/', '', $content );
	return (string) $content;
}
function get_template_part( $slug, $name = null, $args = array() ) {
	$file = get_template_directory() . '/' . $slug . ( $name ? '-' . $name : '' ) . '.php';
	if ( ! file_exists( $file ) ) { $file = get_template_directory() . '/' . $slug . '.php'; }
	if ( file_exists( $file ) ) { include $file; }
	return true;
}
function get_header() {
	$cls = 'fit-haircare-site' . ( fit_pages_enabled() && fit_pages_is_context() ? ' fit-pages' : '' );
	echo '<!doctype html><html lang="vi"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Fixture</title>';
	echo '<link rel="stylesheet" href="/assets/css/theme.css"><link rel="stylesheet" href="/fit-shop/assets/css/shop.css"><link rel="stylesheet" href="/fit-pages/assets/css/fit-pages.css"><link rel="stylesheet" href="/assets/css/pages-editorial.css">';
	if ( 'post' === ( $GLOBALS['fp_ctx']['singular'] ?? '' ) ) {
		echo '<link rel="stylesheet" href="/assets/css/edition-editorial.css">';
	}
	echo '</head><body class="' . esc_attr( $cls ) . '">';
	echo '<a class="fit-skip-link" href="#main-content">Chuyển tới nội dung</a>';
	echo '<header class="fit-site-header"><div class="fit-container" style="display:flex;justify-content:space-between;align-items:center;min-height:64px;flex-wrap:wrap">';
	echo '<a href="/" style="font-weight:700;color:#101e1a;text-decoration:none;display:inline-flex;align-items:center;min-height:44px;padding:0 6px">FIT Haircare <span style="font-weight:400;color:#47605a">(fixture header)</span></a>';
	echo '<nav aria-label="Điều hướng chính"><ul style="display:flex;gap:8px 20px;flex-wrap:wrap;list-style:none;margin:0;padding:0">';
	echo '<li><a href="/cua-hang/" style="display:inline-flex;align-items:center;min-height:44px;padding:0 6px">Sản phẩm</a></li><li><a href="/#lieu-trinh" style="display:inline-flex;align-items:center;min-height:44px;padding:0 6px">Liệu trình</a></li><li><a href="/kien-thuc/" style="display:inline-flex;align-items:center;min-height:44px;padding:0 6px">Kiến thức</a></li><li><a href="/ve-fit/" style="display:inline-flex;align-items:center;min-height:44px;padding:0 6px">Về FIT</a></li>';
	echo '</ul></nav></div></header>';
}
function get_footer() {
	echo '<footer class="fit-site-footer" style="background:#002d23;color:#d9ece7;padding:32px 0;margin-top:0"><div class="fit-container"><p>© 2026 FIT Haircare Việt Nam (fixture footer — header/footer are excluded from FIT Pages)</p></div></footer>';
	echo '<script>window.jQuery=function(a){if(typeof a==="function"){document.addEventListener("DOMContentLoaded",function(){a(window.jQuery)});return{a:1}}var o={on:function(){return o},find:function(){return o},each:function(){return o},val:function(){return ""},trigger:function(){return o}};return o};window.jQuery.fn={};</script>';
	echo '<script src="/assets/vendor/gsap.min.js"></script><script src="/assets/js/theme.js"></script><script src="/assets/js/collection.js"></script><script src="/fit-pages/assets/js/fit-pages.js"></script>';
	echo '</body></html>';
}
function fp_make_post( $id, $type, $slug, $title, $excerpt, $content ) {
	return (object) array( 'ID' => $id, 'post_type' => $type, 'post_name' => $slug, 'post_title' => $title, 'post_excerpt' => $excerpt, 'post_content' => $content, 'post_status' => 'publish' );
}
function fp_fixture_posts() {
	$article = '<p>Đoạn mở đầu dài để kiểm tra nhịp đọc và chiều rộng cột chữ ở các khổ màn hình khác nhau.</p>'
		. '<h2>Chu kỳ phát triển của tóc</h2><p>Nội dung mục một về chu kỳ tóc, viết đủ dài để mục lục xuất hiện khi có từ hai tiêu đề.</p>'
		. '<h2>Cách chăm sóc da đầu mỗi ngày</h2><p>Nội dung mục hai. Massage nhẹ nhàng khi gội và đọc kỹ hướng dẫn trên chai trước khi dùng.</p>'
		. '<blockquote><p>Đọc nhãn đúng chai trước mỗi lần dùng.</p></blockquote>'
		. '<ol><li>Bước một mẫu trong danh sách đánh số.</li><li>Bước hai mẫu.</li></ol>'
		. '<h2>Lưu ý khi thay đổi thói quen</h2><p>Nội dung mục ba kết thúc bài viết mẫu của fixture.</p>';
	$posts = array(
		fp_make_post( 103, 'post', 'cach-so-sanh-gia-mua-le-va-gia-bo-fit', 'Giá mua lẻ và giá bộ FIT Haircare: nên chọn Duo hay Trio?', 'So sánh giá mua lẻ và giá bộ FIT Haircare: Duo, Trio và Duo cộng serum. Xem khoản chênh trước phí giao để chọn đúng món bạn cần.', '<p>Nội dung bài thứ ba.</p><h2>Mục một</h2><p>Văn bản mẫu.</p><h2>Mục hai</h2><p>Văn bản mẫu.</p>' ),
		fp_make_post( 102, 'post', 'co-gi-trong-bo-ba-fit-haircare', 'Có gì trong bộ ba FIT Haircare?', 'Bộ ba gồm Active Shampoo, Active Conditioner và Serum Phyto Boost. Cả ba đều có dung tích 250 ml nhưng đảm nhiệm những bước khác nhau.', '<p>Nội dung bài thứ hai.</p><h2>Mục một</h2><p>Văn bản mẫu.</p><h2>Mục hai</h2><p>Văn bản mẫu.</p>' ),
		fp_make_post( 101, 'post', 'gung-hay-tram-cho-lan-goi-dau-ngay', 'Gừng hay Trầm cho lần gội đầu ngày?', 'Khi hai chai dầu gội có cùng dung tích, bạn có thể bắt đầu bằng một lựa chọn rất cá nhân. Bạn muốn buổi sáng có chút hương gừng tươi ấm hay thích mùi gỗ trầm lắng hơn?', $article ),
		fp_make_post( 7, 'page', 'trang-chu', 'FIT Haircare Việt Nam', '', '' ),
		fp_make_post( 42, 'page', 'kien-thuc', 'Kiến thức chăm sóc tóc', '', '' ),
		fp_make_post( 201, 'page', 've-fit', 'Về FIT Haircare', '', '<p>FIT là thương hiệu chăm sóc cá nhân đến từ Anh Quốc. Tại Việt Nam, bộ sản phẩm chăm sóc tóc gồm dầu gội Active Shampoo, dầu xả Active Conditioner và serum Phyto Boost.</p><h2>Hai dòng hương</h2><p>Khám phá hai dòng hương Gừng và Trầm. Bạn có thể chọn từng chai hoặc kết hợp các bước theo thói quen chăm sóc tóc của mình.</p><h2>Cách dùng theo bộ</h2><p><a href="/so-sanh/">So sánh hai dòng sản phẩm</a></p><p>Đoạn cuối trang giới thiệu mẫu.</p><!-- fixture-content-ve-fit -->' ),
		fp_make_post( 202, 'page', 'so-sanh', 'Gừng hay Trầm?', '', '<h2>Gừng · Ginger</h2><p>Hương gừng cay nhẹ. Phù hợp nếu bạn thích một mùi hương tươi ấm cho buổi sáng.</p><h2>Trầm · Oudwood</h2><p>Hương gỗ trầm ấm. Cả hai dòng đều có dầu gội và dầu xả 250 ml.</p><p><a href="/cua-hang/">Xem sản phẩm</a></p>' ),
		fp_make_post( 203, 'page', 'chon-san-pham', 'Chọn sản phẩm', '', '<p>Chọn dầu gội để bắt đầu. Nếu muốn dưỡng thân và ngọn tóc, bạn có thể chọn bộ gội xả. Bộ ba bao gồm cả serum Phyto Boost.</p><p><a href="/so-sanh/">Chọn hương Gừng hoặc Trầm</a></p>' ),
		fp_make_post( 204, 'page', 'lien-he', 'Liên hệ FIT', '', '<p>Bạn đang cân nhắc giữa Gừng và Trầm hoặc muốn hỏi về một đơn hàng? Hãy nhắn cho đội ngũ FIT qua <a href="https://www.facebook.com/fithaircarevietnam">Facebook FIT Haircare Việt Nam</a>.</p><p><a href="/tra-cuu-don-hang/">Tra cứu đơn hàng</a></p><!-- fixture-content-lien-he -->' ),
		fp_make_post( 205, 'page', 'thanh-phan', 'Thành phần', '', '<p>Trong công thức Active Shampoo Ginger, FIT giới thiệu gừng, caffeine, panthenol (vitamin B5) và chiết xuất rễ maca. Khi mua sản phẩm, hãy đối chiếu danh sách thành phần trên đúng chai bạn chọn.</p><!-- fixture-content-thanh-phan -->' ),
		fp_make_post( 206, 'page', 'tra-cuu-don-hang', 'Tra cứu đơn hàng', '', '<form class="woocommerce-order-tracking"><p><label>Mã đơn hàng</label><input type="text" placeholder="Ví dụ: 12345"></p><p><button type="submit">Tra cứu</button></p></form>' ),
		fp_make_post( 207, 'page', 'giao-hang', 'Chính sách giao hàng', '', '<p>Chờ FIT xác nhận nội dung chính thức.</p>' ),
		fp_make_post( 208, 'page', 'lieu-trinh', 'Liệu trình chăm sóc tóc', 'Tìm liệu trình phù hợp với tình trạng tóc của bạn.', '' ),
		fp_make_post( 901, 'product', 'fit-keep-thick', 'FIT Phyto Boost', '', '' ),
	);
	return $posts;
}
/* Test-only fallback renders for fit/hair-quiz, fit/ritual, fit/faq.
   Production pages NEVER registers these blocks (the interactive module
   owns them); the fixture renders the same fh-* markup the homepage uses
   so theme.js bindings and keyboard tests exercise the real contract. */
function fp_render_hair_quiz() {
	$trio  = fit_catalog_product( 'trio' );
	$duo   = fit_catalog_product( 'duo' );
	$serum = fit_catalog_product( 'serum' );
	$arrow = fit_icon( 'arrow' );
	ob_start();
	?>
	<section class="fh-quiz" id="lieu-trinh" aria-labelledby="fp-quiz-title">
		<div class="fit-container fh-quiz__grid">
			<div class="fh-quiz__side">
				<img class="fh-quiz__photo" src="<?php echo esc_url( fit_asset_url( 'images/quiz-hairline.webp' ) ); ?>" alt="Người đàn ông soi gương kiểm tra chân tóc" loading="lazy" decoding="async">
				<h2 id="fp-quiz-title">Tìm liệu trình phù hợp</h2>
				<div class="fh-quiz__progress" aria-hidden="true"><span class="is-on"></span><span></span><span></span></div>
				<p class="fh-quiz__step-label" data-fh-step-label>Bước 1/3</p>
				<button type="button" class="fh-button fh-button--green fh-button--full" data-fh-quiz-next disabled>Tiếp tục <?php echo $arrow; // phpcs:ignore ?></button>
				<button type="button" class="fh-quiz__back" data-fh-quiz-back hidden>Làm lại</button>
				<p class="fh-quiz__note">Chỉ cần 3 câu hỏi ngắn về tình trạng tóc và da đầu của bạn.</p>
			</div>
			<form class="fh-quiz__panel" data-fh-quiz novalidate>
				<fieldset class="fh-quiz__step" data-fh-step="1">
					<legend>Bạn thấy tóc thưa ở đâu?</legend>
					<div class="fh-quiz__options fh-quiz__options--heads">
						<label class="fh-opt"><input type="radio" name="fh-loc" value="forehead"><svg viewBox="0 0 100 100" aria-hidden="true" focusable="false"><circle cx="50" cy="50" r="40" fill="#E9C09A"/><circle cx="50" cy="50" r="40" fill="#2B2320"/><ellipse cx="50" cy="85" rx="29" ry="15" fill="#E9C09A"/><ellipse cx="25" cy="74" rx="13" ry="11" fill="#E9C09A"/><ellipse cx="75" cy="74" rx="13" ry="11" fill="#E9C09A"/></svg><span>Hai bên trán</span></label>
						<label class="fh-opt"><input type="radio" name="fh-loc" value="crown"><svg viewBox="0 0 100 100" aria-hidden="true" focusable="false"><circle cx="50" cy="50" r="40" fill="#E9C09A"/><circle cx="50" cy="50" r="40" fill="#2B2320"/><circle cx="50" cy="35" r="12" fill="#E9C09A"/></svg><span>Đỉnh đầu</span></label>
						<label class="fh-opt"><input type="radio" name="fh-loc" value="all"><svg viewBox="0 0 100 100" aria-hidden="true" focusable="false"><circle cx="50" cy="50" r="40" fill="#E9C09A"/><circle cx="50" cy="50" r="40" fill="#2B2320" opacity=".2"/><g stroke="#2B2320" stroke-width="3.5" stroke-linecap="round" fill="none" opacity=".85"><path d="M32 26q5 9 0 18"/><path d="M50 18q5 10 0 20"/><path d="M68 26q5 9 0 18"/><path d="M26 52q8 4 16 2"/><path d="M58 52q8 2 16-2"/><path d="M42 68q6 6 14 5"/></g></svg><span>Toàn đầu</span></label>
					</div>
				</fieldset>
				<fieldset class="fh-quiz__step" data-fh-step="2" hidden>
					<legend>Mức độ rụng của bạn thế nào?</legend>
					<div class="fh-quiz__options">
						<label class="fh-opt fh-opt--text"><input type="radio" name="fh-sev" value="mild"><span>Rụng ít, chủ yếu thấy khi gội đầu</span></label>
						<label class="fh-opt fh-opt--text"><input type="radio" name="fh-sev" value="noticeable"><span>Rụng nhiều, thấy tóc trên lược và gối</span></label>
						<label class="fh-opt fh-opt--text"><input type="radio" name="fh-sev" value="visible"><span>Tóc mỏng dần, bắt đầu thấy rõ da đầu</span></label>
					</div>
				</fieldset>
				<fieldset class="fh-quiz__step" data-fh-step="3" hidden>
					<legend>Da đầu của bạn thuộc loại nào?</legend>
					<div class="fh-quiz__options">
						<label class="fh-opt fh-opt--text"><input type="radio" name="fh-scalp" value="oily"><span>Da đầu dầu, tóc bết nhanh</span></label>
						<label class="fh-opt fh-opt--text"><input type="radio" name="fh-scalp" value="dry"><span>Da đầu khô, dễ ngứa</span></label>
						<label class="fh-opt fh-opt--text"><input type="radio" name="fh-scalp" value="normal"><span>Bình thường</span></label>
					</div>
				</fieldset>
				<div class="fh-quiz__result" data-fh-result hidden>
					<p class="fh-eyebrow fh-eyebrow--green">Lộ trình gợi ý cho bạn</p>
					<p class="fh-quiz__result-note" data-fh-result-note></p>
					<div class="fh-quiz__result-variant" data-fh-result-for="trio" hidden>
						<h3>Bộ ba chăm sóc tóc FIT</h3><p>Đủ ba bước gội, xả và serum cho lộ trình chăm sóc da đầu đầy đủ nhất.</p>
						<?php if ( $trio ) : ?><p class="fh-quiz__result-price fit-price"><?php echo wp_kses_post( $trio->get_price_html() ); ?></p><?php endif; ?>
						<a class="fh-button fh-button--green" href="<?php echo esc_url( fit_group_product_url( 'trio' ) ); ?>">Xem Bộ ba <?php echo $arrow; // phpcs:ignore ?></a>
					</div>
					<div class="fh-quiz__result-variant" data-fh-result-for="serum" hidden>
						<h3>Serum FIT Phyto Boost</h3><p>Bước chuyên sâu cho da đầu, dùng sáng và tối sau khi gội xả.</p>
						<?php if ( $serum ) : ?><p class="fh-quiz__result-price fit-price"><?php echo wp_kses_post( $serum->get_price_html() ); ?></p><?php endif; ?>
						<a class="fh-button fh-button--green" href="<?php echo esc_url( fit_group_product_url( 'serum' ) ); ?>">Xem Serum Phyto Boost <?php echo $arrow; // phpcs:ignore ?></a>
					</div>
					<div class="fh-quiz__result-variant" data-fh-result-for="duo" hidden>
						<h3>Bộ đôi Active Gội + Xả</h3><p>Bắt đầu nhẹ nhàng với bước làm sạch và dưỡng thân tóc dùng hằng ngày.</p>
						<?php if ( $duo ) : ?><p class="fh-quiz__result-price fit-price"><?php echo wp_kses_post( $duo->get_price_html() ); ?></p><?php endif; ?>
						<a class="fh-button fh-button--green" href="<?php echo esc_url( fit_group_product_url( 'duo' ) ); ?>">Xem Bộ đôi <?php echo $arrow; // phpcs:ignore ?></a>
					</div>
				</div>
			</form>
		</div>
	</section>
	<?php
	return ob_get_clean();
}
function fp_render_ritual() {
	$steps  = fit_ritual_steps();
	$panels = array(
		'shampoo'     => 'Làm sạch nhẹ nhàng mỗi ngày với caffeine, Seveov™ maca và OXY-FIT-10. Massage lên tóc ướt, xả sạch và lặp lại.',
		'conditioner' => 'Giúp tóc mềm mượt, chắc khỏe và dày hơn. Massage lên tóc ẩm sau khi gội, để 1–3 phút rồi xả sạch.',
		'serum'       => 'Serum chuyên sâu cho tóc thưa và dễ gãy rụng, hỗ trợ sợi tóc chắc khỏe và dày hơn. Massage nhẹ nhàng lên da đầu, dùng sáng và tối.',
	);
	$labels = array( 'shampoo' => 'Gội', 'conditioner' => 'Xả', 'serum' => 'Dưỡng' );
	ob_start();
	?>
	<section class="fh-steps" id="quy-trinh" aria-labelledby="fp-steps-title" data-fh-steps>
		<div class="fit-container">
			<h2 id="fp-steps-title">Ba bước chăm sóc tóc</h2>
			<div class="fh-steps__tabs" role="tablist" aria-label="Ba bước chăm sóc tóc">
				<?php foreach ( $steps as $key => $step ) : ?>
					<button type="button" role="tab" id="fp-tab-<?php echo esc_attr( $key ); ?>" aria-controls="fp-step-<?php echo esc_attr( $key ); ?>" aria-selected="<?php echo 'serum' === $key ? 'true' : 'false'; ?>" data-fh-tab="<?php echo esc_attr( $key ); ?>"><span><?php echo esc_html( $step['number'] ); ?></span> <?php echo esc_html( $labels[ $key ] ); ?></button>
				<?php endforeach; ?>
			</div>
			<?php foreach ( $steps as $key => $step ) : ?>
			<div role="tabpanel" id="fp-step-<?php echo esc_attr( $key ); ?>" aria-labelledby="fp-tab-<?php echo esc_attr( $key ); ?>" data-fh-panel="<?php echo esc_attr( $key ); ?>"<?php echo 'serum' === $key ? '' : ' hidden'; ?>>
				<div class="fh-steps__grid">
					<div class="fh-steps__media"><img src="<?php echo esc_url( fit_asset_url( 'images/ritual-' . $key . '.webp' ) ); ?>" alt="" loading="lazy" decoding="async"></div>
					<div class="fh-steps__copy">
						<p class="fh-eyebrow fh-eyebrow--green">FIT Haircare</p>
						<h3><?php echo esc_html( $step['name'] ); ?></h3>
						<p><?php echo esc_html( $panels[ $key ] ); ?></p>
						<a class="fh-watch" href="<?php echo esc_url( fit_group_product_url( $key ) ); ?>"><span class="fh-watch__icon"><?php echo fit_icon( 'play' ); // phpcs:ignore ?></span> Xem hướng dẫn</a>
					</div>
				</div>
			</div>
			<?php endforeach; ?>
		</div>
	</section>
	<?php
	return ob_get_clean();
}
function fp_render_faq_items( $items_html ) {
	return '<section class="fh-faq" aria-labelledby="fp-faq-title"><div class="fit-container fh-faq__grid">'
		. '<div class="fh-faq__intro"><h2 id="fp-faq-title">Câu hỏi thường gặp</h2>'
		. '<p>Chưa thấy câu trả lời bạn cần? <a href="' . esc_url( fit_page_url( 'lien-he' ) ) . '">Liên hệ FIT</a> — đội ngũ sẽ giúp bạn đối chiếu sản phẩm và cách dùng.</p></div>'
		. '<div class="fit-accordion">' . $items_html . '</div></div></section>';
}
function fp_by_slug( $slug ) {
	foreach ( $GLOBALS['fp_all_posts'] as $p ) { if ( $p->post_name === $slug ) return $p; }
	return null;
}
function fp_posts_only() {
	return array_values( array_filter( $GLOBALS['fp_all_posts'], function ( $p ) { return 'post' === $p->post_type; } ) );
}
function fp_check_balance( $content ) {
	$stack = array();
	if ( ! preg_match_all( '/<!--\s*(\/)?wp:([a-z0-9\/-]+)(?:\s*\{.*?\})?\s*(\/)?-->/s', $content, $m, PREG_SET_ORDER ) ) return array( 'ok' => true, 'errors' => array() );
	$errors = array();
	foreach ( $m as $match ) {
		$closing = '/' === ( $match[1] ?? '' );
		$name    = $match[2];
		$void    = '/' === ( $match[3] ?? '' );
		if ( $void && ! $closing ) continue;
		if ( $closing ) {
			$top = array_pop( $stack );
			if ( $top !== $name ) $errors[] = 'close mismatch: expected ' . var_export( $top, true ) . ' got ' . $name;
		} else {
			$stack[] = $name;
		}
	}
	foreach ( $stack as $open ) $errors[] = 'unclosed: ' . $open;
	return array( 'ok' => empty( $errors ), 'errors' => $errors );
}

/* --------------------------------------------------------------- boot */
$GLOBALS['fp_all_posts'] = fp_fixture_posts();
require_once $fp_theme_dir . '/functions.php';
require_once $fp_theme_dir . '/fit-pages/bootstrap.php';

/* Validation mode: block-pattern/template balance + registration capture. */
if ( isset( $_GET['validate'] ) ) {
	/* Production fit-pages registers NO fit/* blocks: this list must stay
	   empty until the interactive module is loaded (see
	   tests/registration-check.php for the combined-load evidence). */
	fit_pages_register_patterns();
	fit_pages_register_block_templates();
	$report = array(
		'block_types'        => array_keys( $GLOBALS['fp_registered']['block_types'] ),
		'patterns'           => array(),
		'pattern_categories' => array_keys( $GLOBALS['fp_registered']['pattern_categories'] ),
		'block_templates'    => array_keys( $GLOBALS['fp_registered']['block_templates'] ),
		'errors'             => array(),
	);
	foreach ( $GLOBALS['fp_registered']['patterns'] as $slug => $pattern ) {
		$balance = fp_check_balance( (string) $pattern['content'] );
		$report['patterns'][ $slug ] = array( 'title' => $pattern['title'], 'balance_ok' => $balance['ok'] );
		foreach ( $balance['errors'] as $e ) $report['errors'][ $slug ] = $e;
	}
	foreach ( $GLOBALS['fp_registered']['block_templates'] as $slug => $tpl ) {
		$balance = fp_check_balance( (string) $tpl['content'] );
		if ( ! $balance['ok'] ) $report['errors'][ $slug ] = implode( '; ', $balance['errors'] );
	}
	header( 'Content-Type: application/json; charset=utf-8' );
	echo json_encode( $report, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT );
	exit;
}

/* ---------------------------------------------------------------- routes */
$route = isset( $_GET['route'] ) ? (string) $_GET['route'] : 'article';
$GLOBALS['fp_main_posts'] = array();
$GLOBALS['fp_current'] = null;
$GLOBALS['fp_main_index'] = 0;
$template = '';

switch ( $route ) {
	case 'article':
		$GLOBALS['fp_ctx'] = array( 'singular' => 'post' );
		$GLOBALS['fp_main_posts'] = array( fp_by_slug( 'co-gi-trong-bo-ba-fit-haircare' ) );
		$template = 'article';
		break;
	case 'home':
		$GLOBALS['fp_ctx'] = array( 'is_home' => true );
		$GLOBALS['fp_main_posts'] = fp_posts_only();
		$GLOBALS['wp_query'] = (object) array( 'posts' => $GLOBALS['fp_main_posts'] );
		$template = 'home';
		break;
	case 'archive':
		$GLOBALS['fp_ctx'] = array( 'is_archive' => true, 'archive_title' => 'Chăm sóc tóc' );
		$GLOBALS['fp_main_posts'] = fp_posts_only();
		$template = 'archive';
		break;
	case 'search':
		$GLOBALS['fp_ctx'] = array( 'is_search' => true, 'search_query' => 'gừng' );
		$GLOBALS['fp_query_vars']['post_type'] = 'post';
		$GLOBALS['fp_main_posts'] = fp_posts_only();
		$template = 'search';
		break;
	case 'search-product':
		$GLOBALS['fp_ctx'] = array( 'is_search' => true, 'search_query' => 'serum', 'product_search' => true );
		$GLOBALS['fp_query_vars']['post_type'] = 'product';
		$GLOBALS['fp_main_posts'] = array( fp_by_slug( 'fit-keep-thick' ) );
		$template = 'search';
		break;
	case 'search-empty':
		$GLOBALS['fp_ctx'] = array( 'is_search' => true, 'search_query' => 'xyz-khong-co' );
		$GLOBALS['fp_query_vars']['post_type'] = 'post';
		$GLOBALS['fp_main_posts'] = array();
		$template = 'search';
		break;
	case '404':
		$GLOBALS['fp_ctx'] = array( 'is_404' => true );
		$template = '404';
		break;
	case 'contact':
		$GLOBALS['fp_ctx'] = array( 'singular' => 'page', 'page_template' => '' );
		$GLOBALS['fp_main_posts'] = array( fp_by_slug( 'lien-he' ) );
		$template = 'contact';
		break;
	case 'ingredients':
		$GLOBALS['fp_ctx'] = array( 'singular' => 'page', 'page_template' => '' );
		$GLOBALS['fp_main_posts'] = array( fp_by_slug( 'thanh-phan' ) );
		$template = 'ingredients';
		break;
	case 'ritual':
		$GLOBALS['fp_ctx'] = array( 'singular' => 'page', 'page_template' => '' );
		$GLOBALS['fp_main_posts'] = array( fp_by_slug( 'lieu-trinh' ) );
		$template = 'ritual';
		break;
	case 'page-ve-fit':
		$GLOBALS['fp_ctx'] = array( 'singular' => 'page', 'page_template' => '' );
		$GLOBALS['fp_main_posts'] = array( fp_by_slug( 've-fit' ) );
		$template = 'page';
		break;
	case 'page-so-sanh':
		$GLOBALS['fp_ctx'] = array( 'singular' => 'page', 'page_template' => '' );
		$GLOBALS['fp_main_posts'] = array( fp_by_slug( 'so-sanh' ) );
		$template = 'page';
		break;
	case 'page-chon':
		$GLOBALS['fp_ctx'] = array( 'singular' => 'page', 'page_template' => '' );
		$GLOBALS['fp_main_posts'] = array( fp_by_slug( 'chon-san-pham' ) );
		$template = 'page';
		break;
	case 'page-legal':
		$GLOBALS['fp_ctx'] = array( 'singular' => 'page', 'page_template' => '' );
		$GLOBALS['fp_main_posts'] = array( fp_by_slug( 'giao-hang' ) );
		$template = 'page';
		break;
	case 'page-tracking':
		$GLOBALS['fp_ctx'] = array( 'singular' => 'page', 'page_template' => '' );
		$GLOBALS['fp_main_posts'] = array( fp_by_slug( 'tra-cuu-don-hang' ) );
		$template = 'page';
		break;
	default:
		http_response_code( 404 );
		echo '<p>Unknown fixture route. Routes: article, home, archive, search, search-product, search-empty, 404, contact, ingredients, ritual, page-ve-fit, page-so-sanh, page-chon, page-legal, page-tracking.</p>';
		exit;
}

if ( ! empty( $GLOBALS['fp_main_posts'] ) ) {
	$GLOBALS['fp_current'] = $GLOBALS['fp_main_posts'][0];
}
$key = fit_pages_template_key();
if ( $key !== $template ) {
	http_response_code( 500 );
	echo '<p>Fixture/bootstrap mismatch: route template=' . esc_html( $template ) . ' bootstrap key=' . esc_html( $key ) . '</p>';
	exit;
}
$path = fit_pages_template_path( $key );
include $path;
