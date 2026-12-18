<?php
/**
 * Title: FIT — Dải liệu trình cửa hàng (mockup shop)
 * Slug: fit-haircare/shop-routine-band
 * Description: Dải gợi ý bộ liệu trình dưới lưới sản phẩm, dẫn tới lọc Combo thật của cửa hàng.
 * Categories: fit-components
 * Block Types: core/post-content
 *
 * Homepage/Shop mockup pattern (DESIGN.md). Returns block markup string;
 * registered in fit_haircare_register_home_shop_patterns(). Copy is
 * educational and non-diagnostic; no prices or product claims hardcoded.
 *
 * @package Fit_Haircare
 */


$fit_hs_img       = esc_url( get_theme_file_uri( 'assets/images/ice.webp' ) );
$fit_hs_combo_url = function_exists( 'fit_shop_category_url' ) ? esc_url( fit_shop_category_url( 'combo' ) ) : '/cua-hang/';

return sprintf(
	<<<'HTML'
<!-- wp:group {"align":"full","className":"fhs-section fhs-routine","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull fhs-section fhs-routine">
<!-- wp:columns {"className":"fhs-routine__columns"} -->
<div class="wp-block-columns fhs-routine__columns">
<!-- wp:column --><div class="wp-block-column">
<!-- wp:image {"className":"fhs-routine__media"} --><figure class="wp-block-image fhs-routine__media"><img src="%1$s" alt="Bộ ba chăm sóc tóc FIT trên mặt nước" loading="lazy"/></figure><!-- /wp:image -->
</div><!-- /wp:column -->
<!-- wp:column --><div class="wp-block-column">
<!-- wp:paragraph {"className":"fhs-eyebrow"} --><p class="fhs-eyebrow">Liệu trình gợi ý</p><!-- /wp:paragraph -->
<!-- wp:heading {"level":2,"className":"fhs-title"} --><h2 class="wp-block-heading fhs-title">Bộ liệu trình FIT</h2><!-- /wp:heading -->
<!-- wp:paragraph {"className":"fhs-lead"} --><p class="fhs-lead">Giải pháp chăm sóc theo từng bước rõ ràng: làm sạch, dưỡng thân tóc và chăm sóc da đầu — chọn bộ đôi hoặc bộ ba tùy nhu cầu.</p><!-- /wp:paragraph -->
<!-- wp:list {"className":"fhs-routine__points"} -->
<ul class="wp-block-list fhs-routine__points">
<!-- wp:list-item --><li><strong>Đủ bước, không dàn trải</strong> — bổ sung đúng bước còn thiếu trong quy trình của bạn.</li><!-- /wp:list-item -->
<!-- wp:list-item --><li><strong>Hai hương để chọn</strong> — Gừng hoặc Trầm cho dầu gội và dầu xả Active.</li><!-- /wp:list-item -->
<!-- wp:list-item --><li><strong>Dễ duy trì</strong> — quy trình cố định mỗi ngày, giá bộ hiển thị tại cửa hàng.</li><!-- /wp:list-item -->
</ul>
<!-- /wp:list -->
<!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button --><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="%2$s">Khám phá các bộ liệu trình</a></div><!-- /wp:button --></div><!-- /wp:buttons -->
</div><!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->
HTML
	,
	$fit_hs_img,
	$fit_hs_combo_url
);
