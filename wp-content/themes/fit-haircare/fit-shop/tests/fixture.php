<?php
/**
 * Isolated fixture for the fit/products homepage shelf + product card.
 * Minimal WP/WooCommerce stubs (stock/price/name data mirrors the seeded
 * fit-commerce contract), real module bootstrap + real render templates.
 * No WordPress, no network beyond local theme assets.
 *
 * Serve from the repo root, e.g.:
 *   php -S 127.0.0.1:8139 -t /path/to/fithaircare
 *   open http://127.0.0.1:8139/wp-content/themes/fit-haircare/fit-shop/tests/fixture.php
 */
error_reporting( E_ALL & ~E_DEPRECATED );
define( 'ABSPATH', __DIR__ . '/' );
define( 'FIT_SHOP_FIXTURE', true );

function trailingslashit( $s ) { return rtrim( $s, '/' ) . '/'; }
function untrailingslashit( $s ) { return rtrim( $s, '/' ); }
function add_action( ...$a ) {}
function add_filter( ...$a ) {}
function add_theme_support( ...$a ) {}
function load_theme_textdomain( ...$a ) {}
function register_nav_menus( $m ) {}
function add_editor_style( ...$a ) {}
function wp_enqueue_style( ...$a ) {}
function wp_enqueue_script( ...$a ) {}
function wp_localize_script( ...$a ) {}
function wp_style_is( $h, $s = '' ) { return false; }
function is_admin() { return false; }
function get_template_directory() { return dirname( __DIR__, 2 ); }
function get_template_directory_uri() { return '/wp-content/themes/fit-haircare'; }
function get_stylesheet_uri() { return get_template_directory_uri() . '/style.css'; }
function home_url( $path = '' ) { return '/' . ltrim( (string) $path, '/' ); }
function get_permalink( $id ) { return '/san-pham/' . $id . '/'; }
function admin_url( $p = '' ) { return '/wp-admin/' . $p; }
function wp_create_nonce( $a ) { return 'fixture-' . $a; }
function esc_html( $s ) { return htmlspecialchars( (string) $s, ENT_QUOTES, 'UTF-8' ); }
function esc_attr( $s ) { return htmlspecialchars( (string) $s, ENT_QUOTES, 'UTF-8' ); }
function esc_url( $s ) { return htmlspecialchars( (string) $s, ENT_QUOTES, 'UTF-8' ); }
function esc_html__( $s, $d = null ) { return $s; }
function esc_attr__( $s, $d = null ) { return $s; }
function __( $s, $d = null ) { return $s; }
function _e( $s, $d = null ) { echo $s; }
function esc_html_e( $s, $d = null ) { echo htmlspecialchars( (string) $s, ENT_QUOTES, 'UTF-8' ); }
function sanitize_key( $s ) { return strtolower( preg_replace( '/[^a-zA-Z0-9_\-]/', '', (string) $s ) ); }
function sanitize_title( $s ) { return strtolower( preg_replace( '/[^a-z0-9\-]+/', '-', (string) $s ) ); }
function sanitize_text_field( $s ) { return trim( (string) $s ); }
function wp_unslash( $v ) { return is_array( $v ) ? array_map( 'wp_unslash', $v ) : stripslashes( (string) $v ); }
function absint( $v ) { return abs( (int) $v ); }
function wp_strip_all_tags( $s ) { return trim( strip_tags( (string) $s ) ); }
function wp_trim_words( $s, $num = 55 ) { $w = preg_split( '/\s+/', trim( (string) $s ) ); return implode( ' ', array_slice( $w, 0, $num ) ); }
function wp_kses_post( $s ) { return $s; }
function wpautop( $s ) { return '<p>' . $s . '</p>'; }
function get_the_terms( $id, $tax ) { return array(); }
function get_option( $k ) { return false; }
function get_post_status( $id ) { return false; }
function get_page_by_path( $slug ) { return null; }
function taxonomy_exists( $tax ) { return 'pa_dong' === $tax; }
function get_term_by( $field, $value, $tax ) {
	$names = array( 'ginger' => 'Gừng · Ginger', 'oudwood' => 'Trầm · Oudwood' );
	if ( isset( $names[ $value ] ) ) { $t = new stdClass(); $t->name = $names[ $value ]; $t->slug = $value; return $t; }
	return false;
}
function wp_get_attachment_image_url( $id, $size = '' ) { return $GLOBALS['__attachments'][ (int) $id ] ?? false; }
function wp_list_pluck( $list, $field ) { $o = array(); foreach ( (array) $list as $i ) { $o[] = is_object( $i ) ? $i->$field : ( $i[ $field ] ?? null ); } return $o; }
function add_query_arg( $args, $value = '', $url = '' ) {
	if ( is_array( $args ) ) { $url = $value; $query = http_build_query( $args ); }
	else { $query = urlencode( (string) $args ) . '=' . urlencode( (string) $value ); }
	return $url . ( false === strpos( $url, '?' ) ? '?' : '&' ) . $query;
}
function get_template_part( $slug, $name = null, $args = array() ) {
	$f = dirname( __DIR__ ) . '/' . $slug . ( $name ? '-' . $name : '' ) . '.php';
	if ( file_exists( $f ) ) { include $f; }
}
function register_block_type_from_metadata( $f, $a = array() ) { return true; }
function wc_price( $amount ) { return number_format( (float) $amount, 0, ',', '.' ) . '₫'; }
function wc_get_price_to_display( $p, $args = array() ) { return $args['price'] ?? $p->get_price(); }
function wc_get_page_id( $page ) { return array( 'shop' => 11, 'cart' => 12, 'checkout' => 13, 'myaccount' => 14 )[ $page ] ?? 0; }
function wc_get_cart_url() { return '/gio-hang/'; }
function wc_get_checkout_url() { return '/thanh-toan/'; }
function is_product() { return false; }
function is_shop() { return false; }
function is_cart() { return false; }
function is_checkout() { return false; }

class Fit_Fixture_Product {
	private $id; private $sku; private $name; private $type; private $regular; private $sale; private $stock; private $parent; private $image_id = 0;
	public function __construct( $id, $sku, $name, $type, $regular, $sale = 0, $stock = 10, $parent = 0, $image_id = 0 ) {
		$this->id = $id; $this->sku = $sku; $this->name = $name; $this->type = $type;
		$this->regular = $regular; $this->sale = $sale; $this->stock = $stock; $this->parent = $parent;
		$this->image_id = (int) $image_id;
		if ( $image_id ) { $GLOBALS['__attachments'][ (int) $image_id ] = '/wp-content/themes/fit-haircare/fit-shop/assets/images/product-' . $sku . '.webp'; }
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
	public function get_price() { return $this->sale > 0 ? $this->sale : $this->regular; }
	public function is_on_sale() { return $this->sale > 0 && $this->sale < $this->regular; }
	public function is_in_stock() { return $this->stock > 0; }
	public function managing_stock() { return true; }
	public function is_purchasable() { return $this->stock > 0; }
	public function is_visible() { return true; }
	public function get_menu_order() { return 0; }
	public function get_short_description() { return $this->name . ' — mô tả ngắn từ WooCommerce stub.'; }
	public function get_description() { return $this->get_short_description(); }
	public function get_image_id() { return $this->image_id; }
	public function get_image( $size = '', $attrs = array() ) {
		$url = $GLOBALS['__attachments'][ $this->image_id ] ?? '';
		$class = isset( $attrs['class'] ) ? ' class="' . $attrs['class'] . '"' : '';
		return '<img src="' . $url . '" alt=""' . $class . ' loading="lazy" decoding="async">';
	}
	public function get_price_html() {
		if ( $this->is_on_sale() ) { return '<del>' . wc_price( $this->regular ) . '</del> <ins>' . wc_price( $this->sale ) . '</ins>'; }
		return wc_price( $this->get_price() );
	}
	public function get_variation_attributes() { return array( 'pa_dong' => array( 'ginger', 'oudwood' ) ); }
	public function get_attribute( $name ) {
		if ( 'pa_dong' === $name ) {
			if ( false !== strpos( $this->sku, 'GIN' ) ) { return 'ginger'; }
			if ( false !== strpos( $this->sku, 'OUD' ) ) { return 'oudwood'; }
		}
		return '';
	}
	public function get_attributes() { $v = $this->get_attribute( 'pa_dong' ); return $v ? array( 'attribute_pa_dong' => $v ) : array(); }
	public function get_variation_regular_price( $w = 'min', $t = true ) { return $this->is_on_sale() ? $this->regular : $this->get_price(); }
	public function get_variation_sale_price( $w = 'min', $t = true ) { return $this->is_on_sale() ? $this->sale : $this->get_price(); }
	public function add_to_cart_url() { return '?add-to-cart=' . $this->id; }
	/** Fixture-only: force the oudwood variation in stock for the screenshot. */
	public function fixture_set_stock( $n ) { $this->stock = $n; }
}

$GLOBALS['__products'] = array();
$GLOBALS['__by_sku'] = array();
$GLOBALS['__attachments'] = array();
function fit_fixture_add( $p ) { $GLOBALS['__products'][ $p->get_id() ] = $p; $GLOBALS['__by_sku'][ $p->get_sku() ] = $p->get_id(); }
fit_fixture_add( new Fit_Fixture_Product( 101, 'FIT-KT-250', 'Serum FIT Phyto Boost', 'simple', 1500000, 0, 10, 0, 9101 ) );
fit_fixture_add( new Fit_Fixture_Product( 201, 'FIT-SH-GIN-250', 'Dầu gội Active Shampoo', 'variation', 535000, 0, 10, 102, 9102 ) );
fit_fixture_add( new Fit_Fixture_Product( 202, 'FIT-SH-OUD-250', 'Dầu gội Active Shampoo', 'variation', 535000, 0, 0, 102, 9103 ) );
fit_fixture_add( new Fit_Fixture_Product( 203, 'FIT-CO-GIN-250', 'Dầu xả Active Conditioner', 'variation', 625000, 0, 10, 103, 9104 ) );
fit_fixture_add( new Fit_Fixture_Product( 204, 'FIT-CO-OUD-250', 'Dầu xả Active Conditioner', 'variation', 625000, 0, 10, 103, 9105 ) );
fit_fixture_add( new Fit_Fixture_Product( 102, 'FIT-SH-250', 'Dầu gội Active Shampoo', 'variable', 535000, 0, 10, 0, 9202 ) );
fit_fixture_add( new Fit_Fixture_Product( 103, 'FIT-CO-250', 'Dầu xả Active Conditioner', 'variable', 625000, 0, 10, 0, 9203 ) );
fit_fixture_add( new Fit_Fixture_Product( 104, 'FIT-DUO', 'Bộ gội & xả Active Shampoo + Active Conditioner', 'variable', 1160000, 1100000, 10, 0, 9204 ) );
fit_fixture_add( new Fit_Fixture_Product( 105, 'FIT-TRIO', 'Bộ ba chăm sóc tóc FIT', 'variable', 2660000, 2400000, 10, 0, 9205 ) );

function wc_get_product_id_by_sku( $sku ) { return $GLOBALS['__by_sku'][ $sku ] ?? 0; }
function wc_get_product( $id ) { return $GLOBALS['__products'][ (int) $id ] ?? false; }
function wc_get_products( $args = array() ) {
	$out = array();
	foreach ( $GLOBALS['__products'] as $p ) {
		if ( isset( $args['type'] ) && ! $p->is_type( $args['type'] ) ) { continue; }
		$out[] = $p;
	}
	$limit = $args['limit'] ?? -1;
	return $limit > 0 ? array_slice( $out, 0, $limit ) : $out;
}

// Screenshot mode: all three shelf cards in stock (the test stub keeps
// oudwood out of stock on purpose; the fixture only changes fixture data).
if ( isset( $_GET['stock'] ) ) { wc_get_product( 202 )->fixture_set_stock( 10 ); }

require_once dirname( __DIR__ ) . '/bootstrap.php';

$fit_fixture_home = fit_shop_render_products_block( array( 'heading' => 'Sản phẩm FIT', 'source' => 'featured', 'limit' => 3, 'columns' => 3 ) );
?>
<!doctype html>
<html lang="vi">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>FIT Shop — products block fixture</title>
<link rel="stylesheet" href="../assets/css/shop.css">
<style>body{margin:0}.fixture-band{background:#002d23;color:#e2f4ff;font:600 13px system-ui;padding:10px 20px}</style>
</head>
<body>
<p class="fixture-band">fit-shop fixture — homepage products block (featured, limit=3) · stubs only, no WordPress/WooCommerce</p>
<main class="fs-main">
	<div class="fs-container">
		<?php echo $fit_fixture_home; // phpcs:ignore -- fixture stub render. ?>
	</div>
</main>
</body>
</html>

