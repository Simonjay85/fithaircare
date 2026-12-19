<?php
/** Search results for products and editorial posts. */

get_header();
$fit_product_search = 'product' === get_query_var( 'post_type' );
?>
<main id="main-content" class="fit-main fit-archive fit-search-results">
	<div class="fit-container">
		<header class="fit-page-hero fit-page-hero--plain">
			<?php fit_breadcrumbs( array( array( 'Tìm kiếm', null ) ) ); ?>
			<p class="fit-eyebrow"><?php echo $fit_product_search ? 'Cửa hàng' : 'Kiến thức FIT'; ?></p>
			<h1><?php printf( esc_html__( 'Kết quả cho: %s', 'fit-haircare' ), '<em>' . esc_html( get_search_query() ) . '</em>' ); ?></h1>
			<form class="fit-search-inline" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
				<label class="screen-reader-text" for="fit-search-again">Tìm lại</label>
				<input id="fit-search-again" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="Dầu gội, dầu xả, serum…">
				<?php if ( $fit_product_search ) : ?><input type="hidden" name="post_type" value="product"><?php endif; ?>
				<button class="fit-button" type="submit">Tìm kiếm</button>
			</form>
		</header>
		<?php if ( have_posts() ) : ?>
			<div class="<?php echo $fit_product_search ? 'fit-product-grid' : 'fj-grid fit-post-grid'; ?>"<?php echo $fit_product_search ? ' data-fit-product-grid' : ''; ?>>
				<?php while ( have_posts() ) : the_post(); ?>
					<?php if ( 'product' === get_post_type() && function_exists( 'wc_get_product' ) ) : ?>
						<?php $fit_product = wc_get_product( get_the_ID() ); ?>
						<?php if ( $fit_product ) : ?><?php get_template_part( 'template-parts/product-card', null, array( 'product' => $fit_product, 'heading' => 'h2' ) ); ?><?php endif; ?>
					<?php else : ?>
						<?php get_template_part( 'template-parts/post-card' ); ?>
					<?php endif; ?>
				<?php endwhile; ?>
			</div>
			<?php the_posts_pagination( array( 'mid_size' => 1, 'prev_text' => 'Trang trước', 'next_text' => 'Trang tiếp theo' ) ); ?>
		<?php else : ?>
			<div class="fit-empty-state"><h2>Không tìm thấy kết quả phù hợp</h2><p>Thử từ khóa khác như “dầu gội”, “Gừng” hoặc “Phyto Boost”.</p><a class="fit-button fit-button--outline" href="<?php echo esc_url( fit_shop_url() ); ?>">Xem cửa hàng <?php echo fit_icon( 'arrow' ); ?></a></div>
		<?php endif; ?>
	</div>
</main>
<?php get_footer(); ?>
