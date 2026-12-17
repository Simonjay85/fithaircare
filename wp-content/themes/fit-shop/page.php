<?php
/**
 * Page template. Commerce routes keep a focused, wide layout:
 * cart, checkout (incl. order-pay / order-received), my-account and the
 * order-tracking shortcode page. All other pages render their editor
 * content in a readable measure.
 *
 * @package Fit_Shop
 */

get_header();
$fit_shop_is_cart     = function_exists( 'is_cart' ) && is_cart();
$fit_shop_is_checkout = function_exists( 'is_checkout' ) && is_checkout();
$fit_shop_is_account  = function_exists( 'is_account_page' ) && is_account_page();
$fit_shop_is_tracking = has_shortcode( (string) get_post_field( 'post_content', get_queried_object_id() ), 'woocommerce_order_tracking' );
?>
<?php while ( have_posts() ) : the_post(); ?>
	<?php if ( $fit_shop_is_cart ) : ?>
		<?php get_template_part( 'template-parts/commerce/cart' ); ?>
	<?php elseif ( $fit_shop_is_checkout ) : ?>
		<?php get_template_part( 'template-parts/commerce/checkout' ); ?>
	<?php elseif ( $fit_shop_is_account ) : ?>
		<?php get_template_part( 'template-parts/commerce/account' ); ?>
	<?php elseif ( $fit_shop_is_tracking ) : ?>
		<main id="main-content" class="fs-main fs-commerce-page">
			<div class="fs-container">
				<header class="fs-page-head fs-page-head--compact">
					<?php fit_shop_breadcrumbs( array( array( get_the_title(), null ) ) ); ?>
					<h1><?php the_title(); ?></h1>
				</header>
				<article <?php post_class( 'fs-commerce-body' ); ?>><?php the_content(); ?></article>
			</div>
		</main>
	<?php else : ?>
		<main id="main-content" class="fs-main fs-page">
			<div class="fs-container">
				<header class="fs-page-head<?php echo has_post_thumbnail() ? ' fs-page-head--media' : ''; ?>">
					<?php fit_shop_breadcrumbs( array( array( get_the_title(), null ) ) ); ?>
					<h1><?php the_title(); ?></h1>
					<?php if ( has_post_thumbnail() ) : ?>
						<figure class="fs-page-head__media"><?php the_post_thumbnail( 'large' ); ?></figure>
					<?php endif; ?>
				</header>
				<article <?php post_class( 'fs-prose' ); ?>>
					<?php the_content(); ?>
					<?php wp_link_pages( array( 'before' => '<nav class="fs-page-links" aria-label="' . esc_attr__( 'Trang', 'fit-shop' ) . '">', 'after' => '</nav>' ) ); ?>
				</article>
			</div>
		</main>
	<?php endif; ?>
<?php endwhile; ?>
<?php get_footer(); ?>
