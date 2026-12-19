<?php
/** Blog, category, tag, and date archives. */

get_header();
?>
<main id="main-content" class="fit-main fit-editorial-v2 fit-archive">
	<div class="fit-container">
		<header class="fit-page-hero fit-page-hero--plain">
			<?php fit_breadcrumbs( array( array( 'Kiến thức', fit_page_url( 'kien-thuc' ) ), array( wp_strip_all_tags( get_the_archive_title() ), null ) ) ); ?>
			<p class="fit-eyebrow">Kiến thức FIT</p>
			<h1><?php the_archive_title(); ?></h1>
			<?php the_archive_description( '<div class="fit-page-hero__lead">', '</div>' ); ?>
		</header>
		<?php if ( have_posts() ) : ?>
			<div class="fj-grid fit-post-grid">
				<?php while ( have_posts() ) : the_post(); ?>
					<?php get_template_part( 'template-parts/post-card' ); ?>
				<?php endwhile; ?>
			</div>
			<?php the_posts_pagination( array( 'mid_size' => 1, 'prev_text' => 'Bài trước', 'next_text' => 'Bài tiếp theo' ) ); ?>
		<?php else : ?>
			<p class="fit-empty-state"><?php esc_html_e( 'Chưa có bài viết trong chuyên mục này.', 'fit-haircare' ); ?></p>
		<?php endif; ?>
	</div>
</main>
<?php get_footer(); ?>
