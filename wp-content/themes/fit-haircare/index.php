<?php
/** Fallback post archive. */

get_header();
?>
<main id="main-content" class="fit-main fit-container fit-archive">
	<header class="fit-page-heading">
		<p class="fit-eyebrow">FIT JOURNAL</p>
		<h1><?php esc_html_e( 'Kiến thức chăm sóc tóc', 'fit-haircare' ); ?></h1>
	</header>
	<?php if ( have_posts() ) : ?>
		<div class="fit-post-grid">
			<?php while ( have_posts() ) : the_post(); ?>
				<?php get_template_part( 'template-parts/post-card' ); ?>
			<?php endwhile; ?>
		</div>
		<?php the_posts_pagination( array( 'mid_size' => 1, 'prev_text' => 'Bài trước', 'next_text' => 'Bài tiếp theo' ) ); ?>
	<?php else : ?>
		<p class="fit-empty-state"><?php esc_html_e( 'Chưa có bài viết để hiển thị.', 'fit-haircare' ); ?></p>
	<?php endif; ?>
</main>
<?php get_footer(); ?>
