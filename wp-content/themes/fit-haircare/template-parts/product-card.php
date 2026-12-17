<?php
/** Product card used by the homepage, archives and search. Pass 'layout' => 'wide' for combo cards. */

// FIT Shop module override: when the shop module is present, its card
// (WooCommerce-owned media first, fit_shop_* helpers) renders instead.
// WP core get_template_part() loads this root file via locate_template()
// and offers no filter to swap it (only by-value do_action hooks), so the
// delegation has to happen here. Remove this block to fall back to the
// legacy card below.
$fit_shop_card_file = get_template_directory() . '/fit-shop/template-parts/product-card.php';
if ( file_exists( $fit_shop_card_file ) ) {
	include $fit_shop_card_file;
	return;
}

$fit_product = isset( $args['product'] ) ? $args['product'] : ( isset( $product ) ? $product : false );
$fit_group   = isset( $args['group'] ) ? $args['group'] : '';
$fit_layout  = isset( $args['layout'] ) ? $args['layout'] : '';
$fit_heading = isset( $args['heading'] ) && 'h2' === $args['heading'] ? 'h2' : 'h3';
if ( ! $fit_product ) {
	return;
}
$fit_group       = $fit_group ?: fit_product_group_key( $fit_product );
$fit_filter      = fit_product_filter_key( $fit_product, $fit_group );
$fit_url         = get_permalink( $fit_product->get_id() );
$fit_in_stock    = $fit_product->is_in_stock();
$fit_is_live     = $fit_product->is_purchasable() && $fit_in_stock;
$fit_is_variable = $fit_product->is_type( 'variable' );
$fit_description = trim( wp_strip_all_tags( $fit_product->get_short_description() ) );
$fit_saving      = fit_product_saving_text( $fit_product );
$fit_scents      = fit_product_scents( $fit_product );
$fit_meta        = array_filter( array( fit_product_category_label( $fit_product, $fit_group ), $fit_group ? fit_group_volume( $fit_group ) : '' ) );
$fit_classes     = 'fit-product-card' . ( 'wide' === $fit_layout ? ' fit-product-card--wide' : '' ) . ( $fit_in_stock ? '' : ' is-out-of-stock' );
?>
<article class="<?php echo esc_attr( $fit_classes ); ?>" data-fit-product-card data-fit-category="<?php echo esc_attr( $fit_filter ); ?>">
	<a class="fit-product-card__media" href="<?php echo esc_url( $fit_url ); ?>" tabindex="-1" aria-hidden="true">
		<?php echo fit_product_media( $fit_product, $fit_group ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<?php if ( ! $fit_in_stock ) : ?>
			<span class="fit-badge fit-badge--muted">Tạm hết hàng</span>
		<?php elseif ( $fit_saving ) : ?>
			<span class="fit-badge"><?php echo esc_html( $fit_saving ); ?></span>
		<?php endif; ?>
	</a>
	<div class="fit-product-card__copy">
		<p class="fit-product-card__meta"><?php echo esc_html( implode( ' · ', $fit_meta ) ); ?></p>
		<<?php echo $fit_heading; // phpcs:ignore ?> class="fit-product-card__title"><a href="<?php echo esc_url( $fit_url ); ?>"><?php echo esc_html( $fit_product->get_name() ); ?></a></<?php echo $fit_heading; // phpcs:ignore ?>>
		<?php if ( $fit_scents ) : ?><p class="fit-product-card__scents"><?php echo esc_html( 'Hương: ' . $fit_scents ); ?></p><?php endif; ?>
		<?php if ( $fit_description && 'wide' === $fit_layout ) : ?><p class="fit-product-card__description"><?php echo esc_html( wp_trim_words( $fit_description, 22 ) ); ?></p><?php endif; ?>
		<div class="fit-product-card__foot">
			<div class="fit-product-card__price fit-price"><?php echo wp_kses_post( $fit_product->get_price_html() ); ?></div>
			<div class="fit-product-card__actions">
				<?php if ( ! $fit_in_stock ) : ?>
					<a class="fit-button fit-button--outline fit-button--sm" href="<?php echo esc_url( $fit_url ); ?>">Xem chi tiết</a>
				<?php elseif ( $fit_is_variable ) : ?>
					<a class="fit-button fit-button--outline fit-button--sm" href="<?php echo esc_url( $fit_url ); ?>">Chọn hương <?php echo fit_icon( 'arrow' ); ?></a>
				<?php elseif ( $fit_is_live ) : ?>
					<a href="<?php echo esc_url( $fit_product->add_to_cart_url() ); ?>" data-quantity="1" data-product_id="<?php echo esc_attr( (string) $fit_product->get_id() ); ?>" data-product_sku="<?php echo esc_attr( $fit_product->get_sku() ); ?>" class="fit-button fit-button--outline fit-button--sm add_to_cart_button ajax_add_to_cart product_type_simple" rel="nofollow" aria-label="<?php echo esc_attr( 'Thêm “' . $fit_product->get_name() . '” vào giỏ hàng' ); ?>">Thêm vào giỏ <?php echo fit_icon( 'bag' ); ?></a>
				<?php else : ?>
					<a class="fit-button fit-button--outline fit-button--sm" href="<?php echo esc_url( $fit_url ); ?>">Xem chi tiết <?php echo fit_icon( 'arrow' ); ?></a>
				<?php endif; ?>
			</div>
		</div>
	</div>
</article>
