<?php
/** Product-only search. Use the same visible catalog for the form and results. */
defined( 'ABSPATH' ) || exit;

function fit_is_product_search() {
	return is_search() && 'product' === get_query_var( 'post_type' ) && function_exists( 'wc_get_product' );
}

add_filter( 'template_include', static function ( $template ) {
	return fit_is_product_search() ? FIT_SHOP_DIR . 'templates/product-search.php' : $template;
}, 100 );

add_filter( 'woocommerce_redirect_single_search_result', static function ( $redirect ) {
	return fit_is_product_search() ? false : $redirect;
} );

function fit_search_normalize( $text ) {
	$text = strtolower( remove_accents( $text, 'vi' ) );
	return trim( preg_replace( '/[^a-z0-9]+/', ' ', $text ) );
}

function fit_search_catalog() {
	static $catalog;
	if ( isset( $catalog ) ) {
		return $catalog;
	}
	$catalog = array();
	if ( ! function_exists( 'wc_get_product' ) ) {
		return $catalog;
	}
	require_once FIT_SHOP_DIR . 'inc/edition-catalog.php';
	$aliases = array(
		'shampoo'    => 'daugoi lam sach',
		'conditioner' => 'dauxa duong toc',
		'serum'      => 'phytoboost tinh chat da dau toc rung',
		'keep-thick' => 'serum keepthick tinh chat da dau toc thua rung',
		'duo'        => 'bo doi bo 2 combo duo goi xa',
		'trio'       => 'bo ba bo 3 combo trio goi xa duong',
	);
	// WooCommerce also contains legacy skincare items outside the FIT hair catalog.
	foreach ( fit_shop_contract_catalog() as $group ) {
		foreach ( $group['skus'] as $sku ) {
			$item = fit_shop_exact_product_for_sku( $sku );
			if ( ! $item || 'publish' !== $item->get_status() || ! $item->is_visible() ) {
				continue;
			}
			$parent = fit_shop_product_parent_for_sku( $sku );
			if ( ! $parent || 'publish' !== $parent->get_status() || get_post_field( 'post_password', $parent->get_id() ) ||
				! in_array( $parent->get_catalog_visibility(), array( 'visible', 'search' ), true ) ) {
				continue;
			}
			$data = fit_edition_card_data( $item );
			$terms = array( $data['name'], $data['sku'], '250 ml 250ml', $data['identity'], $aliases[ $data['group'] ] ?? $item->get_name() );
			if ( $data['identity'] ) {
				$terms[] = 'huong';
			}
			$catalog[] = array(
				'id' => $item->get_id(), 'sku' => fit_search_normalize( $data['sku'] ), 'name' => $data['name'], 'url' => $data['url'],
				'image' => $data['image'] ?: wp_get_attachment_image_url( $item->get_image_id(), 'thumbnail' ),
				'price' => html_entity_decode( wp_strip_all_tags( $item->get_price_html() ), ENT_QUOTES, 'UTF-8' ),
				'terms' => fit_search_normalize( implode( ' ', $terms ) ),
			);
		}
	}
	return $catalog;
}

function fit_product_matches( $query ) {
	$query = fit_search_normalize( $query );
	if ( '' === $query ) {
		return array();
	}
	$exact = array_filter( fit_search_catalog(), static function ( $entry ) use ( $query ) {
		return $query === $entry['sku'];
	} );
	if ( $exact ) {
		return $exact;
	}
	$words = array_unique( explode( ' ', $query ) );
	return array_filter( fit_search_catalog(), static function ( $entry ) use ( $words ) {
		foreach ( $words as $word ) {
			if ( false === strpos( ' ' . $entry['terms'], ' ' . $word ) ) {
				return false;
			}
		}
		return true;
	} );
}

add_action( 'rest_api_init', static function () {
	register_rest_route( 'fit/v1', '/catalog-search', array(
		'methods' => 'GET',
		'permission_callback' => '__return_true',
		'callback' => static function () {
			return rest_ensure_response( fit_search_catalog() );
		},
	) );
} );
