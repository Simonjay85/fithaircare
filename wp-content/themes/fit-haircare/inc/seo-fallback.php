<?php
/**
 * Frontend SEO fallback for the FIT storefront.
 *
 * Rank Math is the preferred metadata owner. Some installations have the
 * plugin active but its frontend disabled (for example, an incomplete plugin
 * registration). This intentionally does not alter plugin registration or
 * authentication. It stops emitting tags when Rank Math's frontend is loaded.
 *
 * @package Fit_Haircare
 */

defined( 'ABSPATH' ) || exit;

function fit_seo_fallback_enabled() {
	if ( function_exists( 'rank_math' ) && isset( rank_math()->frontend ) ) {
		return false;
	}
	return ! did_action( 'rank_math/head' );
}

function fit_seo_current_page_id() {
	if ( is_front_page() ) {
		return (int) get_option( 'page_on_front' );
	}
	if ( function_exists( 'is_shop' ) && is_shop() ) {
		return (int) get_option( 'woocommerce_shop_page_id' );
	}
	if ( is_home() ) {
		return (int) get_option( 'page_for_posts' );
	}
	if ( function_exists( 'is_product' ) && is_product() ) {
		return (int) get_queried_object_id();
	}
	if ( is_singular( 'post' ) ) {
		return (int) get_queried_object_id();
	}
	return 0;
}

function fit_seo_fallback_description() {
	if ( is_front_page() ) {
		$options = get_option( 'rank-math-options-titles', array() );
		return isset( $options['homepage_description'] ) ? trim( wp_strip_all_tags( $options['homepage_description'] ) ) : '';
	}
	$id = fit_seo_current_page_id();
	if ( ! $id ) {
		return '';
	}
	$description = trim( wp_strip_all_tags( (string) get_post_meta( $id, 'rank_math_description', true ) ) );
	if ( '' === $description && is_singular( 'post' ) ) {
		$description = wp_trim_words( wp_strip_all_tags( fit_vn_public_copy( get_post_field( 'post_content', $id ) ) ), 26, '…' );
	}
	return $description;
}

function fit_seo_fallback_title( $title ) {
	if ( ! fit_seo_fallback_enabled() ) {
		return $title;
	}
	$id = fit_seo_current_page_id();
	if ( ! $id || is_front_page() ) {
		return $title;
	}
	$specified = trim( wp_strip_all_tags( (string) get_post_meta( $id, 'rank_math_title', true ) ) );
	return '' !== $specified ? $specified : $title;
}
add_filter( 'pre_get_document_title', 'fit_seo_fallback_title', 30 );

function fit_seo_fallback_head() {
	if ( ! fit_seo_fallback_enabled() ) {
		return;
	}
	if ( is_page( 've-fit' ) ) {
		$page_id = (int) get_queried_object_id();
		if ( ! $page_id ) {
			return;
		}
		$description = trim( wp_strip_all_tags( (string) get_post_meta( $page_id, 'rank_math_description', true ) ) );
		if ( '' !== $description ) {
			echo '<meta name="description" content="' . esc_attr( $description ) . '">' . "\n";
		}
		return;
	}
	$id = fit_seo_current_page_id();
	if ( ! $id ) {
		return;
	}
	$description = fit_seo_fallback_description();
	if ( '' !== $description ) {
		echo '<meta name="description" content="' . esc_attr( $description ) . '">' . "\n";
	}

	// WordPress core handles canonical on singular pages. Its default does
	// not cover the designated WooCommerce shop and posts archive pages.
	if ( ( function_exists( 'is_shop' ) && is_shop() ) || is_home() ) {
		$url = get_permalink( $id );
		if ( $url ) {
			echo '<link rel="canonical" href="' . esc_url( $url ) . '">' . "\n";
		}
	}

	$url    = get_permalink( $id );
	$schema = array();
	if ( is_front_page() ) {
		$schema = array(
			'@context' => 'https://schema.org',
			'@type'    => 'WebSite',
			'@id'      => home_url( '/#website' ),
			'name'     => 'FIT Haircare Việt Nam',
			'url'      => home_url( '/' ),
		);
	} elseif ( function_exists( 'is_shop' ) && is_shop() ) {
		$schema = array( '@context' => 'https://schema.org', '@type' => 'CollectionPage', '@id' => $url . '#collection', 'name' => get_the_title( $id ), 'url' => $url );
	} elseif ( is_home() ) {
		$schema = array( '@context' => 'https://schema.org', '@type' => 'Blog', '@id' => $url . '#blog', 'name' => get_the_title( $id ), 'url' => $url );
	} elseif ( function_exists( 'is_product' ) && is_product() && function_exists( 'wc_get_product' ) ) {
		$product = wc_get_product( $id );
		if ( $product ) {
			$offers  = array();
			$choices = $product->is_type( 'variable' ) ? $product->get_children() : array( $id );
			foreach ( $choices as $product_id ) {
				$variant = wc_get_product( $product_id );
				if ( ! $variant || '' === $variant->get_price() ) {
					continue;
				}
				$offer = array(
					'@type'         => 'Offer',
					'url'           => $url,
					'priceCurrency' => get_woocommerce_currency(),
					'price'         => wc_format_decimal( wc_get_price_to_display( $variant ), wc_get_price_decimals() ),
					'availability'  => $variant->is_in_stock() ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
				);
				if ( $variant->get_sku() ) {
					$offer['sku'] = $variant->get_sku();
				}
				$offers[] = $offer;
			}
			$schema = array(
				'@context'         => 'https://schema.org',
				'@type'            => 'Product',
				'@id'              => $url . '#product',
				'name'             => $product->get_name(),
				'url'              => $url,
				'brand'            => array( '@type' => 'Brand', 'name' => 'FIT Haircare' ),
				'offers'           => $offers,
			);
			if ( $description ) {
				$schema['description'] = $description;
			}
			$image = wp_get_attachment_image_url( $product->get_image_id(), 'full' );
			if ( $image ) {
				$schema['image'] = array( $image );
			}
		}
	} elseif ( is_singular( 'post' ) ) {
		$schema = array(
			'@context'     => 'https://schema.org',
			'@type'        => 'BlogPosting',
			'headline'     => get_the_title( $id ),
			'url'          => $url,
			'datePublished'=> get_the_date( DATE_W3C, $id ),
			'dateModified' => get_the_modified_date( DATE_W3C, $id ),
		);
	}
	if ( $schema ) {
		echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT ) . '</script>' . "\n";
	}
}
add_action( 'wp_head', 'fit_seo_fallback_head', 30 );
