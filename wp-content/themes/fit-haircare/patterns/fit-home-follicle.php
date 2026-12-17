<?php
/**
 * Title: FIT — Hiểu về nang tóc
 * Slug: fit-haircare/home-follicle
 * Description: Khối kiến thức nang tóc nền băng sáng, ảnh tràn viền trái, nằm giữa trắc nghiệm và quy trình.
 * Categories: fit-home
 * Block Types: core/post-content
 *
 * @package Fit_Haircare
 */

$fit_home_follicle_img = esc_url( get_theme_file_uri( 'assets/images/follicle.webp' ) );
$fit_home_knowledge    = function_exists( 'fit_page_url' ) ? esc_url( fit_page_url( 'kien-thuc' ) ) : '/kien-thuc/';

return sprintf(
	<<<'HTML'
<!-- wp:group {"align":"full","backgroundColor":"fit-ice","className":"fit-home-follicle","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull fit-home-follicle has-fit-ice-background-color has-background">
<!-- wp:columns {"className":"fit-home-follicle__columns"} -->
<div class="wp-block-columns fit-home-follicle__columns">
<!-- wp:column {"width":"50%%","className":"fit-home-follicle__media-col"} -->
<div class="wp-block-column fit-home-follicle__media-col" style="flex-basis:50%%">
<!-- wp:image {"className":"fit-home-follicle__media"} -->
<figure class="wp-block-image fit-home-follicle__media"><img src="%1$s" alt="Minh họa nang tóc dưới da đầu" loading="lazy"/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:column -->
<!-- wp:column {"width":"50%%","className":"fit-home-follicle__copy"} -->
<div class="wp-block-column fit-home-follicle__copy" style="flex-basis:50%%">
<!-- wp:paragraph {"className":"fh-eyebrow fh-eyebrow--green"} -->
<p class="fh-eyebrow fh-eyebrow--green">FIT Haircare</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">Hiểu về nang tóc</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Tìm hiểu chu kỳ phát triển của tóc và cách chăm sóc da đầu đúng cách mỗi ngày.</p>
<!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="%2$s">Đọc bài viết</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<!-- wp:paragraph {"className":"fit-home-note","fontSize":"fit-sm"} -->
<p class="wp-block-paragraph fit-home-note has-fit-sm-font-size">Hình minh họa giáo dục về nang tóc, không phải bằng chứng hiệu quả của sản phẩm.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->
HTML
	,
	$fit_home_follicle_img,
	$fit_home_knowledge
);
