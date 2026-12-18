<?php
/**
 * Title: FIT — Khoa học FIT
 * Slug: fit-haircare/science-section
 * Description: Khối giáo dục nền Science Ice theo palette Keep-Thick, có ghi chú minh họa không phải bằng chứng hiệu quả.
 * Categories: fit-components
 * Block Types: core/post-content
 *
 * Additive Phase 4 pattern (DESIGN.md). Returns block markup string;
 * registered in fit_haircare_register_component_patterns() following the
 * existing patterns/fit-home-*.php convention.
 *
 * @package Fit_Haircare
 */

$fit_c_science_img    = esc_url( get_theme_file_uri( 'assets/images/follicle-science.webp' ) );
$fit_c_knowledge_url  = function_exists( 'fit_page_url' ) ? esc_url( fit_page_url( 'kien-thuc' ) ) : '/kien-thuc/';

return sprintf(
	<<<'HTML'
<!-- wp:group {"align":"full","className":"fit-c-section fit-c-section--science fit-c-science fit-theme-keep","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull fit-c-section fit-c-section--science fit-c-science fit-theme-keep">
<!-- wp:columns {"className":"fit-c-science__columns"} -->
<div class="wp-block-columns fit-c-science__columns">
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:image {"className":"fit-c-science__media"} -->
<figure class="wp-block-image fit-c-science__media"><img src="%1$s" alt="Minh họa nang tóc dưới da đầu" loading="lazy"/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:paragraph {"className":"fit-c-eyebrow"} -->
<p class="fit-c-eyebrow">FIT Science</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":2,"className":"fit-c-title"} -->
<h2 class="wp-block-heading fit-c-title">Khoa học đằng sau mái tóc khỏe</h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"fit-c-lead"} -->
<p class="fit-c-lead">Tìm hiểu chu kỳ phát triển của tóc, vai trò của da đầu và cách xây dựng thói quen chăm sóc đều đặn dựa trên thông tin sản phẩm đã công bố.</p>
<!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="%2$s">Đọc kiến thức FIT</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
<!-- wp:paragraph {"className":"fit-c-note"} -->
<p class="fit-c-note">Hình minh họa giáo dục về nang tóc, không phải bằng chứng hiệu quả của sản phẩm.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
HTML
	,
	$fit_c_science_img,
	$fit_c_knowledge_url
);
