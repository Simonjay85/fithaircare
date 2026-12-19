<?php
/** An editorial next step, editable in the single-post template. */
defined( 'ABSPATH' ) || exit;
$slug    = get_post_field( 'post_name', get_the_ID() );
$contact = fit_contact_details();
$shop    = fit_shop_url();
$title   = 'Chọn bước chăm sóc tóc phù hợp';
$intro   = 'Bạn có thể bắt đầu với một chai dầu gội, thêm dầu xả hoặc chọn bộ có serum chăm sóc da đầu.';
$label   = 'Khám phá sản phẩm';
$url     = $shop;
$image   = 'campaign/duo';
$alt     = 'Hai chai FIT cạnh bồn rửa mặt trong ánh sáng buổi sáng';

if ( str_contains( $slug, 'gung-hay-tram' ) || str_contains( $slug, 'oudwood-va-ginger' ) ) {
	$title = 'Gừng hay Trầm Hương?';
	$intro = 'So sánh hai mùi hương và giá từng loại dầu gội, dầu xả hoặc bộ chăm sóc tóc.';
	$label = 'So sánh hai hương';
	$url   = fit_page_url( 'so-sanh' );
	$image = 'campaign/ginger';
	$alt   = 'Gừng tươi bên những mảnh gỗ trầm';
} elseif ( str_contains( $slug, 'bo-ba-fit' ) || str_contains( $slug, 'gia-bo-fit' ) || str_contains( $slug, 'bo-san-pham' ) ) {
	$title = 'Bộ đôi hay bộ ba?';
	$intro = 'Xem từng chai trong bộ, chọn hương bạn thích và đối chiếu giá với mua lẻ.';
	$label = 'Xem các bộ chăm sóc';
	$url   = add_query_arg( 'danh-muc', 'combo', $shop );
	$image = 'campaign/trio';
	$alt   = 'Ba kết cấu dầu gội, dầu xả và serum';
} elseif ( str_contains( $slug, 'dau-goi' ) || str_contains( $slug, 'toc-rit' ) ) {
	$title = 'Chọn dầu gội Active';
	$intro = 'Tìm hiểu thành phần, cách dùng và hai phiên bản hương Gừng, Trầm Hương.';
	$label = 'Xem dầu gội';
	$url   = add_query_arg( 'danh-muc', 'dau-goi', $shop );
	$image = 'product-gallery/lather';
	$alt   = 'Tạo bọt dầu gội trong lòng bàn tay';
} elseif ( str_contains( $slug, 'serum' ) ) {
	$title = 'Tìm hiểu hai dòng serum FIT';
	$intro = 'Đối chiếu thành phần và cách sử dụng Phyto Boost và Keep-Thick trước khi chọn.';
	$label = 'Xem serum da đầu';
	$url   = add_query_arg( 'danh-muc', 'serum', $shop );
	$image = 'product-gallery/serum';
	$alt   = 'Giọt serum trong suốt trên đĩa thủy tinh';
} elseif ( preg_match( '/dht|toc-rung|toc-thua|da-dau/', $slug ) ) {
	$title = 'Chăm sóc tóc và da đầu mỗi ngày';
	$intro = 'Tìm hiểu cách đọc nhãn, vai trò của từng thành phần và những lưu ý khi chọn sản phẩm.';
	$label = 'Tra cứu thành phần';
	$url   = fit_page_url( 'thanh-phan' );
	$image = 'journal-textures';
	$alt   = 'Kết cấu kem và gel trên nền vàng nâu';
}
?>
<section class="fit-next fite-wrap" aria-labelledby="fit-next-title">
	<div class="fit-next-copy">
		<p class="fit-next-label">FIT Haircare Việt Nam</p>
		<h2 id="fit-next-title"><?php echo esc_html( $title ); ?></h2>
		<p><?php echo esc_html( $intro ); ?></p>
		<div class="fit-next-actions">
			<a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $label ); ?> <?php echo fit_icon( 'arrow' ); ?></a>
			<a href="<?php echo esc_url( $contact['zalo'] ); ?>" target="_blank" rel="noopener"><?php echo fit_icon( 'chat' ); ?> Hỏi FIT qua Zalo</a>
		</div>
	</div>
	<div class="fit-next-photo fit-photo-frame">
		<img src="<?php echo esc_url( fit_asset_url( 'images/' . $image . '.webp' ) ); ?>" alt="<?php echo esc_attr( $alt ); ?>" loading="lazy" decoding="async">
	</div>
</section>
