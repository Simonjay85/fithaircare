<?php
/**
 * Search results. Product searches (the header form submits
 * ?s=…&post_type=product) render WooCommerce product cards; keep the
 * WooCommerce result count and ordering so the route stays useful.
 *
 * @package Fit_Shop
 */

get_header();
$fit_shop_query = get_search_query();
$fit_shop_is_product_search = isset( $_GET['post_type'] ) && 'product' === sanitize_key( wp_unslash( $_GET['post_type'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only search.
?>
<main id="main-content" class="fs-main fs-search">
	<div class="fs-container">
		<header class="fs-page-head fs-page-head--compact">
			<h1><?php echo esc_html( sprintf( 'Kết quả cho “%s”', $fit_shop_query ) ); ?></h1>
			<form class="fs-search-form fs-search-form--inline" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
				<label for="fit-shop-search-page">Tìm sản phẩm</label>
				<div class="fs-search-form__row">
					<input id="fit-shop-search-page" type="search" name="s" value="<?php echo esc_attr( $fit_shop_query ); ?>" placeholder="Dầu gội, dầu xả, serum…">
					<input type="hidden" name="post_type" value="product">
					<button type="submit">Tìm kiếm</button>
				</div>
			</form>
		</header>
		<?php woocommerce_output_all_notices(); ?>
		<?php if ( have_posts() ) : ?>
			<?php if ( $fit_shop_is_product_search ) : ?>
				<div class="fs-shop-toolbar">
					<?php woocommerce_result_count(); ?>
					<?php woocommerce_catalog_ordering(); ?>
				</div>
				<div class="fs-product-grid">
					<?php
					while ( have_posts() ) :
						the_post();
						$fit_shop_found = wc_get_product( get_the_ID() );
						if ( $fit_shop_found ) {
							get_template_part( 'template-parts/product-card', null, array( 'product' => $fit_shop_found ) );
						}
					endwhile;
					?>
				</div>
			<?php else : ?>
				<div class="fs-post-list">
					<?php
					while ( have_posts() ) :
						the_post();
						?>
						<article <?php post_class( 'fs-post-row' ); ?>>
							<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
							<div class="fs-post-row__excerpt"><?php the_excerpt(); ?></div>
						</article>
					<?php endwhile; ?>
				</div>
			<?php endif; ?>
			<?php the_posts_pagination( array( 'mid_size' => 1, 'prev_text' => 'Bài trước', 'next_text' => 'Bài tiếp theo' ) ); ?>
		<?php else : ?>
			<div class="fs-empty-state">
				<p><?php esc_html_e( 'Không tìm thấy kết quả phù hợp. Thử tìm “serum”, “dầu gội” hoặc “combo”.', 'fit-shop' ); ?></p>
				<a class="fs-button fs-button--outline" href="<?php echo esc_url( fit_shop_url() ); ?>">Xem tất cả sản phẩm <?php echo fit_shop_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
			</div>
		<?php endif; ?>
	</div>
</main>
<?php get_footer(); ?>
