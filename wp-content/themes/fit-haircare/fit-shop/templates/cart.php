<?php
/**
 * Cart route template (selected via template_include for is_cart()).
 * Reuses the active theme's shared header/footer. Renders the page's
 * WooCommerce cart block/shortcode content; falls back to
 * [woocommerce_cart] when the page has no content yet. All totals,
 * coupons and stock checks stay in WooCommerce.
 *
 * @package Fit_Shop
 */

get_header();
?>
<?php while ( have_posts() ) : the_post(); ?>
<main id="main-content" class="fs-main fs-commerce-page fit-basket">
<?php fit_native_cut( '+commerce' ); ?>
	<div class="fs-container">
<?php fit_native_cut( 'hero' ); ?>
		<header class="fs-page-head fs-page-head--compact">
			<?php fit_shop_breadcrumbs( array( array( 'Giỏ hàng', null ) ) ); ?>
			<div class="fit-basket-heading">
				<h1><?php the_title(); ?></h1>
				<a href="<?php echo esc_url( fit_shop_url() ); ?>"><span aria-hidden="true">←</span> Tiếp tục mua sắm</a>
			</div>
		</header>
<?php fit_native_cut( 'transaction' ); ?>
		<?php woocommerce_output_all_notices(); ?>
		<article <?php post_class( 'fs-commerce-body' ); ?>>
			<?php
			$fit_shop_content = trim( (string) get_post_field( 'post_content', get_the_ID() ) );
			if ( '' !== $fit_shop_content ) {
				the_content();
			} else {
				echo do_shortcode( '[woocommerce_cart]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}
			?>
		</article>
<?php fit_native_cut( '-commerce' ); ?>
	</div>
</main>
<?php endwhile; ?>
<?php get_footer(); ?>
