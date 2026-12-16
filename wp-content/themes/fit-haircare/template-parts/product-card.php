<?php
/** Product card used by the homepage, archives and search. */

$fit_product = isset( $args['product'] ) ? $args['product'] : ( isset( $product ) ? $product : false );
$fit_group   = isset( $args['group'] ) ? $args['group'] : '';
if ( ! $fit_product ) {
	return;
}
$fit_group   = $fit_group ?: fit_product_group_key( $fit_product );
$fit_filter  = fit_product_filter_key( $fit_product, $fit_group );
$fit_url     = get_permalink( $fit_product->get_id() );
$fit_is_live = $fit_product->is_purchasable() && $fit_product->is_in_stock();
$fit_is_variable = $fit_product->is_type( 'variable' );
$fit_description = trim( wp_strip_all_tags( $fit_product->get_short_description() ) );
?>
<article class="fit-product-card" data-fit-product-card data-fit-category="<?php echo esc_attr( $fit_filter ); ?>">
	<a class="fit-product-card__media" href="<?php echo esc_url( $fit_url ); ?>">
		<?php echo fit_product_media( $fit_product, $fit_group ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<span class="fit-product-card__view">Xem sản phẩm <?php echo fit_icon( 'arrow' ); ?></span>
	</a>
	<div class="fit-product-card__copy">
		<div class="fit-product-card__meta"><span><?php echo esc_html( fit_product_category_label( $fit_product, $fit_group ) ); ?></span><?php if ( $fit_product->get_sku() ) : ?><span><?php echo esc_html( $fit_product->get_sku() ); ?></span><?php endif; ?></div>
		<h3><a href="<?php echo esc_url( $fit_url ); ?>"><?php echo esc_html( $fit_product->get_name() ); ?></a></h3>
		<?php if ( $fit_description ) : ?><p class="fit-product-card__description"><?php echo esc_html( wp_trim_words( $fit_description, 18 ) ); ?></p><?php endif; ?>
		<div class="fit-product-card__price"><?php echo wp_kses_post( $fit_product->get_price_html() ); ?></div>
		<div class="fit-product-card__actions">
			<?php if ( $fit_is_variable ) : ?>
				<a class="fit-button fit-button--outline" href="<?php echo esc_url( $fit_url ); ?>">Chọn phiên bản <?php echo fit_icon( 'arrow' ); ?></a>
			<?php elseif ( $fit_is_live ) : ?>
				<a href="<?php echo esc_url( $fit_product->add_to_cart_url() ); ?>" data-quantity="1" data-product_id="<?php echo esc_attr( (string) $fit_product->get_id() ); ?>" data-product_sku="<?php echo esc_attr( $fit_product->get_sku() ); ?>" class="fit-button fit-button--outline add_to_cart_button ajax_add_to_cart product_type_simple" rel="nofollow"><?php echo esc_html( $fit_product->add_to_cart_text() ); ?> <?php echo fit_icon( 'arrow' ); ?></a>
			<?php else : ?>
				<a class="fit-button fit-button--outline" href="<?php echo esc_url( $fit_url ); ?>">Xem chi tiết <?php echo fit_icon( 'arrow' ); ?></a>
			<?php endif; ?>
		</div>
	</div>
</article>
