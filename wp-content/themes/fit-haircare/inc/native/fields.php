<?php
defined( 'ABSPATH' ) || exit;

/** Background assets drawn by pseudo-elements use the same media picker as images. */
function fit_native_art( $route, $area ) {
	$map = array(
		'front-page/hero'     => array( 'hero' => 'Ảnh nền', 'keep' => 'Chai sản phẩm' ),
		'front-page/concerns' => array( 'hairline' => 'Tóc thưa', 'fine' => 'Tóc mỏng', 'scalp' => 'Da đầu' ),
		'front-page/science'  => array( 'science' => 'Ảnh khoa học' ),
		'front-page/invitation' => array( 'quiz' => 'Ảnh trắc nghiệm' ),
		'archive-product/hero' => array( 'forest' => 'Ảnh nền cửa hàng' ),
		'home/hero' => array( 'studio' => 'Ảnh đầu trang' ),
		'home/end' => array( 'quiz' => 'Ảnh bản tin' ),
		'page-ve-fit/end' => array( 'forest' => 'Ảnh bộ sưu tập' ),
	);
	return $map[ $route . '/' . $area ] ?? array();
}

/** Only expose authored text, destinations and images. Do not edit live order data. */
function fit_native_fields( $html, $route, $area, $changes = array() ) {
	$fields = array();
	$seen = array();
	$css = '';
	$changes = is_array( $changes ) ? $changes : array();
	if ( 'front-page' === $route && 'products' === $area ) {
		$html = fit_native_shelf( $html, $changes );
	}
	$focus = is_singular() && ! in_array( $route, array( 'header', 'footer' ), true ) ? get_queried_object_id() : 0;
	$apply = static function ( $type, $default, $label, $id = '' ) use ( &$fields, &$seen, $changes, $focus ) {
		if ( '' === $id ) {
			$base = substr( hash( 'sha256', $type . ':' . str_replace( home_url(), '', $default ) ), 0, 14 );
			$seen[ $base ] = 1 + ( $seen[ $base ] ?? 0 );
			$id = $base . '-' . $seen[ $base ];
		}
		$fields[ $id ] = array( 'type' => $type, 'value' => $default, 'label' => $label );
		$input = $changes[ $focus . ':' . $id ] ?? $changes[ $id ] ?? null;
		if ( ! is_string( $input ) ) { return $default; }
		if ( 'image' === $type ) {
			$input = esc_url_raw( $input, array( 'https', 'http' ) );
			return $input && ! preg_match( '/[\x00-\x20"\x27(){};\x5c]/', $input ) ? $input : $default;
		}
		if ( 'link' === $type ) {
			return esc_url_raw( $input, array( 'https', 'http', 'mailto', 'tel' ) ) ?: $default;
		}
		return sanitize_textarea_field( $input );
	};
	foreach ( fit_native_art( $route, $area ) as $file => $label ) {
		$src = fit_asset_url( 'images/campaign/' . $file . '.webp' );
		$to = $apply( 'image', $src, $label, 'art-' . $file );
		if ( $to !== $src ) {
			$css .= '--fit-art-' . $file . ':url("' . $to . '");';
		}
	}
	if ( ! in_array( $area, array( 'transaction', 'reviews' ), true ) ) {
		if ( 'images' === $area && 'single-product' === $route ) {
			return fit_native_photos( $html, $apply, $fields, $focus );
		}
		$pieces = wp_html_split( $html );
		$ignore = array();
		$stack = array();
		$first = true;
		foreach ( $pieces as &$chunk ) {
			if ( '' === $chunk ) { continue; }
			if ( '<' !== $chunk[0] ) {
				if ( $ignore || ! $stack ) { continue; }
				$value = trim( html_entity_decode( $chunk, ENT_QUOTES | ENT_HTML5, 'UTF-8' ) );
				if ( ! preg_match( '/\p{L}/u', $value ) || str_contains( $value, '₫' ) || str_contains( $value, 'Mã sản phẩm' ) ) { continue; }
				$tag = end( $stack );
				$label = match ( $tag ) {
					'h1','h2','h3','h4','h5' => 'Tiêu đề',
					'a','button','summary' => 'Nhãn liên kết hoặc nút',
					default => 'Nội dung',
				};
				$new = $apply( 'text', $value, $label );
				if ( $value !== $new ) {
					$chunk = preg_replace_callback( '/^(\s*).*?(\s*)$/su', static fn( $m ) => $m[1] . nl2br( esc_html( $new ), false ) . $m[2], $chunk );
				}
				continue;
			}
			if ( ! preg_match( '~^<(/?)([a-zA-Z0-9-]+)\b~', $chunk, $m ) ) { continue; }
			$tag = strtolower( $m[2] );
			if ( $m[1] ) {
				while ( $stack ) {
					unset( $ignore[ count( $stack ) ] );
					if ( array_pop( $stack ) === $tag ) { break; }
				}
				continue;
			}
			$void = in_array( $tag, array( 'img','br','hr','source','input','meta','link','wbr','area','base','embed','param','track','col' ), true ) || str_ends_with( $chunk, '/>' );
			if ( ! $void ) { $stack[] = $tag; }
			$locked = in_array( $tag, array( 'script','svg','style','noscript','textarea','select','option','iframe','dialog' ), true ) ||
				preg_match( '/\b(?:woocommerce-Price-amount|cart-count|fit-cart-count|fit-cart-trigger|fs-price|stock|fs-stock-note|fit-saving|fit-subtotal|screen-reader-text|woocommerce-notices-wrapper|woocommerce-message|woocommerce-error|fit-edition-card__buy|add_to_cart_button|fit-prose|comment-list|fs-pdp__price|fs-pdp__gallery|fs-buybar__info|fit-choice-cost)\b/', $chunk );
			if ( $locked && ! $void ) { $ignore[ count( $stack ) ] = true; }
			if ( $ignore || $locked ) { continue; }
			if ( $first ) {
				$first = false;
				if ( $css ) {
					$node = new WP_HTML_Tag_Processor( $chunk );
					if ( $node->next_tag() ) {
						$node->set_attribute( 'style', (string) $node->get_attribute( 'style' ) . ';' . $css );
						$chunk = $node->get_updated_html();
					}
				}
			}
			if ( ! in_array( $tag, array( 'img','a' ), true ) ) { continue; }
			$node = new WP_HTML_Tag_Processor( $chunk );
			if ( ! $node->next_tag() ) { continue; }
			$attr = 'a' === $tag ? 'href' : 'src';
			$url = $node->get_attribute( $attr );
			if ( ! is_string( $url ) || ! $url || preg_match( '/nonce|add-to-cart|remove_item|logout|_wp_http_referer/i', $url ) ) { continue; }
			$new = $apply( 'img' === $tag ? 'image' : 'link', $url, 'img' === $tag ? 'Hình ảnh' : 'Địa chỉ liên kết' );
			if ( $new !== $url ) {
				$node->set_attribute( $attr, $new );
				if ( 'img' === $tag ) {
					if ( $node->has_class( 'fit-brand__image' ) || $node->has_class( 'custom-logo' ) ) {
						$node->add_class( 'fit-native-logo' );
					}
					foreach ( array( 'srcset','sizes','data-src','data-srcset' ) as $remove ) { $node->remove_attribute( $remove ); }
				}
			}
			if ( 'img' === $tag ) {
				$alt = (string) $node->get_attribute( 'alt' );
				$replacement = $apply( 'text', $alt, 'Văn bản thay thế ảnh' );
				if ( $alt !== $replacement ) { $node->set_attribute( 'alt', $replacement ); }
			}
			$chunk = $node->get_updated_html();
		}
		unset( $chunk );
		$html = implode( '', $pieces );
	}
	return compact( 'html', 'fields', 'focus' );
}

/** Changing a gallery photo updates its thumbnail, main image and zoom source together. */
function fit_native_photos( $html, $apply, &$fields, $focus ) {
	$buttons = new WP_HTML_Tag_Processor( $html );
	$index = 0;
	$cover = null;
	while ( $buttons->next_tag( 'BUTTON' ) ) {
		$url = $buttons->get_attribute( 'data-fit-shop-full-src' );
		if ( ! is_string( $url ) || ! $url ) { continue; }
		++$index;
		$src = $apply( 'image', $url, 'Ảnh ' . $index, 'slide-' . $index );
		$old = (string) $buttons->get_attribute( 'data-photo-alt' );
		$alt = $apply( 'text', $old, 'Mô tả ảnh ' . $index, 'alt-' . $index );
		if ( $src === $url && $old === $alt ) { continue; }
		if ( 1 === $index ) { $cover = array( $url, $src, $alt ); }
		$buttons->set_attribute( 'data-photo-alt', $alt );
		$buttons->set_attribute( 'aria-label', 'Xem ảnh ' . $index . ' · ' . $alt );
		if ( $src !== $url ) {
			foreach ( array( 'data-fit-shop-thumb','data-fit-shop-src','data-fit-shop-full-src' ) as $key ) {
				$buttons->set_attribute( $key, $src );
			}
			$buttons->remove_class( 'is-campaign' );
			foreach ( array( 'data-fit-shop-srcset','data-fit-shop-sizes','data-campaign-group','data-campaign-scent' ) as $key ) { $buttons->remove_attribute( $key ); }
			if ( $buttons->next_tag( 'IMG' ) ) { $buttons->set_attribute( 'src', $src ); }
		}
	}
	$html = $buttons->get_updated_html();
	if ( $cover ) {
		list( $url, $src, $alt ) = $cover;
		$stage = new WP_HTML_Tag_Processor( $html );
		if ( $stage->next_tag( array( 'class_name' => 'fs-pdp__photo' ) ) ) {
			if ( $src !== $url ) {
				$stage->remove_class( 'is-campaign' );
				$stage->remove_attribute( 'data-campaign-group' );
				$stage->remove_attribute( 'data-campaign-scent' );
			}
			if ( $stage->next_tag( 'IMG' ) ) {
				$stage->set_attribute( 'alt', $alt );
				if ( $src !== $url ) {
					$stage->set_attribute( 'src', $src );
					$stage->set_attribute( 'data-fit-shop-full-src', $src );
					$stage->remove_attribute( 'srcset' );
					$stage->remove_attribute( 'sizes' );
				}
			}
		}
		$html = $stage->get_updated_html();
	}
	return compact( 'html', 'fields', 'focus' );
}

/** Replace whole product cards together, including prices, stock and add-to-cart IDs. */
function fit_native_shelf( $html, $changes ) {
	if ( empty( $changes['shelf'] ) || ! is_array( $changes['shelf'] ) || ! function_exists( 'wc_get_product' ) ) {
		return $html;
	}
	$begin = strpos( $html, '<!--fit-shelf-open-->' );
	$end   = strpos( $html, '<!--fit-shelf-close-->' );
	if ( false === $begin || false === $end || $end <= $begin ) { return $html; }
	$start = $begin + strlen( '<!--fit-shelf-open-->' );
	$cards = wp_html_split( substr( $html, $start, $end - $start ) );
	$pos = -1;
	$out = '';
	$skip = false;
	foreach ( $cards as $chunk ) {
		if ( str_starts_with( $chunk, '<article ' ) ) {
			++$pos;
			$id = absint( $changes['shelf'][ $pos ] ?? 0 );
			$product = $id ? wc_get_product( $id ) : false;
			if ( $product && 'publish' === $product->get_status() && $product->is_visible() && fit_shop_product_group_key( $product ) && ! get_post_field( 'post_password', $id ) ) {
				$args = array( 'product' => $product, 'context' => 'featured' );
				ob_start();
				include FIT_SHOP_DIR . 'template-parts/product-card.php';
				$out .= ob_get_clean();
				$skip = true;
			}
		}
		if ( ! $skip ) { $out .= $chunk; }
		if ( '</article>' === $chunk ) { $skip = false; }
	}
	return substr( $html, 0, $start ) . $out . substr( $html, $end );
}
