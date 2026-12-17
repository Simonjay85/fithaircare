<?php
/** Site footer. */

$fit_contact  = fit_contact_details();
$fit_policies = fit_policy_links();
$fit_products = array();
foreach ( array( 'shampoo', 'conditioner', 'serum', 'duo', 'trio' ) as $fit_key ) {
	$fit_item = fit_catalog_product( $fit_key );
	if ( $fit_item ) {
		$fit_products[ get_permalink( $fit_item->get_id() ) ] = $fit_item->get_name();
	}
}
?>
<footer class="fit-site-footer">
	<div class="fit-container fit-site-footer__main">
		<div class="fit-site-footer__brand">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="fit-brand fit-brand--footer">
				<img class="fit-brand__image" src="<?php echo esc_url( fit_asset_url( 'images/logo.jpg' ) ); ?>" width="54" height="54" alt="" loading="lazy" decoding="async">
				<span class="fit-brand__name">FIT <span>Haircare</span></span>
			</a>
			<p>Chọn sản phẩm chăm sóc tóc theo nhu cầu và hương bạn yêu thích.</p>
			<div class="fit-social">
				<a href="<?php echo esc_url( $fit_contact['facebook'] ); ?>" target="_blank" rel="noopener" aria-label="Facebook <?php echo esc_attr( $fit_contact['facebook_name'] ); ?>"><?php echo fit_icon( 'facebook' ); ?></a>
				<a href="<?php echo esc_url( $fit_contact['instagram'] ); ?>" target="_blank" rel="noopener" aria-label="Instagram <?php echo esc_attr( $fit_contact['instagram_name'] ); ?>"><?php echo fit_icon( 'instagram' ); ?></a>
				<a href="<?php echo esc_url( $fit_contact['zalo'] ); ?>" target="_blank" rel="noopener" aria-label="Zalo <?php echo esc_attr( $fit_contact['phone'] ); ?>"><?php echo fit_icon( 'chat' ); ?></a>
			</div>
		</div>
		<?php if ( $fit_products ) : ?>
			<div class="fit-site-footer__col">
				<h2>Sản phẩm</h2>
				<ul>
					<?php foreach ( $fit_products as $fit_url => $fit_name ) : ?>
						<li><a href="<?php echo esc_url( $fit_url ); ?>"><?php echo esc_html( $fit_name ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endif; ?>
		<div class="fit-site-footer__col">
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
			<ul>
				<?php foreach ( $fit_policies as $fit_url => $fit_title ) : ?>
					<li><a href="<?php echo esc_url( $fit_url ); ?>"><?php echo esc_html( $fit_title ); ?></a></li>
				<?php endforeach; ?>
				<li><a href="<?php echo esc_url( fit_page_url( 'kien-thuc' ) ); ?>">Kiến thức</a></li>
				<li><a href="<?php echo esc_url( fit_page_url( 've-fit' ) ); ?>">Về FIT</a></li>
			</ul>
		</div>
		<div class="fit-site-footer__col fit-site-footer__contact">
			<h2>Liên hệ</h2>
			<ul>
				<li><a href="<?php echo esc_url( $fit_contact['phone_href'] ); ?>"><?php echo fit_icon( 'phone' ); ?><span>Điện thoại &amp; Zalo<br><strong><?php echo esc_html( $fit_contact['phone'] ); ?></strong></span></a></li>
				<li><span class="fit-site-footer__address"><?php echo fit_icon( 'pin' ); ?><span><?php echo esc_html( $fit_contact['address'] ); ?><br>MST: <?php echo esc_html( $fit_contact['tax_id'] ); ?></span></span></li>
			</ul>
		</div>
	</div>
	<div class="fit-container fit-site-footer__bottom">
		<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> FIT Haircare Việt Nam</p>
		<p><a href="<?php echo esc_url( fit_shop_url() ); ?>">Cửa hàng</a><a href="<?php echo esc_url( fit_page_url( 'lien-he' ) ); ?>">Liên hệ</a></p>
	</div>
</footer>
