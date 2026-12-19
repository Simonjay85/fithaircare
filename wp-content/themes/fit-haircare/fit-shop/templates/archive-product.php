<?php
/**
 * FIT storefront archive. Expand variable products into their real, purchasable
 * variation records so every scent has its own price, stock and destination.
 */
require_once FIT_SHOP_DIR . 'inc/edition-catalog.php';
get_header();

$edition_filter = isset( $_GET['danh-muc'] ) ? sanitize_title( wp_unslash( $_GET['danh-muc'] ) ) : 'all'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$edition_scent = isset( $_GET['huong'] ) ? sanitize_title( wp_unslash( $_GET['huong'] ) ) : 'all'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$edition_filters = array( 'all' => 'Tất cả sản phẩm', 'dau-goi' => 'Dầu gội', 'dau-xa' => 'Dầu xả', 'serum' => 'Serum', 'combo' => 'Bộ sản phẩm' );
$edition_scents = array( 'all' => 'Mọi hương', 'ginger' => 'Gừng', 'oudwood' => 'Trầm Hương' );
if ( ! isset( $edition_filters[ $edition_filter ] ) ) {
	$edition_filter = 'all';
}
if ( ! isset( $edition_scents[ $edition_scent ] ) ) {
	$edition_scent = 'all';
}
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
$edition_filter_url = static function ( $category, $scent ) {
	$args = array();
	if ( 'all' !== $category ) {
		$args['danh-muc'] = $category;
	}
	if ( 'all' !== $scent ) {
		$args['huong'] = $scent;
	}
	if ( isset( $_GET['orderby'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$args['orderby'] = sanitize_text_field( wp_unslash( $_GET['orderby'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	}
	return add_query_arg( $args, fit_shop_url() ) . '#fit-edition-catalog';
};
?>
<main id="main-content" class="fit-edition-shop fhs-shop">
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
	<div class="fit-edition-shop__content" id="fit-edition-catalog">
		<?php woocommerce_output_all_notices(); ?>
		<?php if ( $edition_bundles && $edition_singles ) : ?>
			<nav class="catalog-jump" aria-label="Xem nhanh">
				<a href="#fit-edition-singles">Sản phẩm lẻ <span>↓</span></a>
				<a href="#fit-edition-bundles">Bộ chăm sóc <span>↓</span></a>
				<a href="<?php echo esc_url( home_url( '/#lieu-trinh' ) ); ?>">Tìm liệu trình phù hợp <span>→</span></a>
			</nav>
		<?php endif; ?>
		<nav class="fit-edition-shop__filters" aria-label="Loại sản phẩm">
			<?php foreach ( $edition_filters as $edition_key => $edition_label ) : ?>
				<a href="<?php echo esc_url( $edition_filter_url( $edition_key, $edition_scent ) ); ?>"<?php echo $edition_filter === $edition_key ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $edition_label ); ?></a>
			<?php endforeach; ?>
		</nav>
		<div class="fit-edition-shop__tools">
			<nav class="fit-edition-shop__scents" aria-label="Lọc theo hương">
				<span>Hương</span>
				<?php foreach ( $edition_scents as $edition_key => $edition_label ) : ?>
					<a href="<?php echo esc_url( $edition_filter_url( $edition_filter, $edition_key ) ); ?>"<?php echo $edition_scent === $edition_key ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $edition_label ); ?></a>
				<?php endforeach; ?>
			</nav>
			<?php woocommerce_catalog_ordering(); ?>
		</div>
		<?php if ( $edition_singles || $edition_bundles ) : ?>
			<?php foreach ( array( 'singles' => array( 'Sản phẩm lẻ', $edition_singles ), 'bundles' => array( 'Bộ sản phẩm', $edition_bundles ) ) as $edition_section => $edition_section_data ) : ?>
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
	</div>
	<?php if ( function_exists( 'is_shop' ) && is_shop() ) : ?>
		<?php echo do_blocks( '<!-- wp:pattern {"slug":"fit-haircare/shop-routine-band"} /-->' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- registered pattern markup. ?>
		<?php echo do_blocks( '<!-- wp:pattern {"slug":"fit-haircare/shop-faq"} /-->' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- registered pattern markup. ?>
	<?php endif; ?>
</main>
<?php get_footer(); ?>
