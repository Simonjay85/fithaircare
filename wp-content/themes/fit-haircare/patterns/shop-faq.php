<?php
/**
 * Title: FIT — FAQ cửa hàng (mockup shop)
 * Slug: fit-haircare/shop-faq
 * Description: Sáu câu hỏi mockup shop với câu trả lời giáo dục, không cam kết hiệu quả hay thời gian thấy kết quả.
 * Categories: fit-components
 * Block Types: core/post-content
 *
 * Homepage/Shop mockup pattern (DESIGN.md). Returns block markup string;
 * registered in fit_haircare_register_home_shop_patterns(). Copy is
 * educational and non-diagnostic; no prices or product claims hardcoded.
 *
 * @package Fit_Haircare
 */


return <<<'HTML'
<!-- wp:group {"align":"full","className":"fhs-section fhs-section--white fhs-shop-faq","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull fhs-section fhs-section--white fhs-shop-faq">
<!-- wp:paragraph {"className":"fhs-eyebrow"} --><p class="fhs-eyebrow">Giải đáp thường gặp</p><!-- /wp:paragraph -->
<!-- wp:heading {"level":2,"className":"fhs-title"} --><h2 class="wp-block-heading fhs-title">Câu hỏi thường gặp</h2><!-- /wp:heading -->
<!-- wp:paragraph {"className":"fhs-lead"} --><p class="fhs-lead">Những thắc mắc phổ biến về sản phẩm, liệu trình và cách sử dụng FIT.</p><!-- /wp:paragraph -->
<!-- wp:fit/faq -->
<!-- wp:fit/faq-item {"question":"Sản phẩm FIT phù hợp với ai?"} -->
<!-- wp:paragraph --><p>FIT dành cho nam giới muốn xây dựng quy trình chăm sóc tóc và da đầu đều đặn theo từng bước. Hãy đối chiếu thành phần trên nhãn và nhắn FIT nếu bạn có tiền sử kích ứng da đầu.</p><!-- /wp:paragraph -->
<!-- /wp:fit/faq-item -->
<!-- wp:fit/faq-item {"question":"Bao lâu thì thấy hiệu quả?"} -->
<!-- wp:paragraph --><p>Tóc và da đầu cần thời gian chăm sóc đều đặn; FIT không cam kết mốc thời gian hay kết quả cụ thể cho từng người. Hãy duy trì quy trình theo hướng dẫn trên nhãn và theo dõi cảm giác da đầu, độ mềm và dễ chải của tóc.</p><!-- /wp:paragraph -->
<!-- /wp:fit/faq-item -->
<!-- wp:fit/faq-item {"question":"Có thể sử dụng nhiều sản phẩm FIT cùng lúc không?"} -->
<!-- wp:paragraph --><p>Được. Quy trình ba bước gồm dầu gội Active, dầu xả Active và serum chăm sóc da đầu dùng theo thứ tự gội, xả rồi dưỡng. Bạn cũng có thể bắt đầu từ bước còn thiếu.</p><!-- /wp:paragraph -->
<!-- /wp:fit/faq-item -->
<!-- wp:fit/faq-item {"question":"Sản phẩm có gây kích ứng da đầu không?"} -->
<!-- wp:paragraph --><p>Mọi sản phẩm chăm sóc đều có thể không phù hợp với một số làn da. Nếu xuất hiện ngứa rát hoặc kích ứng, hãy ngừng dùng và tìm tư vấn phù hợp; kiểm tra thành phần trên nhãn trước khi mua.</p><!-- /wp:paragraph -->
<!-- /wp:fit/faq-item -->
<!-- wp:fit/faq-item {"question":"Tôi nên chọn sản phẩm nào nếu tóc thưa, dễ gãy?"} -->
<!-- wp:paragraph --><p>Hãy bắt đầu từ trắc nghiệm gợi ý trên trang chủ hoặc nhắn FIT mô tả tình trạng tóc và da đầu để được đối chiếu bước chăm sóc phù hợp. Gợi ý này không phải chẩn đoán.</p><!-- /wp:paragraph -->
<!-- /wp:fit/faq-item -->
<!-- wp:fit/faq-item {"question":"FIT có cam kết về hiệu quả không?"} -->
<!-- wp:paragraph --><p>FIT trình bày thông tin thành phần, cách dùng, giá và tồn kho minh bạch để bạn quyết định; FIT không cam kết kết quả điều trị hay thay đổi cụ thể cho từng cá nhân.</p><!-- /wp:paragraph -->
<!-- /wp:fit/faq-item -->
<!-- /wp:fit/faq -->
</div>
<!-- /wp:group -->
HTML;
