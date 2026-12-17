<?php
/** Shared "need help choosing?" band for editorial pages and posts. */
$fit_contact = fit_contact_details();
?>
<section class="fit-help-band" aria-label="Tư vấn chọn sản phẩm">
	<div class="fit-container fit-help-band__inner">
		<div class="fit-help-band__media"><img src="<?php echo esc_url( fit_asset_url( 'images/ice.webp' ) ); ?>" alt="" loading="lazy" decoding="async"></div>
		<div class="fit-help-band__copy">
			<p class="fit-eyebrow">Bộ sưu tập FIT Haircare</p>
			<h2>Dầu gội, dầu xả và serum <em>trong một quy trình</em></h2>
			<p>Chọn từng chai hoặc bắt đầu với bộ đôi, bộ ba. Cần tư vấn? Gọi hoặc nhắn Zalo <a href="<?php echo esc_url( $fit_contact['phone_href'] ); ?>"><?php echo esc_html( $fit_contact['phone'] ); ?></a>.</p>
			<div class="fit-help-band__actions">
				<a class="fit-button" href="<?php echo esc_url( fit_shop_url() ); ?>">Xem cửa hàng <?php echo fit_icon( 'arrow' ); ?></a>
				<a class="fit-button fit-button--outline" href="<?php echo esc_url( fit_page_url( 'lien-he' ) ); ?>">Liên hệ FIT</a>
			</div>
		</div>
	</div>
</section>
