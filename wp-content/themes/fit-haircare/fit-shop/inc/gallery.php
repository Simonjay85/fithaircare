<?php
/** Verified FIT catalogue sets. The first slide is the existing packshot stage. */
defined( 'ABSPATH' ) || exit;

function fit_shop_gallery_set( $sku, $hero ) {
	$sets = array(
		'FIT-KT-250' => array( 'shelf-phyto', 'hand', 'bath', 'close', 'outdoor', 'man', 'woman', 'serum', 'massage-square' ),
		'FIT-KT'     => array( 'shelf-keep', 'keep-studio', 'marine', 'serum', 'check', 'pump', 'massage-square', 'dry', 'ritual-man' ),
	);
	foreach ( array( 'G' => 'ginger', 'O' => 'oud' ) as $code => $scent ) {
		$suffix = 'O' === $code ? '-oud' : '';
		$wash   = 'shelf-shampoo' . $suffix;
		$care   = 'shelf-conditioner' . $suffix;
		$sets[ 'FIT-AS-' . $code ]  = array( $wash, 'aroma-' . $scent, $scent, 'lather', 'fine', 'scalp', 'dry', 'about-ritual-20261217', 'ritual-man' );
		$sets[ 'FIT-AC-' . $code ]  = array( $care, $scent, 'cream', 'about-ritual-20261217', 'pump', 'massage-square', 'fine', 'dry', 'ritual-man' );
		$sets[ 'FIT-CH2-' . $code ] = array( $wash, $care, $scent, 'lather', 'cream', 'scalp', 'fine', 'dry', 'ritual-man' );
		$sets[ 'FIT-CH3-' . $code ] = array( $wash, $care, 'shelf-phyto', $scent, 'lather', 'cream', 'hand', 'scalp', 'massage-square' );
	}
	if ( ! isset( $sets[ $sku ] ) ) {
		return array();
	}
	$captions = array(
		'shelf-phyto' => 'Serum Phyto Boost', 'shelf-keep' => 'Serum Keep-Thick',
		'shelf-shampoo' => 'Dầu gội Active hương Gừng', 'shelf-shampoo-oud' => 'Dầu gội Active Trầm Hương',
		'shelf-conditioner' => 'Dầu xả Active hương Gừng', 'shelf-conditioner-oud' => 'Dầu xả Active Trầm Hương',
		'aroma-ginger' => 'Dầu gội và hương Gừng', 'aroma-oud' => 'Dầu gội và Trầm Hương',
		'hand' => 'Kích thước chai Phyto Boost trên tay', 'bath' => 'Phyto Boost trên bàn đá',
		'close' => 'Cận cảnh nhãn Phyto Boost', 'outdoor' => 'Phyto Boost ngoài trời',
		'man' => 'Phyto Boost cùng người mẫu nam', 'woman' => 'Phyto Boost cùng người mẫu nữ',
		'keep-studio' => 'Chai Keep-Thick trong catalogue FIT',
		'marine' => 'Minh họa rong biển và bạch quả', 'ginger' => 'Minh họa hương Gừng', 'oud' => 'Minh họa Trầm Hương',
		'cream' => 'Minh họa kết cấu kem xả', 'serum' => 'Minh họa kết cấu serum', 'lather' => 'Tạo bọt trên tay',
		'pump' => 'Lấy sản phẩm ra tay', 'scalp' => 'Gội đầu', 'massage-square' => 'Massage nhẹ nhàng',
		'fine' => 'Xả sạch tóc với nước', 'dry' => 'Thấm nước bằng khăn mềm', 'check' => 'Quan sát chân tóc',
		'about-ritual-20261217' => 'Khăn và lược chăm sóc tóc', 'ritual-man' => 'Chăm sóc tóc hằng ngày',
	);
	$slides = array( $hero );
	foreach ( $sets[ $sku ] as $key ) {
		$file = $key;
		if ( 'aroma-oud' === $key ) {
			$file = 'aroma-oudwood';
		}
		$dir = 'product-gallery/';
		if ( str_starts_with( $key, 'shelf-' ) || in_array( $key, array( 'fine', 'scalp', 'dry', 'ritual-man', 'pump', 'massage-square' ), true ) ) {
			$dir = 'campaign/';
		} elseif ( str_starts_with( $key, 'aroma-' ) || 'about-ritual-20261217' === $key ) {
			$dir = '';
		}
		$src = fit_shop_theme_asset_url_if_exists( 'assets/images/' . $dir . $file . '.webp' );
		if ( ! $src ) {
			return array();
		}
		$thumb = fit_shop_theme_asset_url_if_exists( 'assets/images/product-gallery/thumbs/' . $key . '.webp' );
		$slides[] = array(
			'src' => $src, 'full' => $src, 'thumb' => $thumb ?: $src,
			'srcset' => '', 'sizes' => '', 'alt' => $captions[ $key ],
		);
	}
	return $slides;
}
