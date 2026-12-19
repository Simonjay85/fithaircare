<?php
/**
 * Combined-load registration check: FIT Pages + the real interactive
 * module (fit-interactions, commit 48b81d7) at `init`.
 *
 * Proves, in one isolated process:
 *  - fit/hair-quiz, fit/ritual, fit/faq, fit/faq-item are registered exactly
 *    once, from the interactive module's block.json metadata;
 *  - FIT Pages itself registers none of those blocks (its init callbacks
 *    only add patterns, block templates and theme support);
 *  - the 12 fit-pages/* patterns and native theme templates are present;
 *  - fit/faq renders populated with editable fit/faq-item children built by
 *    fit_pages_faq_block_markup(), and void fit/hair-quiz + fit/ritual
 *    render with their defaults.
 *
 * Usage:
 *   php fit-pages/tests/registration-check.php [path-to-fit-interactions]
 * Default path: <repo>/../fit365-interactive/wp-content/themes/fit-haircare/inc/fit-interactions
 * or env FIT_INTERACTIONS_DIR. Exit 1 on any failure.
 *
 * @package Fit_Haircare
 * @subpackage Fit_Pages_Tests
 */

error_reporting( E_ALL & ~E_DEPRECATED );
ini_set( 'display_errors', '1' );

$failures = array();
function rc_check( $cond, $label, $detail = '' ) {
	global $failures;
	if ( ! $cond ) {
		$failures[] = trim( $label . ' ' . $detail );
	}
	echo ( $cond ? 'PASS ' : 'FAIL ' ) . $label . ( '' !== $detail && ! $cond ? ' — ' . $detail : '' ) . PHP_EOL;
}

$theme_dir = dirname( __DIR__, 2 );
$repo_root = dirname( __FILE__, 6 );
$candidates = array(
	getenv( 'FIT_INTERACTIONS_DIR' ) ? getenv( 'FIT_INTERACTIONS_DIR' ) : '',
	isset( $argv[1] ) ? $argv[1] : '',
	// Integrated tree first: functions.php (required below) already loads the
	// in-tree copy via the lead loader, so prefer the identical path here.
	$repo_root . '/wp-content/themes/fit-haircare/inc/fit-interactions',
	dirname( $repo_root ) . '/fit365-interactive/wp-content/themes/fit-haircare/inc/fit-interactions',
);
$interactions_dir = '';
foreach ( $candidates as $cand ) {
	if ( $cand && file_exists( trailingslashit_stub( $cand ) . 'bootstrap.php' ) ) {
		$interactions_dir = trailingslashit_stub( $cand );
		break;
	}
}
function trailingslashit_stub( $s ) { return rtrim( (string) $s, '/' ) . '/'; }
if ( '' === $interactions_dir ) {
	echo 'FAIL interactive module not found; tried: ' . implode( ', ', array_filter( $candidates ) ) . PHP_EOL;
	exit( 1 );
}
echo 'Interactive module: ' . $interactions_dir . PHP_EOL;

define( 'ABSPATH', $theme_dir . '/' );
$GLOBALS['rc_hooks']     = array();
$GLOBALS['rc_blocks']    = array();
$GLOBALS['rc_patterns']  = array();
$GLOBALS['rc_tpls']      = array();
$GLOBALS['rc_uid']       = 0;

function trailingslashit( $s ) { return rtrim( (string) $s, '/' ) . '/'; }
function untrailingslashit( $s ) { return rtrim( (string) $s, '/' ); }
function get_template_directory() { return $GLOBALS['rc_theme_dir']; }
function get_template_directory_uri() { return 'http://127.0.0.1:8931'; }
function get_theme_file_uri( $file = '' ) { return 'http://127.0.0.1:8931/wp-content/themes/fit-haircare/' . ltrim( (string) $file, '/' ); }
function get_stylesheet() { return 'fit-haircare'; }
function add_query_arg( $key, $value, $url ) { return $url . '?' . http_build_query( array( $key => $value ) ); }
function home_url( $path = '' ) { return 'http://127.0.0.1:8931' . ( $path ? '/' . ltrim( (string) $path, '/' ) : '/' ); }
function admin_url( $p = '' ) { return home_url( '/wp-admin/' . $p ); }
function add_action( $hook, $cb, $prio = 10, $args = 1 ) { $GLOBALS['rc_hooks'][ $hook ][ $prio ][] = $cb; return true; }
function add_filter( $hook, $cb, $prio = 10, $args = 1 ) { $GLOBALS['rc_hooks'][ $hook ][ $prio ][] = $cb; return true; }
function add_theme_support( $f, $a = null ) { $GLOBALS['rc_support'][ $f ] = $a; return true; }
function get_theme_support( $f ) { return isset( $GLOBALS['rc_support'][ $f ] ) ? array( $GLOBALS['rc_support'][ $f ] ) : false; }
function load_theme_textdomain() {}
function register_nav_menus( $m ) {}
function apply_filters( $hook, $value = null ) { return $value; }
function wp_create_nonce( $a ) { return 'x'; }
function wp_enqueue_style( $h, $src = '', $deps = array(), $ver = false ) {}
function wp_register_style( $h, $src = '', $deps = array(), $ver = false ) {}
function wp_register_script( $h, $src = '', $deps = array(), $ver = false, $footer = false ) {}
function wp_enqueue_script( $h, $src = '', $deps = array(), $ver = false, $footer = false ) {}
function wp_localize_script() {}
function wp_set_script_translations() {}
function esc_html( $s ) { return htmlspecialchars( (string) $s, ENT_QUOTES, 'UTF-8' ); }
function esc_attr( $s ) { return htmlspecialchars( (string) $s, ENT_QUOTES, 'UTF-8' ); }
function esc_url( $s ) { return htmlspecialchars( (string) $s, ENT_QUOTES, 'UTF-8' ); }
function esc_html__( $s, $d = null ) { return htmlspecialchars( (string) $s, ENT_QUOTES, 'UTF-8' ); }
function esc_attr__( $s, $d = null ) { return htmlspecialchars( (string) $s, ENT_QUOTES, 'UTF-8' ); }
function esc_html_e( $s, $d = null ) { echo htmlspecialchars( (string) $s, ENT_QUOTES, 'UTF-8' ); }
function esc_attr_e( $s, $d = null ) { echo htmlspecialchars( (string) $s, ENT_QUOTES, 'UTF-8' ); }
function __( $s, $d = null ) { return (string) $s; }
function wp_kses_post( $s ) { return strip_tags( (string) $s, '<b><strong><em><a><span><del><ins>' ); }
function wp_strip_all_tags( $s ) { return trim( preg_replace( '/\s+/', ' ', strip_tags( (string) $s ) ) ); }
function wp_trim_words( $text, $num = 55, $more = null ) { $w = preg_split( '/\s+/u', trim( (string) $text ) ); return count( $w ) > $num ? implode( ' ', array_slice( $w, 0, $num ) ) . '…' : implode( ' ', $w ); }
function wp_list_pluck( $list, $field ) { $o = array(); foreach ( (array) $list as $i ) { $o[] = is_object( $i ) ? ( $i->$field ?? null ) : ( $i[ $field ] ?? null ); } return $o; }
function sanitize_html_class( $c ) { return preg_replace( '/[^A-Za-z0-9_-]/', '-', (string) $c ); }
function sanitize_title( $t ) { return trim( preg_replace( '/[^a-z0-9]+/', '-', strtolower( (string) $t ) ), '-' ); }
function wp_json_encode( $data, $flags = 0 ) { return json_encode( $data, $flags ); }
function wp_unique_id( $prefix = '' ) { $GLOBALS['rc_uid']++; return $prefix . $GLOBALS['rc_uid']; }
function get_option( $k, $default = false ) { return 'page_for_posts' === $k ? 42 : $default; }
function wp_enqueue_block_editor_assets_stub() {}
function register_block_type_from_metadata( $file, $args = array() ) {
	$meta = json_decode( (string) file_get_contents( $file ), true );
	$name = $meta['name'] ?? '';
	$GLOBALS['rc_blocks'][ $name ] = array( 'file' => $file, 'args' => $args );
	return true;
}
function register_block_type( $name, $args = array() ) {
	$GLOBALS['rc_blocks'][ $name ] = array( 'file' => '(direct)', 'args' => $args );
	return true;
}
class WP_Block_Type_Registry {
	private static $inst;
	public static function get_instance() { if ( ! self::$inst ) self::$inst = new self(); return self::$inst; }
	public function get_registered( $name ) { return $GLOBALS['rc_blocks'][ $name ] ?? null; }
}
function register_block_pattern_category( $slug, $args = array() ) { $GLOBALS['rc_cats'][ $slug ] = $args; }
function register_block_pattern( $slug, $args = array() ) { $GLOBALS['rc_patterns'][ $slug ] = $args; }
function register_block_template( $slug, $args = array() ) { $GLOBALS['rc_tpls'][ $slug ] = $args; }
function wc_get_page_id( $p ) { return 0; }
function wc_get_product_id_by_sku( $s ) { return 0; }
function WC() { return null; }
function get_the_terms( $id, $tax ) { return false; }
function taxonomy_exists( $t ) { return false; }
function is_front_page() { return false; }
function is_home() { return false; }
function is_search() { return false; }
function is_404() { return false; }
function is_archive() { return false; }
function is_singular( $t = '' ) { return false; }
function is_page( $s = '' ) { return false; }
function is_shop() { return false; }
function is_product() { return false; }
function is_cart() { return false; }
function is_checkout() { return false; }
function is_account_page() { return false; }
function is_tax( $t = '' ) { return false; }
function is_post_type_archive( $t = '' ) { return false; }
function get_post_field( $f, $id = null ) { return ''; }
function get_queried_object_id() { return 0; }
function get_post_meta( $id, $k, $single = false ) { return ''; }
function get_the_ID() { return 0; }

$GLOBALS['rc_theme_dir'] = $theme_dir;
require_once $theme_dir . '/functions.php';
require_once $interactions_dir . 'bootstrap.php';
require_once $theme_dir . '/fit-pages/bootstrap.php';

/* Fire init in priority order, exactly as core would. */
$init = $GLOBALS['rc_hooks']['init'] ?? array();
ksort( $init );
foreach ( $init as $prio => $callbacks ) {
	foreach ( $callbacks as $cb ) {
		call_user_func( $cb );
	}
}

foreach ( array( 'fit/hair-quiz', 'fit/ritual', 'fit/faq', 'fit/faq-item' ) as $name ) {
	$reg = $GLOBALS['rc_blocks'][ $name ] ?? null;
	rc_check( null !== $reg, $name . ' registered once' );
	rc_check( null !== $reg && false !== strpos( (string) $reg['file'], 'fit-interactions/blocks/' ), $name . ' owned by interactive module', isset( $reg['file'] ) ? (string) $reg['file'] : 'missing' );
}
// Integrated tree: shop module (fit-shop/bootstrap.php, loaded via the lead
// loader in functions.php) registers fit/products exactly once alongside the
// four interactive blocks. Pages itself must register none of them.
$fit_blocks = array_keys( $GLOBALS['rc_blocks'] );
sort( $fit_blocks );
rc_check(
	array( 'fit/faq', 'fit/faq-item', 'fit/frame', 'fit/hair-quiz', 'fit/products', 'fit/ritual', 'fit/section' ) === $fit_blocks,
	'Interactive, shop and native layout blocks registered once',
	implode( ',', $fit_blocks )
);
$pages_patterns = array_filter( array_keys( $GLOBALS['rc_patterns'] ), function ( $slug ) {
	return 0 === strpos( $slug, 'fit-pages/' );
} );
rc_check( 12 === count( $pages_patterns ), '12 fit-pages patterns registered', (string) count( $pages_patterns ) . ' of ' . count( $GLOBALS['rc_patterns'] ) . ' total patterns (incl. lead homepage patterns)' );
rc_check( empty( $GLOBALS['rc_tpls'] ), 'no duplicate legacy template registrations' );
foreach ( fit_native_views() as $name => $view ) {
	$part = in_array( $name, array( 'header', 'footer' ), true );
	$path = get_template_directory() . ( $part ? '/parts/' : '/templates/' ) . $name . '.html';
	rc_check( is_file( $path ) && is_file( get_template_directory() . '/' . $view['file'] ), 'View and template ' . $name );
	$data = file_get_contents( $path );
	rc_check( substr_count( $data, '<!-- wp:fit/frame ' ) === substr_count( $data, '<!-- /wp:fit/frame -->' ), 'Balanced frames in ' . $name );
}

/* Render FAQ with the exact children markup pages inserts. */
$markup = fit_pages_faq_block_markup();
rc_check( 3 === substr_count( $markup, '<!-- wp:fit/faq-item' ), 'pages FAQ markup carries 3 editable faq-item children' );
$item_cb = $GLOBALS['rc_blocks']['fit/faq-item']['args']['render_callback'];
$faq_cb  = $GLOBALS['rc_blocks']['fit/faq']['args']['render_callback'];
$items_html = '';
preg_match_all( '/<!-- wp:fit\/faq-item (\{.*?\}) -->(.*?)<!-- \/wp:fit\/faq-item -->/s', $markup, $matches, PREG_SET_ORDER );
foreach ( $matches as $m ) {
	$attrs = json_decode( $m[1], true );
	$answer = preg_replace( array( '/<!-- wp:[a-z0-9\/-]+(?: \{[^}]*\})?\s*-->/', '/<!-- \/wp:[a-z0-9\/-]+ -->/' ), '', $m[2] );
	$items_html .= call_user_func( $item_cb, is_array( $attrs ) ? $attrs : array(), $answer, null );
}
$faq_html = call_user_func( $faq_cb, array(), $items_html, null );
rc_check( false !== strpos( $faq_html, 'Phyto Boost dùng khi nào?' ), 'real fit/faq renders pages question 1' );
rc_check( false !== strpos( $faq_html, 'Dùng cho tóc dầu được không?' ), 'real fit/faq renders pages question 2' );
rc_check( false !== strpos( $faq_html, 'Nên kết hợp những sản phẩm nào?' ), 'real fit/faq renders pages question 3' );
rc_check( false !== strpos( $faq_html, 'fitx-faq__item' ), 'real fit/faq uses interactive item markup' );
rc_check( false !== strpos( $faq_html, '/lien-he/' ), 'real fit/faq contact URL resolves to /lien-he/' );

$quiz_html = call_user_func( $GLOBALS['rc_blocks']['fit/hair-quiz']['args']['render_callback'], array(), '', null );
rc_check( false !== strpos( $quiz_html, 'data-fit-quiz' ) && false !== strpos( $quiz_html, 'Bạn thấy tóc thưa ở đâu?' ), 'real fit/hair-quiz void render works' );
$ritual_html = call_user_func( $GLOBALS['rc_blocks']['fit/ritual']['args']['render_callback'], array(), '', null );
rc_check( false !== strpos( $ritual_html, 'data-fit-ritual' ) && false !== strpos( $ritual_html, 'Ba bước chăm sóc tóc' ), 'real fit/ritual void render works' );

echo PHP_EOL . ( empty( $failures ) ? 'RESULT PASS' : 'RESULT FAIL (' . count( $failures ) . ')' ) . PHP_EOL;
exit( empty( $failures ) ? 0 : 1 );
