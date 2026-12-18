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
	// Hero is a 3-slide scent carousel: serum/ginger/oudwood covers inside
	// .fit-hero-slider, one h1 total (slide 1), slides 2-3 demoted to h2.
	'fit-home-hero'     => array(
		'fit-hero-slider',
		'aria-roledescription="carousel"',
		'aria-roledescription="slide"',
		'fit-hero-slide--serum',
		'fit-hero-slide--ginger',
		'fit-hero-slide--oudwood',
		'hero-slide-serum.webp',
		'hero-slide-ginger.webp',
		'hero-slide-oudwood.webp',
		'aria-label="1 trên 3"',
		'aria-label="2 trên 3"',
		'aria-label="3 trên 3"',
		'Chăm sóc tóc thưa ở nam giới',
		'Buổi sáng tươi ấm hương gừng',
		'Buổi tối lắng sâu hương trầm',
		'href="#lieu-trinh">Tìm liệu trình →',
		'href="#san-pham">Chọn hương gừng →',
		'href="#san-pham">Chọn hương trầm →',
	),
	'fit-home-follicle' => array( 'follicle-light.webp', 'Hiểu về nang tóc', 'Đọc bài viết →' ),
);
// Retired single-hero imagery must not return; slider controls (arrows/dots)
// are JS-injected progressive enhancement, never static dead buttons.
$forbidden    = array(
	'fit-home-hero'     => array(
		'hero-campaign-product.webp',
		'hero-campaign.webp',
		'hero-serum-black.webp',
		'fit-home-hero__pack',
		'fit-hero-slider__arrow',
		'fit-hero-slider__dot',
	),
	'fit-home-follicle' => array( 'follicle-science.webp' ),
);
// Heading structure contract: exactly one h1 per rendered pattern output.
$h1_counts    = array(
	'fit-home-hero'     => 1,
	'fit-home-follicle' => 0,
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
	$h1        = substr_count( $out, '<h1' );
	$h1_expect = $h1_counts[ $name ] ?? null;
	if ( null !== $h1_expect ) {
		$ok = $ok && $h1 === $h1_expect;
	}
	echo ( $ok ? 'PASS ' : 'FAIL ' ) . "{$name} renders (opens={$opens}, closes={$closes}, h1={$h1})" . PHP_EOL;
	if ( ! $ok ) {
		$failures++;
	}
}

exit( $failures ? 1 : 0 );
