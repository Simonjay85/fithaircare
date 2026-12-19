<?php
/** WooCommerce cart drawer. */
?>
<dialog class="fit-drawer fit-cart-drawer" id="fit-cart-dialog" data-fit-cart-dialog aria-labelledby="fit-cart-heading">
	<div class="fit-drawer__heading">
		<h2 id="fit-cart-heading"><?php echo fit_icon( 'bag' ); ?> Giỏ hàng</h2>
		<button class="fit-icon-button" type="button" data-fit-close-dialog aria-label="Đóng giỏ hàng"><?php echo fit_icon( 'close' ); ?></button>
	</div>
	<div class="fit-drawer__body">
		<p class="fit-cart-status" data-fit-cart-status role="status" aria-live="polite" hidden></p>
		<?php echo fit_cart_content_markup(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</div>
</dialog>
