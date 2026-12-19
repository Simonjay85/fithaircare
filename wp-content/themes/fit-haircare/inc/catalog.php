<?php
/**
 * WooCommerce catalog helpers for the contracted FIT products.
 *
 * Product names, prices, availability, variants and descriptions always come
 * from WooCommerce. The SKUs below are lookup keys only.
 *
 * @package Fit_Haircare
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function fit_contract_catalog() {
	return array(
		'shampoo' => array(
			'skus'   => array( 'FIT-AS-G', 'FIT-AS-O', 'FIT-SH-GIN-250', 'FIT-SH-OUD-250' ),
			'slug'   => 'active-shampoo',
			'label'  => 'Dầu gội',
			'filter' => 'dau-goi',
			'image'  => 'product-shampoo.webp',
		),
		'conditioner' => array(
			'skus'   => array( 'FIT-AC-G', 'FIT-AC-O', 'FIT-CO-GIN-250', 'FIT-CO-OUD-250' ),
			'slug'   => 'active-conditioner',
			'label'  => 'Dầu xả',
			'filter' => 'dau-xa',
			'image'  => 'product-conditioner.webp',
		),
		'serum' => array(
			'skus'   => array( 'FIT-KT-250' ),
			'slug'   => 'phyto-boost',
			'label'  => 'Serum',
			'filter' => 'serum',
			'image'  => 'product-serum.webp',
		),
		'keep-thick' => array(
			'skus'   => array( 'FIT-KT' ),
			'slug'   => 'fit-keep-thick-250ml-serum-chuyen-sau-cho-toc-thua-rung-kich-thich-moc-toc-moi',
			'label'  => 'Serum',
			'filter' => 'serum',
			'image'  => 'product-serum.webp',
		),
		'duo' => array(
			'skus'   => array( 'FIT-CH2-G', 'FIT-CH2-O', 'FIT-DUO-GIN', 'FIT-DUO-OUD' ),
			'slug'   => 'duo',
			'label'  => 'Bộ sản phẩm',
			'filter' => 'combo',
			'image'  => '15.webp',
		),
		'trio' => array(
			'skus'   => array( 'FIT-CH3-G', 'FIT-CH3-O', 'FIT-TRIO-GIN', 'FIT-TRIO-OUD' ),
			'slug'   => 'trio',
			'label'  => 'Bộ sản phẩm',
			'filter' => 'combo',
			'image'  => '17.webp',
		),
	);
}

function fit_exact_product_for_sku( $sku ) {
	static $products = array();
	$sku = (string) $sku;
	if ( array_key_exists( $sku, $products ) ) {
		return $products[ $sku ];
	}
	if ( ! function_exists( 'wc_get_product_id_by_sku' ) || ! function_exists( 'wc_get_product' ) ) {
		return false;
	}
	$product_id = wc_get_product_id_by_sku( $sku );
	$products[ $sku ] = $product_id ? wc_get_product( $product_id ) : false;
	return $products[ $sku ];
}

function fit_product_parent_for_sku( $sku ) {
	$product = fit_exact_product_for_sku( $sku );
	if ( ! $product ) {
		return false;
	}
	if ( $product->is_type( 'variation' ) ) {
		$product = wc_get_product( $product->get_parent_id() );
	}
	return $product ?: false;
}

function fit_contract_variant( $group_key, $scent ) {
	$groups = fit_contract_catalog();
	$index  = 'oudwood' === $scent ? 1 : 0;
	if ( empty( $groups[ $group_key ]['skus'][ $index ] ) ) {
		return false;
	}
	return fit_exact_product_for_sku( $groups[ $group_key ]['skus'][ $index ] );
}

function fit_catalog_product( $group_key ) {
	static $products = array();
	if ( array_key_exists( $group_key, $products ) ) {
		return $products[ $group_key ];
	}
	$groups = fit_contract_catalog();
	if ( ! isset( $groups[ $group_key ] ) ) {
		return false;
	}
	foreach ( $groups[ $group_key ]['skus'] as $sku ) {
		$product = fit_product_parent_for_sku( $sku );
		if ( $product ) {
			$products[ $group_key ] = $product;
			return $products[ $group_key ];
		}
	}
	// Production catalogs carry empty parent SKUs on variable products, so
	// fall back to the published product slug before giving up. This keeps
	// quiz/ritual links on the real permalink instead of the generic shop.
	$slug = isset( $groups[ $group_key ]['slug'] ) ? $groups[ $group_key ]['slug'] : '';
	if ( $slug && function_exists( 'get_page_by_path' ) && function_exists( 'wc_get_product' ) ) {
		$post = get_page_by_path( $slug, OBJECT, 'product' );
		if ( $post && 'publish' === $post->post_status ) {
			$product = wc_get_product( $post->ID );
			if ( $product ) {
				$products[ $group_key ] = $product;
				return $products[ $group_key ];
			}
		}
	}
	$products[ $group_key ] = false;
	return $products[ $group_key ];
}

function fit_catalog_groups() {
	$groups = fit_contract_catalog();
	foreach ( $groups as $key => $group ) {
		$groups[ $key ]['product'] = fit_catalog_product( $key );
	}
	return $groups;
}

function fit_group_product_url( $group_key, $scent = '' ) {
	if ( in_array( $scent, array( 'ginger', 'oudwood' ), true ) ) {
		$exact = fit_contract_variant( $group_key, $scent );
		if ( $exact && $exact->is_type( 'simple' ) && 'publish' === $exact->get_status() ) {
			return get_permalink( $exact->get_id() );
		}
		if ( ! $exact ) {
			return fit_shop_url();
		}
	}
	$product = fit_catalog_product( $group_key );
	if ( ! $product ) {
		return fit_shop_url();
	}
	$url = get_permalink( $product->get_id() );
	if ( $scent && $product->is_type( 'variable' ) ) {
		$url = add_query_arg( 'attribute_pa_dong', sanitize_title( $scent ), $url );
	}
	return $url;
}

function fit_product_group_key( $product ) {
	if ( ! is_object( $product ) || ! method_exists( $product, 'get_id' ) ) {
		return '';
	}
	$product_id = (int) $product->get_id();
	foreach ( fit_contract_catalog() as $key => $group ) {
		$group_product = fit_catalog_product( $key );
		if ( $group_product && (int) $group_product->get_id() === $product_id ) {
			return $key;
		}
		if ( $product->is_type( 'variation' ) && (int) $product->get_parent_id() === ( $group_product ? (int) $group_product->get_id() : 0 ) ) {
			return $key;
		}
	}
	return '';
}

function fit_product_filter_key( $product, $group_key = '' ) {
	if ( $group_key ) {
		$groups = fit_contract_catalog();
		return isset( $groups[ $group_key ]['filter'] ) ? $groups[ $group_key ]['filter'] : '';
	}
	$group_key = fit_product_group_key( $product );
	if ( $group_key ) {
		return fit_contract_catalog()[ $group_key ]['filter'];
	}
	if ( is_object( $product ) && method_exists( $product, 'get_id' ) ) {
		$terms = get_the_terms( $product->get_id(), 'product_cat' );
		if ( is_array( $terms ) ) {
			$slugs = wp_list_pluck( $terms, 'slug' );
			foreach ( array( 'dau-goi', 'dau-xa', 'serum', 'combo' ) as $slug ) {
				if ( in_array( $slug, $slugs, true ) ) {
					return $slug;
				}
			}
		}
	}
	return 'khac';
}

function fit_plate_src( $key, $lifestyle = false ) {
    $frames = array(
        'shampoo' => array( 'product-shampoo.webp', 'ritual-shampoo.webp', 'Active Shampoo' ),
        'conditioner' => array( 'product-conditioner.webp', 'ritual-conditioner.webp', 'Active Conditioner' ),
        'serum' => array( 'product-serum.webp', 'ritual-serum.webp', 'Phyto Boost' ),
        'keep-thick' => array( 'product-serum.webp', 'ritual-serum.webp', 'Keep-Thick' ),
        'duo' => array( 'combo-duo.webp', 'combo-duo.webp', 'Bộ gội và xả FIT' ),
        'trio' => array( '17.webp', '17.webp', 'Bộ ba FIT' ),
        'ice' => array( 'ice.webp', 'ice.webp', 'Bộ ba chăm sóc tóc FIT' ),
    );
    return isset( $frames[ $key ] ) ? $frames[ $key ] : false;
}

function fit_plate( $key, $lifestyle = false, $eager = false ) {
    $f = fit_plate_src( $key, $lifestyle );
    if ( ! $f ) return '';
    $src = $f[ $lifestyle ? 1 : 0 ];
    return sprintf('<img class="fit-plate" src="%s" alt="%s" loading="%s" decoding="async">',esc_url(fit_asset_url('images/'.$src)),esc_attr($f[2]),$eager?'eager':'lazy');
}

function fit_product_media( $product, $group_key = '', $size = 'woocommerce_thumbnail' ) {
    $plate = fit_plate($group_key ?: fit_product_group_key($product));
    if ($plate) return $plate;
	if ( $product && method_exists( $product, 'get_image_id' ) && $product->get_image_id() ) {
		return $product->get_image(
			$size,
			array(
				'class'    => 'fit-product-media__image',
				'loading'  => 'lazy',
				'decoding' => 'async',
			)
		);
	}
	$groups = fit_contract_catalog();
	$image = isset( $groups[ $group_key ]['image'] ) ? $groups[ $group_key ]['image'] : 'ice.webp';
	$alt = $product && method_exists( $product, 'get_name' ) ? $product->get_name() : 'Sản phẩm FIT Haircare';
	$modifier = in_array( $group_key, array( 'shampoo', 'conditioner', 'serum' ), true ) ? ' fit-product-media__placeholder--' . $group_key : '';
	return '<span class="fit-product-media__placeholder' . esc_attr( $modifier ) . '" role="img" aria-label="' . esc_attr( $alt ) . '" style="background-image:url(' . esc_url( fit_asset_url( 'images/' . $image ) ) . ')"></span>';
}

function fit_product_category_label( $product, $group_key = '' ) {
	$groups = fit_contract_catalog();
	if ( $group_key && isset( $groups[ $group_key ]['label'] ) ) {
		return $groups[ $group_key ]['label'];
	}
	$group_key = fit_product_group_key( $product );
	if ( $group_key && isset( $groups[ $group_key ]['label'] ) ) {
		return $groups[ $group_key ]['label'];
	}
	if ( $product && method_exists( $product, 'get_id' ) ) {
		$terms = get_the_terms( $product->get_id(), 'product_cat' );
		if ( is_array( $terms ) && ! empty( $terms ) ) {
			return $terms[0]->name;
		}
	}
	return 'FIT Haircare';
}
