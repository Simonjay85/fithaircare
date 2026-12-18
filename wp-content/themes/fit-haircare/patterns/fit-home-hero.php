<?php
/**
 * Title: FIT — Hero trang chủ
 * Slug: fit-haircare/home-hero
 * Description: Hero toàn chiều rộng cho trang chủ — ảnh chiến dịch, chai serum trên đá ướt, tiêu đề và CTA tới liệu trình.
 * Categories: fit-home
 * Block Types: core/post-content
 *
 * @package Fit_Haircare
 */

$fit_home_hero_bg   = esc_url( get_theme_file_uri( 'assets/images/hero-campaign.webp' ) );
$fit_home_hero_pack = esc_url( get_theme_file_uri( 'assets/images/fit-phyto-boost-serum.png' ) );

return sprintf(
	<<<'HTML'
<!-- wp:cover {"url":"%1$s","dimRatio":20,"overlayColor":"fit-deep-green","isDark":true,"align":"full","className":"fit-home-hero","layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull is-dark fit-home-hero"><img class="wp-block-cover__image-background" src="%1$s" alt="" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-fit-deep-green-background-color has-background-dim-20 has-background-dim"></span><div class="wp-block-cover__inner-container">
<!-- wp:columns {"className":"fit-home-hero__columns"} -->
<div class="wp-block-columns fit-home-hero__columns">
<!-- wp:column {"width":"50%%","className":"fit-home-hero__copy"} -->
<div class="wp-block-column fit-home-hero__copy" style="flex-basis:50%%">
<!-- wp:paragraph {"className":"fh-eyebrow"} -->
<p class="fh-eyebrow">FIT Haircare</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">Chăm sóc tóc thưa ở nam giới</h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"fit-home-hero__lead","fontSize":"fit-lg"} -->
<p class="wp-block-paragraph fit-home-hero__lead has-fit-lg-font-size">Khám phá serum FIT Phyto Boost và quy trình chăm sóc ba bước.</p>
<!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"backgroundColor":"fit-gold","textColor":"fit-ink","className":"fit-home-hero__cta"} -->
<div class="wp-block-button fit-home-hero__cta has-text-color has-background has-fit-ink-color has-fit-gold-background-color"><a class="wp-block-button__link has-fit-ink-color has-fit-gold-background-color has-text-color has-background wp-element-button" href="#lieu-trinh">Tìm liệu trình →</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
<!-- wp:image {"className":"fit-home-hero__pack"} -->
<figure class="wp-block-image fit-home-hero__pack"><img src="%2$s" alt="Chai serum FIT Phyto Boost 250 ml với vòi bơm"/></figure>
<!-- /wp:image -->
</div>
</div>
<!-- /wp:cover -->
HTML
	,
	$fit_home_hero_bg,
	$fit_home_hero_pack
);
