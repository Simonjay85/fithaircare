<?php
/** Compare the actual catalog kits without changing the product filters. */
defined( 'ABSPATH' ) || exit;
require_once FIT_SHOP_DIR . 'inc/purchase-guide.php';

$kit_sizes  = array( 'duo' => 'Bộ đôi', 'trio' => 'Bộ ba' );
$kit_scents = array( 'ginger' => 'Gừng', 'oudwood' => 'Trầm Hương' );
$kits       = array();
foreach ( $kit_scents as $scent => $scent_name ) {
	$first = function_exists( 'fit_contract_variant' ) ? fit_contract_variant( 'duo', $scent ) : false;
	if ( ! $first ) {
		continue;
	}
	$options = fit_purchase_choices( $first, 'duo', $scent );
	foreach ( $kit_sizes as $size => $size_name ) {
		if ( isset( $options[ $size ] ) ) {
			$kits[ $size . '-' . $scent ] = $options[ $size ];
		}
	}
}
if ( count( $kits ) !== 4 ) {
	// Avoid presenting a combination that is no longer listed.
	?>
	<div class="fit-collection-next"><h2>Bộ liệu trình FIT</h2><a class="fit-edition-shop__hero-link" href="<?php echo esc_url( fit_shop_category_url( 'combo' ) ); ?>">Xem các bộ hiện có →</a></div>
	<?php
	return;
}
?>
<section class="fit-kits" aria-labelledby="fit-kits-title">
	<div class="fit-kits__body">
		<p class="fit-edition-shop__eyebrow">Liệu trình gợi ý</p>
		<h2 id="fit-kits-title">Chọn bộ chăm sóc tóc</h2>
		<p class="fit-kits__volume">Mỗi chai 250 ml. Bộ ba có thêm serum Phyto Boost.</p>
		<fieldset>
			<legend>Bạn cần những bước nào?</legend>
			<?php foreach ( $kit_sizes as $size => $size_name ) : ?>
				<label><input type="radio" name="fit-size" value="<?php echo esc_attr( $size ); ?>" <?php checked( $size, 'trio' ); ?>>
					<span><?php echo esc_html( $size_name ); ?><small><?php echo 'duo' === $size ? 'Gội và xả' : 'Gội, xả và serum'; ?></small></span>
				</label>
			<?php endforeach; ?>
		</fieldset>
		<fieldset>
			<legend>Hương dầu gội và dầu xả</legend>
			<?php foreach ( $kit_scents as $scent => $scent_name ) : ?>
				<label><input type="radio" name="fit-scent" value="<?php echo esc_attr( $scent ); ?>" <?php checked( $scent, 'ginger' ); ?>>
					<span><?php echo esc_html( $scent_name ); ?></span>
				</label>
			<?php endforeach; ?>
		</fieldset>
		<div class="fit-kits__result" aria-live="polite" aria-atomic="true">
			<?php foreach ( $kits as $code => $kit ) : ?>
				<div class="kit-option kit-<?php echo esc_attr( $code ); ?>">
					<div>
						<strong><?php echo wp_kses_post( $kit['product']->get_price_html() ); ?></strong>
						<?php if ( ! $kit['product']->is_in_stock() ) : ?>
							<small>Tạm hết hàng</small>
						<?php elseif ( $kit['saving'] > 0 ) : ?>
							<small>Tiết kiệm <?php echo wp_kses_post( wc_price( $kit['saving'] ) ); ?> so với mua lẻ</small>
						<?php endif; ?>
					</div>
					<a href="<?php echo esc_url( $kit['url'] ); ?>">Xem bộ đã chọn <?php echo fit_icon( 'arrow' ); ?></a>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
	<div class="fit-kits__scene" aria-hidden="true">
		<?php foreach ( $kit_scents as $scent => $scent_name ) : ?>
			<div class="kit-scene-<?php echo esc_attr( $scent ); ?>">
				<?php foreach ( array( 'shampoo', 'conditioner' ) as $bottle ) : ?>
					<img loading="lazy" alt="" width="1200" height="1200" src="<?php echo esc_url( fit_asset_url( 'images/campaign/' . $bottle . ( 'ginger' === $scent ? '' : '-oud' ) . '.webp' ) ); ?>">
				<?php endforeach; ?>
			</div>
		<?php endforeach; ?>
		<img class="kit-serum" loading="lazy" alt="" width="1200" height="1200" src="<?php echo esc_url( fit_asset_url( 'images/campaign/phyto.webp' ) ); ?>">
	</div>
</section>
