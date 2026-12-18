<?php
/**
 * Title: FIT — Hàng tin cậy (mockup trang chủ)
 * Slug: fit-haircare/trust-row
 * Description: Bốn điểm tin cậy không cam kết chưa xác minh: minh bạch, quy trình, giá/tồn kho thật, tư vấn.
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
<!-- wp:group {"align":"full","className":"fhs-section fhs-section--white fhs-trust","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull fhs-section fhs-section--white fhs-trust">
<!-- wp:columns {"className":"fhs-trust__items"} -->
<div class="wp-block-columns fhs-trust__items">
<!-- wp:column --><div class="wp-block-column"><!-- wp:group {"className":"fhs-trust__item","layout":{"type":"default"}} --><div class="wp-block-group fhs-trust__item">
<!-- wp:heading {"level":3} --><h3 class="wp-block-heading">Sản xuất tại Anh</h3><!-- /wp:heading -->
<!-- wp:paragraph --><p>Theo catalogue FIT Haircare 2027; phân phối tại Việt Nam bởi Genstone Beauty.</p><!-- /wp:paragraph -->
</div><!-- /wp:group --></div><!-- /wp:column -->
<!-- wp:column --><div class="wp-block-column"><!-- wp:group {"className":"fhs-trust__item","layout":{"type":"default"}} --><div class="wp-block-group fhs-trust__item">
<!-- wp:heading {"level":3} --><h3 class="wp-block-heading">Không SLS, không paraben</h3><!-- /wp:heading -->
<!-- wp:paragraph --><p>Thông tin công thức theo catalogue 2027; luôn đối chiếu thành phần trên nhãn sản phẩm.</p><!-- /wp:paragraph -->
</div><!-- /wp:group --></div><!-- /wp:column -->
<!-- wp:column --><div class="wp-block-column"><!-- wp:group {"className":"fhs-trust__item","layout":{"type":"default"}} --><div class="wp-block-group fhs-trust__item">
<!-- wp:heading {"level":3} --><h3 class="wp-block-heading">Giá từ cửa hàng</h3><!-- /wp:heading -->
<!-- wp:paragraph --><p>Giá, khuyến mãi và tồn kho hiển thị trực tiếp từ dữ liệu cửa hàng.</p><!-- /wp:paragraph -->
</div><!-- /wp:group --></div><!-- /wp:column -->
<!-- wp:column --><div class="wp-block-column"><!-- wp:group {"className":"fhs-trust__item","layout":{"type":"default"}} --><div class="wp-block-group fhs-trust__item">
<!-- wp:heading {"level":3} --><h3 class="wp-block-heading">Tư vấn chọn sản phẩm</h3><!-- /wp:heading -->
<!-- wp:paragraph --><p>Chưa chắc bước nào phù hợp? Nhắn FIT để được đối chiếu trước khi chọn.</p><!-- /wp:paragraph -->
</div><!-- /wp:group --></div><!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->
HTML;
