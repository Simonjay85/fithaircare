<?php
/** Only offer the current FIT hair range, using shop URLs and live prices. */
defined( 'ABSPATH' ) || exit;
if ( ! function_exists( 'fit_search_catalog' ) || ! function_exists( 'wc_get_product' ) ) {
	return;
}
require_once FIT_SHOP_DIR . 'inc/purchase-guide.php';
$slug = get_post_field( 'post_name', get_the_ID() );
$wash = preg_match( '/dau-goi|gung-hay|toc-rit|it-bot|da-dau/', $slug );
$order = $wash ? array( 'shampoo', 'conditioner', 'serum', 'keep-thick' ) : array( 'serum', 'keep-thick', 'shampoo', 'conditioner' );
if ( preg_match( '/keepthick|dht/', $slug ) ) {
	$order = array( 'keep-thick', 'serum', 'shampoo', 'conditioner' );
}
$choices = $popular = $offers = $sets = array();
foreach ( fit_search_catalog() as $row ) {
	$item = wc_get_product( $row['id'] );
	if ( ! $item || ! $item->is_in_stock() || ! $item->is_purchasable() || 'search' === $item->get_catalog_visibility() ) {
		continue;
	}
	$data = fit_edition_card_data( $item );
	$key  = $data['group'];
	$row['price'] = $item->get_price_html();
	$row['sales'] = (int) $item->get_total_sales();
	$thumb = 'product-gallery/thumbs/shelf-' . basename( $row['image'] );
	if ( is_file( get_template_directory() . '/assets/images/' . $thumb ) ) {
		$row['image'] = fit_asset_url( 'images/' . $thumb );
	}
	if ( $item->is_on_sale() ) {
		$offers[] = $row;
	} elseif ( in_array( $key, array( 'duo', 'trio' ), true ) ) {
		$options = fit_purchase_choices( $item, $key, $data['identity'] );
		$saving = $options[ $key ]['saving'] ?? 0;
		if ( $saving > 0 && ( ! isset( $sets[ $key ] ) || $saving > $sets[ $key ]['saving'] ) ) {
			$sets[ $key ] = array( 'saving' => $saving, 'row' => $row );
		}
	} else {
		$choices[ $key ] ??= $row;
		if ( $row['sales'] > 0 ) {
			$popular[] = $row;
		}
	}
}
if ( ! $choices && ! $offers && ! $sets ) {
	return;
}
usort( $popular, static fn( $a, $b ) => $b['sales'] <=> $a['sales'] );
$selected = $popular ?: array_values( array_filter( array_map( static fn( $key ) => $choices[ $key ] ?? null, $order ) ) );
$sections = array(
	$popular ? 'Sản phẩm bán chạy' : 'FIT gợi ý' => array_slice( $selected, 0, 2 ),
	'Đang giảm giá' => array_slice( $offers, 0, 2 ),
);
?>
<aside class="fit-reading-shop" aria-label="Mua sắm cùng FIT">
	<nav aria-label="Danh mục sản phẩm FIT">
		<h2>Danh mục sản phẩm</h2>
		<?php foreach ( array( 'dau-goi' => 'Dầu gội', 'dau-xa' => 'Dầu xả', 'serum' => 'Serum da đầu', 'combo' => 'Bộ chăm sóc tóc' ) as $filter => $label ) : ?>
			<a href="<?php echo esc_url( fit_shop_category_url( $filter ) ); ?>"><?php echo esc_html( $label ); ?></a>
		<?php endforeach; ?>
	</nav>
	<?php foreach ( $sections as $label => $rows ) : ?>
		<?php if ( $rows ) : ?>
			<section>
				<h2><?php echo esc_html( $label ); ?></h2>
				<?php foreach ( $rows as $row ) : ?>
					<a class="fit-reading-item" href="<?php echo esc_url( $row['url'] ); ?>">
						<img loading="lazy" width="68" height="80" alt="" src="<?php echo esc_url( $row['image'] ); ?>">
						<span><?php echo esc_html( $row['name'] ); ?><strong><?php echo wp_kses_post( $row['price'] ); ?></strong></span>
					</a>
				<?php endforeach; ?>
			</section>
		<?php endif; ?>
	<?php endforeach; ?>
	<?php if ( ! $offers && $sets ) : ?>
		<section class="fit-reading-kits">
			<h2>Tiết kiệm khi mua bộ</h2>
			<p>So với mua từng chai lẻ</p>
			<?php foreach ( $sets as $set ) : ?>
				<a href="<?php echo esc_url( $set['row']['url'] ); ?>"><span><?php echo esc_html( $set['row']['name'] ); ?><strong>Tiết kiệm <?php echo wp_kses_post( wc_price( $set['saving'] ) ); ?></strong></span></a>
			<?php endforeach; ?>
		</section>
	<?php endif; ?>
</aside>
