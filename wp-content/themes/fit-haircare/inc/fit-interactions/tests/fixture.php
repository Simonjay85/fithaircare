<?php
/**
 * Isolated local fixture: renders the three FIT Interactions blocks with
 * minimal WordPress stubs (no WP install, no WooCommerce, no network).
 *
 * Serve from the repo root, e.g.:
 *   php -S 127.0.0.1:8137 -t /path/to/fithaircare
 *   open http://127.0.0.1:8137/wp-content/themes/fit-haircare/inc/fit-interactions/tests/fixture.php
 *
 * Product links/names/prices come from the stubs below, which stand in for
 * the theme catalog helpers (fit_group_product_url / fit_catalog_product).
 */
error_reporting( E_ALL & ~E_DEPRECATED );

define( 'ABSPATH', dirname( __DIR__, 5 ) . '/' );

function trailingslashit( $s ) { return rtrim( (string) $s, '/' ) . '/'; }
function add_action( ...$args ) {}
function add_filter( ...$args ) {}
function __( $s, $d = null ) { return $s; }
function esc_html_e( $s, $d = null ) { echo htmlspecialchars( (string) $s, ENT_QUOTES, 'UTF-8' ); }
function esc_attr_e( $s, $d = null ) { echo htmlspecialchars( (string) $s, ENT_QUOTES, 'UTF-8' ); }
function esc_html( $s ) { return htmlspecialchars( (string) $s, ENT_QUOTES, 'UTF-8' ); }
function esc_attr( $s ) { return htmlspecialchars( (string) $s, ENT_QUOTES, 'UTF-8' ); }
function esc_url( $s ) { return htmlspecialchars( (string) $s, ENT_QUOTES, 'UTF-8' ); }
function wp_kses_post( $s ) { return $s; }
function home_url( $path = '/' ) { return '/' . ltrim( (string) $path, '/' ); }
function wp_unique_id( $prefix = '' ) {
	static $i = 0;
	++$i;
	return $prefix . $i;
}
function get_template_directory() { return dirname( __DIR__, 3 ); }
function get_template_directory_uri() { return '/wp-content/themes/fit-haircare'; }
function fit_asset_url( $path ) { return get_template_directory_uri() . '/assets/' . ltrim( (string) $path, '/' ); }
function fit_shop_url() { return '/cua-hang/'; }
function fit_page_url( $slug ) { return home_url( '/' . trim( (string) $slug, '/' ) . '/' ); }
function fit_group_product_url( $group_key, $scent = '' ) {
	$slugs = array(
		'shampoo'     => 'active-shampoo',
		'conditioner' => 'active-conditioner',
		'serum'       => 'fit-keep-thick',
		'duo'         => 'bo-doi-gioi-xa-fit',
		'trio'        => 'bo-ba-cham-soc-toc-fit',
	);
	$slug = isset( $slugs[ $group_key ] ) ? $slugs[ $group_key ] : 'cua-hang';
	return home_url( '/san-pham/' . $slug . '/' );
}
function fit_catalog_product( $group_key ) {
	$names = array(
		'shampoo'     => 'Active Shampoo',
		'conditioner' => 'Active Conditioner',
		'serum'       => 'FIT Phyto Boost',
		'duo'         => 'Bộ đôi Active Gội + Xả',
		'trio'        => 'Bộ ba chăm sóc tóc FIT',
	);
	if ( ! isset( $names[ $group_key ] ) ) {
		return false;
	}
	$name = $names[ $group_key ];
	return new class( $name ) {
		private $name;
		public function __construct( $name ) { $this->name = $name; }
		public function get_name() { return $this->name; }
		public function get_price_html() { return ''; }
	};
}

$fitx_module = dirname( __DIR__ );
require_once $fitx_module . '/bootstrap.php';

function fitx_fixture_render( $slug, $attributes, $content = '' ) {
	$block = null;
	ob_start();
	include dirname( __DIR__ ) . '/blocks/' . $slug . '/render.php';
	return ob_get_clean();
}

$fitx_faq_items = '';
$fitx_faq_data = array(
	array( 'Phyto Boost dùng khi nào?', 'Serum Phyto Boost dùng sáng và tối, massage nhẹ nhàng lên da đầu sau bước gội và xả. Đây là bước thứ ba trong quy trình, không thay thế dầu gội và dầu xả.' ),
	array( 'Dùng cho tóc dầu được không?', 'Được. Dầu gội và dầu xả Active có công thức tự điều chỉnh theo mọi loại tóc và dùng hằng ngày được. Serum Phyto Boost thoa trực tiếp lên da đầu, không cần xả lại. Nếu da đầu đang ngứa rát hoặc kích ứng, hãy nhắn FIT tư vấn trước khi dùng.' ),
	array( 'Nên kết hợp những sản phẩm nào?', 'Quy trình đầy đủ gồm ba bước: dầu gội Active để làm sạch, dầu xả Active để dưỡng thân tóc và serum Phyto Boost để chăm sóc da đầu.' ),
);
foreach ( $fitx_faq_data as $fitx_qa ) {
	$fitx_faq_items .= fitx_fixture_render(
		'faq-item',
		array( 'question' => $fitx_qa[0] ),
		'<p>' . htmlspecialchars( $fitx_qa[1], ENT_QUOTES, 'UTF-8' ) . '</p>'
	);
}
?>
<!doctype html>
<html lang="vi">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>FIT Interactions — isolated fixture</title>
<link rel="stylesheet" href="../../../assets/css/theme.css">
<link rel="stylesheet" href="../assets/css/fit-interactions.css">
</head>
<body>
<p style="padding:12px 20px;margin:0;background:#22150B;color:#EAF1F8;font:600 13px system-ui">FIT Interactions fixture — stubs only, no WordPress/WooCommerce.</p>
<?php echo fitx_fixture_render( 'hair-quiz', array() ); ?>
<?php echo fitx_fixture_render( 'ritual', array() ); ?>
<?php echo fitx_fixture_render( 'faq', array(), $fitx_faq_items ); ?>
<script src="../assets/js/fit-interactions.js" defer></script>
</body>
</html>
