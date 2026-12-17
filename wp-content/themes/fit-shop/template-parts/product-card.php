<?php
/**
 * Product card for catalogs, archives, search and the fit/products block.
 * Args: product (WC_Product), group, layout ('wide' for combos),
 * heading ('h2'|'h3'), showDescription (bool), showBadges (bool).
 * Price and stock always come from WooCommerce.
 *
 * @package Fit_Shop
 */

$fit_shop_product = isset( $args['product'] ) ? $args['product'] : ( isset( $product ) ? $product : false );
if ( ! $fit_shop_product ) {
	return;
}
$fit_shop_group    = isset( $args['group'] ) ? $args['group'] : '';
$fit_shop_group    = $fit_shop_group ?: fit_shop_product_group_key( $fit_shop_product );
$fit_shop_layout   = isset( $args['layout'] ) ? $args['layout'] : '';
$fit_shop_heading  = isset( $args['heading'] ) && 'h2' === $args['heading'] ? 'h2' : 'h3';
$fit_shop_show_desc = ! isset( $args['showDescription'] ) || $args['showDescription'];
$fit_shop_show_badge = ! isset( $args['showBadges'] ) || $args['showBadges'];
$fit_shop_url      = get_permalink( $fit_shop_product->get_id() );
$fit_shop_in_stock = $fit_shop_product->is_in_stock();
$fit_shop_is_live  = $fit_shop_product->is_purchasable() && $fit_shop_in_stock;
$fit_shop_variable = $fit_shop_product->is_type( 'variable' );
$fit_shop_desc     = trim( wp_strip_all_tags( $fit_shop_product->get_short_description() ) );
$fit_shop_saving   = $fit_shop_show_badge ? fit_shop_product_saving_text( $fit_shop_product ) : '';
$fit_shop_scents   = fit_shop_product_scents( $fit_shop_product );
$fit_shop_meta     = array_filter( array( fit_shop_product_category_label( $fit_shop_product, $fit_shop_group ), fit_shop_group_volume( $fit_shop_group ) ) );
$fit_shop_classes  = 'fs-product-card' . ( 'wide' === $fit_shop_layout ? ' fs-product-card--wide' : '' ) . ( $fit_shop_in_stock ? '' : ' is-out-of-stock' ) . ( 'serum' === $fit_shop_group ? ' fs-product-card--featured' : '' );
$fit_shop_filter   = fit_shop_product_filter_key( $fit_shop_product, $fit_shop_group );
?>
<article class="<?php echo esc_attr( $fit_shop_classes ); ?>" data-fit-shop-product-card data-fit-shop-category="<?php echo esc_attr( $fit_shop_filter ); ?>">
	<a class="fs-product-card__media" href="<?php echo esc_url( $fit_shop_url ); ?>" tabindex="-1" aria-hidden="true">
		<?php echo fit_shop_product_media( $fit_shop_product, $fit_shop_group ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<?php if ( $fit_shop_show_badge && ! $fit_shop_in_stock ) : ?>
			<span class="fs-badge fs-badge--muted">Tạm hết hàng</span>
		<?php elseif ( $fit_shop_saving ) : ?>
			<span class="fs-badge"><?php echo esc_html( $fit_shop_saving ); ?></span>
		<?php endif; ?>
		<?php if ( 'serum' === $fit_shop_group && $fit_shop_show_badge ) : ?>
			<span class="fs-badge fs-badge--featured">Bước serum</span>
		<?php endif; ?>
	</a>
	<div class="fs-product-card__body">
		<p class="fs-product-card__meta"><?php echo esc_html( implode( ' · ', $fit_shop_meta ) ); ?></p>
		<<?php echo $fit_shop_heading; // phpcs:ignore ?> class="fs-product-card__title"><a href="<?php echo esc_url( $fit_shop_url ); ?>"><?php echo esc_html( $fit_shop_product->get_name() ); ?></a></<?php echo $fit_shop_heading; // phpcs:ignore ?>>
		<?php if ( $fit_shop_scents ) : ?><p class="fs-product-card__scents"><?php echo esc_html( 'Hương: ' . $fit_shop_scents ); ?></p><?php endif; ?>
		<?php if ( $fit_shop_show_desc && $fit_shop_desc && ( 'wide' === $fit_shop_layout || 'serum' === $fit_shop_group ) ) : ?>
			<p class="fs-product-card__desc"><?php echo esc_html( wp_trim_words( $fit_shop_desc, 22 ) ); ?></p>
		<?php endif; ?>
		<div class="fs-product-card__foot">
			<div class="fs-price"><?php echo wp_kses_post( $fit_shop_product->get_price_html() ); ?></div>
			<div class="fs-product-card__actions">
				<?php if ( ! $fit_shop_in_stock ) : ?>
					<a class="fs-button fs-button--outline fs-button--sm" href="<?php echo esc_url( $fit_shop_url ); ?>">Xem chi tiết</a>
				<?php elseif ( $fit_shop_variable ) : ?>
					<a class="fs-button fs-button--outline fs-button--sm" href="<?php echo esc_url( $fit_shop_url ); ?>">Chọn hương <?php echo fit_shop_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
				<?php elseif ( $fit_shop_is_live ) : ?>
					<a href="<?php echo esc_url( $fit_shop_product->add_to_cart_url() ); ?>" data-quantity="1" data-product_id="<?php echo esc_attr( (string) $fit_shop_product->get_id() ); ?>" data-product_sku="<?php echo esc_attr( $fit_shop_product->get_sku() ); ?>" class="fs-button fs-button--sm add_to_cart_button ajax_add_to_cart product_type_simple" rel="nofollow" aria-label="<?php echo esc_attr( 'Thêm “' . $fit_shop_product->get_name() . '” vào giỏ hàng' ); ?>">Thêm vào giỏ <?php echo fit_shop_icon( 'bag' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
				<?php else : ?>
					<a class="fs-button fs-button--outline fs-button--sm" href="<?php echo esc_url( $fit_shop_url ); ?>">Xem chi tiết <?php echo fit_shop_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
				<?php endif; ?>
			</div>
		</div>
	</div>
</article>
