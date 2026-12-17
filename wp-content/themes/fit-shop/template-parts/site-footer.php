<?php
/**
 * Fallback site footer for FIT Shop (lead theme may replace it).
 * Only published policy pages are linked.
 *
 * @package Fit_Shop
 */

$fit_shop_contact = fit_shop_contact_details();
$fit_shop_policies = fit_shop_policy_links();
?>
<footer class="fs-site-footer">
	<div class="fs-container fs-site-footer__inner">
		<div class="fs-site-footer__brand">
			<a class="fs-brand fs-brand--footer" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="FIT Haircare — Trang chủ">
				<img class="fs-brand__image" src="<?php echo esc_url( fit_shop_asset_url( 'images/logo.jpg' ) ); ?>" width="54" height="54" alt="" decoding="async">
				<span class="fs-brand__name">FIT <span>Haircare</span></span>
			</a>
			<p>Giải pháp chăm sóc tóc cho nam giới. Dầu gội Active Shampoo, dầu xả Active Conditioner và serum Keep-Thick 250 ml.</p>
			<p><a href="<?php echo esc_url( $fit_shop_contact['zalo'] ); ?>" target="_blank" rel="noopener"><?php echo fit_shop_icon( 'chat' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> Tư vấn qua Zalo</a></p>
		</div>
		<nav class="fs-site-footer__col" aria-label="Sản phẩm và tài khoản">
			<p class="fs-site-footer__title">Mua hàng</p>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer',
					'container'      => false,
					'menu_class'     => 'fs-footer-nav',
					'fallback_cb'    => 'fit_shop_footer_nav_fallback',
					'depth'          => 1,
				)
			);
			?>
		</nav>
		<div class="fs-site-footer__col">
			<p class="fs-site-footer__title">Liên hệ</p>
			<ul class="fs-footer-contact">
				<li><a href="<?php echo esc_url( $fit_shop_contact['phone_href'] ); ?>"><?php echo fit_shop_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php echo esc_html( $fit_shop_contact['phone'] ); ?></a></li>
				<li><?php echo esc_html( $fit_shop_contact['address'] ); ?></li>
				<li>Mã số thuế: <?php echo esc_html( $fit_shop_contact['tax_id'] ); ?></li>
			</ul>
		</div>
		<?php if ( $fit_shop_policies ) : ?>
			<nav class="fs-site-footer__col" aria-label="Chính sách">
				<p class="fs-site-footer__title">Chính sách</p>
				<ul class="fs-footer-nav">
					<?php foreach ( $fit_shop_policies as $fit_shop_url => $fit_shop_title ) : ?>
						<li><a href="<?php echo esc_url( $fit_shop_url ); ?>"><?php echo esc_html( $fit_shop_title ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</nav>
		<?php endif; ?>
	</div>
	<div class="fs-container fs-site-footer__bar">
		<p>© <?php echo esc_html( gmdate( 'Y' ) ); ?> FIT Haircare Việt Nam. Nhập khẩu &amp; phân phối độc quyền tại Việt Nam bởi Công ty Genstone Beauty.</p>
	</div>
</footer>
