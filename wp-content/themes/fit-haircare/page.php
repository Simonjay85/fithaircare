<?php
/** Standard Gutenberg page template. */

get_header();
?>
<main id="main-content" class="fit-main fit-container fit-page">
	<?php while ( have_posts() ) : the_post(); ?>
		<article <?php post_class( 'fit-page__article' ); ?>>
			<header class="fit-page-heading">
				<p class="fit-eyebrow">FIT HAIRCARE</p>
				<h1><?php the_title(); ?></h1>
			</header>
			<div class="fit-entry-content">
				<?php the_content(); ?>
				<?php wp_link_pages( array( 'before' => '<nav class="fit-page-links" aria-label="' . esc_attr__( 'Trang', 'fit-haircare' ) . '">', 'after' => '</nav>' ) ); ?>
			</div>
		</article>
	<?php endwhile; ?>
</main>
<?php get_footer(); ?>
