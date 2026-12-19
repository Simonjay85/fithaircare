<?php
/** Run with php fit-shop/tests/test-drawer-stock.php. No WordPress or DB writes. */
define( 'ABSPATH', __DIR__ );
require dirname( __DIR__ ) . '/inc/drawer-stock.php';

function fit_commerce_bundle_components() { return array( 'KIT' => array( 'PHYTO' => 1 ) ); }
function fit_commerce_component_skus() { return array( 'PHYTO' ); }
function fit_commerce_validate_component_lines( $lines, $notice ) {
	$used = 0;
	foreach ( $lines as $line ) {
		if ( ! in_array( $line['sku'], array( 'PHYTO','KIT' ), true ) ) {
			throw new RuntimeException( 'Non-component passed to stock validator' );
		}
		$used += $line['qty'];
	}
	return $used <= 3;
}
function drawer_item( $sku, $qty, $managed = false ) {
	$product = new class( $sku, $managed ) {
		public function __construct( private $sku, private $managed ) {}
		public function get_sku() { return $this->sku; }
		public function managing_stock() { return $this->managed; }
		public function backorders_allowed() { return false; }
	};
	return array( 'data' => $product, 'quantity' => $qty );
}
$cart = array( drawer_item( 'PHYTO', 1, true ), drawer_item( 'KEEP', 3 ), drawer_item( 'SHAMPOO', 1 ) );
foreach ( array( array( 1, 2, true ), array( 1, 4, true ), array( 0, 4, false ) ) as [ $key, $qty, $valid ] ) {
	if ( fit_drawer_components_available( $cart, $key, $qty ) !== $valid ) {
		throw new RuntimeException( 'Mixed stock validation failed' );
	}
}
$cart[] = drawer_item( 'KIT', 1 );
if ( ! fit_drawer_components_available( $cart, 3, 2 ) || fit_drawer_components_available( $cart, 3, 3 ) || fit_drawer_components_available( $cart, 0, 3 ) ) {
	throw new RuntimeException( 'Shared kit stock must include singles and the proposed quantity' );
}
echo "PASS drawer stock and shared bundle limits\n";
