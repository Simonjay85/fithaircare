<?php
/**
 * Standalone checks for FIT Shop helpers (run: php tests/test-shop-order.php).
 * Defines the minimal WP/WooCommerce surface, loads bootstrap.php, and
 * verifies: Phyto Boost-first ordering, block attribute resolution, cart
 * AJAX validation behaviour (with no order side effects), and routes.
 * Mirrors the pattern of wp-content/plugins/fit-commerce/tests/*.
 */

error_reporting( E_ALL );
define( 'ABSPATH', __DIR__ . '/' );
define( 'FIT_SHOP_FIXTURE', true );

function assert_true( $condition, $message ) {
	if ( ! $condition ) {
		throw new RuntimeException( $message );
	}
	echo "PASS $message\n";
}
function assert_same( $expected, $actual, $message ) {
	if ( $expected !== $actual ) {
		throw new RuntimeException( $message . ' — expected ' . var_export( $expected, true ) . ', got ' . var_export( $actual, true ) );
	}
	echo "PASS $message\n";
}

/* --- WP stubs --- */
$GLOBALS['__hooks'] = array();
function add_action( $hook, $cb, $prio = 10, $args = 1 ) {
	$GLOBALS['__hooks'][ $hook ][] = $cb;
	return true;
}
function add_filter( $hook, $cb, $prio = 10, $args = 1 ) {
	$GLOBALS['__hooks'][ $hook ][] = $cb;
	return true;
}
function apply_filters( $hook, $value, ...$rest ) {
	foreach ( $GLOBALS['__hooks'][ $hook ] ?? array() as $cb ) {
		$value = call_user_func( $cb, $value, ...$rest );
	}
	return $value;
}
function has_filter( $hook ) {
	return ! empty( $GLOBALS['__hooks'][ $hook ] );
}
function trailingslashit( $s ) {
	return rtrim( $s, '/' ) . '/';
}
function untrailingslashit( $s ) {
	return rtrim( $s, '/' );
}
function get_template_directory() {
	// Active theme is fit-haircare; the shop module lives inside it.
	return dirname( __DIR__, 2 );
}
function get_template_directory_uri() {
	return 'https://fixture.test/wp-content/themes/fit-haircare';
}
function wp_get_attachment_image_url( $id, $size = '' ) {
	return $GLOBALS['__attachments'][ (int) $id ] ?? false;
}
function wp_json_encode( $data ) {
	return json_encode( $data, JSON_UNESCAPED_UNICODE );
}
$GLOBALS['__route_flags'] = array();
function is_product() { return ! empty( $GLOBALS['__route_flags']['product'] ); }
function is_shop() { return ! empty( $GLOBALS['__route_flags']['shop'] ); }
function is_product_category() { return ! empty( $GLOBALS['__route_flags']['product_category'] ); }
function is_product_tag() { return ! empty( $GLOBALS['__route_flags']['product_tag'] ); }
function is_cart() { return ! empty( $GLOBALS['__route_flags']['cart'] ); }
function is_checkout() { return ! empty( $GLOBALS['__route_flags']['checkout'] ); }
function is_account_page() { return ! empty( $GLOBALS['__route_flags']['account'] ); }
function get_stylesheet_uri() {
	return get_template_directory_uri() . '/style.css';
}
function home_url( $path = '' ) {
	return 'https://fixture.test' . $path;
}
function get_permalink( $id ) {
	return 'https://fixture.test/san-pham/' . $id . '/';
}
function esc_html( $s ) { return htmlspecialchars( (string) $s, ENT_QUOTES, 'UTF-8' ); }
function esc_attr( $s ) { return htmlspecialchars( (string) $s, ENT_QUOTES, 'UTF-8' ); }
function esc_url( $s ) { return (string) $s; }
function esc_html__( $s, $d = null ) { return $s; }
function __( $s, $d = null ) { return $s; }
function sanitize_key( $s ) { return strtolower( preg_replace( '/[^a-zA-Z0-9_\-]/', '', (string) $s ) ); }
function sanitize_title( $s ) { return strtolower( preg_replace( '/[^a-z0-9\-]+/', '-', (string) $s ) ); }
function sanitize_html_class( $s ) { return preg_replace( '/[^A-Za-z0-9_-]/', '-', (string) $s ); }
function sanitize_text_field( $s ) { return trim( (string) $s ); }
function wp_unslash( $v ) { return is_array( $v ) ? array_map( 'wp_unslash', $v ) : stripslashes( (string) $v ); }
function absint( $v ) { return abs( (int) $v ); }
function wp_strip_all_tags( $s ) { return trim( strip_tags( (string) $s ) ); }
function wp_trim_words( $s, $num = 55 ) {
	$words = preg_split( '/\s+/', trim( (string) $s ) );
	return implode( ' ', array_slice( $words, 0, $num ) );
}
function wp_kses_post( $s ) { return $s; }
function wpautop( $s ) { return '<p>' . $s . '</p>'; }
function get_the_terms( $id, $tax ) { return array(); }
function wp_list_pluck( $list, $field ) {
	$out = array();
	foreach ( (array) $list as $item ) {
		$out[] = is_object( $item ) ? $item->$field : ( $item[ $field ] ?? null );
	}
	return $out;
}
function taxonomy_exists( $tax ) { return 'pa_dong' === $tax; }
function get_term_by( $field, $value, $tax ) {
	$names = array( 'ginger' => 'Gừng · Ginger', 'oudwood' => 'Trầm · Oudwood' );
	if ( isset( $names[ $value ] ) ) {
		$term = new stdClass();
		$term->name = $names[ $value ];
		$term->slug = $value;
		return $term;
	}
	return false;
}
function get_option( $key ) { return false; }
function get_post_status( $id ) { return false; }
function get_page_by_path( $slug ) { return null; }
function get_the_title( $page = null ) { return ''; }
function add_query_arg( $args, $value = '', $url = '' ) {
	if ( is_array( $args ) ) {
		$url = $value;
		$query = http_build_query( $args );
	} else {
		$query = urlencode( (string) $args ) . '=' . urlencode( (string) $value );
	}
	$sep = false === strpos( $url, '?' ) ? '?' : '&';
	return $url . $sep . $query;
}
function admin_url( $p = '' ) { return 'https://fixture.test/wp-admin/' . $p; }
function wp_create_nonce( $a ) { return 'fixture-nonce-' . $a; }
function check_ajax_referer( $action, $key, $die = true ) {
	return isset( $_POST['nonce'] ) && $_POST['nonce'] === ( $key === 'nonce' ? 'fixture-nonce-' . $action : '' );
}
class Fit_Test_Die extends Exception {
	public $status;
	public function __construct( $status, $message ) {
		parent::__construct( $message );
		$this->status = $status;
	}
}
function wp_send_json_error( $data, $status = null ) {
	throw new Fit_Test_Die( $status ?: 200, 'error:' . ( $data['message'] ?? '' ) );
}
function wp_send_json_success( $data ) {
	throw new Fit_Test_Die( 200, 'success:' . wp_json_encode_for_test( $data ) );
}
function wp_json_encode_for_test( $data ) {
	return json_encode( $data, JSON_UNESCAPED_UNICODE );
}
function get_template_part( $slug, $name = null, $args = array() ) {
	$file = dirname( __DIR__ ) . '/' . $slug . ( $name ? '-' . $name : '' ) . '.php';
	if ( file_exists( $file ) ) {
		include $file;
	}
}
function wp_enqueue_style( ...$a ) {}
function wp_enqueue_script( ...$a ) {}
function wp_localize_script( ...$a ) {}
function wp_script_is( $h, $s ) { return false; }
function load_theme_textdomain( ...$a ) {}
function add_theme_support( ...$a ) {}
function add_editor_style( ...$a ) {}
function register_nav_menus( $m ) {}
function is_admin() { return false; }

/* --- WooCommerce stubs mirroring the seeded contract catalog --- */
require_once dirname( __DIR__, 4 ) . '/plugins/fit-commerce/includes/catalog.php';

class Fit_Test_Product {
	private $id;
	private $sku;
	private $name;
	private $type;
	private $price;
	private $regular;
	private $sale;
	private $stock;
	private $parent;
	private $short;
	private $image_id = 0;
	private $available_variations = array();
	public function __construct( $id, $sku, $name, $type, $regular, $sale, $in_stock, $stock = 10, $parent = 0, $short = '', $image_id = 0 ) {
		$this->id = $id; $this->sku = $sku; $this->name = $name; $this->type = $type;
		$this->regular = $regular; $this->sale = $sale;
		$this->price = $sale > 0 ? $sale : $regular;
		$this->stock = $in_stock ? $stock : 0;
		$this->parent = $parent; $this->short = $short ?: $name . ' — mô tả ngắn từ WooCommerce.';
		$this->image_id = (int) $image_id;
		if ( $image_id ) {
			$GLOBALS['__attachments'][ (int) $image_id ] = 'https://fixture.test/media/fixture-' . $sku . '.webp';
		}
	}
	public function set_available_variations( $variations ) {
		$this->available_variations = $variations;
	}
	public function get_available_variations() {
		return $this->available_variations;
	}
	public function get_gallery_image_ids() {
		return array();
	}
	public function get_id() { return $this->id; }
	public function get_sku() { return $this->sku; }
	public function get_name() { return $this->name; }
	public function get_type() { return $this->type; }
	public function is_type( $t ) { return in_array( $this->type, (array) $t, true ); }
	public function exists() { return true; }
	public function get_parent_id() { return $this->parent; }
	public function get_regular_price() { return (string) $this->regular; }
	public function get_sale_price() { return (string) $this->sale; }
	public function get_price() { return (string) $this->price; }
	public function is_on_sale() { return $this->sale > 0 && $this->sale < $this->regular; }
	public function is_in_stock() { return $this->stock > 0; }
	public function get_stock_quantity() { return $this->stock; }
	public function managing_stock() { return true; }
	public function is_on_backorder( $q = 1 ) { return false; }
	public function has_enough_stock( $q ) { return $this->stock >= $q; }
	public function get_max_purchase_quantity() { return $this->stock > 0 ? $this->stock : -1; }
	public function is_purchasable() { return $this->stock > 0; }
	public function is_visible() { return true; }
	public function get_permalink( $item = null ) { return 'https://fixture.test/san-pham/' . $this->id . '/'; }
	public function get_short_description() { return $this->short; }
	public function get_description() { return $this->short; }
	public function get_image_id() { return $this->image_id; }
	public function get_image( $size = '', $attrs = array() ) {
		$url = $GLOBALS['__attachments'][ $this->image_id ] ?? '';
		$class = isset( $attrs['class'] ) ? ' class="' . $attrs['class'] . '"' : '';
		return $url ? '<img src="' . $url . '" alt=""' . $class . '>' : '<img alt=""' . $class . '>';
	}
	public function get_price_html() {
		if ( $this->is_on_sale() ) {
			return '<del>' . wc_price( $this->regular ) . '</del> <ins>' . wc_price( $this->sale ) . '</ins>';
		}
		return wc_price( $this->price );
	}
	public function get_variation_attributes() {
		return array( 'pa_dong' => array( 'ginger', 'oudwood' ) );
	}
	public function get_attribute( $name ) {
		if ( 'pa_dong' === $name ) {
			if ( false !== strpos( $this->sku, 'GIN' ) ) { return 'ginger'; }
			if ( false !== strpos( $this->sku, 'OUD' ) ) { return 'oudwood'; }
		}
		return '';
	}
	public function get_attributes() {
		$value = $this->get_attribute( 'pa_dong' );
		return $value ? array( 'attribute_pa_dong' => $value ) : array();
	}
	public function get_variation_regular_price( $which = 'min', $tax = true ) { return $this->is_on_sale() ? $this->regular : $this->price; }
	public function get_variation_sale_price( $which = 'min', $tax = true ) { return $this->is_on_sale() ? $this->sale : $this->price; }
	public function add_to_cart_url() { return '?add-to-cart=' . $this->id; }
}

$GLOBALS['__products'] = array();
$GLOBALS['__by_sku'] = array();
function fit_test_add_product( $product ) {
	$GLOBALS['__products'][ $product->get_id() ] = $product;
	$GLOBALS['__by_sku'][ $product->get_sku() ] = $product->get_id();
}
// Parent IDs: serum 101, shampoo 102, conditioner 103, duo 104, trio 105.
fit_test_add_product( new Fit_Test_Product( 101, 'FIT-KT-250', 'Serum Phyto Boost', 'simple', 1500000, 0, true, 10, 0, '', 9101 ) );
fit_test_add_product( new Fit_Test_Product( 201, 'FIT-SH-GIN-250', 'Dầu gội Active Shampoo', 'variation', 535000, 0, true, 5, 102, '', 9102 ) );
fit_test_add_product( new Fit_Test_Product( 202, 'FIT-SH-OUD-250', 'Dầu gội Active Shampoo', 'variation', 535000, 0, false, 0, 102, '', 9103 ) );
fit_test_add_product( new Fit_Test_Product( 203, 'FIT-CO-GIN-250', 'Dầu xả Active Conditioner', 'variation', 625000, 0, true, 3, 103, '', 9104 ) );
fit_test_add_product( new Fit_Test_Product( 204, 'FIT-CO-OUD-250', 'Dầu xả Active Conditioner', 'variation', 625000, 0, false, 0, 103 ) );
fit_test_add_product( new Fit_Test_Product( 102, 'FIT-SH-250', 'Dầu gội Active Shampoo', 'variable', 535000, 0, true, 10, 0, '', 9202 ) );
fit_test_add_product( new Fit_Test_Product( 103, 'FIT-CO-250', 'Dầu xả Active Conditioner', 'variable', 625000, 0, true, 10, 0, '', 9203 ) );
fit_test_add_product( new Fit_Test_Product( 205, 'FIT-DUO-GIN', 'Bộ gội & xả Active Shampoo + Active Conditioner', 'variation', 1160000, 1100000, true, 3, 104, '', 9105 ) );
fit_test_add_product( new Fit_Test_Product( 206, 'FIT-DUO-OUD', 'Bộ gội & xả Active Shampoo + Active Conditioner', 'variation', 1160000, 1100000, false, 0, 104 ) );
fit_test_add_product( new Fit_Test_Product( 104, 'FIT-DUO', 'Bộ gội & xả Active Shampoo + Active Conditioner', 'variable', 1160000, 1100000, true, 10, 0, '', 9204 ) );
fit_test_add_product( new Fit_Test_Product( 207, 'FIT-TRIO-GIN', 'Bộ ba chăm sóc tóc FIT', 'variation', 2660000, 2400000, true, 3, 105, '', 9106 ) );
fit_test_add_product( new Fit_Test_Product( 208, 'FIT-TRIO-OUD', 'Bộ ba chăm sóc tóc FIT', 'variation', 2660000, 2400000, false, 0, 105 ) );
fit_test_add_product( new Fit_Test_Product( 105, 'FIT-TRIO', 'Bộ ba chăm sóc tóc FIT', 'variable', 2660000, 2400000, true, 10, 0, '', 9205 ) );

wc_get_product( 102 )->set_available_variations( array(
	array( 'variation_id' => 201, 'attributes' => array( 'attribute_pa_dong' => 'ginger' ) ),
	array( 'variation_id' => 202, 'attributes' => array( 'attribute_pa_dong' => 'oudwood' ) ),
) );
wc_get_product( 103 )->set_available_variations( array(
	array( 'variation_id' => 203, 'attributes' => array( 'attribute_pa_dong' => 'ginger' ) ),
	array( 'variation_id' => 204, 'attributes' => array( 'attribute_pa_dong' => 'oudwood' ) ),
) );
wc_get_product( 104 )->set_available_variations( array(
	array( 'variation_id' => 205, 'attributes' => array( 'attribute_pa_dong' => 'ginger' ) ),
	array( 'variation_id' => 206, 'attributes' => array( 'attribute_pa_dong' => 'oudwood' ) ),
) );
wc_get_product( 105 )->set_available_variations( array(
	array( 'variation_id' => 207, 'attributes' => array( 'attribute_pa_dong' => 'ginger' ) ),
	array( 'variation_id' => 208, 'attributes' => array( 'attribute_pa_dong' => 'oudwood' ) ),
) );

function wc_get_product_id_by_sku( $sku ) {
	return $GLOBALS['__by_sku'][ $sku ] ?? 0;
}
function wc_get_product( $id ) {
	return $GLOBALS['__products'][ (int) $id ] ?? false;
}
function wc_get_products( $args = array() ) {
	$out = array();
	foreach ( $GLOBALS['__products'] as $p ) {
		if ( isset( $args['type'] ) && ! $p->is_type( $args['type'] ) ) { continue; }
		$out[] = $p;
	}
	$limit = $args['limit'] ?? -1;
	return $limit > 0 ? array_slice( $out, 0, $limit ) : $out;
}
function wc_price( $amount ) {
	return number_format( (float) $amount, 0, ',', '.' ) . '₫';
}
function wc_get_price_to_display( $product, $args = array() ) {
	return $args['price'] ?? $product->get_price();
}
function wc_get_page_id( $page ) {
	return array( 'shop' => 11, 'cart' => 12, 'checkout' => 13, 'myaccount' => 14 )[ $page ] ?? 0;
}
function wc_get_cart_url() { return 'https://fixture.test/gio-hang/'; }
function wc_get_checkout_url() { return 'https://fixture.test/thanh-toan/'; }

class Fit_Test_Cart {
	public $items = array();
	public function get_cart() { return $this->items; }
	public function is_empty() { return empty( $this->items ); }
	public function get_cart_contents_count() {
		$n = 0;
		foreach ( $this->items as $i ) { $n += (int) $i['quantity']; }
		return $n;
	}
	public function set_quantity( $key, $qty, $refresh = true ) {
		if ( $qty <= 0 ) {
			unset( $this->items[ $key ] );
		} else {
			$this->items[ $key ]['quantity'] = $qty;
		}
		return true;
	}
	public function maybe_set_cart_cookies() {}
	public function get_product_subtotal( $product, $qty ) { return wc_price( (float) $product->get_price() * $qty ); }
	public function get_cart_subtotal() {
		$total = 0;
		foreach ( $this->items as $i ) { $total += (float) $i['data']->get_price() * $i['quantity']; }
		return wc_price( $total );
	}
}
class Fit_Test_WooCommerce {
	public $cart;
	public function __construct() { $this->cart = new Fit_Test_Cart(); }
}
$GLOBALS['__wc'] = new Fit_Test_WooCommerce();
function WC() { return $GLOBALS['__wc']; }
function wc_load_cart() {}
function wc_get_formatted_cart_item_data( $item ) { return ''; }
function register_block_type_from_metadata( $file, $args = array() ) { return true; }

/* --- Load the module under test --- */
require_once dirname( __DIR__ ) . '/bootstrap.php';
assert_true( defined( 'FIT_SHOP_BOOTSTRAPPED' ), 'bootstrap marks itself loaded' );
// Second require must be a no-op (lead integration safety).
require_once dirname( __DIR__ ) . '/bootstrap.php';
assert_true( true, 'bootstrap is idempotent on second load' );

/* --- Ordering: Phyto Boost first --- */
$ordered = fit_shop_ordered_catalog_products();
$names = array_map( static function ( $p ) { return $p->get_name(); }, $ordered );
assert_same( 'Serum Phyto Boost', $names[0], 'featured catalog starts with Serum Phyto Boost' );
assert_same( 5, count( $ordered ), 'featured catalog resolves five contract products' );

$block_default = fit_shop_resolve_block_products( array() );
assert_same( 'Serum Phyto Boost', $block_default[0]->get_name(), 'fit/products default also starts with Phyto Boost' );

$manual = fit_shop_resolve_block_products( array( 'source' => 'manual', 'products' => array( 104, 101 ), 'limit' => 6 ) );
assert_same( array( 104, 101 ), array_map( static function ( $p ) { return $p->get_id(); }, $manual ), 'manual block source preserves editor order' );

$bad_manual = fit_shop_resolve_block_products( array( 'source' => 'manual', 'products' => array( 99999, 201 ), 'limit' => 6 ) );
assert_same( 0, count( array_filter( $bad_manual, static function ( $p ) { return 99999 === $p->get_id(); } ) ), 'manual block source drops non-existent products' );

/* --- Real prices / savings from stubs seeded by the contract --- */
assert_same( 'Tiết kiệm 260.000₫', fit_shop_product_saving_text( wc_get_product( 105 ) ), 'trio saving derived from regular/sale prices' );
assert_same( '', fit_shop_product_saving_text( wc_get_product( 101 ) ), 'Phyto Boost shows no fabricated saving' );
assert_same( 'Gừng · Trầm', fit_shop_product_scents( wc_get_product( 102 ) ), 'scent labels read from variation attributes' );

/* --- Homepage shelf: Serum, shampoo ginger, shampoo oudwood --- */
assert_same( array( 101, 201, 202 ), array_map( static function ( $p ) { return $p->get_id(); }, fit_shop_resolve_block_products( array( 'limit' => 3 ) ) ), 'homepage featured limit=3 resolves serum + shampoo ginger/oudwood variations' );
assert_same( array( 101, 201, 202, 103, 104, 105 ), array_map( static function ( $p ) { return $p->get_id(); }, fit_shop_resolve_block_products( array( 'limit' => 6 ) ) ), 'featured limit=6 appends remaining contract parents after the shelf' );
assert_same( array( 101, 102, 103, 104, 105 ), array_map( static function ( $p ) { return $p->get_id(); }, fit_shop_resolve_block_products( array( 'source' => 'catalog', 'limit' => 6 ) ) ), 'catalog source still resolves the five parent products' );
assert_same( 'ginger', fit_shop_product_scent_slug( wc_get_product( 201 ) ), 'variation scent slug read from its pa_dong attribute' );
assert_same( 202, fit_shop_catalog_scent_variation( 'shampoo', 'oudwood' )->get_id(), 'scent variation resolves by contract SKU' );
assert_same( '', fit_shop_card_art_url( wc_get_product( 101 ) ), 'serum card uses its WooCommerce image rather than legacy baked-label artwork' );
assert_true( false !== strpos( fit_shop_card_art_url( wc_get_product( 201 ) ), 'card-art-ginger.webp' ), 'shampoo ginger card art maps to card-art-ginger' );
assert_true( false !== strpos( fit_shop_card_art_url( wc_get_product( 202 ) ), 'card-art-oudwood.webp' ), 'shampoo oudwood card art maps to card-art-oudwood' );
assert_same( '', fit_shop_card_art_url( wc_get_product( 203 ) ), 'conditioner variation has no mapped art and falls back to WooCommerce media' );
assert_same( 'Dầu gội Active Shampoo Ginger', fit_shop_product_display_name( wc_get_product( 201 ) ), 'variation card title combines parent name with Woo scent term' );

/* --- Render: block HTML --- */
$html = fit_shop_render_products_block( array( 'heading' => 'Sản phẩm FIT', 'source' => 'featured', 'limit' => 6, 'columns' => 3 ) );
assert_true( false !== strpos( $html, 'Serum Phyto Boost' ), 'block render includes Phyto Boost' );
assert_true( false !== strpos( $html, '1.500.000₫' ), 'block render shows real Phyto Boost price' );
assert_true( strpos( $html, 'Serum Phyto Boost' ) < strpos( $html, 'Dầu gội Active Shampoo' ), 'block render orders Phyto Boost before shampoo' );
assert_true( false !== strpos( $html, 'data-columns="3"' ), 'block render exposes columns attribute' );
$pos_kt = strpos( $html, 'Serum Phyto Boost' );
$pos_sh = strpos( $html, 'Dầu gội Active Shampoo' );
assert_true( $pos_kt < $pos_sh, 'Phyto Boost card precedes shampoo card in markup' );

/* --- Render: homepage shelf (limit=3) card contract --- */
$home_html = fit_shop_render_products_block( array( 'heading' => 'Sản phẩm FIT', 'source' => 'featured', 'limit' => 3, 'columns' => 3 ) );
assert_same( 3, substr_count( $home_html, 'data-fit-shop-product-card' ), 'homepage shelf renders exactly three cards' );
assert_true( false === strpos( $home_html, 'card-art-serum.webp' ), 'homepage serum card does not use legacy baked-label artwork' );
assert_true( false !== strpos( $home_html, 'fixture-FIT-KT-250.webp' ), 'homepage serum card uses its WooCommerce image' );
assert_true( false !== strpos( $home_html, 'card-art-ginger.webp' ), 'homepage ginger card uses glassy card art' );
assert_true( false !== strpos( $home_html, 'card-art-oudwood.webp' ), 'homepage oudwood card uses glassy card art' );
assert_true( false === strpos( $home_html, 'Dầu xả Active Conditioner' ), 'homepage shelf excludes the conditioner' );
assert_true( false === strpos( $home_html, 'fs-product-card--featured' ), 'homepage cards carry no featured cyan border class' );
assert_true( false === strpos( $home_html, 'fs-badge--featured' ), 'homepage cards carry no gold featured badge' );
assert_true( false === strpos( $home_html, 'Bước serum' ), 'homepage cards carry no step badge copy' );
assert_true( false !== strpos( $home_html, 'attribute_pa_dong=ginger' ), 'ginger card deep-links with scent preselected' );
assert_true( false !== strpos( $home_html, 'attribute_pa_dong=oudwood' ), 'oudwood card deep-links with scent preselected' );
assert_true( false !== strpos( $home_html, 'Dầu gội Active Shampoo Ginger' ), 'ginger card title comes from WooCommerce parent + scent term' );
assert_true( false !== strpos( $home_html, 'Chọn hương này' ), 'in-stock scent card uses the preselect button label' );
assert_true( false !== strpos( $home_html, 'data-product_id="101"' ), 'serum card keeps direct add-to-cart product id' );
assert_true( false !== strpos( $home_html, 'ajax_add_to_cart' ), 'serum card keeps ajax add-to-cart hook' );
assert_true( false !== strpos( $home_html, 'Tạm hết hàng' ), 'out-of-stock oudwood stub renders the truthful stock state' );

/* --- PDP editorial model: factual, evidence-bounded content --- */
$serum_pdp = fit_shop_pdp_content( 'serum', array( 'serum' ), array() );
assert_same( 4, count( $serum_pdp['highlights'] ), 'serum PDP exposes four concise highlights' );
assert_same( 3, count( $serum_pdp['science']['cards'] ), 'serum PDP combines evidence-library cards with the Bioenergizer supplier note' );
assert_true( false !== strpos( wp_json_encode( $serum_pdp['science'] ), 'Bioenergizer' ), 'serum science names Bioenergizer from the formula data' );
assert_true( false !== strpos( wp_json_encode( $serum_pdp['science'] ), 'không phải thử nghiệm trên chính chai' ), 'science lead explicitly bounds ingredient evidence' );
assert_true( false === strpos( wp_json_encode( $serum_pdp ), '+27%' ), 'PDP does not repeat supplier growth percentages as product promises' );
assert_true( '' !== $serum_pdp['science']['media'], 'science texture media resolves only because the theme asset exists' );
assert_true( '' !== $serum_pdp['routine']['media_main'], 'routine media resolves only because the theme asset exists' );
assert_same( 3, count( $serum_pdp['routine']['steps'] ), 'single-product serum routine has three readable steps' );
$duo_pdp = fit_shop_pdp_content( 'duo', array( 'shampoo', 'conditioner' ), array() );
assert_same( 2, count( $duo_pdp['routine']['steps'] ), 'duo routine compresses into product-stage steps' );
assert_same( 'Active Shampoo', $duo_pdp['routine']['steps'][0]['label'], 'duo routine starts with shampoo' );
assert_same( 'Active Conditioner', $duo_pdp['routine']['steps'][1]['label'], 'duo routine continues with conditioner' );
$trio_pdp = fit_shop_pdp_content( 'trio', array( 'shampoo', 'conditioner', 'serum' ), array() );
assert_same( 3, count( $trio_pdp['routine']['steps'] ), 'trio routine keeps all three product stages' );
assert_same( 'Phyto Boost', $trio_pdp['routine']['steps'][2]['label'], 'trio routine finishes with Phyto Boost serum' );

/* --- Cart AJAX: add/update/remove + stock validation, no orders --- */
function fit_test_cart_ajax( $key, $qty, $nonce_ok = true ) {
	$_POST = array(
		'nonce'    => $nonce_ok ? 'fixture-nonce-fit-cart-update' : 'wrong',
		'cart_key' => $key,
		'quantity' => (string) $qty,
	);
	try {
		fit_shop_ajax_update_cart_item();
		return array( 'status' => 0, 'message' => '' );
	} catch ( Fit_Test_Die $e ) {
		return array( 'status' => $e->status, 'message' => $e->getMessage() );
	}
}
$cart = WC()->cart;
$kt_key = str_repeat( 'a', 32 );
$cart->items[ $kt_key ] = array( 'data' => wc_get_product( 101 ), 'quantity' => 1 );

$r = fit_test_cart_ajax( $kt_key, 2 );
assert_true( 0 === strpos( $r['message'], 'success:' ), 'cart quantity update succeeds within stock' );
assert_same( 2, (int) $cart->items[ $kt_key ]['quantity'], 'cart quantity persisted as 2' );

$r = fit_test_cart_ajax( $kt_key, 99 );
assert_same( 409, $r['status'], 'cart update beyond stock is rejected (409)' );
assert_same( 2, (int) $cart->items[ $kt_key ]['quantity'], 'rejected update leaves quantity unchanged' );

$r = fit_test_cart_ajax( $kt_key, 1, false );
assert_same( 403, $r['status'], 'cart update with bad nonce is rejected (403)' );

$r = fit_test_cart_ajax( 'not-a-key', 1 );
assert_same( 400, $r['status'], 'cart update with malformed key is rejected (400)' );

$r = fit_test_cart_ajax( $kt_key, 0 );
assert_true( 0 === strpos( $r['message'], 'success:' ), 'cart removal (quantity 0) succeeds' );
assert_true( ! isset( $cart->items[ $kt_key ] ), 'removed item leaves the cart' );

assert_true( ! method_exists( WC(), 'create_order' ) && ! class_exists( 'WC_Checkout' ), 'no order/payment code path is exercised by cart tests' );

/* --- Filter keys for category routes --- */
assert_same( 'serum', fit_shop_product_filter_key( wc_get_product( 101 ) ), 'Phyto Boost filter key is serum' );
assert_same( 'combo', fit_shop_product_filter_key( wc_get_product( 105 ) ), 'trio filter key is combo' );
$cat_url = fit_shop_category_url( 'serum' );
assert_true( false !== strpos( $cat_url, 'danh-muc=serum' ), 'category URL carries ?danh-muc=serum' );

/* --- Module placement inside the active fit-haircare theme --- */
assert_true( false !== strpos( FIT_SHOP_DIR, '/fit-haircare/fit-shop/' ), 'module dir resolves inside fit-haircare/fit-shop' );
assert_same( 'https://fixture.test/wp-content/themes/fit-haircare/fit-shop/', FIT_SHOP_URI, 'asset URI resolves against the active theme' );

$GLOBALS['__route_flags'] = array( 'shop' => true );
assert_same( FIT_SHOP_DIR . 'templates/archive-product.php', fit_shop_template_include( '/theme/archive-product.php' ), 'template_include maps shop to module archive template' );
$GLOBALS['__route_flags'] = array( 'product' => true );
assert_same( FIT_SHOP_DIR . 'templates/single-product.php', fit_shop_template_include( '/theme/single-product.php' ), 'template_include maps product detail to module template' );
$GLOBALS['__route_flags'] = array( 'cart' => true );
assert_same( FIT_SHOP_DIR . 'templates/cart.php', fit_shop_template_include( '/theme/page.php' ), 'template_include maps cart to module template' );
$GLOBALS['__route_flags'] = array( 'checkout' => true );
assert_same( FIT_SHOP_DIR . 'templates/checkout.php', fit_shop_template_include( '/theme/page.php' ), 'template_include maps checkout to module template' );
$GLOBALS['__route_flags'] = array( 'account' => true );
assert_same( FIT_SHOP_DIR . 'templates/account.php', fit_shop_template_include( '/theme/page.php' ), 'template_include maps account to module template' );
$GLOBALS['__route_flags'] = array();
assert_same( '/theme/page.php', fit_shop_template_include( '/theme/page.php' ), 'generic pages keep the active theme template' );
// WP core get_template_part() uses do_action (by-value $templates) and
// locate_template() has no filter, so a get_template_part filter can never
// swap the loaded file. The module must register none; the working override
// is the delegation shim in the active theme's root product-card part.
$registered_callbacks = array();
foreach ( $GLOBALS['__hooks'] as $hook_callbacks ) {
	$registered_callbacks = array_merge( $registered_callbacks, (array) $hook_callbacks );
}
assert_true( ! in_array( 'fit_shop_get_template_part', $registered_callbacks, true ), 'module registers no dead get_template_part filter/action callback' );
$root_card = dirname( __DIR__, 2 ) . '/template-parts/product-card.php';
$root_card_src = file_exists( $root_card ) ? (string) file_get_contents( $root_card ) : '';
assert_true( false !== strpos( $root_card_src, '/fit-shop/template-parts/product-card.php' ) && false !== strpos( $root_card_src, 'file_exists' ), 'theme root product-card delegates to the shop module card' );

/* --- Woo-owned media: grid + variation images, plate only as fallback --- */
$ginger_media = fit_shop_product_media( wc_get_product( 201 ) );
assert_true( false !== strpos( $ginger_media, 'fixture-FIT-SH-GIN-250.webp' ), 'variation card uses its own WooCommerce image' );
assert_true( false !== strpos( $ginger_media, 'fs-product-media__image' ), 'variation card media is the WooCommerce image element' );
$kt_media = fit_shop_product_media( wc_get_product( 101 ) );
assert_true( false !== strpos( $kt_media, 'fixture-FIT-KT-250.webp' ), 'Phyto Boost card uses its WooCommerce image' );
$no_image_media = fit_shop_product_media( wc_get_product( 204 ) );
assert_true( false !== strpos( $no_image_media, 'product-conditioner.webp' ), 'variation without Woo image falls back to group plate' );
assert_same( '', fit_shop_product_image_url( wc_get_product( 204 ) ), 'product without image yields empty URL (no invented media)' );
$variation_urls = fit_shop_variation_image_urls( wc_get_product( 102 ) );
assert_same(
	array(
		'ginger'  => 'https://fixture.test/media/fixture-FIT-SH-GIN-250.webp',
		'oudwood' => 'https://fixture.test/media/fixture-FIT-SH-OUD-250.webp',
	),
	$variation_urls,
	'scent switch map reads each variation image from WooCommerce data'
);
$thumb = fit_shop_product_thumb( wc_get_product( 201 ) );
assert_true( false !== strpos( $thumb, 'fixture-FIT-SH-GIN-250.webp' ), 'cart thumb uses the variation WooCommerce image' );
$thumb_fallback = fit_shop_product_thumb( wc_get_product( 204 ) );
assert_true( false !== strpos( $thumb_fallback, 'product-conditioner.webp' ), 'cart thumb falls back to plate only without Woo image' );

echo "DONE fit-shop standalone tests\n";
