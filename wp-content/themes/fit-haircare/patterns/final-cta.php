<?php
/**
 * Title: FIT — Kêu gọi cuối trang
 * Slug: fit-haircare/final-cta
 * Description: Banner CTA nền emerald đậm dẫn tới trắc nghiệm gợi ý và cửa hàng.
 * Categories: fit-components
 * Block Types: core/post-content
 *
 * Additive Phase 4 pattern (DESIGN.md). Returns block markup string;
 * registered in fit_haircare_register_component_patterns() following the
 * existing patterns/fit-home-*.php convention.
 *
 * @package Fit_Haircare
 */

$fit_c_shop_url = function_exists( 'fit_shop_url' ) ? esc_url( fit_shop_url() ) : '/cua-hang/';

return sprintf(
	<<<'HTML'
<!-- wp:group {"align":"full","className":"fit-c-section fit-c-section--dark fit-c-cta fit-theme-phyto","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull fit-c-section fit-c-section--dark fit-c-cta fit-theme-phyto">
<!-- wp:paragraph {"className":"fit-c-eyebrow"} -->
<p class="fit-c-eyebrow">Bắt đầu hôm nay</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":2,"className":"fit-c-title"} -->
<h2 class="wp-block-heading fit-c-title">Chọn bước chăm sóc phù hợp với bạn</h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"fit-c-lead"} -->
<p class="fit-c-lead">Làm trắc nghiệm gợi ý ba câu hỏi hoặc xem trực tiếp các sản phẩm trong quy trình FIT.</p>
<!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/#lieu-trinh">Làm trắc nghiệm gợi ý</a></div>
<!-- /wp:button -->
<!-- wp:button {"className":"fit-c-btn--outline"} -->
<div class="wp-block-button fit-c-btn--outline"><a class="wp-block-button__link wp-element-button" href="%1$s">Xem tất cả sản phẩm</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
HTML
	,
	$fit_c_shop_url
);
