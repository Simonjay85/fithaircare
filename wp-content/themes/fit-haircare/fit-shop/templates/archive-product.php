<?php
/**
 * FIT storefront archive. Expand variable products into their real, purchasable
 * variation records so every scent has its own price, stock and destination.
 */
require_once FIT_SHOP_DIR . 'inc/edition-catalog.php';
get_header();

$edition_filter = isset( $_GET['danh-muc'] ) && is_string( $_GET['danh-muc'] ) ? sanitize_title( wp_unslash( $_GET['danh-muc'] ) ) : 'all'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$edition_scent = isset( $_GET['huong'] ) && is_string( $_GET['huong'] ) ? sanitize_title( wp_unslash( $_GET['huong'] ) ) : 'all'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$edition_filters = array( 'all' => 'Tất cả sản phẩm', 'dau-goi' => 'Dầu gội', 'dau-xa' => 'Dầu xả', 'serum' => 'Serum', 'combo' => 'Bộ sản phẩm' );
$edition_scents = array( 'all' => 'Mọi hương', 'ginger' => 'Gừng', 'oudwood' => 'Trầm Hương' );
if ( ! isset( $edition_filters[ $edition_filter ] ) ) {
	$edition_filter = 'all';
}
if ( ! isset( $edition_scents[ $edition_scent ] ) ) {
	$edition_scent = 'all';
}
// Serums have no scent variants. A size filter applies only to bundles.
if ( 'serum' === $edition_filter ) {
	$edition_scent = 'all';
}
$edition_sets = array( 'all' => 'Tất cả bộ', 'duo' => 'Bộ đôi', 'trio' => 'Bộ ba' );
$edition_set = 'combo' === $edition_filter && isset( $_GET['bo'] ) && is_string( $_GET['bo'] ) && isset( $edition_sets[ $_GET['bo'] ] ) ? $_GET['bo'] : 'all';
$edition_collection = 'all' !== $edition_filter || 'all' !== $edition_scent;
$edition_singles = array();
$edition_bundles = array();
if ( woocommerce_product_loop() ) {
	while ( have_posts() ) {
		the_post();
		$edition_parent = wc_get_product( get_the_ID() );
		foreach ( fit_edition_card_products( $edition_parent ) as $edition_product ) {
			$edition_data = fit_edition_card_data( $edition_product );
			if ( 'all' !== $edition_filter && $edition_filter !== fit_shop_product_filter_key( $edition_product, $edition_data['group'] ) ) {
				continue;
			}
			if ( 'all' !== $edition_set && $edition_set !== $edition_data['group'] ) {
				continue;
			}
			if ( 'all' !== $edition_scent && $edition_scent !== $edition_data['identity'] ) {
				continue;
			}
			if ( in_array( $edition_data['group'], array( 'duo', 'trio' ), true ) || 'combo' === fit_shop_product_filter_key( $edition_product ) ) {
				$edition_bundles[] = $edition_product;
			} else {
				$edition_singles[] = $edition_product;
			}
		}
	}
	rewind_posts();
}
// Keep the editorial shelf order for the default view. Other WooCommerce
// sorting choices retain the order supplied by the catalog query.
if ( empty( $_GET['orderby'] ) || 'menu_order' === $_GET['orderby'] ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$edition_rank = array( 'serum' => 0, 'keep-thick' => 1, 'shampoo' => 2, 'conditioner' => 3, 'duo' => 4, 'trio' => 5 );
	$edition_sort = static function ( $a, $b ) use ( $edition_rank ) {
		$left = fit_edition_card_data( $a );
		$right = fit_edition_card_data( $b );
		$rank = ( $edition_rank[ $left['group'] ] ?? 99 ) <=> ( $edition_rank[ $right['group'] ] ?? 99 );
		if ( $rank ) {
			return $rank;
		}
		$scents = array( '' => 0, 'ginger' => 1, 'oudwood' => 2 );
		return ( $scents[ $left['identity'] ] ?? 3 ) <=> ( $scents[ $right['identity'] ] ?? 3 );
	};
	usort( $edition_singles, $edition_sort );
	usort( $edition_bundles, $edition_sort );
}
$edition_filter_url = static function ( $category, $scent, $set = 'all' ) {
	$args = array();
	if ( 'all' !== $category ) {
		$args['danh-muc'] = $category;
	}
	if ( 'combo' === $category && 'all' !== $set ) {
		$args['bo'] = $set;
	}
	if ( 'serum' !== $category && 'all' !== $scent ) {
		$args['huong'] = $scent;
	}
	if ( isset( $_GET['orderby'] ) && is_string( $_GET['orderby'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$args['orderby'] = sanitize_text_field( wp_unslash( $_GET['orderby'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	}
	return add_query_arg( $args, fit_shop_url() ) . '#fit-edition-catalog';
};
?>
<main id="main-content" class="fit-edition-shop fhs-shop<?php echo $edition_collection ? ' fit-collection' : ''; ?>">
<?php fit_native_cut( 'hero' ); ?>
	<?php if ( $edition_collection ) : ?>
		<?php require FIT_SHOP_DIR . 'template-parts/collection-banner.php'; ?>
	<?php else : ?>
	<header class="fit-edition-shop__hero">
		<div class="fit-shop-lineup" aria-hidden="true">
			<?php foreach ( array( 'phyto', 'shampoo', 'conditioner' ) as $plate ) : ?>
				<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/campaign/' . $plate . '.webp' ); ?>" alt="" width="1200" height="1200">
			<?php endforeach; ?>
		</div>
		<div class="fit-edition-shop__hero-inner">
			<?php fit_shop_breadcrumbs( array( array( 'Cửa hàng', null ) ) ); ?>
			<p class="fit-edition-shop__eyebrow">Cửa hàng FIT Haircare</p>
			<h1><?php echo esc_html( is_shop() ? 'Sản phẩm FIT' : woocommerce_page_title( false ) ); ?></h1>
			<p>Từ dầu gội đến serum da đầu. Chọn riêng từng bước hoặc kết hợp thành bộ chăm sóc tóc.</p>
			<a class="fit-edition-shop__hero-link" href="#fit-edition-catalog">Chọn sản phẩm <span aria-hidden="true">→</span></a>
		</div>
	</header>
	<?php endif; ?>
<?php fit_native_cut( '+catalog' ); ?>
	<div class="fit-edition-shop__content" id="fit-edition-catalog">
<?php fit_native_cut( 'filters' ); ?>
		<?php woocommerce_output_all_notices(); ?>
		<?php if ( ! $edition_collection && $edition_bundles && $edition_singles ) : ?>
			<nav class="catalog-jump" aria-label="Xem nhanh">
				<a href="#fit-edition-singles">Sản phẩm lẻ <span>↓</span></a>
				<a href="#fit-edition-bundles">Bộ chăm sóc <span>↓</span></a>
				<a href="<?php echo esc_url( home_url( '/#lieu-trinh' ) ); ?>">Tìm liệu trình phù hợp <span>→</span></a>
			</nav>
		<?php endif; ?>
		<nav class="fit-edition-shop__filters" aria-label="Loại sản phẩm">
			<?php foreach ( $edition_filters as $edition_key => $edition_label ) : ?>
				<a href="<?php echo esc_url( $edition_filter_url( $edition_key, 'all' === $edition_key ? 'all' : $edition_scent ) ); ?>"<?php echo $edition_filter === $edition_key ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $edition_label ); ?></a>
			<?php endforeach; ?>
		</nav>
		<div class="fit-edition-shop__tools">
			<?php if ( 'combo' === $edition_filter ) : ?>
				<nav class="fit-edition-shop__scents" aria-label="Số bước">
					<span>Liệu trình</span>
					<?php foreach ( $edition_sets as $edition_key => $edition_label ) : ?>
						<a href="<?php echo esc_url( $edition_filter_url( 'combo', $edition_scent, $edition_key ) ); ?>"<?php echo $edition_set === $edition_key ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $edition_label ); ?></a>
					<?php endforeach; ?>
				</nav>
			<?php endif; ?>
			<?php if ( 'serum' !== $edition_filter ) : ?>
			<nav class="fit-edition-shop__scents" aria-label="Lọc theo hương">
				<span>Hương</span>
				<?php foreach ( $edition_scents as $edition_key => $edition_label ) : ?>
					<a href="<?php echo esc_url( $edition_filter_url( $edition_filter, $edition_key, $edition_set ) ); ?>"<?php echo $edition_scent === $edition_key ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $edition_label ); ?></a>
				<?php endforeach; ?>
			</nav>
			<?php else : ?>
				<a class="fit-collection-help" href="<?php echo esc_url( fit_page_url( 'thanh-phan' ) ); ?>">Tìm hiểu thành phần serum →</a>
			<?php endif; ?>
			<?php woocommerce_catalog_ordering(); ?>
		</div>
<?php fit_native_cut( 'products' ); ?>
		<?php if ( $edition_singles || $edition_bundles ) : ?>
			<?php foreach ( array( 'singles' => array( 'all' === $edition_filter ? 'Sản phẩm lẻ' : $edition_filters[ $edition_filter ] . ' FIT', $edition_singles ), 'bundles' => array( 'all' === $edition_set ? 'Bộ sản phẩm' : $edition_sets[ $edition_set ] . ' FIT', $edition_bundles ) ) as $edition_section => $edition_section_data ) : ?>
				<?php if ( ! $edition_section_data[1] ) { continue; } ?>
				<section class="fit-edition-shop__section" aria-labelledby="fit-edition-<?php echo esc_attr( $edition_section ); ?>">
					<h2 id="fit-edition-<?php echo esc_attr( $edition_section ); ?>"><?php echo esc_html( $edition_section_data[0] ); ?><small><?php echo count( $edition_section_data[1] ); ?> lựa chọn</small></h2>
					<div class="fit-edition-shop__grid<?php echo 'bundles' === $edition_section ? ' fit-edition-shop__grid--bundles' : ''; ?>">
						<?php foreach ( $edition_section_data[1] as $edition_product ) : ?>
							<?php $args = array( 'product' => $edition_product, 'context' => 'catalog' ); include FIT_SHOP_DIR . 'template-parts/product-card.php'; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited ?>
						<?php endforeach; ?>
					</div>
				</section>
			<?php endforeach; ?>
			<?php woocommerce_pagination(); ?>
		<?php else : ?>
			<p>Chưa có sản phẩm phù hợp với lựa chọn này. <a href="<?php echo esc_url( fit_shop_url() ); ?>">Xem tất cả sản phẩm</a></p>
		<?php endif; ?>
<?php fit_native_cut( '-catalog' ); ?>
	</div>
	<?php if ( $edition_collection ) : ?>
<?php fit_native_cut( 'next' ); ?>
		<div class="fit-collection-next">
			<div>
				<h2><?php echo 'serum' === $edition_filter ? 'Bạn muốn bắt đầu từ đâu?' : 'Gừng hay Trầm Hương?'; ?></h2>
				<p><?php echo 'serum' === $edition_filter ? 'Trả lời ba câu hỏi để tìm quy trình chăm sóc tóc phù hợp.' : 'So sánh hương gừng cay ấm với hương gỗ trầm dịu trước khi chọn.'; ?></p>
			</div>
			<a class="fit-edition-shop__hero-link" href="<?php echo esc_url( 'serum' === $edition_filter ? home_url( '/#lieu-trinh' ) : fit_page_url( 'so-sanh' ) ); ?>"><?php echo 'serum' === $edition_filter ? 'Tìm liệu trình' : 'So sánh hai hương'; ?> →</a>
		</div>
	<?php elseif ( function_exists( 'is_shop' ) && is_shop() ) : ?>
<?php fit_native_cut( 'kits' ); ?>
		<?php require FIT_SHOP_DIR . 'template-parts/kit-selector.php'; ?>
<?php fit_native_cut( 'faq' ); ?>
		<?php echo do_blocks( '<!-- wp:pattern {"slug":"fit-haircare/shop-faq"} /-->' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- registered pattern markup. ?>
	<?php endif; ?>
</main>
<?php get_footer(); ?>
