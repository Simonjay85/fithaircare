<?php
/** Single blog post template. */

get_header();
?>
<main id="main-content" class="fit-main fit-container fit-single-post">
	<?php while ( have_posts() ) : the_post(); ?>
		<article <?php post_class( 'fit-article' ); ?>>
			<header class="fit-article__header">
				<p class="fit-eyebrow"><?php echo wp_kses_post( get_the_category_list( ' / ' ) ); ?></p>
				<h1><?php the_title(); ?></h1>
				<p class="fit-article__meta"><time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></p>
			</header>
			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="fit-article__featured"><?php the_post_thumbnail( 'full', array( 'loading' => 'eager', 'decoding' => 'async' ) ); ?></figure>
			<?php endif; ?>
			<div class="fit-entry-content">
				<?php the_content(); ?>
				<?php wp_link_pages( array( 'before' => '<nav class="fit-page-links" aria-label="' . esc_attr__( 'Trang', 'fit-haircare' ) . '">', 'after' => '</nav>' ) ); ?>
			</div>
			<footer class="fit-article__footer">
				<?php the_post_navigation( array( 'prev_text' => '<span>← Bài trước</span><strong>%title</strong>', 'next_text' => '<span>Bài tiếp theo →</span><strong>%title</strong>' ) ); ?>
			</footer>
			<?php if ( comments_open() || get_comments_number() ) : ?>
				<div class="fit-comments"><?php comments_template(); ?></div>
			<?php endif; ?>
		</article>
	<?php endwhile; ?>
</main>
<?php get_footer(); ?>
