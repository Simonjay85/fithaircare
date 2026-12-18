<?php
/**
 * Pattern: full-bleed photographic hero with the post title.
 * The gold button is the hero call to action; both links are real routes.
 */
$img  = fit_asset_url( 'images/hero-serum-black.webp' );
$shop = fit_shop_url();
$quiz = home_url( '/#lieu-trinh' );

return array(
	'slug'        => 'fit-pages/hero-fullbleed',
	'title'       => 'FIT Pages: Hero toàn chiều rộng',
	'description' => 'Hero ảnh tràn viền với tiêu đề bài và nút vàng dẫn tới liệu trình hoặc cửa hàng.',
	'content'     =>
		'<!-- wp:cover {"url":"' . $img . '","dimRatio":70,"overlayColor":"fit-pages-green","minHeight":420,"align":"full","className":"fit-pages-hero-pattern"} -->'
		. '<div class="wp-block-cover alignfull fit-pages-hero-pattern" style="min-height:420px">'
		. '<img class="wp-block-cover__image-background" alt="Serum FIT Phyto Boost" src="' . $img . '" data-object-fit="cover"/>'
		. '<span aria-hidden="true" class="wp-block-cover__background has-fit-pages-green-background-color has-background-dim-70"></span>'
		. '<div class="wp-block-cover__inner-container">'
		. '<!-- wp:paragraph {"className":"fit-pages-eyebrow"} --><p class="fit-pages-eyebrow">FIT Haircare</p><!-- /wp:paragraph -->'
		. '<!-- wp:post-title {"level":1,"className":"fit-pages-hero-pattern__title"} /-->'
		. '<!-- wp:buttons --><div class="wp-block-buttons">'
		. '<!-- wp:button {"className":"fit-pages-btn-gold"} --><div class="wp-block-button fit-pages-btn-gold"><a class="wp-block-button__link wp-element-button" href="' . $quiz . '">Tìm liệu trình</a></div><!-- /wp:button -->'
		. '<!-- wp:button {"className":"is-style-outline"} --><div class="wp-block-button is-style-outline"><a class="wp-block-button__link is-style-outline wp-element-button" href="' . $shop . '">Xem tất cả sản phẩm</a></div><!-- /wp:button -->'
		. '</div><!-- /wp:buttons -->'
		. '</div></div><!-- /wp:cover -->',
);
