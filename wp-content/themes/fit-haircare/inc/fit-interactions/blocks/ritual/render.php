<?php
/**
 * fit/ritual render. Variables provided by bootstrap.php:
 * $attributes (array), $content (string), $block (WP_Block).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$fitx = isset( $attributes ) && is_array( $attributes ) ? $attributes : array();
$fitx_heading = ! empty( $fitx['heading'] ) ? $fitx['heading'] : __( 'Ba bước chăm sóc tóc', 'fit-haircare' );
$fitx_default = isset( $fitx['defaultTab'] ) && in_array( $fitx['defaultTab'], array( 'shampoo', 'conditioner', 'serum' ), true ) ? $fitx['defaultTab'] : 'serum';
$fitx_uid = function_exists( 'wp_unique_id' ) ? wp_unique_id( 'fit-ritual-' ) : uniqid( 'fit-ritual-' );
$fitx_theme_steps = function_exists( 'fit_ritual_steps' ) ? fit_ritual_steps() : array();

$fitx_panels = array(
	'shampoo' => array(
		'number' => '01',
		'short'  => __( 'Gội', 'fit-haircare' ),
		'name'   => __( 'Active Shampoo', 'fit-haircare' ),
		'text'   => __( 'Làm sạch nhẹ nhàng mỗi ngày với caffeine, Seveov™ maca và OXY-FIT-10. Massage lên tóc ướt, xả sạch và lặp lại.', 'fit-haircare' ),
		'guide'  => array(
			__( 'Làm ướt tóc và da đầu', 'fit-haircare' ),
			__( 'Massage dầu gội nhẹ nhàng 1–2 phút', 'fit-haircare' ),
			__( 'Xả sạch, lặp lại nếu cần', 'fit-haircare' ),
		),
		'image'  => 'ritual-shampoo.webp',
	),
	'conditioner' => array(
		'number' => '02',
		'short'  => __( 'Xả', 'fit-haircare' ),
		'name'   => __( 'Active Conditioner', 'fit-haircare' ),
		'text'   => __( 'Giúp tóc mềm mượt, chắc khỏe và dày hơn. Massage lên tóc ẩm sau khi gội, để 1–3 phút rồi xả sạch.', 'fit-haircare' ),
		'guide'  => array(
			__( 'Sau khi gội, lấy lượng vừa đủ', 'fit-haircare' ),
			__( 'Thoa lên thân và ngọn tóc ẩm', 'fit-haircare' ),
			__( 'Để 1–3 phút rồi xả sạch', 'fit-haircare' ),
		),
		'image'  => 'ritual-conditioner.webp',
	),
	'serum' => array(
		'number' => '03',
		'short'  => __( 'Dưỡng', 'fit-haircare' ),
		'name'   => __( 'Serum FIT Phyto Boost', 'fit-haircare' ),
		'text'   => __( 'Serum chuyên sâu cho tóc thưa và dễ gãy rụng, hỗ trợ sợi tóc chắc khỏe và dày hơn. Massage nhẹ nhàng lên da đầu, dùng sáng và tối.', 'fit-haircare' ),
		'guide'  => array(
			__( 'Dùng sau bước gội và xả', 'fit-haircare' ),
			__( 'Massage nhẹ nhàng lên da đầu', 'fit-haircare' ),
			__( 'Dùng sáng và tối, không cần xả lại', 'fit-haircare' ),
		),
		'image'  => 'ritual-serum.webp',
	),
);
$fitx_play = '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="m8 5 11 7-11 7V5Z" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="miter"/></svg>';
$fitx_asset = function_exists( 'fit_asset_url' ) ? 'fit_asset_url' : null;
?>
<section class="fitx fitx-ritual wp-block-fit-ritual" data-fit-ritual aria-labelledby="<?php echo esc_attr( $fitx_uid ); ?>-title">
	<div class="fitx__container">
		<h2 class="fitx-ritual__title" id="<?php echo esc_attr( $fitx_uid ); ?>-title"><?php echo esc_html( $fitx_heading ); ?></h2>
		<div class="fitx-ritual__tabs" role="tablist" aria-label="<?php esc_attr_e( 'Ba bước chăm sóc tóc', 'fit-haircare' ); ?>">
			<?php foreach ( $fitx_panels as $fitx_key => $fitx_panel ) : ?>
			<button type="button" role="tab" class="fitx-ritual__tab" id="<?php echo esc_attr( $fitx_uid ); ?>-tab-<?php echo esc_attr( $fitx_key ); ?>" aria-controls="<?php echo esc_attr( $fitx_uid ); ?>-panel-<?php echo esc_attr( $fitx_key ); ?>" aria-selected="<?php echo $fitx_key === $fitx_default ? 'true' : 'false'; ?>" tabindex="<?php echo $fitx_key === $fitx_default ? '0' : '-1'; ?>" data-fit-ritual-tab="<?php echo esc_attr( $fitx_key ); ?>"><span class="fitx-ritual__tab-num" aria-hidden="true"><?php echo esc_html( $fitx_panel['number'] ); ?></span> <?php echo esc_html( $fitx_panel['short'] ); ?></button>
			<?php endforeach; ?>
		</div>
	</div>

		<?php foreach ( $fitx_panels as $fitx_key => $fitx_panel ) : ?>
			<?php
			$fitx_product = fit_interactions_product( $fitx_key );
			$fitx_name = $fitx_product['name'] ? $fitx_product['name'] : $fitx_panel['name'];
			if ( 'serum' === $fitx_key && 0 !== strpos( $fitx_name, 'Serum' ) && isset( $fitx_theme_steps['serum']['name'] ) ) {
				// WooCommerce name ("FIT Phyto Boost") kept as-is; heading text below stays truthful either way.
			}
			$fitx_img = $fitx_asset ? fit_asset_url( 'images/' . $fitx_panel['image'] ) : get_template_directory_uri() . '/assets/images/' . $fitx_panel['image'];
			?>
		<div role="tabpanel" class="fitx-ritual__panel" id="<?php echo esc_attr( $fitx_uid ); ?>-panel-<?php echo esc_attr( $fitx_key ); ?>" aria-labelledby="<?php echo esc_attr( $fitx_uid ); ?>-tab-<?php echo esc_attr( $fitx_key ); ?>" data-fit-ritual-panel="<?php echo esc_attr( $fitx_key ); ?>"<?php echo $fitx_key === $fitx_default ? '' : ' hidden'; ?> tabindex="0">
			<div class="fitx-ritual__grid">
				<div class="fitx-ritual__media"><img src="<?php echo esc_url( $fitx_img ); ?>" alt="" loading="lazy" decoding="async"></div>
				<div class="fitx-ritual__copy">
					<p class="fitx-eyebrow fitx-eyebrow--green"><?php esc_html_e( 'FIT Haircare', 'fit-haircare' ); ?></p>
					<h3><?php echo esc_html( $fitx_name ); ?></h3>
					<p><?php echo esc_html( $fitx_panel['text'] ); ?></p>
					<ol class="fitx-ritual__guide">
						<?php foreach ( $fitx_panel['guide'] as $fitx_guide_item ) : ?>
						<li><?php echo esc_html( $fitx_guide_item ); ?></li>
						<?php endforeach; ?>
					</ol>
					<a class="fitx-ritual__guide-link" href="<?php echo esc_url( $fitx_product['url'] ); ?>"><span class="fitx-ritual__play" aria-hidden="true"><?php echo $fitx_play; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static inline SVG. ?></span> <?php esc_html_e( 'Xem hướng dẫn', 'fit-haircare' ); ?></a>
				</div>
			</div>
		</div>
		<?php endforeach; ?>
	<noscript><style>.fitx-ritual [data-fit-ritual-panel]{display:block!important}.fitx-ritual__tab[aria-selected="false"]{opacity:.6}</style></noscript>
</section>
