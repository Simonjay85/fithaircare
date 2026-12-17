<?php
/**
 * Cart route (/gio-hang/). Renders the page's WooCommerce cart block or
 * shortcode content; falls back to [woocommerce_cart] when the page has
 * no content yet. All totals, coupons and stock checks stay in WooCommerce.
 *
 * @package Fit_Shop
 */
?>
<main id="main-content" class="fs-main fs-commerce-page">
	<div class="fs-container">
		<header class="fs-page-head fs-page-head--compact">
			<?php fit_shop_breadcrumbs( array( array( 'Giỏ hàng', null ) ) ); ?>
			<h1><?php the_title(); ?></h1>
		</header>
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
	</div>
</main>
