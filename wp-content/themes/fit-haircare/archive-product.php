<?php
/** WooCommerce shop and product category archive. */

get_header();
?>
<main id="main-content" class="fit-main fit-shop-archive">
	<div class="fit-container">
		<?php woocommerce_output_all_notices(); ?>
		<header class="fit-page-heading fit-page-heading--shop">
			<p class="fit-eyebrow">BỘ SƯU TẬP FIT HAIRCARE</p>
			<h1><?php echo esc_html( woocommerce_page_title( false ) ); ?></h1>
			<?php if ( is_product_category() ) : ?><div class="fit-archive-description"><?php echo wp_kses_post( term_description() ); ?></div><?php endif; ?>
		</header>
		<?php if ( woocommerce_product_loop() ) : ?>
			<div class="fit-shop-toolbar">
				<?php woocommerce_result_count(); ?>
				<?php woocommerce_catalog_ordering(); ?>
			</div>
			<div class="fit-catalog-filters" role="group" aria-label="Lọc theo loại sản phẩm" data-fit-filters>
				<button type="button" data-fit-filter="all" aria-pressed="true">Tất cả</button>
				<button type="button" data-fit-filter="dau-goi" aria-pressed="false">Dầu gội</button>
				<button type="button" data-fit-filter="dau-xa" aria-pressed="false">Dầu xả</button>
				<button type="button" data-fit-filter="serum" aria-pressed="false">Serum</button>
				<button type="button" data-fit-filter="combo" aria-pressed="false">Combo</button>
			</div>
			<div class="fit-product-grid" data-fit-product-grid>
				<?php while ( have_posts() ) : the_post(); ?>
					<?php $fit_product = wc_get_product( get_the_ID() ); ?>
					<?php if ( $fit_product ) : ?><?php get_template_part( 'template-parts/product-card', null, array( 'product' => $fit_product ) ); ?><?php endif; ?>
				<?php endwhile; ?>
			</div>
			<?php woocommerce_pagination(); ?>
		<?php else : ?>
			<div class="fit-empty-state"><p><?php esc_html_e( 'Chưa có sản phẩm phù hợp trong danh mục này.', 'fit-haircare' ); ?></p><a class="fit-button fit-button--outline" href="<?php echo esc_url( fit_shop_url() ); ?>">Xem tất cả sản phẩm <?php echo fit_icon( 'arrow' ); ?></a></div>
		<?php endif; ?>
	</div>
</main>
<?php get_footer(); ?>
