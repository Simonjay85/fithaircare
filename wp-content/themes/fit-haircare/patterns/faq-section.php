<?php
/**
 * Title: FIT — Câu hỏi thường gặp
 * Slug: fit-haircare/faq-section
 * Description: Khối fit/faq hiện có với ba câu hỏi sửa được; accordion do module fit-interactions đảm nhiệm.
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
<!-- wp:group {"align":"full","className":"fit-c-section fit-c-faq","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull fit-c-section fit-c-faq">
<!-- wp:fit/faq -->
<!-- wp:fit/faq-item {"question":"Phyto Boost dùng khi nào?"} -->
<!-- wp:paragraph -->
<p>Serum Phyto Boost dùng sáng và tối, massage nhẹ nhàng lên da đầu sau bước gội và xả. Đây là bước thứ ba trong quy trình, không thay thế dầu gội và dầu xả.</p>
<!-- /wp:paragraph -->
<!-- /wp:fit/faq-item -->
<!-- wp:fit/faq-item {"question":"Dùng cho tóc dầu được không?"} -->
<!-- wp:paragraph -->
<p>Được. Dầu gội và dầu xả Active có công thức tự điều chỉnh theo mọi loại tóc và dùng hằng ngày được. Serum Phyto Boost thoa trực tiếp lên da đầu, không cần xả lại. Nếu da đầu đang ngứa rát hoặc kích ứng, hãy nhắn FIT tư vấn trước khi dùng.</p>
<!-- /wp:paragraph -->
<!-- /wp:fit/faq-item -->
<!-- wp:fit/faq-item {"question":"Nên kết hợp những sản phẩm nào?"} -->
<!-- wp:paragraph -->
<p>Quy trình đầy đủ gồm ba bước: dầu gội Active để làm sạch, dầu xả Active để dưỡng thân tóc và serum Phyto Boost để chăm sóc da đầu. Bạn có thể bổ sung đúng bước còn thiếu, hoặc chọn bộ ba để dùng đủ ba bước.</p>
<!-- /wp:paragraph -->
<!-- /wp:fit/faq-item -->
<!-- /wp:fit/faq -->
</div>
<!-- /wp:group -->
HTML;
