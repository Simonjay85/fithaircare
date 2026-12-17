<?php
/**
 * Pattern: closing help band. Copy mirrors template-parts/help-band.php;
 * the phone number comes from fit_contact_details().
 */
$c    = fit_contact_details();
$img  = fit_asset_url( 'images/ice.webp' );
$shop = fit_shop_url();
$lien = fit_page_url( 'lien-he' );

return array(
	'slug'        => 'fit-pages/help-band',
	'title'       => 'FIT Pages: Cần tư vấn chọn sản phẩm',
	'description' => 'Dải trợ giúp cuối trang với liên kết cửa hàng và liên hệ.',
	'content'     =>
		'<!-- wp:cover {"url":"' . $img . '","dimRatio":0,"align":"full","className":"fit-pages-help-pattern"} -->'
		. '<div class="wp-block-cover alignfull fit-pages-help-pattern">'
		. '<img class="wp-block-cover__image-background" alt="" src="' . $img . '" data-object-fit="cover"/>'
		. '<div class="wp-block-cover__inner-container">'
		. '<!-- wp:group {"className":"fit-pages-help-pattern__copy","layout":{"type":"constrained"}} --><div class="wp-block-group fit-pages-help-pattern__copy">'
		. '<!-- wp:paragraph {"className":"fit-pages-eyebrow"} --><p class="fit-pages-eyebrow">Bộ sưu tập FIT Haircare</p><!-- /wp:paragraph -->'
		. '<!-- wp:heading {"level":2} --><h2 class="wp-block-heading">Dầu gội, dầu xả và serum <em>trong một quy trình</em></h2><!-- /wp:heading -->'
		. '<!-- wp:paragraph --><p>Chọn từng chai hoặc bắt đầu với bộ đôi, bộ ba. Cần tư vấn? Gọi hoặc nhắn Zalo <a href="' . esc_url( $c['phone_href'] ) . '">' . esc_html( $c['phone'] ) . '</a>.</p><!-- /wp:paragraph -->'
		. '<!-- wp:buttons --><div class="wp-block-buttons">'
		. '<!-- wp:button {"className":"fit-pages-btn-green"} --><div class="wp-block-button fit-pages-btn-green"><a class="wp-block-button__link wp-element-button" href="' . $shop . '">Xem cửa hàng</a></div><!-- /wp:button -->'
		. '<!-- wp:button {"className":"is-style-outline"} --><div class="wp-block-button is-style-outline"><a class="wp-block-button__link is-style-outline wp-element-button" href="' . $lien . '">Liên hệ FIT</a></div><!-- /wp:button -->'
		. '</div><!-- /wp:buttons -->'
		. '</div><!-- /wp:group -->'
		. '</div></div><!-- /wp:cover -->',
);
