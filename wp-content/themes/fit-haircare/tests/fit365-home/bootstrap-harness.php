<?php
/**
 * Isolated bootstrap harness for fit365-home.
 *
 * Copies the theme to a temp dir, optionally drops stub module bootstraps
 * (fit-interactions / fit-pages / fit-shop), loads functions.php with WP stubs
 * and asserts guarded requires, block registration and front-page enqueues.
 *
 * Usage: php bootstrap-harness.php <theme-dir> [--with-stubs]
 * Stub ownership assumption: fit-interactions registers fit/hair-quiz,
 * fit/ritual, fit/faq; fit-shop registers fit/products; fit-pages loads
 * cleanly without homepage blocks. Real modules replace these stubs.
 */

if ( PHP_SAPI !== 'cli' ) {
	exit( 'CLI only' );
}

$theme_src    = rtrim( $argv[1] ?? '', '/' );
$with_stubs   = in_array( '--with-stubs', $argv, true );
$failures     = array();

function fit_harness_check( $label, $ok, $detail = '' ) {
	global $failures;
	echo ( $ok ? 'PASS ' : 'FAIL ' ) . $label . ( $detail && ! $ok ? ' — ' . $detail : '' ) . PHP_EOL;
	if ( ! $ok ) {
		$failures[] = $label;
	}
}

if ( ! $theme_src || ! is_dir( $theme_src ) ) {
	fwrite( STDERR, "theme dir required\n" );
	exit( 2 );
}

$copy = sys_get_temp_dir() . '/fit365-fixture-theme-' . bin2hex( random_bytes( 4 ) );
echo "Copying theme to {$copy}\n";
exec( 'cp -R ' . escapeshellarg( $theme_src ) . ' ' . escapeshellarg( $copy ) . ' 2>&1', $cp_out, $cp_code );
fit_harness_check( 'theme copy created', 0 === $cp_code, implode( ' ', $cp_out ) );

if ( $with_stubs ) {
	$stubs = array(
		'inc/fit-interactions' => array( 'fit/hair-quiz', 'fit/ritual', 'fit/faq' ),
		'fit-pages'            => array(),
		'fit-shop'             => array( 'fit/products' ),
	);
	foreach ( $stubs as $module => $blocks ) {
		$dir = $copy . '/' . $module;
		if ( ! is_dir( $dir ) ) {
			mkdir( $dir, 0777, true );
		}
		$code = "<?php\n// Fixture stub for {$module} — replaced by the real module at integration.\n";
		foreach ( $blocks as $block ) {
			$code .= "if ( function_exists( 'register_block_type' ) ) { register_block_type( '{$block}', array( 'render_callback' => function () { return ''; } ) ); }\n";
		}
		file_put_contents( $dir . '/bootstrap.php', $code );
	}
	echo "Stub modules written (interactions: quiz/ritual/faq, pages: none, shop: products)\n";
}

/* ---- WP stubs ---- */
define( 'ABSPATH', '/tmp/fit365-fixture-wp/' );
$GLOBALS['__hooks']   = array();
$GLOBALS['__styles']  = array();
$GLOBALS['__scripts'] = array();
$GLOBALS['__blocks']  = array();
$GLOBALS['__pattern_categories'] = array();
$GLOBALS['__editor_styles']      = array();

function trailingslashit( $s ) { return rtrim( $s, '/' ) . '/'; }
function untrailingslashit( $s ) { return rtrim( $s, '/' ); }
function get_template_directory() { global $copy; return $copy; }
function get_template_directory_uri() { return 'https://fixture.invalid/wp-content/themes/fit-haircare'; }
function get_stylesheet_uri() { return 'https://fixture.invalid/wp-content/themes/fit-haircare/style.css'; }
function add_action( $hook, $cb ) { $GLOBALS['__hooks'][ $hook ][] = $cb; }
function add_filter( $hook, $cb ) { $GLOBALS['__hooks'][ $hook ][] = $cb; }
function apply_filters( $hook, $value = null ) { return $value; }
function add_theme_support( ...$args ) {
	if ( isset( $args[0] ) && 'editor-color-palette' === $args[0] && isset( $args[1] ) ) {
		$GLOBALS['__theme_support']['editor-color-palette'] = $args[1];
	}
}
function get_theme_support( $feature ) {
	if ( isset( $GLOBALS['__theme_support'][ $feature ] ) ) {
		return array( $GLOBALS['__theme_support'][ $feature ] );
	}
	return false;
}
function wp_list_pluck( $list, $field ) {
	$out = array();
	foreach ( (array) $list as $item ) {
		$out[] = is_array( $item ) && isset( $item[ $field ] ) ? $item[ $field ] : null;
	}
	return $out;
}
function load_theme_textdomain( ...$args ) {}
function add_editor_style( $styles = array() ) { $GLOBALS['__editor_styles'] = (array) $styles; }
function register_nav_menus( $menus = array() ) {}
function wp_enqueue_style( $handle, $src = '', $deps = array(), $ver = false ) { $GLOBALS['__styles'][ $handle ] = $src; }
function wp_enqueue_script( $handle, $src = '', $deps = array(), $ver = false, $footer = false ) { $GLOBALS['__scripts'][ $handle ] = $src; }
function wp_localize_script( ...$args ) {}
function register_block_type( $name, $args = array() ) { $GLOBALS['__blocks'][] = $name; }
function register_block_pattern_category( $slug, $args = array() ) { $GLOBALS['__pattern_categories'][] = $slug; }
function is_front_page() { return true; }
function is_product() { return false; }
function is_singular( $types = '' ) { return false; }
function is_page( $id = '' ) { return false; }
function is_home() { return false; }
function is_post_type_archive( $t = '' ) { return false; }
function admin_url( $p = '' ) { return 'https://fixture.invalid/wp-admin/' . $p; }
function wp_create_nonce( $a ) { return 'fixture-nonce'; }
function home_url( $p = '/' ) { return 'https://fixture.invalid' . $p; }
function add_query_arg( $args, $url = '' ) { return $url; }
function esc_url( $u ) { return $u; }
function esc_attr( $s ) { return $s; }
function esc_html( $s ) { return $s; }
function esc_attr__( $s, $d = null ) { return $s; }
function __( $s, $d = null ) { return $s; }
function get_option( $k ) { return false; }
function wp_register_style( $handle, $src = '', $deps = array(), $ver = false, $media = 'all' ) { $GLOBALS['__styles'][ $handle ] = $src; }
function wp_register_script( $handle, $src = '', $deps = array(), $ver = false, $footer = false ) { $GLOBALS['__scripts'][ $handle ] = $src; }
function wp_deregister_style( $h ) {}
function wp_deregister_script( $h ) {}
function wp_dequeue_style( $h ) {}
function wp_dequeue_script( $h ) {}
function do_action( $hook, ...$args ) { foreach ( $GLOBALS['__hooks'][ $hook ] ?? array() as $cb ) { call_user_func( $cb ); } }
function has_filter( $hook, $cb = false ) { return isset( $GLOBALS['__hooks'][ $hook ] ); }
function _doing_it_wrong( ...$args ) {}
function is_404() { return false; }
function is_search() { return false; }
function is_archive() { return false; }
function is_author() { return false; }
function is_category() { return false; }
function is_tag() { return false; }
function is_tax() { return false; }
function is_admin() { return false; }
function wp_doing_ajax() { return false; }
function is_customize_preview() { return false; }
function get_queried_object_id() { return 0; }
function get_post_field( $field, $id = 0, $context = 'display' ) { return ''; }
function get_post_meta( $id, $key = '', $single = false ) { return $single ? '' : array(); }
function get_page_by_path( $path ) { return null; }
function get_site_url() { return 'https://fixture.invalid'; }
function site_url( $p = '' ) { return 'https://fixture.invalid' . $p; }
function get_stylesheet() { return 'fit-haircare'; }
function get_stylesheet_directory() { global $copy; return $copy; }
function get_stylesheet_directory_uri() { return 'https://fixture.invalid/wp-content/themes/fit-haircare'; }
function plugin_dir_path( $f ) { return rtrim( dirname( $f ), '/' ) . '/'; }
function plugin_dir_url( $f ) { return 'https://fixture.invalid/plugins/'; }
function sanitize_title( $t ) { return strtolower( preg_replace( '/[^a-z0-9]+/', '-', $t ) ); }
function sanitize_html_class( $c ) { return preg_replace( '/[^a-zA-Z0-9_-]/', '-', $c ); }
function wp_get_theme() { return new class { public function get( $k ) { return '1.0.0'; } public function name() { return 'FIT Haircare'; } }; }
function get_locale() { return 'vi'; }
function is_rtl() { return false; }
function wp_is_block_theme() { return true; }
function get_block_template( $name, $type = 'wp_template' ) { return null; }
function register_block_template( $name, $args = array() ) { $GLOBALS['__block_templates'][] = $name; }
function add_shortcode( $tag, $cb ) {}
function shortcode_atts( $pairs, $atts = array() ) { return array_merge( $pairs, (array) $atts ); }
function get_query_var( $k ) { return ''; }
function is_paged() { return false; }
function get_pagenum_link( $n = 1 ) { return 'https://fixture.invalid/page/' . $n . '/'; }
function wp_set_script_translations( $h, $d = 'default', $p = null ) {}
function wp_set_style_translations( $h, $d = 'default', $p = null ) {}
function get_bloginfo( $show = '' ) { return 'FIT Haircare'; }
function current_user_can( $cap ) { return false; }
function get_current_user_id() { return 0; }
function wp_get_current_user() { return new class { public $ID = 0; public function exists() { return false; } }; }
function check_ajax_referer( $a, $q = false ) { return true; }
function wp_verify_nonce( $n, $a ) { return true; }
function sanitize_text_field( $s ) { return is_string( $s ) ? trim( $s ) : $s; }
function esc_html_e( $s, $d = null ) { echo $s; }
function esc_attr_e( $s, $d = null ) { echo $s; }
function _x( $s, $c = '', $d = null ) { return $s; }
function esc_html_x( $s, $c = '', $d = null ) { return $s; }
function esc_attr_x( $s, $c = '', $d = null ) { return $s; }
function _n( $one, $many, $num, $d = null ) { return 1 === $num ? $one : $many; }
function wp_json_encode( $data ) { return json_encode( $data ); }
function trailingslashit_ref( $s ) { return rtrim( $s, '/' ) . '/'; }
function register_block_type_from_metadata( $path, $args = array() ) {
	$file = substr( $path, -5 ) === '.json' ? $path : rtrim( $path, '/' ) . '/block.json';
	$json = json_decode( (string) file_get_contents( $file ), true );
	if ( isset( $json['name'] ) ) {
		$GLOBALS['__blocks'][] = $json['name'];
	}
	return array( 'name' => $json['name'] ?? '' );
}
function get_block_type( $name ) { return null; }
function wp_enqueue_block_support_styles() {}
function wp_enqueue_global_styles() {}
function wp_get_block_editor_settings() { return array(); }

/* ---- Load theme bootstrap ---- */
require $copy . '/functions.php';
fit_harness_check( 'functions.php loaded without modules present', true );

foreach ( array( 'init', 'wp_enqueue_scripts', 'after_setup_theme' ) as $hook ) {
	foreach ( $GLOBALS['__hooks'][ $hook ] ?? array() as $cb ) {
		if ( is_callable( $cb ) ) {
			call_user_func( $cb );
		}
	}
}

fit_harness_check( 'pattern category fit-home registered', in_array( 'fit-home', $GLOBALS['__pattern_categories'], true ) );
fit_harness_check( 'home.css enqueued on front page', isset( $GLOBALS['__styles']['fit-haircare-home'] ) );
fit_harness_check(
	'home.css registered to editor styles',
	in_array( 'assets/css/home.css', $GLOBALS['__editor_styles'], true ),
	implode( ',', $GLOBALS['__editor_styles'] )
);

if ( $with_stubs ) {
	sort( $GLOBALS['__blocks'] );
	fit_harness_check(
		'all four fit/* blocks registered via stub bootstraps',
		array( 'fit/faq', 'fit/hair-quiz', 'fit/products', 'fit/ritual' ) === $GLOBALS['__blocks'],
		implode( ',', $GLOBALS['__blocks'] )
	);
} else {
	// Integrated tree: real module bootstraps register their blocks on init.
	$expected = array( 'fit/faq', 'fit/faq-item', 'fit/hair-quiz', 'fit/products', 'fit/ritual' );
	$missing  = array_diff( $expected, $GLOBALS['__blocks'] );
	fit_harness_check(
		'real module blocks registered (quiz/ritual/faq/faq-item/products)',
		empty( $missing ),
		'missing: ' . implode( ',', $missing ) . ' got: ' . implode( ',', $GLOBALS['__blocks'] )
	);
}

exec( 'rm -rf ' . escapeshellarg( $copy ) );
echo count( $failures ) . " failure(s)\n";
exit( $failures ? 1 : 0 );
