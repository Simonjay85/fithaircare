<?php
/**
 * Presentation helpers for the storefront edition. All commerce data remains in WooCommerce.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function fit_edition_card_products( $product ) {
	if ( ! $product || ! $product->is_visible() ) {
		return array();
	}
	if ( ! $product->is_type( 'variable' ) ) {
		return array( $product );
	}
	$items = array();
	foreach ( $product->get_children() as $id ) {
		$variation = wc_get_product( $id );
		if ( $variation && $variation->is_type( 'variation' ) && 'publish' === $variation->get_status() ) {
			$items[] = $variation;
		}
	}
	return $items ?: array( $product );
}

/** Resolve the actual variation and its option values without changing the SKU. */
function fit_edition_card_data( $product ) {
	$sku = (string) $product->get_sku();
	$group = fit_shop_product_group_key( $product );
	$variation = $product->is_type( 'variation' );
	$scent = $variation ? fit_shop_product_scent_slug( $product ) : '';
	// The existing storefront can also use separate simple products for each
	// scent. Match only the known catalog SKUs, preserving their own URLs.
	$simple_scents = array(
		'FIT-SH-GIN-250' => 'ginger', 'FIT-SH-OUD-250' => 'oudwood',
		'FIT-CO-GIN-250' => 'ginger', 'FIT-CO-OUD-250' => 'oudwood',
		'FIT-DUO-GIN' => 'ginger', 'FIT-DUO-OUD' => 'oudwood',
		'FIT-TRIO-GIN' => 'ginger', 'FIT-TRIO-OUD' => 'oudwood',
		'FIT-AS-G' => 'ginger', 'FIT-AS-O' => 'oudwood',
		'FIT-AC-G' => 'ginger', 'FIT-AC-O' => 'oudwood',
		'FIT-CH2-G' => 'ginger', 'FIT-CH2-O' => 'oudwood',
		'FIT-CH3-G' => 'ginger', 'FIT-CH3-O' => 'oudwood',
	);
	if ( ! $variation && isset( $simple_scents[ $sku ] ) ) {
		$scent = $simple_scents[ $sku ];
	}
	$identity = fit_shop_canonical_scent_slug( $scent );
	$parent_id = $variation ? (int) $product->get_parent_id() : (int) $product->get_id();
	$url = get_permalink( $parent_id );
	if ( $variation && $scent ) {
		$url = add_query_arg( 'attribute_pa_dong', $scent, $url );
	}
	$names = array(
		'serum' => 'Serum Phyto Boost',
		'keep-thick' => 'Keep-Thick',
		'shampoo' => 'Dầu gội Active Shampoo',
		'conditioner' => 'Dầu xả Active Conditioner',
		'duo' => 'Bộ gội & xả',
		'trio' => 'Bộ ba chăm sóc tóc',
	);
	$name = isset( $names[ $group ] ) ? $names[ $group ] : $product->get_name();
	$scent_label = 'ginger' === $identity ? 'Gừng' : ( 'oudwood' === $identity ? 'Trầm Hương' : '' );
	if ( $scent_label ) {
		$name .= ' · ' . $scent_label;
	}
	$art = array(
		'serum' => 'phyto', 'keep-thick' => 'keep', 'shampoo' => 'shampoo',
		'conditioner' => 'conditioner', 'duo' => 'duo', 'trio' => 'trio',
	);
	$image = isset( $art[ $group ] ) ? $art[ $group ] : '';
	if ( 'oudwood' === $identity && in_array( $group, array( 'shampoo', 'conditioner' ), true ) ) {
		$image .= '-oud';
	}
	$theme_dir = get_template_directory();
	$image = $image && is_file( $theme_dir . '/assets/images/campaign/' . $image . '.webp' )
		? get_template_directory_uri() . '/assets/images/campaign/' . $image . '.webp' : '';
	$cart_url = '';
	if ( $variation && $scent ) {
		$attributes = $product->get_variation_attributes();
		$cart_url = add_query_arg(
			array_merge( array( 'add-to-cart' => $parent_id, 'variation_id' => $product->get_id(), 'quantity' => 1 ), $attributes ),
			get_permalink( $parent_id )
		);
	} elseif ( $product->is_type( 'simple' ) ) {
		$cart_url = $product->add_to_cart_url();
	}
	return compact( 'sku', 'group', 'variation', 'scent', 'identity', 'name', 'scent_label', 'image', 'url', 'cart_url' );
}
