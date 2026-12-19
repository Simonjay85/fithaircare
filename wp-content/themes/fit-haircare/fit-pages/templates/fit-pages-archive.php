<?php
/**
 * Blog category, tag and date archives. Mirrors archive.php (and the
 * index.php fallback heading) with the FIT Pages hero band.
 *
 * @package Fit_Haircare
 * @subpackage Fit_Pages
 */

get_header();
?>
<main id="main-content" class="fit-main fit-editorial-v2 fit-archive fit-pages">
<?php fit_native_cut( 'hero' ); ?>
	<section class="fp-hero" aria-label="<?php echo esc_attr( wp_strip_all_tags( get_the_archive_title() ) ); ?>">
		<div class="fit-container fp-hero__inner fp-hero__inner--solo">
			<div>
				<?php fit_breadcrumbs( array( array( 'Kiến thức', fit_page_url( 'kien-thuc' ) ), array( wp_strip_all_tags( get_the_archive_title() ), null ) ) ); ?>
				<p class="fit-eyebrow">Kiến thức FIT</p>
				<h1><?php the_archive_title(); ?></h1>
				<?php the_archive_description( '<div class="fp-hero__lead">', '</div>' ); ?>
			</div>
		</div>
	</section>
<?php fit_native_cut( 'posts' ); ?>
	<div class="fit-container">
		<?php if ( have_posts() ) : ?>
			<div class="fj-grid fit-post-grid" style="margin-top:clamp(32px,4vw,56px)">
				<?php while ( have_posts() ) : the_post(); ?>
					<?php get_template_part( 'template-parts/post-card' ); ?>
				<?php endwhile; ?>
			</div>
			<?php the_posts_pagination( array( 'mid_size' => 1, 'prev_text' => 'Bài trước', 'next_text' => 'Bài tiếp theo' ) ); ?>
		<?php else : ?>
			<p class="fit-empty-state" style="margin-top:clamp(32px,4vw,56px)"><?php esc_html_e( 'Chưa có bài viết trong chuyên mục này.', 'fit-haircare' ); ?></p>
		<?php endif; ?>
	</div>
</main>
<?php get_footer(); ?>
