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
if ( function_exists( 'is_product' ) && is_product() && in_array( $edition['sku'], array( 'FIT-KT-250', 'FIT-KT', 'FIT-AS-G', 'FIT-AS-O', 'FIT-AC-G', 'FIT-AC-O' ), true ) && $edition['image'] ) {
	$edition['image'] = str_replace( '/campaign/', '/campaign/shelf-', $edition['image'] );
}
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
// The storefront uses the manufacturer's lifestyle shot only for the exact SKU.
$edition_shelf = null;
if ( in_array( $args['context'] ?? '', array( 'featured', 'catalog' ), true ) ) {
	$edition_shelf = array(
		'FIT-KT-250' => array( 'phyto', 'Serum da đầu', 'Phyto Boost', 'Chăm sóc da đầu với glycogen thực vật và collagen.' ),
		'FIT-KT'     => array( 'keep', 'Serum da đầu', 'Keep-Thick', 'Dành cho tóc thưa, với chiết xuất rong biển và bạch quả.' ),
		'FIT-AS-G'   => array( 'shampoo', 'Hương Gừng', 'Dầu gội Active', 'Làm sạch tóc và da đầu, lưu lại hương gừng ấm dịu.' ),
		'FIT-AC-G'   => array( 'conditioner', 'Hương Gừng', 'Dầu xả Active', 'Dưỡng tóc mềm mượt, dễ chải hơn sau khi gội.' ),
		'FIT-AS-O' => array( 'shampoo-oud', 'Trầm Hương', 'Dầu gội Active', 'Làm sạch tóc và da đầu với hương gỗ trầm ấm.' ),
		'FIT-AC-O' => array( 'conditioner-oud', 'Trầm Hương', 'Dầu xả Active', 'Làm mềm thân và ngọn tóc sau bước gội.' ),
	)[ $edition['sku'] ] ?? null;
	if ( $edition_shelf ) {
		$edition['image'] = get_template_directory_uri() . '/assets/images/campaign/shelf-' . $edition_shelf[0] . '.webp';
		$edition_descriptions[ $edition['group'] ] = $edition_shelf[3];
	}
}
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
				<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/campaign/' . $plate . '.webp' ); ?>" alt="" loading="<?php echo function_exists( 'is_product' ) && is_product() ? 'eager' : 'lazy'; ?>" decoding="async">
			<?php endforeach; ?>
		<?php elseif ( $edition['image'] ) : ?>
			<img src="<?php echo esc_url( $edition['image'] ); ?>" alt="" loading="<?php echo function_exists( 'is_product' ) && is_product() ? 'eager' : 'lazy'; ?>" decoding="async">
		<?php else : ?>
			<?php echo wp_kses_post( $edition_product->get_image( 'woocommerce_single' ) ); ?>
		<?php endif; ?>
		<?php if ( ! $edition_product->is_in_stock() ) : ?><span class="fit-edition-card__badge">Tạm hết hàng</span><?php endif; ?>
	</a>
	<div class="fit-edition-card__body">
		<?php if ( $edition_shelf ) : ?>
			<div class="fit-shelf-meta"><span><?php echo esc_html( $edition_shelf[1] ); ?></span><span>250 ml</span></div>
		<?php endif; ?>
		<<?php echo $edition_heading; ?> class="fit-edition-card__title"><a href="<?php echo esc_url( $edition['url'] ); ?>"><?php echo esc_html( $edition_shelf[2] ?? $edition['name'] ); ?></a></<?php echo $edition_heading; ?>>
		<?php if ( $edition_show_description ) : ?>
			<?php $edition_desc = $edition_descriptions[ $edition['group'] ] ?? trim( wp_strip_all_tags( $edition_product->get_short_description() ) ); ?>
			<?php if ( $edition_desc ) : ?><p class="fit-edition-card__description"><?php echo esc_html( wp_trim_words( $edition_desc, 22 ) ); ?></p><?php endif; ?>
		<?php endif; ?>
		<?php if ( $edition['group'] && ! $edition_shelf ) : ?>
			<span class="fit-edition-card__size"><?php echo esc_html( 'trio' === $edition['group'] ? '3 × 250 ml' : ( 'duo' === $edition['group'] ? '2 × 250 ml' : '250 ml' ) ); ?></span>
		<?php endif; ?>
		<div class="fit-edition-card__price"><?php echo wp_kses_post( $edition_product->get_price_html() ); ?></div>
		<div class="fit-edition-card__actions">
			<a class="fit-edition-card__detail" href="<?php echo esc_url( $edition['url'] ); ?>">Xem chi tiết<span class="screen-reader-text"><?php echo esc_html( ' ' . $edition['name'] ); ?></span></a>
			<?php if ( $edition_can_buy ) : ?>
				<a class="fit-edition-card__buy<?php echo $edition_product->is_type( 'simple' ) ? ' add_to_cart_button ajax_add_to_cart product_type_simple' : ''; ?>" href="<?php echo esc_url( $edition['cart_url'] ); ?>" data-product_id="<?php echo esc_attr( (string) $edition_product->get_id() ); ?>" data-product_sku="<?php echo esc_attr( $edition['sku'] ); ?>" data-quantity="1" rel="nofollow" aria-label="<?php echo esc_attr( 'Thêm vào giỏ: ' . $edition['name'] ); ?>"><?php if ( $edition_shelf ) : ?><svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"><path d="M4 7h16l1 14H3L4 7Z"/><path d="M8 9V6a4 4 0 0 1 8 0v3"/></svg><?php endif; ?>Thêm vào giỏ</a>
			<?php elseif ( $edition_product->is_type( 'variable' ) ) : ?>
				<a class="fit-edition-card__buy" href="<?php echo esc_url( $edition['url'] ); ?>">Chọn hương</a>
			<?php endif; ?>
		</div>
	</div>
</article>
