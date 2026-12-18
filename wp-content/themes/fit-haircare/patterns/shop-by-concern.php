<?php
/**
 * Title: FIT — Chọn theo nhu cầu
 * Slug: fit-haircare/shop-by-concern
 * Description: Thẻ chọn mối quan tâm tóc/da đầu, dẫn tới trắc nghiệm gợi ý và cửa hàng. Ngôn ngữ không chẩn đoán.
 * Categories: fit-components
 * Block Types: core/post-content
 *
 * Additive Phase 4 pattern (DESIGN.md). Returns block markup string;
 * registered in fit_haircare_register_component_patterns() following the
 * existing patterns/fit-home-*.php convention.
 *
 * @package Fit_Haircare
 */

$fit_c_shop_url       = function_exists( 'fit_shop_url' ) ? esc_url( fit_shop_url() ) : '/cua-hang/';
$fit_c_knowledge_url  = function_exists( 'fit_page_url' ) ? esc_url( fit_page_url( 'kien-thuc' ) ) : '/kien-thuc/';

return sprintf(
	<<<'HTML'
<!-- wp:group {"align":"full","className":"fit-c-section fit-c-concern","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull fit-c-section fit-c-concern">
<!-- wp:paragraph {"className":"fit-c-eyebrow"} -->
<p class="fit-c-eyebrow">Chọn theo nhu cầu</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":2,"className":"fit-c-title"} -->
<h2 class="wp-block-heading fit-c-title">Bạn đang quan tâm điều gì nhất?</h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"fit-c-lead"} -->
<p class="fit-c-lead">Chọn mối quan tâm gần nhất với bạn để xem gợi ý chăm sóc hằng ngày. Đây là gợi ý tham khảo, không phải chẩn đoán.</p>
<!-- /wp:paragraph -->
<!-- wp:columns {"className":"fit-c-cards"} -->
<div class="wp-block-columns fit-c-cards">
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:group {"className":"fit-c-card","layout":{"type":"default"}} -->
<div class="wp-block-group fit-c-card">
<!-- wp:paragraph {"className":"fit-c-card__kicker"} -->
<p class="fit-c-card__kicker">Tóc thưa</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3,"className":"fit-c-card__title"} -->
<h3 class="wp-block-heading fit-c-card__title">Tóc thưa, mỏng dần</h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"fit-c-card__text"} -->
<p class="fit-c-card__text">Tìm hiểu bước chăm sóc da đầu trong quy trình và cách kết hợp với gội, xả hằng ngày.</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"fit-c-card__link"} -->
<p class="fit-c-card__link"><a href="/#lieu-trinh">Làm trắc nghiệm gợi ý →</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:group {"className":"fit-c-card","layout":{"type":"default"}} -->
<div class="wp-block-group fit-c-card">
<!-- wp:paragraph {"className":"fit-c-card__kicker"} -->
<p class="fit-c-card__kicker">Da đầu dầu</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3,"className":"fit-c-card__title"} -->
<h3 class="wp-block-heading fit-c-card__title">Da đầu dầu, tóc bết nhanh</h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"fit-c-card__text"} -->
<p class="fit-c-card__text">Ưu tiên bước làm sạch đều đặn và chọn sản phẩm theo hướng dẫn sử dụng trên nhãn.</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"fit-c-card__link"} -->
<p class="fit-c-card__link"><a href="%1$s">Xem sản phẩm →</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:group {"className":"fit-c-card","layout":{"type":"default"}} -->
<div class="wp-block-group fit-c-card">
<!-- wp:paragraph {"className":"fit-c-card__kicker"} -->
<p class="fit-c-card__kicker">Da đầu khô</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3,"className":"fit-c-card__title"} -->
<h3 class="wp-block-heading fit-c-card__title">Da đầu khô, dễ ngứa</h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"fit-c-card__text"} -->
<p class="fit-c-card__text">Chú ý tần suất gội và cảm giác da đầu; nếu ngứa rát kéo dài, hãy tìm tư vấn phù hợp.</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"fit-c-card__link"} -->
<p class="fit-c-card__link"><a href="%2$s">Đọc kiến thức chăm sóc →</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:group {"className":"fit-c-card","layout":{"type":"default"}} -->
<div class="wp-block-group fit-c-card">
<!-- wp:paragraph {"className":"fit-c-card__kicker"} -->
<p class="fit-c-card__kicker">Thân tóc</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3,"className":"fit-c-card__title"} -->
<h3 class="wp-block-heading fit-c-card__title">Tóc khô, xơ</h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"fit-c-card__text"} -->
<p class="fit-c-card__text">Tập trung vào bước dưỡng thân tóc sau khi gội để tóc mềm và dễ chải hơn.</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"fit-c-card__link"} -->
<p class="fit-c-card__link"><a href="/#quy-trinh">Xem quy trình ba bước →</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
<!-- wp:paragraph {"className":"fit-c-note"} -->
<p class="fit-c-note">Gợi ý dựa trên nhu cầu tự mô tả, chỉ mang tính tham khảo cho thói quen chăm sóc tóc hằng ngày và không thay thế tư vấn y tế.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
HTML
	,
	$fit_c_shop_url,
	$fit_c_knowledge_url
);
