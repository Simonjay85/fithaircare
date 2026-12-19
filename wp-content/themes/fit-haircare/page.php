<?php
/**
 * Standard page template.
 * Cart, checkout and account pages get a wide commerce layout; every other page
 * (Về FIT, Thành phần, So sánh, policy pages…) gets the editorial layout with an
 * automatic table of contents when the page has three or more sections.
 */

get_header();
$fit_is_commerce = ( function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() ) )
	|| has_shortcode( (string) get_post_field( 'post_content', get_queried_object_id() ), 'woocommerce_order_tracking' );
?>
<?php while ( have_posts() ) : the_post(); ?>
	<?php if ( $fit_is_commerce ) : ?>
		<main id="main-content" class="fit-main fit-commerce-page">
			<div class="fit-container">
				<header class="fit-page-hero fit-page-hero--compact">
					<?php fit_breadcrumbs( array( array( get_the_title(), null ) ) ); ?>
					<h1><?php the_title(); ?></h1>
				</header>
				<article <?php post_class( 'fit-commerce-page__body' ); ?>>
					<?php the_content(); ?>
				</article>
			</div>
		</main>
	<?php else : ?>
		<main id="main-content" class="fit-main fit-editorial-v2 fit-edition fit-editorial-page">
			<div class="fe-progress" aria-hidden="true"></div>
			<?php fit_native_cut( '+document' ); ?>
			<article <?php post_class( 'fit-container' ); ?>>
				<?php fit_native_cut( 'hero' ); ?>
				<header class="fit-page-hero<?php echo has_post_thumbnail() ? ' fit-page-hero--media' : ''; ?>">
					<?php fit_breadcrumbs( array( array( get_the_title(), null ) ) ); ?>
					<h1><?php the_title(); ?></h1>
					<?php if ( has_post_thumbnail() ) : ?>
						<figure class="fit-page-hero__media"><?php the_post_thumbnail( 'large' ); ?></figure>
					<?php endif; ?>
				</header>
				<?php fit_native_cut( '+body' ); ?>
				<div class="fe-story">
					<aside class="fe-aside"><nav aria-label="Mục lục"></nav></aside>
					<div class="fe-text fit-prose">
						<?php if ( empty( $GLOBALS['fit_native_boundary'] ) ) { the_content(); } ?>
						<?php fit_native_cut( '-body' ); ?>
						<?php wp_link_pages( array( 'before' => '<nav class="fit-page-links" aria-label="' . esc_attr__( 'Trang', 'fit-haircare' ) . '">', 'after' => '</nav>' ) ); ?>
					</div>
				</div>
				<?php fit_native_cut( '-document' ); ?>
			</article>
			<?php fit_native_cut( 'help' ); ?>
			<?php get_template_part( 'template-parts/help-band' ); ?>
		</main>
	<?php endif; ?>
<?php endwhile; ?>
<?php get_footer(); ?>
