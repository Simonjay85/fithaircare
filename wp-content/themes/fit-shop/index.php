<?php
/**
 * Fallback template: post archive and any route without a dedicated
 * template. Commerce routes have their own templates (archive-product,
 * single-product, page.php commerce dispatch).
 *
 * @package Fit_Shop
 */

get_header();
?>
<main id="main-content" class="fs-main fs-archive">
	<div class="fs-container">
		<header class="fs-page-head fs-page-head--compact">
			<h1><?php esc_html_e( 'Kiến thức chăm sóc tóc', 'fit-shop' ); ?></h1>
		</header>
		<?php if ( have_posts() ) : ?>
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
			<?php the_posts_pagination( array( 'mid_size' => 1, 'prev_text' => 'Bài trước', 'next_text' => 'Bài tiếp theo' ) ); ?>
		<?php else : ?>
			<p class="fs-empty-state"><?php esc_html_e( 'Chưa có bài viết để hiển thị.', 'fit-shop' ); ?></p>
		<?php endif; ?>
	</div>
</main>
<?php get_footer(); ?>
