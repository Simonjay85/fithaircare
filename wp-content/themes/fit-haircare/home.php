<?php
/** Posts page (FIT Journal). */

get_header();
global $wp_query;
?>
<main id="main-content" class="fit-main fit-editorial-v2 fj-list">
	<?php if ( have_posts() ) : ?>
		<?php get_template_part( 'template-parts/journal', null, array( 'posts' => $wp_query->posts, 'listing' => true ) ); ?>
		<div class="fit-container"><?php the_posts_pagination( array( 'mid_size' => 1, 'prev_text' => 'Bài trước', 'next_text' => 'Bài tiếp theo' ) ); ?></div>
	<?php else : ?>
		<div class="fit-container fit-section"><p class="fit-empty-state"><?php esc_html_e( 'Chưa có bài viết để hiển thị.', 'fit-haircare' ); ?></p></div>
	<?php endif; ?>
</main>
<?php get_footer(); ?>
