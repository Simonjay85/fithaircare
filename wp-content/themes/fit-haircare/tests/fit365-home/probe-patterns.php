<?php
/**
 * Renders both homepage patterns with WP stubs and checks the block output.
 * Catches sprintf escape bugs (bare %) that php -l cannot see.
 */

function esc_url( $u ) {
	return $u;
}
function get_theme_file_uri( $p ) {
	return 'https://fixture.invalid/wp-content/themes/fit-haircare/' . $p;
}
function fit_shop_url() {
	return 'https://fixture.invalid/cua-hang/';
}
function fit_page_url( $slug ) {
	return 'https://fixture.invalid/' . $slug . '/';
}

$patterns_dir = dirname( __DIR__, 2 ) . '/patterns';
$expect       = array(
	'fit-home-hero'     => array( 'hero-campaign-product.webp', 'Chăm sóc tóc thưa ở nam giới', 'Tìm liệu trình →' ),
	'fit-home-follicle' => array( 'follicle-science.webp', 'Hiểu về nang tóc', 'Đọc bài viết →' ),
);
// The hero bottle is baked into hero-campaign-product.webp; no separate packshot figure.
$forbidden    = array(
	'fit-home-hero'     => array( 'hero-serum-black.webp', 'fit-home-hero__pack' ),
	'fit-home-follicle' => array(),
);
$failures     = 0;

foreach ( $expect as $name => $needles ) {
	try {
		$out = include $patterns_dir . '/' . $name . '.php';
	} catch ( Throwable $e ) {
		echo "FAIL {$name} threw " . get_class( $e ) . ': ' . $e->getMessage() . PHP_EOL;
		$failures++;
		continue;
	}
	$out   = (string) $out;
	$opens = preg_match_all( '/<!-- wp:/', $out );
	$closes = preg_match_all( '/<!-- \/wp:/', $out );
	$ok    = $opens > 0;
	foreach ( $needles as $needle ) {
		$ok = $ok && false !== strpos( $out, $needle );
	}
	foreach ( $forbidden[ $name ] ?? array() as $needle ) {
		$ok = $ok && false === strpos( $out, $needle );
	}
	echo ( $ok ? 'PASS ' : 'FAIL ' ) . "{$name} renders (opens={$opens}, closes={$closes})" . PHP_EOL;
	if ( ! $ok ) {
		$failures++;
	}
}

exit( $failures ? 1 : 0 );
