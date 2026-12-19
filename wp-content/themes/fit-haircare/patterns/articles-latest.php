<?php
/**
 * Title: FIT — Bài viết mới nhất (mockup trang chủ)
 * Slug: fit-haircare/articles-latest
 * Description: Ba bài viết mới nhất thật qua core/query; không bịa tiêu đề hay ngày đăng.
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
<!-- wp:group {"align":"full","className":"fhs-section fhs-section--white fhs-articles","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull fhs-section fhs-section--white fhs-articles">
<!-- wp:paragraph {"className":"fhs-eyebrow"} --><p class="fhs-eyebrow">Kiến thức &amp; câu chuyện</p><!-- /wp:paragraph -->
<!-- wp:heading {"level":2,"className":"fhs-title"} --><h2 class="wp-block-heading fhs-title">Cập nhật mới nhất từ FIT</h2><!-- /wp:heading -->
<!-- wp:paragraph {"className":"fhs-lead"} --><p class="fhs-lead">Kiến thức chăm sóc tóc và da đầu, hướng dẫn quy trình và những câu chuyện phong cách sống của người đàn ông hiện đại.</p><!-- /wp:paragraph -->
<!-- wp:query {"queryId":7,"query":{"perPage":3,"postType":"post","order":"desc","orderBy":"date"},"className":"fhs-articles__query"} -->
<div class="wp-block-query fhs-articles__query">
<!-- wp:post-template -->
<!-- wp:post-featured-image {"isLink":true} /-->
<!-- wp:post-title {"isLink":true,"level":3} /-->
<!-- wp:post-date {"format":"d.m.Y"} /-->
<!-- wp:post-excerpt {"excerptLength":18} /-->
<!-- /wp:post-template -->
<!-- wp:query-no-results --><!-- wp:paragraph --><p>Chưa có bài viết nào được đăng.</p><!-- /wp:paragraph --><!-- /wp:query-no-results -->
</div>
<!-- /wp:query -->
</div>
<!-- /wp:group -->
HTML;
