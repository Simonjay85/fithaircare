<?php
/**
 * Product card for catalogs, archives, search and the fit/products block.
 * Args: product (WC_Product), group, layout ('wide' for combos),
 * heading ('h2'|'h3'), showDescription (bool), showBadges (bool),
 * scent (variation scent slug, derived from the product when omitted).
 * Price, stock and names always come from WooCommerce. Shampoo
 * ginger/oudwood variation cards use their mapped icy-water card-art
 * images; the serum and everything else use the product's own
 * WooCommerce image (WooCommerce owns current packaging photography).
 *
 * @package Fit_Shop
 */

$fit_shop_product = isset( $args['product'] ) ? $args['product'] : ( isset( $product ) ? $product : false );
if ( ! $fit_shop_product ) {
	return;
}
$fit_shop_group     = isset( $args['group'] ) ? $args['group'] : '';
$fit_shop_group     = $fit_shop_group ?: fit_shop_product_group_key( $fit_shop_product );
$fit_shop_layout    = isset( $args['layout'] ) ? $args['layout'] : '';
$fit_shop_heading   = isset( $args['heading'] ) && 'h2' === $args['heading'] ? 'h2' : 'h3';
$fit_shop_show_desc = ! isset( $args['showDescription'] ) || $args['showDescription'];
$fit_shop_show_badge = ! isset( $args['showBadges'] ) || $args['showBadges'];
$fit_shop_context = isset( $args['context'] ) ? (string) $args['context'] : '';
$fit_shop_is_variation = method_exists( $fit_shop_product, 'is_type' ) && $fit_shop_product->is_type( 'variation' );
$fit_shop_scent     = $fit_shop_is_variation
	? fit_shop_product_scent_slug( $fit_shop_product )
	: ( isset( $args['scent'] ) ? (string) $args['scent'] : '' );
$fit_shop_url       = get_permalink( $fit_shop_product->get_id() );
if ( $fit_shop_is_variation ) {
	// Always link through the variable parent. Only a resolved option value
	// adds a preselection; an ambiguous variation leaves the picker untouched.
	if ( function_exists( 'fit_shop_group_product_url' ) && $fit_shop_group ) {
		$fit_shop_url = fit_shop_group_product_url( $fit_shop_group, $fit_shop_scent );
	} elseif ( method_exists( $fit_shop_product, 'get_parent_id' ) && $fit_shop_product->get_parent_id() ) {
		$fit_shop_url = get_permalink( $fit_shop_product->get_parent_id() );
		if ( $fit_shop_scent ) {
			$fit_shop_url = add_query_arg( 'attribute_pa_dong', $fit_shop_scent, $fit_shop_url );
		}
	}
}
$fit_shop_display_name = fit_shop_product_display_name( $fit_shop_product, $fit_shop_scent );
$fit_shop_in_stock  = $fit_shop_product->is_in_stock();
$fit_shop_is_live   = $fit_shop_product->is_purchasable() && $fit_shop_in_stock;
$fit_shop_variable  = $fit_shop_product->is_type( 'variable' );
$fit_shop_desc      = trim( wp_strip_all_tags( $fit_shop_product->get_short_description() ) );
$fit_shop_saving    = $fit_shop_show_badge ? fit_shop_product_saving_text( $fit_shop_product ) : '';
$fit_shop_scents    = ( $fit_shop_is_variation || ! $fit_shop_variable ) ? '' : fit_shop_product_scents( $fit_shop_product );
$fit_shop_volume    = fit_shop_group_volume( $fit_shop_group );
$fit_shop_art_url   = fit_shop_card_art_url( $fit_shop_product, $fit_shop_group, $fit_shop_scent );
$fit_shop_image_id  = method_exists( $fit_shop_product, 'get_image_id' ) ? (int) $fit_shop_product->get_image_id() : 0;
$fit_shop_image_url = function_exists( 'fit_shop_product_image_url' ) ? fit_shop_product_image_url( $fit_shop_product, 'full' ) : '';
$fit_shop_image_path = $fit_shop_image_url ? (string) parse_url( $fit_shop_image_url, PHP_URL_PATH ) : '';
$fit_shop_is_official_serum_asset = 121 === $fit_shop_image_id || 'fit-phyto-boost-serum.png' === basename( $fit_shop_image_path );
$fit_shop_official_serum_photo = 'home' === $fit_shop_context && 'serum' === $fit_shop_group && $fit_shop_is_official_serum_asset;
$fit_shop_media_classes = 'fs-product-card__media' . ( $fit_shop_official_serum_photo ? ' fs-product-card__media--serum-photo-121' : '' );
$fit_shop_classes   = 'fs-product-card' . ( 'wide' === $fit_shop_layout ? ' fs-product-card--wide' : '' ) . ( $fit_shop_art_url ? ' fs-product-card--art' : '' ) . ( $fit_shop_in_stock ? '' : ' is-out-of-stock' );
$fit_shop_filter    = fit_shop_product_filter_key( $fit_shop_product, $fit_shop_group );
?>
<article class="<?php echo esc_attr( $fit_shop_classes ); ?>" data-fit-shop-product-card data-fit-shop-category="<?php echo esc_attr( $fit_shop_filter ); ?>"<?php echo $fit_shop_scent ? ' data-fit-shop-scent="' . esc_attr( $fit_shop_scent ) . '"' : ''; ?>>
	<a class="<?php echo esc_attr( $fit_shop_media_classes ); ?>" href="<?php echo esc_url( $fit_shop_url ); ?>" tabindex="-1" aria-hidden="true">
		<?php if ( $fit_shop_art_url ) : ?>
			<img class="fs-card-art" src="<?php echo esc_url( $fit_shop_art_url ); ?>" alt="<?php echo esc_attr( $fit_shop_display_name ); ?>" loading="lazy" decoding="async">
		<?php else : ?>
			<?php echo fit_shop_product_media( $fit_shop_product, $fit_shop_group ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<?php endif; ?>
		<?php if ( $fit_shop_show_badge && ! $fit_shop_in_stock ) : ?>
			<span class="fs-badge fs-badge--muted">Tạm hết hàng</span>
		<?php elseif ( $fit_shop_saving ) : ?>
			<span class="fs-badge"><?php echo esc_html( $fit_shop_saving ); ?></span>
		<?php endif; ?>
	</a>
	<div class="fs-product-card__body">
		<<?php echo $fit_shop_heading; // phpcs:ignore ?> class="fs-product-card__title"><a href="<?php echo esc_url( $fit_shop_url ); ?>"><?php echo esc_html( $fit_shop_display_name ); ?></a></<?php echo $fit_shop_heading; // phpcs:ignore ?>>
		<?php if ( $fit_shop_volume ) : ?><p class="fs-product-card__volume"><?php echo esc_html( $fit_shop_volume ); ?></p><?php endif; ?>
		<?php if ( $fit_shop_scents ) : ?><p class="fs-product-card__scents"><?php echo esc_html( 'Hương: ' . $fit_shop_scents ); ?></p><?php endif; ?>
		<?php if ( $fit_shop_show_desc && $fit_shop_desc && 'wide' === $fit_shop_layout ) : ?>
			<p class="fs-product-card__desc"><?php echo esc_html( wp_trim_words( $fit_shop_desc, 22 ) ); ?></p>
		<?php endif; ?>
		<div class="fs-product-card__foot">
			<div class="fs-price"><?php echo wp_kses_post( $fit_shop_product->get_price_html() ); ?></div>
			<div class="fs-product-card__actions">
				<?php if ( ! $fit_shop_in_stock ) : ?>
					<a class="fs-button fs-button--outline fs-button--sm" href="<?php echo esc_url( $fit_shop_url ); ?>" aria-label="<?php echo esc_attr( $fit_shop_display_name ); ?>">Tạm hết hàng</a>
				<?php elseif ( $fit_shop_is_variation ) : ?>
					<a class="fs-button fs-button--sm" href="<?php echo esc_url( $fit_shop_url ); ?>" aria-label="<?php echo esc_attr( 'Chọn hương cho ' . $fit_shop_display_name ); ?>">Chọn hương này <?php echo fit_shop_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
				<?php elseif ( $fit_shop_variable ) : ?>
					<a class="fs-button fs-button--sm" href="<?php echo esc_url( $fit_shop_url ); ?>">Chọn hương <?php echo fit_shop_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
				<?php elseif ( $fit_shop_is_live ) : ?>
					<a href="<?php echo esc_url( $fit_shop_product->add_to_cart_url() ); ?>" data-quantity="1" data-product_id="<?php echo esc_attr( (string) $fit_shop_product->get_id() ); ?>" data-product_sku="<?php echo esc_attr( $fit_shop_product->get_sku() ); ?>" class="fs-button fs-button--sm add_to_cart_button ajax_add_to_cart product_type_simple" rel="nofollow" aria-label="<?php echo esc_attr( 'Thêm “' . $fit_shop_product->get_name() . '” vào giỏ hàng' ); ?>">Thêm vào giỏ <span aria-hidden="true">+</span></a>
				<?php else : ?>
					<a class="fs-button fs-button--outline fs-button--sm" href="<?php echo esc_url( $fit_shop_url ); ?>">Xem chi tiết <?php echo fit_shop_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
				<?php endif; ?>
			</div>
		</div>
	</div>
</article>
