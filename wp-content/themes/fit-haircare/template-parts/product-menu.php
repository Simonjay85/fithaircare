<?php
/** Shared product navigation, moved into the mobile list at the header breakpoint. */
defined( 'ABSPATH' ) || exit;
$fit_menu_shop = fit_shop_url();
?>
<div class="fit-mega" id="fit-product-menu" data-shop-url="<?php echo esc_url( $fit_menu_shop ); ?>">
	<div class="fit-mega__grid">
		<div class="fit-mega__group">
			<p class="fit-mega__title">Danh mục sản phẩm</p>
			<?php foreach ( array( 'dau-goi' => 'Dầu gội', 'dau-xa' => 'Dầu xả', 'serum' => 'Serum tóc', 'combo' => 'Bộ sản phẩm' ) as $key => $label ) : ?>
				<a class="fit-mega__category" href="<?php echo esc_url( add_query_arg( 'danh-muc', $key, $fit_menu_shop ) ); ?>"><?php echo esc_html( $label ); ?><?php echo fit_icon( 'arrow' ); ?></a>
			<?php endforeach; ?>
		</div>
		<div class="fit-mega__group">
			<p class="fit-mega__title">Chọn theo hương</p>
			<?php foreach ( array( 'ginger' => array( 'Gừng', 'Cay ấm, tươi mới' ), 'oudwood' => array( 'Trầm Hương', 'Hương gỗ dịu sâu' ) ) as $key => $scent ) : ?>
				<a class="fit-mega__scent" href="<?php echo esc_url( add_query_arg( 'huong', $key, $fit_menu_shop ) ); ?>">
					<img src="<?php echo esc_url( fit_asset_url( 'images/duet-' . $key . '.webp' ) ); ?>" width="84" height="64" loading="lazy" alt="">
					<span><?php echo esc_html( $scent[0] ); ?><small><?php echo esc_html( $scent[1] ); ?></small></span>
				</a>
			<?php endforeach; ?>
			<a class="fit-mega__compare" href="<?php echo esc_url( fit_page_url( 'so-sanh' ) ); ?>">So sánh hai hương <?php echo fit_icon( 'arrow' ); ?></a>
		</div>
		<div class="fit-mega__group fit-mega__sets">
			<p class="fit-mega__title">Bộ chăm sóc tóc</p>
			<?php foreach ( array( 'duo' => 'Bộ đôi gội và xả', 'trio' => 'Bộ ba gội, xả và serum' ) as $group => $label ) : ?>
				<div class="fit-mega__set">
					<strong><?php echo esc_html( $label ); ?></strong>
					<?php foreach ( array( 'ginger' => 'Gừng', 'oudwood' => 'Trầm Hương' ) as $key => $scent ) : ?>
						<a href="<?php echo esc_url( fit_group_product_url( $group, $key ) ); ?>" aria-label="<?php echo esc_attr( $label . ' · ' . $scent ); ?>"><?php echo esc_html( $scent ); ?></a>
					<?php endforeach; ?>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
	<div class="fit-mega__footer">
		<a class="fit-mega__all" href="<?php echo esc_url( $fit_menu_shop ); ?>">Tất cả sản phẩm <?php echo fit_icon( 'arrow' ); ?></a>
		<a href="<?php echo esc_url( fit_page_url( 'thanh-phan' ) ); ?>">Thành phần FIT</a>
		<a href="<?php echo esc_url( home_url( '/#lieu-trinh' ) ); ?>">Tìm quy trình phù hợp <?php echo fit_icon( 'arrow' ); ?></a>
	</div>
</div>
