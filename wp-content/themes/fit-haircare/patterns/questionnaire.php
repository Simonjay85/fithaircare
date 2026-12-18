<?php
/**
 * Title: FIT — Trắc nghiệm gợi ý liệu trình
 * Slug: fit-haircare/questionnaire
 * Description: Vỏ trình bày quanh khối fit/hair-quiz hiện có, kèm ghi chú không chẩn đoán, không thay thế tư vấn y tế.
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
<!-- wp:group {"align":"full","className":"fit-c-section fit-c-questionnaire","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull fit-c-section fit-c-questionnaire">
<!-- wp:paragraph {"className":"fit-c-eyebrow"} -->
<p class="fit-c-eyebrow">Trắc nghiệm gợi ý</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":2,"className":"fit-c-title"} -->
<h2 class="wp-block-heading fit-c-title">Tìm liệu trình phù hợp</h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"fit-c-lead"} -->
<p class="fit-c-lead">Ba câu hỏi ngắn về tình trạng tóc và da đầu để gợi ý bước chăm sóc hằng ngày.</p>
<!-- /wp:paragraph -->
<!-- wp:fit/hair-quiz /-->
<!-- wp:paragraph {"className":"fit-c-note"} -->
<p class="fit-c-note">Kết quả là gợi ý chăm sóc hằng ngày dựa trên câu trả lời của bạn, không phải chẩn đoán và không thay thế tư vấn y tế.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
HTML;
