<?php
/** Standalone integrity test for the six singles and four sets. */
define( 'ABSPATH', __DIR__ );
function fit_shop_theme_asset_url_if_exists( $file ) {
	$path = dirname( __DIR__, 2 ) . '/' . $file;
	return is_file( $path ) ? $path : '';
}
require dirname( __DIR__ ) . '/inc/gallery.php';
foreach ( array( 'FIT-KT-250', 'FIT-KT', 'FIT-AS-G', 'FIT-AS-O', 'FIT-AC-G', 'FIT-AC-O', 'FIT-CH2-G', 'FIT-CH2-O', 'FIT-CH3-G', 'FIT-CH3-O' ) as $sku ) {
	$set = fit_shop_gallery_set( $sku, array( 'src' => 'hero' ) );
	if ( count( array_unique( array_column( $set, 'src' ) ) ) !== 10 ) {
		throw new RuntimeException( 'Incomplete gallery ' . $sku );
	}
	if ( 'FIT-KT-250' === $sku ) {
		foreach ( array( 'full', 'thumb' ) as $size ) {
			list( $width, $height ) = getimagesize( $set[9][ $size ] );
			if ( $width !== $height || ! str_ends_with( $set[9][ $size ], '/massage-square.webp' ) ) {
				throw new RuntimeException( 'Phyto Boost slide 10 must use the full square portrait.' );
			}
		}
	}
	foreach ( array_slice( $set, 1 ) as $item ) {
		if ( ! getimagesize( $item['full'] ) || ! getimagesize( $item['thumb'] ) || $item['full'] === $item['thumb'] || ! $item['alt'] ) {
			throw new RuntimeException( 'Invalid thumbnail or metadata for ' . $sku );
		}
		if ( str_contains( $item['src'], 'shelf-' ) && ! str_contains( $item['src'], 'phyto' ) && str_ends_with( $sku, '-O' ) !== str_contains( $item['src'], '-oud.' ) ) {
			throw new RuntimeException( 'Wrong scent ' . $sku );
		}
	}
	echo "PASS $sku\n";
}
