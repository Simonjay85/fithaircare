<?php
/**
 * Shop, product-category and product-tag archives.
 * Singles are ordered Serum Phyto Boost first, then shampoo and
 * conditioner; combos follow in wide cards. The ?danh-muc= filter route
 * is applied server-side (pre_get_posts in inc/woocommerce.php) so
 * category links work without JavaScript.
 *
 * @package Fit_Shop
 */

get_header();
$fit_shop_singles = array();
$fit_shop_combos  = array();
if ( woocommerce_product_loop() ) {
	while ( have_posts() ) {
		the_post();
		$fit_shop_item = wc_get_product( get_the_ID() );
		if ( ! $fit_shop_item ) {
			continue;
		}
		if ( 'combo' === fit_shop_product_filter_key( $fit_shop_item ) ) {
			$fit_shop_combos[] = $fit_shop_item;
		} else {
			$fit_shop_singles[] = $fit_shop_item;
		}
	}
	rewind_posts();
}
// Phyto Boost (serum) first among singles, then shampoo, conditioner, others.
$fit_shop_single_order = array( 'serum' => 0, 'keep-thick' => 1, 'shampoo' => 2, 'conditioner' => 3 );
usort(
	$fit_shop_singles,
	static function ( $a, $b ) use ( $fit_shop_single_order ) {
		$ka = fit_shop_product_group_key( $a );
		$kb = fit_shop_product_group_key( $b );
		$oa = isset( $fit_shop_single_order[ $ka ] ) ? $fit_shop_single_order[ $ka ] : 4;
		$ob = isset( $fit_shop_single_order[ $kb ] ) ? $fit_shop_single_order[ $kb ] : 4;
		if ( $oa === $ob ) {
			return (int) $a->get_menu_order() <=> (int) $b->get_menu_order();
		}
		return $oa <=> $ob;
	}
);
$fit_shop_title    = woocommerce_page_title( false );
$fit_shop_filter   = isset( $_GET['danh-muc'] ) ? sanitize_title( wp_unslash( $_GET['danh-muc'] ) ) : 'all'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only catalog filter.
$fit_shop_filters  = array(
	'all'       => 'Tất cả',
	'dau-goi'   => 'Dầu gội',
	'dau-xa'    => 'Dầu xả',
	'serum'     => 'Serum',
	'combo'     => 'Combo',
);
?>
<main id="main-content" class="fs-main fs-shop-archive fhs-shop">
	<header class="fs-shop-hero">
		<div class="fs-container fs-shop-hero__inner">
			<div class="fs-shop-hero__copy">
				<?php
				$fit_shop_trail = array( array( 'Cửa hàng', is_shop() ? null : fit_shop_url() ) );
				if ( ! is_shop() ) {
					$fit_shop_trail[] = array( $fit_shop_title, null );
				}
				fit_shop_breadcrumbs( $fit_shop_trail );
				?>
				<h1><?php echo esc_html( $fit_shop_title ); ?></h1>
				<?php if ( is_product_category() && term_description() ) : ?>
					<div class="fs-shop-hero__lead"><?php echo wp_kses_post( term_description() ); ?></div>
				<?php else : ?>
					<p class="fs-shop-hero__lead">Chăm sóc tóc và da đầu cho nam giới theo quy trình rõ ràng — chọn từng chai 250 ml hoặc theo bộ, với hai hương Gừng và Trầm. Giá và tồn kho cập nhật trực tiếp tại cửa hàng.</p>
				<?php endif; ?>
			</div>
			<figure class="fs-shop-hero__media">
				<img src="<?php echo esc_url( fit_shop_asset_url( 'images/ice.webp' ) ); ?>" alt="Bộ ba chăm sóc tóc FIT" decoding="async" fetchpriority="high">
			</figure>
		</div>
	</header>

	<div class="fs-container">
		<?php woocommerce_output_all_notices(); ?>
		<?php if ( $fit_shop_singles || $fit_shop_combos ) : ?>
			<div class="fs-shop-toolbar">
				<nav class="fs-catalog-filters" aria-label="Lọc theo loại sản phẩm">
					<?php foreach ( $fit_shop_filters as $fit_shop_key => $fit_shop_label ) : ?>
						<a href="<?php echo esc_url( 'all' === $fit_shop_key ? fit_shop_url() : fit_shop_category_url( $fit_shop_key ) ); ?>"<?php echo $fit_shop_filter === $fit_shop_key ? ' aria-current="page"' : ''; ?> data-fit-shop-filter-link="<?php echo esc_attr( $fit_shop_key ); ?>"><?php echo esc_html( $fit_shop_label ); ?></a>
					<?php endforeach; ?>
				</nav>
				<div class="fs-shop-toolbar__end">
					<?php woocommerce_result_count(); ?>
					<?php woocommerce_catalog_ordering(); ?>
				</div>
			</div>
			<div data-fit-shop-product-region>
				<?php if ( $fit_shop_singles ) : ?>
					<section class="fs-shop-group" aria-labelledby="fit-shop-group-singles">
						<h2 class="fs-subheading" id="fit-shop-group-singles">Từng sản phẩm <span>Serum, dầu gội và dầu xả 250 ml</span></h2>
						<div class="fs-product-grid">
							<?php foreach ( $fit_shop_singles as $fit_shop_item ) : ?>
								<?php $args = array( 'product' => $fit_shop_item ); include FIT_SHOP_DIR . 'template-parts/product-card.php'; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- template-part convention. ?>
							<?php endforeach; ?>
						</div>
					</section>
				<?php endif; ?>
				<?php if ( $fit_shop_combos ) : ?>
					<section class="fs-shop-group" aria-labelledby="fit-shop-group-combos">
						<h2 class="fs-subheading" id="fit-shop-group-combos">Bộ sản phẩm <span>Gội, xả và serum trong cùng một bộ</span></h2>
						<div class="fs-product-grid fs-product-grid--stack">
							<?php foreach ( $fit_shop_combos as $fit_shop_item ) : ?>
								<?php $args = array( 'product' => $fit_shop_item, 'layout' => 'wide' ); include FIT_SHOP_DIR . 'template-parts/product-card.php'; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- template-part convention. ?>
							<?php endforeach; ?>
						</div>
					</section>
				<?php endif; ?>
			</div>
			<?php woocommerce_pagination(); ?>
		<?php else : ?>
			<div class="fs-empty-state">
				<p><?php esc_html_e( 'Chưa có sản phẩm phù hợp trong danh mục này.', 'fit-shop' ); ?></p>
				<a class="fs-button fs-button--outline" href="<?php echo esc_url( fit_shop_url() ); ?>">Xem tất cả sản phẩm <?php echo fit_shop_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
			</div>
		<?php endif; ?>
	</div>
	<?php if ( function_exists( 'is_shop' ) && is_shop() ) : ?>
		<?php echo do_blocks( '<!-- wp:pattern {"slug":"fit-haircare/shop-routine-band"} /-->' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- registered pattern markup. ?>
		<?php echo do_blocks( '<!-- wp:pattern {"slug":"fit-haircare/shop-faq"} /-->' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- registered pattern markup. ?>
	<?php endif; ?>
</main>
<?php get_footer(); ?>
