<?php
/** Focused, in-memory regression for the /ve-fit/ meta description fallback. */

define( 'ABSPATH', __DIR__ . '/' );

$GLOBALS['fit_seo_test_context'] = array(
	'is_front_page' => false,
	'is_shop'       => false,
	'is_home'       => false,
	'is_product'    => false,
	'is_post'       => false,
	'is_ve_fit'     => false,
	'queried_id'    => 0,
);
$GLOBALS['fit_seo_test_options'] = array();
$GLOBALS['fit_seo_test_meta']    = array(
	18 => array( 'rank_math_description' => 'FIT & "Phyto Boost" <em>câu chuyện</em>' ),
	19 => array( 'rank_math_description' => 'Other page description' ),
);
$GLOBALS['fit_seo_test_rank_math'] = new stdClass();
$GLOBALS['fit_seo_test_actions']   = array();

function add_action( $hook, $callback, $priority = 10 ) {}
function add_filter( $hook, $callback, $priority = 10 ) {}
function rank_math() { return $GLOBALS['fit_seo_test_rank_math']; }
function did_action( $hook ) { return (int) ( $GLOBALS['fit_seo_test_actions'][ $hook ] ?? 0 ); }
function is_front_page() { return $GLOBALS['fit_seo_test_context']['is_front_page']; }
function is_page( $page = '' ) { return $GLOBALS['fit_seo_test_context']['is_ve_fit'] && 've-fit' === $page; }
function is_shop() { return $GLOBALS['fit_seo_test_context']['is_shop']; }
function is_home() { return $GLOBALS['fit_seo_test_context']['is_home']; }
function is_product() { return $GLOBALS['fit_seo_test_context']['is_product']; }
function is_singular( $post_type = '' ) { return 'post' === $post_type && $GLOBALS['fit_seo_test_context']['is_post']; }
function get_queried_object_id() { return $GLOBALS['fit_seo_test_context']['queried_id']; }
function get_option( $key, $default = false ) { return $GLOBALS['fit_seo_test_options'][ $key ] ?? $default; }
function get_post_meta( $post_id, $key, $single = false ) { return $GLOBALS['fit_seo_test_meta'][ (int) $post_id ][ $key ] ?? ''; }
function wp_strip_all_tags( $value ) { return strip_tags( (string) $value ); }
function esc_attr( $value ) { return htmlspecialchars( (string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8' ); }
function get_permalink( $post_id ) { return 'https://example.test/page-' . (int) $post_id . '/'; }
function get_the_title( $post_id = 0 ) { return 'Fixture title'; }
function home_url( $path = '' ) { return 'https://example.test' . $path; }
function wp_json_encode( $value, $flags = 0 ) { return json_encode( $value, $flags ); }

function fit_seo_test_assert( bool $condition, string $message ): void {
	if ( ! $condition ) {
		throw new RuntimeException( $message );
	}
}

require dirname( __DIR__ ) . '/inc/seo-fallback.php';

$GLOBALS['fit_seo_test_context']['is_ve_fit']  = true;
$GLOBALS['fit_seo_test_context']['queried_id'] = 18;
ob_start();
fit_seo_fallback_head();
$about_head = (string) ob_get_clean();

fit_seo_test_assert(
	'<meta name="description" content="FIT &amp; &quot;Phyto Boost&quot; câu chuyện">' . "\n" === $about_head,
	'/ve-fit/ emits only the saved description and escapes its attribute value.'
);
fit_seo_test_assert( 0 === fit_seo_current_page_id(), '/ve-fit/ does not broaden the shared page-ID resolver.' );
fit_seo_test_assert( 'Original page title' === fit_seo_fallback_title( 'Original page title' ), '/ve-fit/ does not change the title fallback.' );
fit_seo_test_assert( false === strpos( $about_head, 'canonical' ) && false === strpos( $about_head, 'application/ld+json' ), '/ve-fit/ does not add canonical or schema output.' );

$GLOBALS['fit_seo_test_rank_math']->frontend = new stdClass();
ob_start();
fit_seo_fallback_head();
$plugin_active_head = (string) ob_get_clean();
fit_seo_test_assert( '' === $plugin_active_head, 'An active Rank Math frontend suppresses the theme fallback.' );
unset( $GLOBALS['fit_seo_test_rank_math']->frontend );
$GLOBALS['fit_seo_test_actions']['rank_math/head'] = 1;
ob_start();
fit_seo_fallback_head();
$plugin_head_action = (string) ob_get_clean();
fit_seo_test_assert( '' === $plugin_head_action, 'A completed Rank Math head action suppresses duplicate metadata.' );

$GLOBALS['fit_seo_test_actions'] = array();
$GLOBALS['fit_seo_test_context'] = array(
	'is_front_page' => false,
	'is_shop'       => false,
	'is_home'       => false,
	'is_product'    => false,
	'is_post'       => false,
	'is_ve_fit'     => false,
	'queried_id'    => 19,
);
ob_start();
fit_seo_fallback_head();
$other_page_head = (string) ob_get_clean();
fit_seo_test_assert( '' === $other_page_head, 'Other pages retain their current no-fallback behavior.' );

$GLOBALS['fit_seo_test_context']['is_front_page'] = true;
$GLOBALS['fit_seo_test_options']['page_on_front'] = 7;
$GLOBALS['fit_seo_test_options']['rank-math-options-titles'] = array( 'homepage_description' => 'Existing homepage description' );
ob_start();
fit_seo_fallback_head();
$homepage_head = (string) ob_get_clean();
fit_seo_test_assert( false !== strpos( $homepage_head, '<meta name="description" content="Existing homepage description">' ), 'Homepage description fallback remains intact.' );
fit_seo_test_assert( false !== strpos( $homepage_head, 'application/ld+json' ), 'Homepage schema fallback remains intact.' );

fwrite( STDOUT, "FIT /ve-fit/ SEO description fallback checks passed.\n" );
