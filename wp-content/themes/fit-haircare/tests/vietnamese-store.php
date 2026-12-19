<?php
/** Standalone regression checks. */
define( 'ABSPATH', __DIR__ );
function add_filter( ...$args ) {}
function is_admin() { return false; }
function home_url( $path ) { return 'https://fithaircare.vn' . $path; }
function esc_url( $value ) { return htmlspecialchars( $value ); }
function esc_html( $value ) { return htmlspecialchars( $value ); }
require dirname( __DIR__ ) . '/inc/vietnamese-store.php';
require dirname( __DIR__ ) . '/inc/legacy-display.php';
$messages = array(
	'checkout' => 'Your personal data will be used to process your order, support your experience throughout this website, and for other purposes described in our [privacy_policy].',
	'registration' => 'Your personal data will be used to support your experience throughout this website, to manage access to your account, and for other purposes described in our [privacy_policy].',
);
foreach ( $messages as $type => $english ) {
	$out = fit_vn_privacy_notice( $english, $type );
	if ( ! str_contains( $out, 'dữ liệu cá nhân' ) || 1 !== substr_count( $out, '[privacy_policy]' ) || fit_vn_privacy_notice( 'Riêng', $type ) !== 'Riêng' ) {
		throw new RuntimeException( $type );
	}
}
$sample = '[row][col]<h1>Gội</h1>[ez-toc][/col][/row][section visibility=”hidden”]Hidden[/section]<a href="https://fithaircare.vn/ https://fithaircare.vn/">FIT</a>[other]';
if ( '<h2>Gội</h2><a href="https://fithaircare.vn/">FIT</a>[other]' !== fit_vn_public_copy( $sample ) ) {
	throw new RuntimeException( 'Imported copy' );
}
echo "PASS privacy, placeholders, custom notices, legacy layout and links\n";

if ( 'Nội dung' !== fit_vn_public_copy( '[section visibility=&#8221;hidden&#8221;]Hidden[/section]Nội dung' ) ||
	! str_contains( fit_vn_public_copy( '[button text=&#8221;SHOP NGAY&#8221; link=&#8221;https://fithaircare.vn/cua-hang/&#8221;]' ), '>Mua ngay</a>' ) ) {
	throw new RuntimeException( 'WordPress quotation marks in imported sections' );
}

function wc_get_product( $id ) {
	return new class( $id ) {
		private $id;
		public function __construct( $id ) { $this->id = $id; }
		public function get_sku() { return 1 === $this->id ? 'FIT-KT' : 'unknown'; }
	};
}
if ( '“Serum Keep-Thick · 250 ml”' !== fit_vn_added_item_label( 'Long title', 1 )
	|| 'Original' !== fit_vn_added_item_label( 'Original', 2 ) ) {
	throw new RuntimeException( 'Cart notice labels must match the cart and preserve unknown products.' );
}
echo "PASS cart notice labels\n";
