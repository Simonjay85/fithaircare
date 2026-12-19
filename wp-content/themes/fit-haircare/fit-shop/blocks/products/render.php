<?php
/**
 * Server render for fit/products. Variables available: $attrs (block
 * attributes). Prices, stock and links come from WooCommerce via the
 * product card; nothing is hard-coded here.
 *
 * @package Fit_Shop
 */

if ( ! defined( 'ABSPATH' ) ) {
	// Isolated fixture harness defines ABSPATH before including templates.
	if ( ! defined( 'FIT_SHOP_FIXTURE' ) ) {
		exit;
	}
}

$fit_shop_attrs       = isset( $attrs ) && is_array( $attrs ) ? $attrs : array();
$fit_shop_heading     = isset( $fit_shop_attrs['heading'] ) ? (string) $fit_shop_attrs['heading'] : '';
$fit_shop_columns     = isset( $fit_shop_attrs['columns'] ) ? max( 1, min( 4, absint( $fit_shop_attrs['columns'] ) ) ) : 3;
$fit_shop_show_desc   = ! isset( $fit_shop_attrs['showDescription'] ) || $fit_shop_attrs['showDescription'];
$fit_shop_show_badges = ! isset( $fit_shop_attrs['showBadges'] ) || $fit_shop_attrs['showBadges'];
$fit_shop_show_all    = ! isset( $fit_shop_attrs['showViewAll'] ) || $fit_shop_attrs['showViewAll'];
$fit_shop_products    = fit_shop_resolve_block_products( $fit_shop_attrs );
$fit_shop_align       = isset( $fit_shop_attrs['align'] ) && in_array( $fit_shop_attrs['align'], array( 'wide', 'full' ), true ) ? $fit_shop_attrs['align'] : 'wide';
$fit_shop_compact_combos = ! empty( $fit_shop_attrs['compactCombos'] );
$fit_shop_classes     = 'fs-products align' . $fit_shop_align;
?>
<section class="<?php echo esc_attr( $fit_shop_classes ); ?>" data-fit-products data-columns="<?php echo esc_attr( (string) $fit_shop_columns ); ?>" aria-label="<?php echo esc_attr( $fit_shop_heading ?: 'Sản phẩm FIT' ); ?>">
	<?php if ( $fit_shop_heading || $fit_shop_show_all ) : ?>
		<header class="fs-products__head">
			<?php if ( $fit_shop_heading ) : ?>
				<h2 class="fs-products__title"><?php echo esc_html( $fit_shop_heading ); ?></h2>
			<?php endif; ?>
			<?php if ( $fit_shop_show_all ) : ?>
				<a class="fs-text-link" href="<?php echo esc_url( fit_shop_url() ); ?>">Xem tất cả sản phẩm <?php echo fit_shop_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
			<?php endif; ?>
		</header>
	<?php endif; ?>
	<?php if ( $fit_shop_products ) : ?>
		<div class="fs-product-grid" data-fit-product-grid>
			<?php
			foreach ( $fit_shop_products as $fit_shop_product ) {
				$fit_shop_group = fit_shop_product_group_key( $fit_shop_product );
				$fit_shop_card_args = array(
					'product'         => $fit_shop_product,
					'group'           => $fit_shop_group,
					'scent'           => fit_shop_product_scent_slug( $fit_shop_product ),
					'context'         => function_exists( 'is_front_page' ) && is_front_page() ? 'home' : 'block',
					'showDescription' => $fit_shop_show_desc,
					'showBadges'      => $fit_shop_show_badges,
					'layout'          => ! $fit_shop_compact_combos && in_array( $fit_shop_group, array( 'duo', 'trio' ), true ) ? 'wide' : '',
				);
				if ( file_exists( FIT_SHOP_DIR . 'template-parts/product-card.php' ) ) {
					$args = $fit_shop_card_args; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- template-part convention.
					include FIT_SHOP_DIR . 'template-parts/product-card.php';
				} else {
					get_template_part( 'template-parts/product-card', null, $fit_shop_card_args );
				}
			}
			?>
		</div>
	<?php else : ?>
		<p class="fs-empty-state">Chưa có sản phẩm phù hợp. <a href="<?php echo esc_url( fit_shop_url() ); ?>">Xem tất cả sản phẩm</a></p>
	<?php endif; ?>
</section>
