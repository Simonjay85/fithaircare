<?php
/** Standalone checks for refund and cancellation stock reconciliation. */

define( 'ABSPATH', __DIR__ . '/' );
require_once dirname( __DIR__ ) . '/includes/catalog.php';
require_once dirname( __DIR__ ) . '/includes/stock.php';

function fit_stock_test_assert( bool $condition, string $message ): void {
	if ( ! $condition ) {
		throw new RuntimeException( $message );
	}
}

$reduced = fit_commerce_aggregate_requirements( array( array( 'sku' => 'FIT-TRIO-GIN', 'qty' => 2 ) ) );
$one_refund = fit_commerce_aggregate_requirements( array( array( 'sku' => 'FIT-TRIO-GIN', 'qty' => 1 ) ) );
$remaining = fit_commerce_remaining_component_stock( $reduced, $one_refund );
fit_stock_test_assert(
	$remaining === array( 'FIT-CO-GIN-250' => 1, 'FIT-KT-250' => 1, 'FIT-SH-GIN-250' => 1 ),
	'After refunding and restocking one of two Trio units, cancellation must restore only one unit of each component.'
);
fit_stock_test_assert(
	fit_commerce_cap_component_restock(
		array( 'FIT-CO-GIN-250' => 2, 'FIT-KT-250' => 2, 'FIT-SH-GIN-250' => 2 ),
		$remaining
	) === array( 'FIT-CO-GIN-250' => 1, 'FIT-KT-250' => 1, 'FIT-SH-GIN-250' => 1 ),
	'A repeated or oversized partial refund cannot restock more component units than the order still has outstanding.'
);
$stock_after_reduce = array();
$stock_after_refund = array();
$stock_after_cancel = array();
foreach ( $reduced as $sku => $quantity ) {
	$stock_after_reduce[ $sku ] = 12 - $quantity;
	$stock_after_refund[ $sku ] = $stock_after_reduce[ $sku ] + $one_refund[ $sku ];
	$stock_after_cancel[ $sku ] = $stock_after_refund[ $sku ] + $remaining[ $sku ];
}
fit_stock_test_assert( array_values( array_unique( $stock_after_reduce ) ) === array( 10 ), 'Two Trio units reduce each component from 12 to 10.' );
fit_stock_test_assert( array_values( array_unique( $stock_after_refund ) ) === array( 11 ), 'Restocking one refunded Trio unit moves each component from 10 to 11.' );
fit_stock_test_assert( array_values( array_unique( $stock_after_cancel ) ) === array( 12 ), 'Cancelling after the partial refund returns each component to 12, not above it.' );

$second_refund = array();
foreach ( $one_refund as $sku => $quantity ) {
	$second_refund[ $sku ] = $quantity;
}
$two_refunds_total = array();
foreach ( $one_refund as $sku => $quantity ) {
	$two_refunds_total[ $sku ] = $quantity + $second_refund[ $sku ];
}
fit_stock_test_assert(
	empty( fit_commerce_remaining_component_stock( $reduced, $two_refunds_total ) ),
	'Multiple successful refund restocks covering the full order leave nothing for cancellation to restore.'
);
fit_stock_test_assert(
	empty( fit_commerce_cap_component_restock( $one_refund, fit_commerce_remaining_component_stock( $reduced, $two_refunds_total ) ) ),
	'Replaying a refund or refund hook after a full return must not restock components twice.'
);

$after_partial_cancel = array();
foreach ( $one_refund as $sku => $quantity ) {
	$after_partial_cancel[ $sku ] = $quantity + $remaining[ $sku ];
}
fit_stock_test_assert(
	empty( fit_commerce_remaining_component_stock( $reduced, $after_partial_cancel ) ),
	'A completed remainder restore makes subsequent cancellation callbacks idempotent.'
);

fwrite( STDOUT, "FIT stock refund/cancellation reconciliation checks passed.\n" );
