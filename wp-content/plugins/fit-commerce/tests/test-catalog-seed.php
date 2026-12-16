<?php
/** Lightweight standalone checks for FIT catalog prices and the read-only seed plan. */

define( 'ABSPATH', __DIR__ . '/' );
define( 'OBJECT', 'OBJECT' );

class WooCommerce {}

function wc_get_product( $product_id ) {
	return false;
}

function absint( $value ) {
	return abs( (int) $value );
}

function wc_get_product_id_by_sku( $sku ) {
	return 0;
}

function get_page_by_path( $slug, $output, $post_type ) {
	return null;
}

require_once dirname( __DIR__ ) . '/includes/catalog.php';
require_once dirname( __DIR__ ) . '/includes/seed.php';

function fit_test_assert( bool $condition, string $message ): void {
	if ( ! $condition ) {
		throw new RuntimeException( $message );
	}
}

$expected_prices = array(
	'FIT-SH-GIN-250' => array( 535000, 0 ),
	'FIT-SH-OUD-250' => array( 535000, 0 ),
	'FIT-CO-GIN-250' => array( 625000, 0 ),
	'FIT-CO-OUD-250' => array( 625000, 0 ),
	'FIT-KT-250'     => array( 1500000, 0 ),
	'FIT-DUO-GIN'    => array( 1160000, 1100000 ),
	'FIT-DUO-OUD'    => array( 1160000, 1100000 ),
	'FIT-TRIO-GIN'   => array( 2660000, 2400000 ),
	'FIT-TRIO-OUD'   => array( 2660000, 2400000 ),
);
$actual_prices = array();
foreach ( fit_commerce_catalog() as $group ) {
	if ( 'simple' === $group['type'] ) {
		$actual_prices[ $group['sku'] ] = array( $group['regular'], $group['sale'] );
	}
	foreach ( $group['variations'] ?? array() as $sku => $variation ) {
		$actual_prices[ $sku ] = array( $variation['regular'], $variation['sale'] );
	}
}
ksort( $expected_prices );
ksort( $actual_prices );
fit_test_assert( $actual_prices === $expected_prices, 'The nine SKU list/discount price pairs must match the FIT catalog contract.' );

$dry_run = fit_commerce_seed_catalog( false );
fit_test_assert( true === $dry_run['dry_run'], 'Seed defaults to read-only mode.' );
fit_test_assert( 14 === count( $dry_run['created'] ), 'A clean catalog dry-run should plan five parents and nine SKU rows.' );
fit_test_assert( empty( $dry_run['existing'] ) && empty( $dry_run['errors'] ), 'A clean catalog dry-run should report no existing rows or errors.' );

$requirements = fit_commerce_aggregate_requirements(
	array(
		array( 'sku' => 'FIT-DUO-GIN', 'qty' => 2 ),
		array( 'sku' => 'FIT-TRIO-GIN', 'qty' => 1 ),
	)
);
fit_test_assert(
	$requirements === array( 'FIT-CO-GIN-250' => 3, 'FIT-KT-250' => 1, 'FIT-SH-GIN-250' => 3 ),
	'Bundle quantities should expand to the exact component SKU quantities.'
);

fwrite( STDOUT, "FIT catalog and dry-run seed checks passed.\n" );
