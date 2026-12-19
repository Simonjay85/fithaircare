<?php
/**
 * Shared storefront card. Pass a WooCommerce product in $args['product'].
 * Used by the archive, product blocks and home shelves.
 */
require_once FIT_SHOP_DIR . 'inc/edition-catalog.php';
$edition_product = $args['product'] ?? null;
if ( ! $edition_product ) {
	return;
}
$edition = fit_edition_card_data( $edition_product );
$edition_can_buy = $edition_product->is_in_stock() && $edition_product->is_purchasable() && $edition['cart_url'];
$edition_heading = isset( $args['heading'] ) && 'h2' === $args['heading'] ? 'h2' : 'h3';
$edition_descriptions = array(
	'serum' => 'Serum dùng sau bước gội và xả.',
	'keep-thick' => 'Serum chăm sóc tóc và da đầu.',
	'shampoo' => 'Dầu gội dùng ở bước làm sạch tóc và da đầu.',
	'conditioner' => 'Dầu xả dùng sau bước gội.',
	'duo' => 'Gồm dầu gội và dầu xả cùng hương.',
	'trio' => 'Gồm dầu gội, dầu xả và serum Phyto Boost.',
);
$edition_show_description = ! isset( $args['showDescription'] ) || $args['showDescription'];
?>
<article class="fit-edition-card" data-fit-shop-product-card data-fit-shop-category="<?php echo esc_attr( fit_shop_product_filter_key( $edition_product, $edition['group'] ) ); ?>" data-sku="<?php echo esc_attr( $edition['sku'] ); ?>">
	<a class="fit-edition-card__image<?php echo in_array( $edition['group'], array( 'duo', 'trio' ), true ) ? ' fit-edition-card__image--bundle' : ''; ?>" href="<?php echo esc_url( $edition['url'] ); ?>" tabindex="-1" aria-hidden="true">
		<?php if ( in_array( $edition['group'], array( 'duo', 'trio' ), true ) ) :
			$suffix = 'oudwood' === $edition['identity'] ? '-oud' : '';
			$plates = array( 'shampoo' . $suffix, 'conditioner' . $suffix );
			if ( 'trio' === $edition['group'] ) {
				$plates[] = 'phyto';
			}
			foreach ( $plates as $plate ) : ?>
				<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/campaign/' . $plate . '.webp' ); ?>" alt="" loading="lazy" decoding="async">
			<?php endforeach; ?>
		<?php elseif ( $edition['image'] ) : ?>
			<img src="<?php echo esc_url( $edition['image'] ); ?>" alt="" loading="lazy" decoding="async">
		<?php else : ?>
			<?php echo wp_kses_post( $edition_product->get_image( 'woocommerce_single' ) ); ?>
		<?php endif; ?>
		<?php if ( ! $edition_product->is_in_stock() ) : ?><span class="fit-edition-card__badge">Tạm hết hàng</span><?php endif; ?>
	</a>
	<div class="fit-edition-card__body">
		<<?php echo $edition_heading; ?> class="fit-edition-card__title"><a href="<?php echo esc_url( $edition['url'] ); ?>"><?php echo esc_html( $edition['name'] ); ?></a></<?php echo $edition_heading; ?>>
		<?php if ( $edition_show_description ) : ?>
			<?php $edition_desc = $edition_descriptions[ $edition['group'] ] ?? trim( wp_strip_all_tags( $edition_product->get_short_description() ) ); ?>
			<?php if ( $edition_desc ) : ?><p class="fit-edition-card__description"><?php echo esc_html( wp_trim_words( $edition_desc, 22 ) ); ?></p><?php endif; ?>
		<?php endif; ?>
		<?php if ( $edition['group'] ) : ?>
			<span class="fit-edition-card__size"><?php echo esc_html( 'trio' === $edition['group'] ? '3 × 250 ml' : ( 'duo' === $edition['group'] ? '2 × 250 ml' : '250 ml' ) ); ?></span>
		<?php endif; ?>
		<div class="fit-edition-card__price"><?php echo wp_kses_post( $edition_product->get_price_html() ); ?></div>
		<div class="fit-edition-card__actions">
			<a class="fit-edition-card__detail" href="<?php echo esc_url( $edition['url'] ); ?>">Xem chi tiết<span class="screen-reader-text"><?php echo esc_html( ' ' . $edition['name'] ); ?></span></a>
			<?php if ( $edition_can_buy ) : ?>
				<a class="fit-edition-card__buy<?php echo $edition_product->is_type( 'simple' ) ? ' add_to_cart_button ajax_add_to_cart product_type_simple' : ''; ?>" href="<?php echo esc_url( $edition['cart_url'] ); ?>" data-product_id="<?php echo esc_attr( (string) $edition_product->get_id() ); ?>" data-product_sku="<?php echo esc_attr( $edition['sku'] ); ?>" data-quantity="1" rel="nofollow" aria-label="<?php echo esc_attr( 'Thêm vào giỏ: ' . $edition['name'] ); ?>">Thêm vào giỏ</a>
			<?php elseif ( $edition_product->is_type( 'variable' ) ) : ?>
				<a class="fit-edition-card__buy" href="<?php echo esc_url( $edition['url'] ); ?>">Chọn hương</a>
			<?php endif; ?>
		</div>
	</div>
</article>
