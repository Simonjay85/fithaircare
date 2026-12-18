<?php
/**
 * Title: FIT — Sản phẩm nổi bật 4 thẻ (mockup trang chủ)
 * Slug: fit-haircare/featured-products
 * Description: Bốn sản phẩm từ catalog WooCommerce thật qua khối fit/products; giá, tên, tồn kho lấy động, không hardcode.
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
<!-- wp:group {"align":"full","className":"fhs-section fhs-featured","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull fhs-section fhs-featured">
<!-- wp:paragraph {"className":"fhs-eyebrow"} --><p class="fhs-eyebrow">Sản phẩm nổi bật</p><!-- /wp:paragraph -->
<!-- wp:heading {"level":2,"className":"fhs-title"} --><h2 class="wp-block-heading fhs-title">Bộ giải pháp chăm sóc tóc toàn diện cho nam</h2><!-- /wp:heading -->
<!-- wp:paragraph {"className":"fhs-lead"} --><p class="fhs-lead">Serum Phyto Boost, dầu gội và dầu xả Active hương Gừng hoặc Trầm Hương, dung tích 250 ml — chọn từng bước hoặc theo bộ. Giá và tình trạng hàng luôn cập nhật trực tiếp từ cửa hàng.</p><!-- /wp:paragraph -->
<!-- wp:fit/products {"source":"catalog","limit":4,"columns":4} /-->
</div>
<!-- /wp:group -->
HTML;
