<?php
/** Search results for products and editorial posts. */

get_header();
$fit_product_search = 'product' === get_query_var( 'post_type' );
?>
<main id="main-content" class="fit-main fit-container fit-archive fit-search-results">
	<header class="fit-page-heading">
		<p class="fit-eyebrow"><?php echo $fit_product_search ? 'CỬA HÀNG' : 'FIT JOURNAL'; ?></p>
		<h1><?php printf( esc_html__( 'Kết quả cho: %s', 'fit-haircare' ), '<em>' . esc_html( get_search_query() ) . '</em>' ); ?></h1>
	</header>
	<?php if ( have_posts() ) : ?>
		<div class="<?php echo $fit_product_search ? 'fit-product-grid' : 'fit-post-grid'; ?>"<?php echo $fit_product_search ? ' data-fit-product-grid' : ''; ?>>
			<?php while ( have_posts() ) : the_post(); ?>
				<?php if ( 'product' === get_post_type() && function_exists( 'wc_get_product' ) ) : ?>
					<?php $fit_product = wc_get_product( get_the_ID() ); ?>
					<?php if ( $fit_product ) : ?><?php get_template_part( 'template-parts/product-card', null, array( 'product' => $fit_product ) ); ?><?php endif; ?>
				<?php else : ?>
					<?php get_template_part( 'template-parts/post-card' ); ?>
				<?php endif; ?>
			<?php endwhile; ?>
		</div>
		<?php the_posts_pagination( array( 'mid_size' => 1, 'prev_text' => 'Trang trước', 'next_text' => 'Trang tiếp theo' ) ); ?>
	<?php else : ?>
		<div class="fit-empty-state"><p><?php esc_html_e( 'Không tìm thấy kết quả phù hợp.', 'fit-haircare' ); ?></p><a class="fit-button fit-button--outline" href="<?php echo esc_url( fit_shop_url() ); ?>">Xem cửa hàng <?php echo fit_icon( 'arrow' ); ?></a></div>
	<?php endif; ?>
</main>
<?php get_footer(); ?>
