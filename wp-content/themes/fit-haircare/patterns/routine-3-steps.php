<?php
/**
 * Title: FIT — Quy trình 3 bước
 * Slug: fit-haircare/routine-3-steps
 * Description: Dòng thời gian ba bước Gội – Xả – Dưỡng dạng thẻ tĩnh, sửa trực tiếp trong Gutenberg.
 * Categories: fit-components
 * Block Types: core/post-content
 *
 * Additive Phase 4 pattern (DESIGN.md). Returns block markup string;
 * registered in fit_haircare_register_component_patterns() following the
 * existing patterns/fit-home-*.php convention.
 *
 * @package Fit_Haircare
 */

return <<<'HTML'
<!-- wp:group {"align":"full","className":"fit-c-section fit-c-section--white fit-c-routine fit-theme-phyto","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull fit-c-section fit-c-section--white fit-c-routine fit-theme-phyto">
<!-- wp:paragraph {"className":"fit-c-eyebrow"} -->
<p class="fit-c-eyebrow">Quy trình FIT</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":2,"className":"fit-c-title"} -->
<h2 class="wp-block-heading fit-c-title">Ba bước chăm sóc mỗi ngày</h2>
<!-- /wp:heading -->
<!-- wp:columns {"className":"fit-c-routine__steps"} -->
<div class="wp-block-columns fit-c-routine__steps">
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:group {"className":"fit-c-step","layout":{"type":"default"}} -->
<div class="wp-block-group fit-c-step">
<!-- wp:paragraph {"className":"fit-c-step__num"} -->
<p class="fit-c-step__num">1</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3,"className":"fit-c-step__title"} -->
<h3 class="wp-block-heading fit-c-step__title">Gội — làm sạch</h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"fit-c-step__text"} -->
<p class="fit-c-step__text">Massage dầu gội Active lên tóc ướt và da đầu, xả sạch. Lặp lại nếu cần theo hướng dẫn trên nhãn.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:group {"className":"fit-c-step","layout":{"type":"default"}} -->
<div class="wp-block-group fit-c-step">
<!-- wp:paragraph {"className":"fit-c-step__num"} -->
<p class="fit-c-step__num">2</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3,"className":"fit-c-step__title"} -->
<h3 class="wp-block-heading fit-c-step__title">Xả — dưỡng thân tóc</h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"fit-c-step__text"} -->
<p class="fit-c-step__text">Thoa dầu xả Active lên thân và ngọn tóc ẩm, để 1–3 phút rồi xả sạch.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:group {"className":"fit-c-step","layout":{"type":"default"}} -->
<div class="wp-block-group fit-c-step">
<!-- wp:paragraph {"className":"fit-c-step__num"} -->
<p class="fit-c-step__num">3</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3,"className":"fit-c-step__title"} -->
<h3 class="wp-block-heading fit-c-step__title">Dưỡng — chăm sóc da đầu</h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"fit-c-step__text"} -->
<p class="fit-c-step__text">Massage serum Phyto Boost nhẹ nhàng lên da đầu sau bước gội và xả, dùng sáng và tối, không cần xả lại.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
<!-- wp:paragraph {"className":"fit-c-note"} -->
<p class="fit-c-note">Cách dùng tóm tắt để tham khảo; luôn ưu tiên hướng dẫn đầy đủ trên nhãn sản phẩm.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
HTML;
