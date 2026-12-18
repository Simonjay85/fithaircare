<?php
/**
 * Title: FIT — Chọn theo vấn đề tóc (mockup trang chủ)
 * Slug: fit-haircare/concern-selector
 * Description: Ba thẻ ảnh theo mối quan tâm, dẫn tới trắc nghiệm gợi ý, cửa hàng và kiến thức. Không chẩn đoán.
 * Categories: fit-components
 * Block Types: core/post-content
 *
 * Homepage/Shop mockup pattern (DESIGN.md). Returns block markup string;
 * registered in fit_haircare_register_home_shop_patterns(). Copy is
 * educational and non-diagnostic; no prices or product claims hardcoded.
 *
 * @package Fit_Haircare
 */


$fit_hs_img_thin  = esc_url( get_theme_file_uri( 'assets/images/quiz-hairline.webp' ) );
$fit_hs_img_oily  = esc_url( get_theme_file_uri( 'assets/images/journal-textures.webp' ) );
$fit_hs_img_scalp = esc_url( get_theme_file_uri( 'assets/images/follicle-light.webp' ) );
$fit_hs_shop_url  = function_exists( 'fit_shop_url' ) ? esc_url( fit_shop_url() ) : '/cua-hang/';
$fit_hs_know_url  = function_exists( 'fit_page_url' ) ? esc_url( fit_page_url( 'kien-thuc' ) ) : '/kien-thuc/';

return sprintf(
	<<<'HTML'
<!-- wp:group {"align":"full","className":"fhs-section fhs-section--white fhs-concern","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull fhs-section fhs-section--white fhs-concern">
<!-- wp:paragraph {"className":"fhs-eyebrow"} --><p class="fhs-eyebrow">Chọn giải pháp theo vấn đề của bạn</p><!-- /wp:paragraph -->
<!-- wp:heading {"level":2,"className":"fhs-title"} --><h2 class="wp-block-heading fhs-title">Bạn đang gặp vấn đề gì với tóc?</h2><!-- /wp:heading -->
<!-- wp:paragraph {"className":"fhs-lead"} --><p class="fhs-lead">Bắt đầu từ mối quan tâm gần nhất với bạn để xem gợi ý chăm sóc hằng ngày phù hợp.</p><!-- /wp:paragraph -->
<!-- wp:columns {"className":"fhs-concern__cards"} -->
<div class="wp-block-columns fhs-concern__cards">
<!-- wp:column --><div class="wp-block-column">
<!-- wp:group {"className":"fhs-concern__card","layout":{"type":"default"}} --><div class="wp-block-group fhs-concern__card">
<!-- wp:image --><figure class="wp-block-image"><img src="%1$s" alt="Người đàn ông kiểm tra chân tóc trước gương" loading="lazy"/></figure><!-- /wp:image -->
<!-- wp:group {"className":"fhs-concern__body","layout":{"type":"default"}} --><div class="wp-block-group fhs-concern__body">
<!-- wp:heading {"level":3} --><h3 class="wp-block-heading">Tóc thưa, mỏng dần</h3><!-- /wp:heading -->
<!-- wp:paragraph --><p>Tìm hiểu quy trình chăm sóc da đầu đều đặn và bước dưỡng phù hợp với tình trạng tóc của bạn.</p><!-- /wp:paragraph -->
<!-- wp:paragraph --><p><a href="/#lieu-trinh">Làm trắc nghiệm gợi ý →</a></p><!-- /wp:paragraph -->
</div><!-- /wp:group -->
</div><!-- /wp:group -->
</div><!-- /wp:column -->
<!-- wp:column --><div class="wp-block-column">
<!-- wp:group {"className":"fhs-concern__card","layout":{"type":"default"}} --><div class="wp-block-group fhs-concern__card">
<!-- wp:image --><figure class="wp-block-image"><img src="%2$s" alt="Kết cấu sản phẩm chăm sóc tóc FIT" loading="lazy"/></figure><!-- /wp:image -->
<!-- wp:group {"className":"fhs-concern__body","layout":{"type":"default"}} --><div class="wp-block-group fhs-concern__body">
<!-- wp:heading {"level":3} --><h3 class="wp-block-heading">Tóc thiếu độ dày, dễ xẹp</h3><!-- /wp:heading -->
<!-- wp:paragraph --><p>Chọn đúng bước gội, xả và dưỡng để tóc trông đầy đặn và dễ tạo kiểu hơn mỗi ngày.</p><!-- /wp:paragraph -->
<!-- wp:paragraph --><p><a href="%4$s">Xem sản phẩm →</a></p><!-- /wp:paragraph -->
</div><!-- /wp:group -->
</div><!-- /wp:group -->
</div><!-- /wp:column -->
<!-- wp:column --><div class="wp-block-column">
<!-- wp:group {"className":"fhs-concern__card","layout":{"type":"default"}} --><div class="wp-block-group fhs-concern__card">
<!-- wp:image --><figure class="wp-block-image"><img src="%3$s" alt="Minh họa nang tóc dưới da đầu" loading="lazy"/></figure><!-- /wp:image -->
<!-- wp:group {"className":"fhs-concern__body","layout":{"type":"default"}} --><div class="wp-block-group fhs-concern__body">
<!-- wp:heading {"level":3} --><h3 class="wp-block-heading">Da đầu dầu, dễ bết</h3><!-- /wp:heading -->
<!-- wp:paragraph --><p>Ưu tiên bước làm sạch đều đặn, đúng tần suất và theo hướng dẫn sử dụng trên nhãn.</p><!-- /wp:paragraph -->
<!-- wp:paragraph --><p><a href="%5$s">Đọc kiến thức chăm sóc →</a></p><!-- /wp:paragraph -->
</div><!-- /wp:group -->
</div><!-- /wp:group -->
</div><!-- /wp:column -->
</div>
<!-- /wp:columns -->
<!-- wp:paragraph {"className":"fhs-note"} --><p class="fhs-note">Gợi ý dựa trên nhu cầu tự mô tả, chỉ mang tính tham khảo cho thói quen chăm sóc tóc hằng ngày và không thay thế tư vấn y tế.</p><!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
HTML
	,
	$fit_hs_img_thin,
	$fit_hs_img_oily,
	$fit_hs_img_scalp,
	$fit_hs_shop_url,
	$fit_hs_know_url
);
