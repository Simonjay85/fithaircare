<?php
/** Live WooCommerce cart markup for the drawer and fragments. */

$fit_cart = function_exists( 'WC' ) ? WC()->cart : null;
?>
<div id="fit-cart-content" class="fit-cart-content">
	<?php if ( ! $fit_cart || $fit_cart->is_empty() ) : ?>
		<div class="fit-cart-empty">
			<p class="fit-eyebrow">Giỏ hàng</p>
			<h3>Giỏ hàng đang trống</h3>
			<p>Chọn sản phẩm để tiếp tục.</p>
			<a class="fit-button fit-button--dark" href="<?php echo esc_url( fit_shop_url() ); ?>">Xem cửa hàng <?php echo fit_icon( 'arrow' ); ?></a>
		</div>
	<?php else : ?>
		<ul class="fit-cart-items">
			<?php foreach ( $fit_cart->get_cart() as $fit_cart_key => $fit_cart_item ) : ?>
				<?php
				$fit_item_product = isset( $fit_cart_item['data'] ) ? $fit_cart_item['data'] : false;
				if ( ! $fit_item_product || ! $fit_item_product->exists() ) {
					continue;
				}
				$fit_item_url = $fit_item_product->is_visible() ? $fit_item_product->get_permalink( $fit_cart_item ) : '';
				$fit_quantity = (int) $fit_cart_item['quantity'];
				?>
				<li class="fit-cart-item">
					<div class="fit-cart-item__image"><?php echo $fit_item_product->get_image( 'woocommerce_thumbnail', array( 'loading' => 'lazy', 'decoding' => 'async' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
					<div class="fit-cart-item__info">
						<?php if ( $fit_item_url ) : ?><a class="fit-cart-item__name" href="<?php echo esc_url( $fit_item_url ); ?>"><?php echo esc_html( $fit_item_product->get_name() ); ?></a><?php else : ?><span class="fit-cart-item__name"><?php echo esc_html( $fit_item_product->get_name() ); ?></span><?php endif; ?>
						<?php echo wc_get_formatted_cart_item_data( $fit_cart_item ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<div class="fit-cart-item__quantity" aria-label="Số lượng">
							<button type="button" data-fit-cart-change data-cart-key="<?php echo esc_attr( $fit_cart_key ); ?>" data-quantity="<?php echo esc_attr( (string) max( 0, $fit_quantity - 1 ) ); ?>" aria-label="Giảm số lượng"><?php echo fit_icon( 'minus' ); ?></button>
							<span aria-live="polite"><?php echo esc_html( (string) $fit_quantity ); ?></span>
							<button type="button" data-fit-cart-change data-cart-key="<?php echo esc_attr( $fit_cart_key ); ?>" data-quantity="<?php echo esc_attr( (string) ( $fit_quantity + 1 ) ); ?>" aria-label="Tăng số lượng"><?php echo fit_icon( 'plus' ); ?></button>
						</div>
					</div>
					<div class="fit-cart-item__end">
						<strong><?php echo wp_kses_post( $fit_cart->get_product_subtotal( $fit_item_product, $fit_quantity ) ); ?></strong>
						<button class="fit-cart-item__remove" type="button" data-fit-cart-change data-cart-key="<?php echo esc_attr( $fit_cart_key ); ?>" data-quantity="0">Xóa</button>
					</div>
				</li>
			<?php endforeach; ?>
		</ul>
		<div class="fit-cart-summary">
			<div class="fit-cart-summary__row"><span>Tạm tính</span><strong><?php echo wp_kses_post( $fit_cart->get_cart_subtotal() ); ?></strong></div>
			<p>Phí giao hàng và thuế, nếu có, được tính tại bước thanh toán.</p>
			<a class="fit-button fit-button--dark fit-button--full" href="<?php echo esc_url( fit_checkout_url() ); ?>">Tiến hành đặt hàng <?php echo fit_icon( 'arrow' ); ?></a>
			<a class="fit-cart-summary__continue" href="<?php echo esc_url( fit_cart_url() ); ?>">Xem giỏ hàng</a>
		</div>
	<?php endif; ?>
</div>
