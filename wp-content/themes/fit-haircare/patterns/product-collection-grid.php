<?php
/**
 * Title: FIT — Lưới sản phẩm bộ sưu tập
 * Slug: fit-haircare/product-collection-grid
 * Description: Tiêu đề bộ sưu tập + khối fit/products lấy dữ liệu WooCommerce thật; cần module fit-shop đang hoạt động.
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
<!-- wp:group {"align":"full","className":"fit-c-section fit-c-products","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull fit-c-section fit-c-products">
<!-- wp:paragraph {"className":"fit-c-eyebrow"} -->
<p class="fit-c-eyebrow">Sản phẩm FIT</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":2,"className":"fit-c-title"} -->
<h2 class="wp-block-heading fit-c-title">Bộ sưu tập chăm sóc tóc</h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"fit-c-lead"} -->
<p class="fit-c-lead">Giá, tình trạng hàng và liên kết sản phẩm luôn lấy trực tiếp từ cửa hàng.</p>
<!-- /wp:paragraph -->
<!-- wp:fit/products {"limit":3,"columns":3} /-->
</div>
<!-- /wp:group -->
HTML;
