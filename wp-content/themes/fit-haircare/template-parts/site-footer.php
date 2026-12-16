<?php
/** Site footer. */
?>
<footer class="fit-site-footer">
	<div class="fit-container fit-site-footer__main">
		<div class="fit-site-footer__brand">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="fit-brand fit-brand--footer">
				<img class="fit-brand__image" src="<?php echo esc_url( fit_asset_url( 'images/logo.jpg' ) ); ?>" width="54" height="54" alt="" loading="lazy" decoding="async">
				<span class="fit-brand__name">FIT <span>Haircare</span></span>
			</a>
			<p>Chọn sản phẩm chăm sóc tóc theo nhu cầu và hương bạn yêu thích.</p>
		</div>
		<div class="fit-site-footer__nav">
			<h2>Hỗ trợ</h2>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer',
					'container'      => false,
					'menu_class'     => 'fit-footer-nav',
					'fallback_cb'    => 'fit_footer_nav_fallback',
				)
			);
			?>
		</div>
		<div class="fit-site-footer__links">
			<h2>Khám phá</h2>
			<a href="<?php echo esc_url( fit_shop_url() ); ?>">Cửa hàng</a>
			<a href="<?php echo esc_url( fit_page_url( 'kien-thuc' ) ); ?>">Kiến thức</a>
			<a href="<?php echo esc_url( fit_page_url( 've-fit' ) ); ?>">Về FIT</a>
		</div>
	</div>
	<div class="fit-container fit-site-footer__bottom">
		<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> FIT Haircare Việt Nam</p>
		<a href="<?php echo esc_url( fit_page_url( 'chinh-sach-bao-mat' ) ); ?>">Chính sách bảo mật</a>
	</div>
</footer>
