<?php
/**
 * Live cart markup for the drawer and WooCommerce fragments.
 * Quantity buttons use data-fit-shop-cart-change (handled by shop.js);
 * the shared #fit-cart-content / .fit-cart-count selectors keep the
 * lead header and `fit:cart-updated` event contract intact.
 *
 * @package Fit_Shop
 */

$fit_shop_cart = function_exists( 'WC' ) ? WC()->cart : null;
?>
<div id="fit-cart-content" class="fit-cart-content fs-cart-content">
	<?php if ( ! $fit_shop_cart || $fit_shop_cart->is_empty() ) : ?>
		<div class="fs-cart-empty">
			<p class="fs-cart-empty__title">Giỏ hàng đang trống</p>
			<p>Chọn sản phẩm để tiếp tục.</p>
			<a class="fs-button" href="<?php echo esc_url( fit_shop_url() ); ?>">Xem cửa hàng <?php echo fit_shop_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
		</div>
	<?php else : ?>
		<ul class="fs-cart-items">
			<?php foreach ( $fit_shop_cart->get_cart() as $fit_shop_key => $fit_shop_item ) : ?>
				<?php
				$fit_shop_item_product = isset( $fit_shop_item['data'] ) ? $fit_shop_item['data'] : false;
				if ( ! $fit_shop_item_product || ! $fit_shop_item_product->exists() ) {
					continue;
				}
				$fit_shop_item_url = $fit_shop_item_product->is_visible() ? $fit_shop_item_product->get_permalink( $fit_shop_item ) : '';
				$fit_shop_quantity = (int) $fit_shop_item['quantity'];
				?>
				<li class="fs-cart-item">
					<div class="fs-cart-item__media"><?php echo fit_shop_product_thumb( $fit_shop_item_product ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
					<div class="fs-cart-item__info">
						<?php if ( $fit_shop_item_url ) : ?><a class="fs-cart-item__name" href="<?php echo esc_url( $fit_shop_item_url ); ?>"><?php echo esc_html( $fit_shop_item_product->get_name() ); ?></a><?php else : ?><span class="fs-cart-item__name"><?php echo esc_html( $fit_shop_item_product->get_name() ); ?></span><?php endif; ?>
						<?php echo wc_get_formatted_cart_item_data( $fit_shop_item ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<div class="fs-qty" aria-label="Số lượng">
							<button type="button" data-fit-shop-cart-change data-cart-key="<?php echo esc_attr( $fit_shop_key ); ?>" data-quantity="<?php echo esc_attr( (string) max( 0, $fit_shop_quantity - 1 ) ); ?>" aria-label="Giảm số lượng"><?php echo fit_shop_icon( 'minus' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
							<span aria-live="polite"><?php echo esc_html( (string) $fit_shop_quantity ); ?></span>
							<button type="button" data-fit-shop-cart-change data-cart-key="<?php echo esc_attr( $fit_shop_key ); ?>" data-quantity="<?php echo esc_attr( (string) ( $fit_shop_quantity + 1 ) ); ?>" aria-label="Tăng số lượng"><?php echo fit_shop_icon( 'plus' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
						</div>
					</div>
					<div class="fs-cart-item__end">
						<strong><?php echo wp_kses_post( $fit_shop_cart->get_product_subtotal( $fit_shop_item_product, $fit_shop_quantity ) ); ?></strong>
						<button class="fs-cart-item__remove" type="button" data-fit-shop-cart-change data-cart-key="<?php echo esc_attr( $fit_shop_key ); ?>" data-quantity="0">Xóa</button>
					</div>
				</li>
			<?php endforeach; ?>
		</ul>
		<div class="fs-cart-summary">
			<div class="fs-cart-summary__row"><span>Tạm tính</span><strong><?php echo wp_kses_post( $fit_shop_cart->get_cart_subtotal() ); ?></strong></div>
			<p>Phí giao hàng và thuế, nếu có, được tính tại bước thanh toán.</p>
			<a class="fs-button fs-button--gold fs-button--full" href="<?php echo esc_url( fit_shop_checkout_url() ); ?>">Tiến hành thanh toán <?php echo fit_shop_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
			<a class="fs-cart-summary__continue" href="<?php echo esc_url( fit_shop_cart_url() ); ?>">Xem giỏ hàng</a>
		</div>
	<?php endif; ?>
</div>
