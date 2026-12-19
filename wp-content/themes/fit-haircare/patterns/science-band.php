<?php
/**
 * Title: FIT — Dải khoa học nền tối (mockup trang chủ)
 * Slug: fit-haircare/science-band
 * Description: Khối giáo dục nền emerald theo mockup, ghi chú minh họa không phải bằng chứng hiệu quả.
 * Categories: fit-components
 * Block Types: core/post-content
 *
 * Homepage/Shop mockup pattern (DESIGN.md). Returns block markup string;
 * registered in fit_haircare_register_home_shop_patterns(). Copy is
 * educational and non-diagnostic; no prices or product claims hardcoded.
 *
 * @package Fit_Haircare
 */


$fit_hs_img      = esc_url( get_theme_file_uri( 'assets/images/follicle-science.webp' ) );
$fit_hs_know_url = function_exists( 'fit_page_url' ) ? esc_url( fit_page_url( 'khoa-hoc' ) ) : '/khoa-hoc/';

return sprintf(
	<<<'HTML'
<!-- wp:group {"align":"full","className":"fhs-section fhs-section--dark fhs-science","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull fhs-section fhs-section--dark fhs-science">
<!-- wp:columns {"className":"fhs-science__columns"} -->
<div class="wp-block-columns fhs-science__columns">
<!-- wp:column --><div class="wp-block-column">
<!-- wp:paragraph {"className":"fhs-eyebrow"} --><p class="fhs-eyebrow">Khoa học của FIT</p><!-- /wp:paragraph -->
<!-- wp:heading {"level":2,"className":"fhs-title"} --><h2 class="wp-block-heading fhs-title">Hiệu quả dựa trên nền tảng khoa học</h2><!-- /wp:heading -->
<!-- wp:paragraph {"className":"fhs-lead"} --><p class="fhs-lead">Tìm hiểu chu kỳ phát triển của tóc, vai trò của da đầu và cách xây dựng thói quen chăm sóc đều đặn dựa trên thông tin sản phẩm đã công bố.</p><!-- /wp:paragraph -->
<!-- wp:columns {"className":"fhs-science__points"} -->
<div class="wp-block-columns fhs-science__points">
<!-- wp:column --><div class="wp-block-column"><!-- wp:group {"className":"fhs-science__point","layout":{"type":"default"}} --><div class="wp-block-group fhs-science__point">
<!-- wp:heading {"level":3} --><h3 class="wp-block-heading">PhytoSpherix® từ ngô ngọt</h3><!-- /wp:heading -->
<!-- wp:paragraph --><p>Thành phần glycogen trong serum Phyto Boost. Nghiên cứu về thành phần ở nồng độ 0,5%% ghi nhận mật độ tóc tăng 3%% sau 45 ngày và 6%% sau 90 ngày; kết quả nghiên cứu thành phần, không phải cam kết cho từng người.</p><!-- /wp:paragraph -->
</div><!-- /wp:group --></div><!-- /wp:column -->
<!-- wp:column --><div class="wp-block-column"><!-- wp:group {"className":"fhs-science__point","layout":{"type":"default"}} --><div class="wp-block-group fhs-science__point">
<!-- wp:heading {"level":3} --><h3 class="wp-block-heading">Seveov™ từ maca</h3><!-- /wp:heading -->
<!-- wp:paragraph --><p>Có trong Active Shampoo và Active Conditioner. Thử nghiệm phòng thí nghiệm 8 ngày ghi nhận các chỉ số tăng sinh tế bào củ tóc và bao bảo vệ; bối cảnh phòng thí nghiệm, không đồng nghĩa kết quả sử dụng thực tế.</p><!-- /wp:paragraph -->
</div><!-- /wp:group --></div><!-- /wp:column -->
<!-- wp:column --><div class="wp-block-column"><!-- wp:group {"className":"fhs-science__point","layout":{"type":"default"}} --><div class="wp-block-group fhs-science__point">
<!-- wp:heading {"level":3} --><h3 class="wp-block-heading">OXY-FIT-10</h3><!-- /wp:heading -->
<!-- wp:paragraph --><p>Phức hợp đặc trưng của FIT, kết hợp caffeine, vitamin B5 và chiết xuất gừng trong các bước chăm sóc hằng ngày. Đối chiếu thành phần đầy đủ trên nhãn.</p><!-- /wp:paragraph -->
</div><!-- /wp:group --></div><!-- /wp:column -->
</div>
<!-- /wp:columns -->
<!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button --><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="%2$s">Tìm hiểu thêm về khoa học</a></div><!-- /wp:button --></div><!-- /wp:buttons -->
</div><!-- /wp:column -->
<!-- wp:column --><div class="wp-block-column">
<!-- wp:image {"className":"fhs-science__media"} --><figure class="wp-block-image fhs-science__media"><img src="%1$s" alt="Minh họa nang tóc dưới da đầu" loading="lazy"/></figure><!-- /wp:image -->
</div><!-- /wp:column -->
</div>
<!-- /wp:columns -->
<!-- wp:paragraph {"className":"fhs-note"} --><p class="fhs-note">Hình minh họa giáo dục về nang tóc, không phải bằng chứng hiệu quả của sản phẩm.</p><!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
HTML
	,
	$fit_hs_img,
	$fit_hs_know_url
);
