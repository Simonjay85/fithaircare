<?php
/** WooCommerce product detail using native Woo product and variation forms. */

get_header();
?>
<main id="main-content" class="fit-main fit-single-product">
	<div class="fit-container">
		<?php woocommerce_breadcrumb(); ?>
		<?php woocommerce_content(); ?>
	</div>
</main>
<?php get_footer(); ?>
