<?php
defined( 'ABSPATH' ) || exit;

/** WooCommerce has already checked the line. Count shared stock only for FIT components. */
function fit_drawer_components_available( $items, $cart_key, $quantity ) {
	if ( ! function_exists( 'fit_commerce_validate_component_lines' ) ) {
		return true;
	}
	$bundles = fit_commerce_bundle_components();
	$components = fit_commerce_component_skus();
	$lines = array();
	foreach ( $items as $key => $item ) {
		$product = $item['data'];
		$sku = $product->get_sku();
		// A status-only product has no numeric stock. A registered kit still
		// validates all its components, including missing/unmanaged components.
		if ( isset( $bundles[ $sku ] ) || ( in_array( $sku, $components, true ) && $product->managing_stock() && ! $product->backorders_allowed() ) ) {
			$lines[] = array( 'sku' => $sku, 'qty' => $key === $cart_key ? $quantity : (int) $item['quantity'] );
		}
	}
	return ! $lines || fit_commerce_validate_component_lines( $lines, false );
}
