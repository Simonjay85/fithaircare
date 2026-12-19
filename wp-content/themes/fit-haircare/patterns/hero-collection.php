<?php
/**
 * Title: FIT — Hero bộ sưu tập
 * Slug: fit-haircare/hero-collection
 * Description: Hero bộ sưu tập nền emerald theo DESIGN.md, đổi lớp fit-theme-* để chuyển palette Phyto/Keep/Ginger/Oud.
 * Categories: fit-components
 * Block Types: core/post-content
 *
 * Additive Phase 4 pattern (DESIGN.md). Returns block markup string;
 * registered in fit_haircare_register_component_patterns() following the
 * existing patterns/fit-home-*.php convention.
 *
 * @package Fit_Haircare
 */

$fit_c_hero_img  = esc_url( get_theme_file_uri( 'assets/images/hero-campaign.webp' ) );
$fit_c_shop_url  = function_exists( 'fit_shop_url' ) ? esc_url( fit_shop_url() ) : '/cua-hang/';

return sprintf(
	<<<'HTML'
<!-- wp:group {"align":"full","className":"fit-c-section fit-c-section--dark fit-c-hero fit-theme-phyto","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull fit-c-section fit-c-section--dark fit-c-hero fit-theme-phyto">
<!-- wp:columns {"className":"fit-c-hero__columns"} -->
<div class="wp-block-columns fit-c-hero__columns">
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:paragraph {"className":"fit-c-eyebrow"} -->
<p class="fit-c-eyebrow">Phyto Boost — Botanical Emerald</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1,"className":"fit-c-title"} -->
<h1 class="wp-block-heading fit-c-title">Chăm sóc tóc từ gốc</h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"fit-c-lead"} -->
<p class="fit-c-lead">Khám phá liệu trình chăm sóc tóc và da đầu FIT theo từng bước rõ ràng: làm sạch, dưỡng thân tóc và chăm sóc da đầu.</p>
<!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/#lieu-trinh">Khám phá liệu trình</a></div>
<!-- /wp:button -->
<!-- wp:button {"className":"fit-c-btn--outline"} -->
<div class="wp-block-button fit-c-btn--outline"><a class="wp-block-button__link wp-element-button" href="%2$s">Xem sản phẩm</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:image {"className":"fit-c-hero__media"} -->
<figure class="wp-block-image fit-c-hero__media"><img src="%1$s" alt="Sản phẩm FIT Haircare trong không gian đá ẩm và nước" loading="lazy"/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->
HTML
	,
	$fit_c_hero_img,
	$fit_c_shop_url
);
