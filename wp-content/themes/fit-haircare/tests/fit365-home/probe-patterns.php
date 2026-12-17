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
	'fit-home-hero'     => array( 'hero-campaign.webp', 'hero-serum-black.webp', 'Chăm sóc tóc thưa ở nam giới' ),
	'fit-home-follicle' => array( 'follicle.webp', 'Hiểu về nang tóc' ),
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
	echo ( $ok ? 'PASS ' : 'FAIL ' ) . "{$name} renders (opens={$opens}, closes={$closes})" . PHP_EOL;
	if ( ! $ok ) {
		$failures++;
	}
}

exit( $failures ? 1 : 0 );
