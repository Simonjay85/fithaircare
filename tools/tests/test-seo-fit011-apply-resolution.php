<?php
/** In-memory regression for FIT-011's SKU-first Phyto Boost metadata target. */

define( 'ABSPATH', __DIR__ . '/' );
define( 'OBJECT', 'OBJECT' );

class WP_CLI {
	public static function error( $message ): void { throw new RuntimeException( $message ); }
	public static function log( $message ): void {}
	public static function success( $message ): void {}
}

class FIT011_Test_Product {
	public function is_type( $type ): bool { return 'simple' === $type; }
	public function get_sku(): string { return 'FIT-KT-250'; }
}

$GLOBALS['fit011_posts'] = array();
foreach ( array( 'active-shampoo' => 101, 'active-conditioner' => 102, 'duo' => 103, 'trio' => 104 ) as $slug => $id ) {
	$GLOBALS['fit011_posts'][ $id ] = (object) array( 'ID' => $id, 'post_name' => $slug, 'post_status' => 'publish', 'post_type' => 'product' );
}
$GLOBALS['fit011_posts'][53]  = (object) array( 'ID' => 53, 'post_name' => 'keep-thick', 'post_status' => 'publish', 'post_type' => 'product' );
$GLOBALS['fit011_posts'][201] = (object) array( 'ID' => 201, 'post_name' => 'cua-hang', 'post_status' => 'publish', 'post_type' => 'page' );
$GLOBALS['fit011_posts'][202] = (object) array( 'ID' => 202, 'post_name' => 'kien-thuc', 'post_status' => 'publish', 'post_type' => 'page' );
$GLOBALS['fit011_meta_updates'] = array();
$GLOBALS['fit011_option_updates'] = array();
$GLOBALS['fit011_path_lookups'] = array();

function untrailingslashit( $value ) { return rtrim( $value, '/' ); }
function home_url( $path = '' ) { return 'https://fithaircare.vn' . $path; }
function is_plugin_active( $plugin ) { return 'seo-by-rank-math/rank-math.php' === $plugin; }
function absint( $value ) { return abs( (int) $value ); }
function wc_get_product_id_by_sku( $sku ) { return 'FIT-KT-250' === $sku ? 53 : 0; }
function wc_get_product( $product_id ) { return 53 === (int) $product_id ? new FIT011_Test_Product() : false; }
function get_page_by_path( $slug, $output, $post_type ) {
	$GLOBALS['fit011_path_lookups'][] = $slug;
	foreach ( $GLOBALS['fit011_posts'] as $post ) {
		if ( $post->post_type === $post_type && $post->post_name === $slug ) {
			return $post;
		}
	}
	return null;
}
function get_post( $post_id ) { return $GLOBALS['fit011_posts'][ (int) $post_id ] ?? null; }
function get_post_type( $post ) { return $post->post_type ?? ''; }
function get_option( $name, $default = false ) {
	if ( 'woocommerce_shop_page_id' === $name ) { return 201; }
	if ( 'page_for_posts' === $name ) { return 202; }
	if ( 'rank-math-options-titles' === $name ) { return array( 'existing' => 'keep' ); }
	return $default;
}
function update_post_meta( $post_id, $key, $value ) { $GLOBALS['fit011_meta_updates'][ (int) $post_id ][ $key ] = $value; }
function update_option( $name, $value ) { $GLOBALS['fit011_option_updates'][ $name ] = $value; }

function fit011_test_assert( bool $condition, string $message ): void {
	if ( ! $condition ) {
		throw new RuntimeException( $message );
	}
}

require dirname( __DIR__ ) . '/seo-fit011-apply.php';

fit011_test_assert( isset( $GLOBALS['fit011_meta_updates'][53]['rank_math_title'] ), 'The metadata update targets the stable SKU owner, product ID 53.' );
fit011_test_assert( false !== strpos( $GLOBALS['fit011_meta_updates'][53]['rank_math_title'], 'Phyto Boost' ), 'The legacy SKU receives current Phyto Boost SEO copy.' );
fit011_test_assert( ! isset( $GLOBALS['fit011_meta_updates'][53]['post_name'] ), 'The metadata script does not rewrite the product slug.' );
fit011_test_assert( ! in_array( 'keep-thick', $GLOBALS['fit011_path_lookups'], true ), 'The SEO script does not resolve the product through its legacy slug.' );
fit011_test_assert( 4 === count( $GLOBALS['fit011_path_lookups'] ), 'Other products resolve by their current slugs and serum resolves by SKU.' );

fwrite( STDOUT, "FIT-011 Phyto Boost SKU-resolution check passed.\n" );
