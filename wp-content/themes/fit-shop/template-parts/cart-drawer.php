<?php
/**
 * Cart drawer dialog. Opened via [data-fit-open-cart] (header trigger)
 * and after add-to-cart; renders live WooCommerce cart state.
 *
 * @package Fit_Shop
 */
?>
<dialog class="fs-drawer fs-cart-drawer" id="fit-cart-dialog" data-fit-cart-dialog aria-labelledby="fit-cart-heading">
	<div class="fs-drawer__head">
		<h2 id="fit-cart-heading">Giỏ hàng</h2>
		<button class="fs-icon-button" type="button" data-fit-close-dialog aria-label="Đóng giỏ hàng"><?php echo fit_shop_icon( 'close' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
	</div>
	<div class="fs-drawer__body">
		<p class="fs-cart-status" data-fit-shop-cart-status role="status" aria-live="polite" hidden></p>
		<?php echo fit_shop_cart_content_markup(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</div>
</dialog>
