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
function add_theme_support( ...$args ) {}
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
	fit_harness_check( 'missing modules skipped cleanly (no blocks, no fatal)', array() === $GLOBALS['__blocks'] );
}

exec( 'rm -rf ' . escapeshellarg( $copy ) );
echo count( $failures ) . " failure(s)\n";
exit( $failures ? 1 : 0 );
