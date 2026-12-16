<?php
/** Posts page. */

get_header();
$fit_posts_page_id = (int) get_option( 'page_for_posts' );
$fit_posts_title   = $fit_posts_page_id ? get_the_title( $fit_posts_page_id ) : 'Kiến thức chăm sóc tóc';
?>
<main id="main-content" class="fit-main fit-container fit-archive">
	<header class="fit-page-heading">
		<p class="fit-eyebrow">FIT JOURNAL</p>
		<h1><?php echo esc_html( $fit_posts_title ); ?></h1>
		<p><?php esc_html_e( 'Hướng dẫn và thông tin chăm sóc tóc từ FIT.', 'fit-haircare' ); ?></p>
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
