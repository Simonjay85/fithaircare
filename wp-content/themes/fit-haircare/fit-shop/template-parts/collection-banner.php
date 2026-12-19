<?php
/** Shared landing banner for product families, sets and scents. */
defined( 'ABSPATH' ) || exit;
$collections = array(
	'dau-goi' => array( 'Dầu gội Active', 'Bước 01 · Làm sạch', 'Bắt đầu bằng việc làm sạch tóc và da đầu. Chọn hương Gừng tươi ấm hoặc Trầm Hương dịu nhẹ.', 'campaign/scalp' ),
	'dau-xa'  => array( 'Dầu xả Active', 'Bước 02 · Làm mềm', 'Sau khi gội, thoa dầu xả lên thân và ngọn tóc để tóc mềm, dễ gỡ rối hơn.', 'journal-textures' ),
	'serum'   => array( 'Serum da đầu', 'Bước 03 · Chăm sóc', 'Tìm hiểu Phyto Boost và Keep-Thick để chọn serum cho bước chăm sóc da đầu sau khi gội và xả.', 'campaign/massage' ),
	'combo'   => array( 'Bộ chăm sóc tóc', 'Liệu trình FIT', 'Chọn bộ đôi gội xả cùng hương hoặc thêm serum Phyto Boost với bộ ba.', 'campaign/duo' ),
	'duo'     => array( 'Bộ đôi gội và xả', 'Liệu trình hai bước', 'Một dầu gội và một dầu xả Active cùng hương. Mỗi chai 250 ml.', 'campaign/duo' ),
	'trio'    => array( 'Bộ ba chăm sóc tóc', 'Liệu trình ba bước', 'Kết hợp dầu gội, dầu xả Active cùng hương với serum Phyto Boost. Mỗi chai 250 ml.', 'campaign/trio' ),
	'ginger'  => array( 'Hương Gừng', 'Bộ sưu tập hương', 'Hương gừng cay ấm, tươi mới trong dầu gội và dầu xả Active. Chọn từng chai hoặc mua theo bộ.', 'duet-ginger' ),
	'oudwood' => array( 'Trầm Hương', 'Bộ sưu tập hương', 'Hương gỗ trầm dịu trong dầu gội và dầu xả Active. Chọn từng chai hoặc mua theo bộ.', 'duet-oudwood' ),
);
$key = 'all' !== $edition_set ? $edition_set : ( 'all' === $edition_filter ? $edition_scent : $edition_filter );
list( $heading, $label, $summary, $art ) = $collections[ $key ];
if ( 'all' !== $edition_filter && 'all' !== $edition_scent ) {
	$label .= ' · ' . $edition_scents[ $edition_scent ];
	$art = $collections[ $edition_scent ][3];
}
?>
<header class="collection-banner<?php echo 'all' !== $edition_scent ? ' collection-banner--scent' : ''; ?>">
	<img src="<?php echo esc_url( fit_asset_url( 'images/' . $art . '.webp' ) ); ?>" alt="" fetchpriority="high">
	<div class="collection-banner__inner">
		<?php fit_shop_breadcrumbs( array( array( 'Cửa hàng', fit_shop_url() ), array( $heading, null ) ) ); ?>
		<p class="fit-edition-shop__eyebrow"><?php echo esc_html( $label ); ?></p>
		<h1><?php echo esc_html( $heading ); ?></h1>
		<p><?php echo esc_html( $summary ); ?></p>
	</div>
</header>
