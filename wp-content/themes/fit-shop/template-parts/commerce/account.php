<?php
/**
 * My-account route (/tai-khoan/) with all endpoints (orders, downloads,
 * addresses, payment methods, edit account, lost password). Renders the
 * page content; falls back to [woocommerce_my_account].
 *
 * @package Fit_Shop
 */
?>
<main id="main-content" class="fs-main fs-commerce-page">
	<div class="fs-container">
		<header class="fs-page-head fs-page-head--compact">
			<?php fit_shop_breadcrumbs( array( array( 'Tài khoản', null ) ) ); ?>
			<h1><?php the_title(); ?></h1>
		</header>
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
	</div>
</main>
