<?php
/** FIT product catalog and bundle definitions. */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function fit_commerce_catalog(): array {
	return array(
		'active-shampoo' => array(
			'name'        => 'Dầu gội Active Shampoo',
			'type'        => 'variable',
			'description' => 'Dầu gội Active Shampoo 250 ml. Chọn hương Gừng (Ginger) hoặc Trầm (Oudwood) theo sở thích.',
			'category'    => 'Dầu gội',
			'image'       => 'assets/products/range.webp',
			'attribute'   => 'pa_dong',
			'variations'  => array(
				'FIT-SH-GIN-250' => array( 'term' => 'ginger', 'regular' => 535000, 'sale' => 0 ),
				'FIT-SH-OUD-250' => array( 'term' => 'oudwood', 'regular' => 535000, 'sale' => 0 ),
			),
		),
		'active-conditioner' => array(
			'name'        => 'Dầu xả Active Conditioner',
			'type'        => 'variable',
			'description' => 'Dầu xả Active Conditioner 250 ml. Dùng sau bước gội, có thể chọn cùng dòng Gừng hoặc Trầm.',
			'category'    => 'Dầu xả',
			'image'       => 'assets/products/range.webp',
			'attribute'   => 'pa_dong',
			'variations'  => array(
				'FIT-CO-GIN-250' => array( 'term' => 'ginger', 'regular' => 625000, 'sale' => 0 ),
				'FIT-CO-OUD-250' => array( 'term' => 'oudwood', 'regular' => 625000, 'sale' => 0 ),
			),
		),
		'keep-thick' => array(
			'name'        => 'Serum Phyto Boost',
			'type'        => 'simple',
			'description' => 'Serum Phyto Boost 250 ml. Dùng sau bước gội và xả theo hướng dẫn trên bao bì.',
			'slug'        => 'phyto-boost',
			'legacy_slugs' => array( 'keep-thick', 'fit-keep-thick' ),
			'category'    => 'Serum',
			'image'       => 'assets/products/range.webp',
			'sku'         => 'FIT-KT-250',
			'regular'     => 1500000,
			'sale'        => 0,
		),
		'duo' => array(
			'name'        => 'Bộ gội & xả Active Shampoo + Active Conditioner',
			'type'        => 'variable',
			'description' => 'Bộ đôi gồm Active Shampoo và Active Conditioner cùng dòng, mỗi chai 250 ml. Giá bộ đã giảm 60.000 ₫ so với mua lẻ.',
			'category'    => 'Combo',
			'image'       => 'assets/products/duo.webp',
			'attribute'   => 'pa_dong',
			'bundle'      => true,
			'variations'  => array(
				'FIT-DUO-GIN' => array( 'term' => 'ginger', 'regular' => 1160000, 'sale' => 1100000, 'components' => array( 'FIT-SH-GIN-250' => 1, 'FIT-CO-GIN-250' => 1 ) ),
				'FIT-DUO-OUD' => array( 'term' => 'oudwood', 'regular' => 1160000, 'sale' => 1100000, 'components' => array( 'FIT-SH-OUD-250' => 1, 'FIT-CO-OUD-250' => 1 ) ),
			),
		),
		'trio' => array(
			'name'        => 'Bộ ba chăm sóc tóc FIT',
			'type'        => 'variable',
			'description' => 'Bộ ba gồm dầu gội, dầu xả cùng dòng và serum Phyto Boost; mỗi chai 250 ml. Giá bộ đã giảm 260.000 ₫ so với mua lẻ.',
			'category'    => 'Combo',
			'image'       => 'assets/products/trio.webp',
			'attribute'   => 'pa_dong',
			'bundle'      => true,
			'variations'  => array(
				'FIT-TRIO-GIN' => array( 'term' => 'ginger', 'regular' => 2660000, 'sale' => 2400000, 'components' => array( 'FIT-SH-GIN-250' => 1, 'FIT-CO-GIN-250' => 1, 'FIT-KT-250' => 1 ) ),
				'FIT-TRIO-OUD' => array( 'term' => 'oudwood', 'regular' => 2660000, 'sale' => 2400000, 'components' => array( 'FIT-SH-OUD-250' => 1, 'FIT-CO-OUD-250' => 1, 'FIT-KT-250' => 1 ) ),
			),
		),
	);
}

function fit_commerce_bundle_components(): array {
	$components = array();
	foreach ( fit_commerce_catalog() as $group ) {
		foreach ( $group['variations'] ?? array() as $sku => $variation ) {
			if ( ! empty( $variation['components'] ) ) {
				$components[ $sku ] = $variation['components'];
			}
		}
	}
	return $components;
}

/**
 * Expand cart/order lines into required component quantities.
 *
 * @param array<int,array{sku:string,qty:int|float}> $lines Product lines.
 * @return array<string,int> Quantities by component SKU.
 */
function fit_commerce_aggregate_requirements( array $lines ): array {
	$bundles     = fit_commerce_bundle_components();
	$requirements = array();

	foreach ( $lines as $line ) {
		$sku = isset( $line['sku'] ) ? (string) $line['sku'] : '';
		$qty = isset( $line['qty'] ) ? (int) $line['qty'] : 0;
		if ( '' === $sku || $qty < 1 ) {
			continue;
		}

		$line_components = $bundles[ $sku ] ?? array( $sku => 1 );
		foreach ( $line_components as $component_sku => $units_per_bundle ) {
			$requirements[ $component_sku ] = ( $requirements[ $component_sku ] ?? 0 ) + ( $qty * (int) $units_per_bundle );
		}
	}

	ksort( $requirements );
	return $requirements;
}

/** Calculate the number of sellable bundles from their component stock. */
function fit_commerce_bundle_available_quantity( string $bundle_sku, array $stock_by_sku ): int {
	$components = fit_commerce_bundle_components()[ $bundle_sku ] ?? array();
	if ( empty( $components ) ) {
		return 0;
	}

	$available = null;
	foreach ( $components as $sku => $units_per_bundle ) {
		$per_bundle = max( 1, (int) $units_per_bundle );
		$stock      = max( 0, (int) ( $stock_by_sku[ $sku ] ?? 0 ) );
		$available  = null === $available ? intdiv( $stock, $per_bundle ) : min( $available, intdiv( $stock, $per_bundle ) );
	}

	return max( 0, (int) $available );
}

/** Validate component stock without touching WooCommerce or the database. */
function fit_commerce_requirements_fit_stock( array $requirements, array $stock_by_sku ): bool {
	foreach ( $requirements as $sku => $quantity ) {
		if ( (int) ( $stock_by_sku[ $sku ] ?? 0 ) < (int) $quantity ) {
			return false;
		}
	}
	return true;
}
