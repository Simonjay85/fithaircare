<?php
/**
 * Title: FIT Editorial — Đầu trang Kiến thức + bản tin
 * Slug: fit-haircare/editorial-journal-intro
 * Description: Masthead tạp chí kiến thức và dải bản tin (placeholder: cần nhà cung cấp email thật trước khi nhận đăng ký). Danh sách bài viết dùng template Journal (loop bài thật), pattern này không chứa bài mẫu.
 * Categories: fit-editorial
 * Block Types: core/post-content
 *
 * @package Fit_Haircare
 */

$fit_e_img = esc_url( get_theme_file_uri( 'assets/images/journal-textures.webp' ) );

return sprintf(
	<<<'HTML'
<!-- wp:group {"align":"full","className":"fite","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull fite">
<!-- wp:group {"className":"fite-journal-head","layout":{"type":"default"}} -->
<div class="wp-block-group fite-journal-head"><div class="fite-wrap">
<!-- wp:paragraph {"className":"fite-eyebrow"} --><p class="fite-eyebrow">FIT Haircare Vietnam</p><!-- /wp:paragraph -->
<!-- wp:heading {"level":1} --><h1 class="wp-block-heading">Kiến thức tóc và da đầu</h1><!-- /wp:heading -->
<!-- wp:paragraph {"className":"fite-lead"} --><p class="fite-lead">Tạp chí chuyên sâu về chăm sóc tóc và da đầu cho nam giới hiện đại.</p><!-- /wp:paragraph -->
</div></div>
<!-- /wp:group -->
<!-- wp:group {"className":"fite-section fite-newsletter","layout":{"type":"default"}} -->
<div class="wp-block-group fite-section fite-newsletter"><div class="fite-wrap fite-split">
<!-- wp:group {"className":"fite-split__copy fite-copy","layout":{"type":"default"}} -->
<div class="wp-block-group fite-split__copy fite-copy">
<!-- wp:paragraph {"className":"fite-eyebrow"} --><p class="fite-eyebrow">Nhận cập nhật từ FIT</p><!-- /wp:paragraph -->
<!-- wp:heading {"level":2,"className":"fite-h2"} --><h2 class="wp-block-heading fite-h2">Đăng ký nhận bản tin</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>[Placeholder: kết nối nhà cung cấp email thật (filter fit_editorial_newsletter_action hoặc shortcode fit_newsletter) trước khi mở đăng ký.]</p><!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:image {"className":"fite-media"} --><figure class="wp-block-image fite-media"><img src="%1$s" alt="Ba kết cấu gel, kem và serum của FIT" loading="lazy"/></figure><!-- /wp:image -->
</div></div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
HTML
	,
	$fit_e_img
);
