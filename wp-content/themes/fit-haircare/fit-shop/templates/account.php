<?php
/**
 * My-account route template (selected via template_include for
 * is_account_page(), including orders/downloads/addresses/payment
 * methods/edit-account/lost-password endpoints). Reuses the active
 * theme's shared header/footer. Renders the page content; falls back
 * to [woocommerce_my_account].
 *
 * @package Fit_Shop
 */

get_header();
?>
<?php while ( have_posts() ) : the_post(); ?>
<main id="main-content" class="fs-main fs-commerce-page">
<?php fit_native_cut( '+commerce' ); ?>
	<div class="fs-container">
<?php fit_native_cut( 'hero' ); ?>
		<header class="fs-page-head fs-page-head--compact">
			<?php fit_shop_breadcrumbs( array( array( 'Tài khoản', null ) ) ); ?>
			<h1><?php the_title(); ?></h1>
		</header>
<?php fit_native_cut( 'transaction' ); ?>
		<?php woocommerce_output_all_notices(); ?>
		<article <?php post_class( 'fs-commerce-body' ); ?>>
			<?php
			$fit_shop_content = trim( (string) get_post_field( 'post_content', get_the_ID() ) );
			if ( '' !== $fit_shop_content ) {
				the_content();
			} else {
				echo do_shortcode( '[woocommerce_my_account]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}
			?>
		</article>
<?php fit_native_cut( '-commerce' ); ?>
	</div>
</main>
<?php endwhile; ?>
<?php get_footer(); ?>
