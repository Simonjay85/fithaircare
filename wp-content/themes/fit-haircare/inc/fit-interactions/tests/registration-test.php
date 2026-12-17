<?php
/**
 * Registration validation without a WordPress install.
 * Stubs the WP registration APIs, loads bootstrap.php, fires `init`,
 * then asserts blocks, assets and editor handles are registered.
 *
 * Run: php tests/registration-test.php   (exit 0 = all pass)
 */
error_reporting( E_ALL & ~E_DEPRECATED );

define( 'ABSPATH', dirname( __DIR__, 5 ) . '/' );

$GLOBALS['fitx_hooks'] = array();
$GLOBALS['fitx_styles'] = array();
$GLOBALS['fitx_scripts'] = array();
$GLOBALS['fitx_blocks'] = array();
$GLOBALS['fitx_categories_filter'] = true;

function trailingslashit( $s ) { return rtrim( (string) $s, '/' ) . '/'; }
function __( $s, $d = null ) { return $s; }
function esc_html_e( $s, $d = null ) { echo htmlspecialchars( (string) $s, ENT_QUOTES, 'UTF-8' ); }
function esc_attr_e( $s, $d = null ) { echo htmlspecialchars( (string) $s, ENT_QUOTES, 'UTF-8' ); }
function esc_html( $s ) { return htmlspecialchars( (string) $s, ENT_QUOTES, 'UTF-8' ); }
function esc_attr( $s ) { return htmlspecialchars( (string) $s, ENT_QUOTES, 'UTF-8' ); }
function esc_url( $s ) { return htmlspecialchars( (string) $s, ENT_QUOTES, 'UTF-8' ); }
function wp_kses_post( $s ) { return $s; }
function home_url( $path = '/' ) { return '/' . ltrim( (string) $path, '/' ); }
function wp_unique_id( $prefix = '' ) { static $i = 0; ++$i; return $prefix . $i; }
function get_template_directory() { return dirname( __DIR__, 3 ); }
function get_template_directory_uri() { return '/wp-content/themes/fit-haircare'; }
function fit_asset_url( $path ) { return get_template_directory_uri() . '/assets/' . ltrim( (string) $path, '/' ); }
function fit_shop_url() { return '/cua-hang/'; }
function fit_group_product_url( $group_key, $scent = '' ) { return home_url( '/san-pham/' . $group_key . '/' ); }
function fit_catalog_product( $group_key ) { return false; }

function add_action( $hook, $callback, $priority = 10 ) {
	$GLOBALS['fitx_hooks'][ $hook ][ $priority ][] = $callback;
}
function add_filter( $hook, $callback, $priority = 10 ) {
	$GLOBALS['fitx_hooks'][ $hook ][ $priority ][] = $callback;
}
function wp_register_style( $handle, $src, $deps = array(), $ver = false ) {
	$GLOBALS['fitx_styles'][ $handle ] = compact( 'src', 'deps', 'ver' );
}
function wp_register_script( $handle, $src, $deps = array(), $ver = false, $in_footer = false ) {
	$GLOBALS['fitx_scripts'][ $handle ] = compact( 'src', 'deps', 'ver', 'in_footer' );
}
function wp_set_script_translations( $handle, $domain ) {}
function wp_enqueue_style( $handle ) { $GLOBALS['fitx_enqueued_styles'][] = $handle; }
function wp_enqueue_script( $handle ) { $GLOBALS['fitx_enqueued_scripts'][] = $handle; }
function register_block_type_from_metadata( $file, $args = array() ) {
	$meta = json_decode( file_get_contents( $file ), true );
	$name = isset( $meta['name'] ) ? $meta['name'] : basename( dirname( $file ) );
	$GLOBALS['fitx_blocks'][ $name ] = array( 'file' => $file, 'meta' => $meta, 'args' => $args );
	return $name;
}

require_once dirname( __DIR__ ) . '/bootstrap.php';

// Fire init in priority order.
$init = isset( $GLOBALS['fitx_hooks']['init'] ) ? $GLOBALS['fitx_hooks']['init'] : array();
ksort( $init );
foreach ( $init as $callbacks ) {
	foreach ( $callbacks as $callback ) {
		call_user_func( $callback );
	}
}

$failures = array();
function fitx_check( $label, $ok ) {
	global $failures;
	echo ( $ok ? 'PASS' : 'FAIL' ) . '  ' . $label . PHP_EOL;
	if ( ! $ok ) {
		$failures[] = $label;
	}
}

$blocks = $GLOBALS['fitx_blocks'];
fitx_check( 'fit/hair-quiz registered', isset( $blocks['fit/hair-quiz'] ) );
fitx_check( 'fit/ritual registered', isset( $blocks['fit/ritual'] ) );
fitx_check( 'fit/faq registered', isset( $blocks['fit/faq'] ) );
fitx_check( 'fit/faq-item registered', isset( $blocks['fit/faq-item'] ) );

foreach ( array( 'fit/hair-quiz', 'fit/ritual', 'fit/faq', 'fit/faq-item' ) as $name ) {
	$b = isset( $blocks[ $name ] ) ? $blocks[ $name ] : null;
	fitx_check( $name . ' has render_callback', $b && isset( $b['args']['render_callback'] ) && is_callable( $b['args']['render_callback'] ) );
	fitx_check( $name . ' editorScript handle declared', $b && ( $b['meta']['editorScript'] ?? '' ) === 'fit-interactions-editor' );
	fitx_check( $name . ' viewScript handle declared', $b && ( $b['meta']['viewScript'] ?? '' ) === 'fit-interactions-view' );
}

$quiz_attrs = isset( $blocks['fit/hair-quiz']['meta']['attributes'] ) ? array_keys( $blocks['fit/hair-quiz']['meta']['attributes'] ) : array();
fitx_check( 'quiz attributes heading/intro/questions', count( array_intersect( array( 'heading', 'intro', 'step1Question', 'step2Question', 'step3Question' ), $quiz_attrs ) ) === 5 );
$ritual_attrs = isset( $blocks['fit/ritual']['meta']['attributes']['defaultTab']['default'] ) ? $blocks['fit/ritual']['meta']['attributes']['defaultTab']['default'] : '';
fitx_check( 'ritual defaultTab defaults to serum (Dưỡng)', $ritual_attrs === 'serum' );
$faq_attrs = isset( $blocks['fit/faq']['meta']['attributes'] ) ? array_keys( $blocks['fit/faq']['meta']['attributes'] ) : array();
fitx_check( 'faq attributes heading/intro/contact', count( array_intersect( array( 'heading', 'intro', 'contactLabel', 'contactUrl' ), $faq_attrs ) ) === 4 );

fitx_check( 'style fit-interactions registered', isset( $GLOBALS['fitx_styles']['fit-interactions'] ) );
fitx_check( 'script fit-interactions-view registered (footer)', isset( $GLOBALS['fitx_scripts']['fit-interactions-view'] ) && ! empty( $GLOBALS['fitx_scripts']['fit-interactions-view']['in_footer'] ) );
fitx_check( 'script fit-interactions-editor registered with wp deps', isset( $GLOBALS['fitx_scripts']['fit-interactions-editor'] ) && in_array( 'wp-block-editor', $GLOBALS['fitx_scripts']['fit-interactions-editor']['deps'], true ) && in_array( 'wp-server-side-render', $GLOBALS['fitx_scripts']['fit-interactions-editor']['deps'], true ) );

// Category filter.
$categories = array();
foreach ( ( $GLOBALS['fitx_hooks']['block_categories_all'][10] ?? array() ) as $cb ) {
	$categories = call_user_func( $cb, $categories );
}
$slugs = array_column( $categories, 'slug' );
fitx_check( 'block category fit-interactions added', in_array( 'fit-interactions', $slugs, true ) );

// Render smoke test through the registered callbacks.
if ( isset( $blocks['fit/hair-quiz'] ) ) {
	$html = call_user_func( $blocks['fit/hair-quiz']['args']['render_callback'], array(), '', null );
	fitx_check( 'quiz render_callback outputs form', strpos( $html, 'data-fit-quiz' ) !== false );
	fitx_check( 'quiz render includes all 3 outcomes', substr_count( $html, 'data-fit-quiz-result-for="' ) === 3 );
	fitx_check( 'quiz render has no tracking markers', strpos( $html, 'gtag' ) === false && strpos( $html, 'analytics' ) === false );
}
if ( isset( $blocks['fit/ritual'] ) ) {
	$html = call_user_func( $blocks['fit/ritual']['args']['render_callback'], array(), '', null );
	fitx_check( 'ritual defaults to serum selected', strpos( $html, 'aria-selected="true"' ) !== false && strpos( $html, 'data-fit-ritual-tab="serum"' ) !== false );
	fitx_check( 'ritual guide links present (3)', substr_count( $html, 'Xem hướng dẫn' ) === 3 );
}
if ( isset( $blocks['fit/faq-item'] ) ) {
	$html = call_user_func( $blocks['fit/faq-item']['args']['render_callback'], array( 'question' => 'Test?' ), '<p>Answer</p>', null );
	fitx_check( 'faq-item renders button + region', strpos( $html, 'aria-expanded="false"' ) !== false && strpos( $html, 'role="region"' ) !== false && strpos( $html, 'Test?' ) !== false );
}

echo $failures ? ( 'FAILURES: ' . count( $failures ) . PHP_EOL ) : 'ALL PASS' . PHP_EOL;
exit( $failures ? 1 : 0 );
