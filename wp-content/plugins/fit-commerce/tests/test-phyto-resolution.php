<?php
/** Offline identity and idempotency regressions for the renamed serum. */

define( 'ABSPATH', __DIR__ . '/' );
define( 'OBJECT', 'OBJECT' );
define( 'FIT_COMMERCE_VERSION', 'test' );

class WooCommerce {}

class WC_Product_Simple {
	public $id;
	public $name;
	public $slug;
	public $sku;
	public $regular_price;
	public $stock_quantity;
	public $image_id;
	public $setter_calls = array();

	public function __construct( int $id = 0, array $values = array() ) {
		$this->id              = $id;
		$this->name            = $values['name'] ?? '';
		$this->slug            = $values['slug'] ?? '';
		$this->sku             = $values['sku'] ?? '';
		$this->regular_price   = $values['regular_price'] ?? '';
		$this->stock_quantity  = $values['stock_quantity'] ?? 0;
		$this->image_id        = $values['image_id'] ?? 1;
	}

	public function set_name( $value ): void { $this->setter_calls[] = 'name'; $this->name = $value; }
	public function set_slug( $value ): void { $this->setter_calls[] = 'slug'; $this->slug = $value; }
	public function set_status( $value ): void { $this->setter_calls[] = 'status'; }
	public function set_description( $value ): void { $this->setter_calls[] = 'description'; }
	public function set_sku( $value ): void { $this->setter_calls[] = 'sku'; $this->sku = $value; }
	public function set_regular_price( $value ): void { $this->setter_calls[] = 'regular_price'; $this->regular_price = $value; }
	public function set_sale_price( $value ): void { $this->setter_calls[] = 'sale_price'; }
	public function set_manage_stock( $value ): void { $this->setter_calls[] = 'manage_stock'; }
	public function set_stock_quantity( $value ): void { $this->setter_calls[] = 'stock_quantity'; $this->stock_quantity = $value; }
	public function set_stock_status( $value ): void { $this->setter_calls[] = 'stock_status'; }
	public function set_backorders( $value ): void { $this->setter_calls[] = 'backorders'; }
	public function set_category_ids( $value ): void { $this->setter_calls[] = 'category_ids'; }
	public function update_meta_data( $key, $value ): void { $this->setter_calls[] = 'meta:' . $key; }
	public function get_image_id(): int { return (int) $this->image_id; }
	public function get_sku(): string { return (string) $this->sku; }
	public function get_name(): string { return (string) $this->name; }
	public function is_type( $type ): bool { return 'simple' === $type; }

	public function save(): int {
		if ( ! $this->id ) {
			$this->id = 501;
		}
		$GLOBALS['fit_phyto_save_calls']++;
		$GLOBALS['fit_phyto_products'][ $this->id ] = $this;
		$GLOBALS['fit_phyto_skus'][ $this->sku ]    = $this->id;
		return $this->id;
	}
}

function wc_get_product_id_by_sku( $sku ) {
	return (int) ( $GLOBALS['fit_phyto_skus'][ $sku ] ?? 0 );
}

function wc_get_product( $product_id ) {
	return $GLOBALS['fit_phyto_products'][ (int) $product_id ] ?? false;
}

function get_page_by_path( $slug, $output, $post_type ) {
	$GLOBALS['fit_phyto_path_calls'][] = $slug;
	return $GLOBALS['fit_phyto_posts'][ $slug ] ?? null;
}

function absint( $value ) {
	return abs( (int) $value );
}

function is_wp_error( $value ) {
	return false;
}

function term_exists( $term, $taxonomy ) {
	return 1;
}

require_once dirname( __DIR__ ) . '/includes/catalog.php';
require_once dirname( __DIR__ ) . '/includes/seed.php';

function fit_phyto_assert( bool $condition, string $message ): void {
	if ( ! $condition ) {
		throw new RuntimeException( $message );
	}
}

$GLOBALS['fit_phyto_skus']      = array();
$GLOBALS['fit_phyto_products']  = array();
$GLOBALS['fit_phyto_posts']     = array();
$GLOBALS['fit_phyto_path_calls'] = array();
$GLOBALS['fit_phyto_save_calls'] = 0;

$catalog = fit_commerce_catalog();
fit_phyto_assert( isset( $catalog['keep-thick'] ), 'The stable internal serum catalog key remains available.' );
fit_phyto_assert( 'phyto-boost' === $catalog['keep-thick']['slug'], 'Fresh serum seeds use the current phyto-boost slug.' );
fit_phyto_assert( 'Serum Phyto Boost' === $catalog['keep-thick']['name'], 'The legacy catalog key resolves to the current display name.' );
fit_phyto_assert(
	array( 'keep-thick', 'fit-keep-thick' ) === $catalog['keep-thick']['legacy_slugs'],
	'Both prior serum slugs remain guarded compatibility paths.'
);

$serum = $catalog['keep-thick'];
$plan  = array( 'dry_run' => true, 'created' => array(), 'existing' => array(), 'errors' => array(), 'images' => array() );
fit_commerce_seed_simple_product( 'keep-thick', $serum, false, $plan );
fit_phyto_assert( 2 === count( $plan['created'] ), 'A clean preview plans one current serum product and its stable SKU.' );
fit_phyto_assert( false !== strpos( $plan['created'][0], 'Serum Phyto Boost' ), 'The preview shows the current serum name.' );
fit_phyto_assert( false !== strpos( $plan['created'][1], 'FIT-KT-250' ), 'The preview retains the historical SKU.' );
fit_phyto_assert( empty( $plan['errors'] ), 'A clean current-slug preview has no path conflict.' );

$created = array( 'dry_run' => false, 'created' => array(), 'existing' => array(), 'errors' => array(), 'images' => array() );
fit_commerce_seed_simple_product( 'keep-thick', $serum, true, $created );
$fresh = wc_get_product( 501 );
fit_phyto_assert( $fresh instanceof WC_Product_Simple, 'A fresh seed creates the serum once.' );
fit_phyto_assert( 'phyto-boost' === $fresh->slug, 'The created WooCommerce product receives the current slug.' );
fit_phyto_assert( 'FIT-KT-250' === $fresh->get_sku(), 'The created product keeps the historical SKU.' );
fit_phyto_assert( 1 === $GLOBALS['fit_phyto_save_calls'], 'The first seed makes one product save.' );

$second_seed = array( 'dry_run' => false, 'created' => array(), 'existing' => array(), 'errors' => array(), 'images' => array() );
fit_commerce_seed_simple_product( 'keep-thick', $serum, true, $second_seed );
fit_phyto_assert( empty( $second_seed['created'] ) && empty( $second_seed['errors'] ), 'A repeated seed reuses the product without creating another.' );
fit_phyto_assert( 1 === $GLOBALS['fit_phyto_save_calls'], 'A repeated seed does not save or reset the existing product.' );

$existing = new WC_Product_Simple(
	53,
	array(
		'name'          => 'Serum Phyto Boost',
		'slug'          => 'keep-thick',
		'sku'           => 'FIT-KT-250',
		'regular_price' => '1500000',
		'stock_quantity' => 7,
		'image_id'      => 77,
	)
);
$GLOBALS['fit_phyto_products'] = array( 53 => $existing );
$GLOBALS['fit_phyto_skus']     = array( 'FIT-KT-250' => 53 );
$GLOBALS['fit_phyto_posts']    = array(
	'keep-thick' => (object) array( 'ID' => 53, 'post_status' => 'publish', 'post_type' => 'product' ),
);
$GLOBALS['fit_phyto_path_calls'] = array();
$GLOBALS['fit_phyto_save_calls'] = 0;

$idempotent = array( 'dry_run' => false, 'created' => array(), 'existing' => array(), 'errors' => array(), 'images' => array() );
fit_commerce_seed_simple_product( 'keep-thick', $serum, true, $idempotent );
fit_commerce_seed_simple_product( 'keep-thick', $serum, true, $idempotent );
fit_phyto_assert( empty( $idempotent['created'] ) && empty( $idempotent['errors'] ), 'SKU-first lookup reuses historical product ID 53.' );
fit_phyto_assert( 0 === $GLOBALS['fit_phyto_save_calls'], 'Product ID 53 is never saved or reset.' );
fit_phyto_assert( empty( $existing->setter_calls ), 'Product ID 53 fields, image, price and stock are untouched.' );
fit_phyto_assert( 'keep-thick' === $existing->slug && 7 === $existing->stock_quantity, 'Legacy slug and existing stock remain unchanged.' );
fit_phyto_assert( 6 === count( $GLOBALS['fit_phyto_path_calls'] ), 'A matching SKU can retain its own legacy slug without using that slug as product identity.' );

$GLOBALS['fit_phyto_posts']['phyto-boost'] = (object) array( 'ID' => 902, 'post_status' => 'publish', 'post_type' => 'product' );
$slug_conflict = array( 'dry_run' => false, 'created' => array(), 'existing' => array(), 'errors' => array(), 'images' => array() );
fit_commerce_seed_simple_product( 'keep-thick', $serum, true, $slug_conflict );
fit_phyto_assert( empty( $slug_conflict['created'] ) && 1 === count( $slug_conflict['errors'] ), 'A current slug owned by another product blocks the seed.' );
fit_phyto_assert( 0 === $GLOBALS['fit_phyto_save_calls'] && empty( $existing->setter_calls ), 'A slug collision still leaves product ID 53 untouched.' );

$GLOBALS['fit_phyto_posts'] = array(
	'keep-thick' => (object) array( 'ID' => 53, 'post_status' => 'publish', 'post_type' => 'product' ),
);
$preview_one = fit_commerce_seed_catalog( false );
$preview_two = fit_commerce_seed_catalog( false );
fit_phyto_assert( $preview_one === $preview_two, 'Repeated full catalog previews remain stable.' );
fit_phyto_assert( in_array( 'FIT-KT-250', $preview_one['existing'], true ), 'The full catalog preview recognizes the product 53 SKU.' );
fit_phyto_assert( ! in_array( 'FIT-KT-250 (dự kiến tạo)', $preview_one['created'], true ), 'The full catalog preview never plans a duplicate serum SKU.' );

$GLOBALS['fit_phyto_skus']  = array();
$GLOBALS['fit_phyto_products'] = array();
$GLOBALS['fit_phyto_posts'] = array(
	'fit-keep-thick' => (object) array( 'ID' => 901, 'post_status' => 'publish', 'post_type' => 'product' ),
);
$legacy_conflict = array( 'dry_run' => false, 'created' => array(), 'existing' => array(), 'errors' => array(), 'images' => array() );
fit_commerce_seed_simple_product( 'keep-thick', $serum, true, $legacy_conflict );
fit_phyto_assert( empty( $legacy_conflict['created'] ), 'A legacy slug cannot trigger a duplicate serum product.' );
fit_phyto_assert( 1 === count( $legacy_conflict['errors'] ), 'A legacy path without the stable SKU fails closed for review.' );

fwrite( STDOUT, "FIT Phyto Boost slug, SKU, legacy-path and idempotency checks passed.\n" );
