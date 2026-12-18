<?php
/** WooCommerce shop and product category archive. */

get_header();
$fit_singles = array();
$fit_combos  = array();
if ( woocommerce_product_loop() ) {
	while ( have_posts() ) {
		the_post();
		$fit_item = wc_get_product( get_the_ID() );
		if ( ! $fit_item ) {
			continue;
		}
		if ( 'combo' === fit_product_filter_key( $fit_item ) ) {
			$fit_combos[] = $fit_item;
		} else {
			$fit_singles[] = $fit_item;
		}
	}
	rewind_posts();
}
$fit_title = woocommerce_page_title( false );
?>
<main id="main-content" class="fit-main fit-shop-archive">
	<div class="fit-container">
		<header class="fit-shop-hero">
			<div class="fit-shop-hero__copy">
				<?php
				$fit_trail = array( array( 'Cửa hàng', is_shop() ? null : fit_shop_url() ) );
				if ( ! is_shop() ) {
					$fit_trail[] = array( $fit_title, null );
				}
				fit_breadcrumbs( $fit_trail );
				?>
				<p class="fit-eyebrow">Bộ sưu tập FIT Haircare</p>
				<h1><?php echo esc_html( $fit_title ); ?></h1>
				<?php if ( is_product_category() && term_description() ) : ?>
					<div class="fit-page-hero__lead"><?php echo wp_kses_post( term_description() ); ?></div>
				<?php else : ?>
					<p class="fit-page-hero__lead">Dầu gội Active Shampoo, dầu xả Active Conditioner và serum Phyto Boost — chọn từng chai hoặc theo bộ, với hai hương Gừng và Trầm.</p>
				<?php endif; ?>
			</div>
			<div class="fit-shop-hero__media"><img src="<?php echo esc_url( fit_asset_url( 'images/ice.webp' ) ); ?>" alt="Bộ ba chăm sóc tóc FIT trên mặt nước" decoding="async" fetchpriority="high"></div>
		</header>
		<?php woocommerce_output_all_notices(); ?>
		<?php if ( $fit_singles || $fit_combos ) : ?>
			<div class="fit-shop-toolbar">
				<div class="fit-catalog-filters" role="group" aria-label="Lọc theo loại sản phẩm" data-fit-filters>
					<button type="button" data-fit-filter="all" aria-pressed="true">Tất cả</button>
					<button type="button" data-fit-filter="dau-goi" aria-pressed="false">Dầu gội</button>
					<button type="button" data-fit-filter="dau-xa" aria-pressed="false">Dầu xả</button>
					<button type="button" data-fit-filter="serum" aria-pressed="false">Serum</button>
					<button type="button" data-fit-filter="combo" aria-pressed="false">Combo</button>
				</div>
				<div class="fit-shop-toolbar__end">
					<?php woocommerce_result_count(); ?>
					<?php woocommerce_catalog_ordering(); ?>
				</div>
			</div>
			<div data-fit-product-grid>
				<?php if ( $fit_singles ) : ?>
					<section class="fit-shop-group" data-fit-group aria-labelledby="fit-group-singles">
						<h2 class="fit-subheading" id="fit-group-singles">Từng sản phẩm <span>Dầu gội, dầu xả và serum 250 ml</span></h2>
						<div class="fit-product-grid">
							<?php foreach ( $fit_singles as $fit_item ) : ?>
								<?php get_template_part( 'template-parts/product-card', null, array( 'product' => $fit_item ) ); ?>
							<?php endforeach; ?>
						</div>
					</section>
				<?php endif; ?>
				<?php if ( $fit_combos ) : ?>
					<section class="fit-shop-group" data-fit-group aria-labelledby="fit-group-combos">
						<h2 class="fit-subheading" id="fit-group-combos">Bộ sản phẩm <span>Gội, xả và serum trong cùng một bộ</span></h2>
						<div class="fit-product-grid fit-product-grid--wide">
							<?php foreach ( $fit_combos as $fit_item ) : ?>
								<?php get_template_part( 'template-parts/product-card', null, array( 'product' => $fit_item, 'layout' => 'wide' ) ); ?>
							<?php endforeach; ?>
						</div>
					</section>
				<?php endif; ?>
			</div>
			<?php woocommerce_pagination(); ?>
		<?php else : ?>
			<div class="fit-empty-state"><p><?php esc_html_e( 'Chưa có sản phẩm phù hợp trong danh mục này.', 'fit-haircare' ); ?></p><a class="fit-button fit-button--outline" href="<?php echo esc_url( fit_shop_url() ); ?>">Xem tất cả sản phẩm <?php echo fit_icon( 'arrow' ); ?></a></div>
		<?php endif; ?>
	</div>
</main>
<?php get_footer(); ?>
