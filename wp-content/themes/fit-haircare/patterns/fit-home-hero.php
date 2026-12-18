<?php
/**
 * Title: FIT — Hero slider trang chủ
 * Slug: fit-haircare/home-hero
 * Description: Hero slider theo collection palette — Phyto Boost emerald, Active Ginger amber, Active Oud Wood smoky — trên sân khấu đá ẩm điện ảnh.
 * Categories: fit-home
 * Block Types: core/post-content
 *
 * @package Fit_Haircare
 */

$fit_hero_slide_1 = esc_url( get_theme_file_uri( 'assets/images/hero-slide-serum.webp' ) );
$fit_hero_slide_2 = esc_url( get_theme_file_uri( 'assets/images/hero-slide-ginger.webp' ) );
$fit_hero_slide_3 = esc_url( get_theme_file_uri( 'assets/images/hero-slide-oudwood.webp' ) );

return sprintf(
	<<<'HTML'
<!-- wp:group {"align":"full","className":"fit-hero-slider","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull fit-hero-slider" aria-roledescription="carousel" aria-label="Giới thiệu FIT Haircare">
<!-- wp:cover {"url":"%1$s","dimRatio":0,"isDark":true,"className":"fit-hero-slide fit-hero-slide--serum is-active"} -->
<div class="wp-block-cover is-dark fit-hero-slide fit-hero-slide--serum is-active" aria-roledescription="slide" aria-label="1 trên 3"><img class="wp-block-cover__image-background" src="%1$s" alt="" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><div class="wp-block-cover__inner-container">
<!-- wp:group {"className":"fit-hero-slide__copy","layout":{"type":"constrained"}} -->
<div class="wp-block-group fit-hero-slide__copy">
<!-- wp:paragraph {"className":"fh-eyebrow"} -->
<p class="fh-eyebrow">FIT Haircare</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1,"className":"fit-hero-slide__title"} -->
<h1 class="wp-block-heading fit-hero-slide__title">Chăm sóc tóc từ gốc</h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"fit-hero-slide__lead","fontSize":"fit-lg"} -->
<p class="wp-block-paragraph fit-hero-slide__lead has-fit-lg-font-size">Serum Phyto Boost với OXY-FIT-10 — chăm sóc da đầu và tóc theo khoa học.</p>
<!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"fit-hero-slide__cta"} -->
<div class="wp-block-button fit-hero-slide__cta"><a class="wp-block-button__link wp-element-button" href="#lieu-trinh">Khám phá liệu trình →</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
</div></div>
<!-- /wp:cover -->
<!-- wp:cover {"url":"%2$s","dimRatio":0,"isDark":true,"className":"fit-hero-slide fit-hero-slide--ginger"} -->
<div class="wp-block-cover is-dark fit-hero-slide fit-hero-slide--ginger" aria-roledescription="slide" aria-label="2 trên 3"><img class="wp-block-cover__image-background" src="%2$s" alt="" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><div class="wp-block-cover__inner-container">
<!-- wp:group {"className":"fit-hero-slide__copy","layout":{"type":"constrained"}} -->
<div class="wp-block-group fit-hero-slide__copy">
<!-- wp:paragraph {"className":"fh-eyebrow"} -->
<p class="fh-eyebrow">Dầu gội Active</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"className":"fit-hero-slide__title"} -->
<h2 class="wp-block-heading fit-hero-slide__title">Khởi đầu từ một da đầu khỏe mạnh</h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"fit-hero-slide__lead","fontSize":"fit-lg"} -->
<p class="wp-block-paragraph fit-hero-slide__lead has-fit-lg-font-size">Active Shampoo chiết xuất gừng già — làm sạch nhẹ nhàng, da đầu khỏe mạnh mỗi ngày.</p>
<!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"fit-hero-slide__cta"} -->
<div class="wp-block-button fit-hero-slide__cta"><a class="wp-block-button__link wp-element-button" href="#san-pham">Khám phá Active Shampoo →</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
</div></div>
<!-- /wp:cover -->
<!-- wp:cover {"url":"%3$s","dimRatio":0,"isDark":true,"className":"fit-hero-slide fit-hero-slide--oudwood"} -->
<div class="wp-block-cover is-dark fit-hero-slide fit-hero-slide--oudwood" aria-roledescription="slide" aria-label="3 trên 3"><img class="wp-block-cover__image-background" src="%3$s" alt="" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><div class="wp-block-cover__inner-container">
<!-- wp:group {"className":"fit-hero-slide__copy","layout":{"type":"constrained"}} -->
<div class="wp-block-group fit-hero-slide__copy">
<!-- wp:paragraph {"className":"fh-eyebrow"} -->
<p class="fh-eyebrow">Dầu gội Active</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"className":"fit-hero-slide__title"} -->
<h2 class="wp-block-heading fit-hero-slide__title">Nâng tầm chăm sóc tóc mỗi ngày</h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"fit-hero-slide__lead","fontSize":"fit-lg"} -->
<p class="wp-block-paragraph fit-hero-slide__lead has-fit-lg-font-size">Active Shampoo chiết xuất trầm — trải nghiệm chăm sóc tóc cao cấp, lắng sâu.</p>
<!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"fit-hero-slide__cta"} -->
<div class="wp-block-button fit-hero-slide__cta"><a class="wp-block-button__link wp-element-button" href="#san-pham">Khám phá sản phẩm →</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
</div></div>
<!-- /wp:cover -->
</div>
<!-- /wp:group -->
HTML
	,
	$fit_hero_slide_1,
	$fit_hero_slide_2,
	$fit_hero_slide_3
);
