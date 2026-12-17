<?php
/**
 * Title: FIT — Hero trang chủ
 * Slug: fit-haircare/home-hero
 * Description: Hero toàn chiều rộng cho trang chủ — ảnh chiến dịch, tiêu đề và CTA tới liệu trình.
 * Categories: fit-home
 * Block Types: core/post-content
 *
 * @package Fit_Haircare
 */

$fit_home_hero_bg   = esc_url( get_theme_file_uri( 'assets/images/hero-campaign.webp' ) );
$fit_home_hero_pack = esc_url( get_theme_file_uri( 'assets/images/hero-serum-black.webp' ) );
$fit_home_shop_url  = function_exists( 'fit_shop_url' ) ? esc_url( fit_shop_url() ) : '/cua-hang/';

return sprintf(
	<<<'HTML'
<!-- wp:cover {"url":"%1$s","dimRatio":30,"overlayColor":"fit-deep-green","isDark":true,"align":"full","className":"fit-home-hero","layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull is-dark fit-home-hero"><img class="wp-block-cover__image-background" src="%1$s" alt="" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-fit-deep-green-background-color has-background-dim-30 has-background-dim"></span><div class="wp-block-cover__inner-container">
<!-- wp:columns {"className":"fit-home-hero__columns"} -->
<div class="wp-block-columns fit-home-hero__columns">
<!-- wp:column {"width":"55%%"} -->
<div class="wp-block-column" style="flex-basis:55%%">
<!-- wp:paragraph {"className":"fh-eyebrow"} -->
<p class="fh-eyebrow">FIT Haircare</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">Chăm sóc tóc thưa ở nam giới</h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"fit-home-hero__lead","fontSize":"fit-lg"} -->
<p class="wp-block-paragraph fit-home-hero__lead has-fit-lg-font-size">Khám phá serum FIT Keep-Thick và quy trình chăm sóc ba bước.</p>
<!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"backgroundColor":"fit-gold","textColor":"fit-ink","className":"fit-home-hero__cta"} -->
<div class="wp-block-button fit-home-hero__cta has-text-color has-background has-fit-ink-color has-fit-gold-background-color"><a class="wp-block-button__link has-fit-ink-color has-fit-gold-background-color has-text-color has-background wp-element-button" href="#lieu-trinh">Tìm liệu trình</a></div>
<!-- /wp:button --><!-- wp:button {"className":"is-style-outline fit-home-hero__cta-ghost"} -->
<div class="wp-block-button is-style-outline fit-home-hero__cta-ghost"><a class="wp-block-button__link wp-element-button" href="%3$s">Xem tất cả sản phẩm</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
</div>
<!-- /wp:column -->
<!-- wp:column {"width":"45%%"} -->
<div class="wp-block-column" style="flex-basis:45%%">
<!-- wp:image {"width":"360px","className":"fit-home-hero__pack"} -->
<figure class="wp-block-image is-resized fit-home-hero__pack"><img src="%2$s" alt="Serum FIT Keep-Thick 250 ml" style="width:360px;height:auto"/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div></div>
<!-- /wp:cover -->
HTML
	,
	$fit_home_hero_bg,
	$fit_home_hero_pack,
	$fit_home_shop_url
);
