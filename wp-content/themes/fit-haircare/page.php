<?php
/**
 * Standard page template with the shared sapphire hero.
 *
 * @package Fit_Haircare
 */

get_header();
?>
<main id="main-content" class="fit-main fit-page">
	<?php while ( have_posts() ) : the_post(); ?>
		<?php
		$fit_has_media = has_post_thumbnail();
		$fit_is_wc     = function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() );
		?>
		<article <?php post_class(); ?>>
			<header class="fit-page-hero<?php echo $fit_has_media ? ' fit-page-hero--media' : ''; ?>">
				<div class="fit-container fit-page-hero__inner">
					<nav class="fit-crumbs" aria-label="Breadcrumb">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Trang chủ</a>
						<span aria-hidden="true">›</span>
						<span aria-current="page"><?php the_title(); ?></span>
					</nav>
					<h1><?php the_title(); ?></h1>
					<?php if ( $fit_has_media ) : ?>
						<figure class="fit-page-hero__media"><?php the_post_thumbnail( 'large' ); ?></figure>
					<?php endif; ?>
				</div>
			</header>
			<div class="fit-container fit-page__body<?php echo $fit_has_media ? ' fit-page__body--overlap' : ''; ?><?php echo $fit_is_wc ? ' fit-page__body--wc' : ''; ?>">
				<div class="fit-entry-content">
					<?php the_content(); ?>
					<?php wp_link_pages( array( 'before' => '<nav class="fit-page-links" aria-label="' . esc_attr__( 'Trang', 'fit-haircare' ) . '">', 'after' => '</nav>' ) ); ?>
				</div>
			</div>
		</article>
	<?php endwhile; ?>
</main>
<?php get_footer(); ?>
