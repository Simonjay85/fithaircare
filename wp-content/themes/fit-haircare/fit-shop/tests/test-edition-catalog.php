<?php
/** Standalone checks for the storefront's SKU and destination mapping. */
define( 'ABSPATH', __DIR__ . '/' );
define( 'FIT_SHOP_DIR', dirname( __DIR__ ) . '/' );
function get_template_directory() { return dirname( FIT_SHOP_DIR ); }
function get_template_directory_uri() { return 'https://example.test/theme'; }
function get_permalink( $id ) { return 'https://example.test/product/' . $id . '/'; }
function wc_get_product_id_by_sku( $sku ) { return $GLOBALS['sku_ids'][ $sku ] ?? 0; }
function wc_get_product( $id ) { return $GLOBALS['products'][ $id ] ?? false; }
function add_query_arg( $args, $url ) { return $url . '?' . http_build_query( $args ); }
class Edition_Test_Product {
	private $id;
	private $sku;
	public function __construct( $id, $sku ) { $this->id = $id; $this->sku = $sku; }
	public function get_id() { return $this->id; }
	public function get_sku() { return $this->sku; }
	public function get_name() { return $this->sku; }
	public function is_type( $type ) { return 'simple' === $type; }
	public function is_visible() { return true; }
	public function add_to_cart_url() { return 'https://example.test/?add-to-cart=' . $this->id; }
}
require FIT_SHOP_DIR . 'inc/catalog.php';
require FIT_SHOP_DIR . 'inc/edition-catalog.php';
$cases = array(
	'FIT-AS-O' => array( 'shampoo', 'oudwood' ),
	'FIT-AC-G' => array( 'conditioner', 'ginger' ),
	'FIT-CH2-G' => array( 'duo', 'ginger' ),
	'FIT-CH3-O' => array( 'trio', 'oudwood' ),
	'FIT-KT-250' => array( 'serum', '' ),
	'FIT-KT' => array( 'keep-thick', '' ),
	'FIT-SH-GIN-250' => array( 'shampoo', 'ginger' ),
	'FIT-SH-OUD-250' => array( 'shampoo', 'oudwood' ),
	'FIT-CO-GIN-250' => array( 'conditioner', 'ginger' ),
	'FIT-CO-OUD-250' => array( 'conditioner', 'oudwood' ),
	'FIT-DUO-GIN' => array( 'duo', 'ginger' ),
	'FIT-DUO-OUD' => array( 'duo', 'oudwood' ),
	'FIT-TRIO-GIN' => array( 'trio', 'ginger' ),
	'FIT-TRIO-OUD' => array( 'trio', 'oudwood' ),
	'FIT-AS-G' => array( 'shampoo', 'ginger' ),
	'FIT-AC-O' => array( 'conditioner', 'oudwood' ),
	'FIT-CH2-O' => array( 'duo', 'oudwood' ),
	'FIT-CH3-G' => array( 'trio', 'ginger' ),
);
foreach ( $cases as $sku => $expected ) {
	$id = count( $GLOBALS['products'] ?? array() ) + 1;
	$GLOBALS['products'][ $id ] = new Edition_Test_Product( $id, $sku );
	$GLOBALS['sku_ids'][ $sku ] = $id;
}
foreach ( $cases as $sku => $expected ) {
	$product = wc_get_product( wc_get_product_id_by_sku( $sku ) );
	$data = fit_edition_card_data( $product );
	if ( $expected[0] !== $data['group'] || $expected[1] !== $data['identity'] ||
		get_permalink( $product->get_id() ) !== $data['url'] ||
		$product->add_to_cart_url() !== $data['cart_url'] || $sku !== $data['sku'] ||
		1 !== count( fit_edition_card_products( $product ) ) ) {
		throw new RuntimeException( 'Incorrect storefront mapping for ' . $sku . ': ' . json_encode( $data ) );
	}
	echo "PASS $sku\n";
}

foreach ( array( 'dau-goi' => 'shampoo', 'dau-xa' => 'conditioner' ) as $filter => $group ) {
	$ids = fit_shop_filter_product_ids( $filter );
	foreach ( $cases as $sku => $expected ) {
		if ( in_array( wc_get_product_id_by_sku( $sku ), $ids, true ) !== ( $group === $expected[0] ) ) {
			throw new RuntimeException( 'Incorrect category for ' . $sku );
		}
	}
	echo "PASS category $filter without taxonomy terms\n";
}
