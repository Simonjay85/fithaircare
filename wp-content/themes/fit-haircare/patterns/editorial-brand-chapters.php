<?php
/**
 * Title: FIT Editorial — Chương câu chuyện thương hiệu
 * Slug: fit-haircare/editorial-brand-chapters
 * Description: Ba chương đánh số 01/02/03 kiểu editorial cho trang Về FIT. Copy mẫu cần chủ thương hiệu xác minh lịch sử/London trước khi xuất bản; fact đã xác minh theo Catalogue 2027: sản xuất tại Anh, phân phối độc quyền VN bởi Genstone Beauty.
 * Categories: fit-editorial
 * Block Types: core/post-content
 *
 * Additive editorial pattern. Returns block markup string; registered in
 * fit_editorial_register_patterns() (functions.php append block).
 *
 * @package Fit_Haircare
 */

$fit_e_img1 = esc_url( get_theme_file_uri( 'assets/images/ritual-shampoo.webp' ) );
$fit_e_img2 = esc_url( get_theme_file_uri( 'assets/images/follicle-science.webp' ) );
$fit_e_img3 = esc_url( get_theme_file_uri( 'assets/images/journal-pair.webp' ) );

return sprintf(
	<<<'HTML'
<!-- wp:group {"align":"full","className":"fite fite-section","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull fite fite-section"><div class="fite-wrap"><div class="fite-chapters">
<!-- wp:group {"className":"fite-split","layout":{"type":"default"}} -->
<div class="wp-block-group fite-split">
<!-- wp:group {"className":"fite-split__copy fite-copy","layout":{"type":"default"}} -->
<div class="wp-block-group fite-split__copy fite-copy">
<!-- wp:paragraph {"className":"fite-eyebrow"} --><p class="fite-eyebrow">Chương 01</p><!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"fite-chapter-num"} --><p class="fite-chapter-num">01</p><!-- /wp:paragraph -->
<!-- wp:heading {"level":3,"className":"fite-h2"} --><h3 class="wp-block-heading fite-h2">Khởi nguồn từ văn hoá grooming Anh Quốc</h3><!-- /wp:heading -->
<!-- wp:paragraph --><p>FIT được truyền cảm hứng từ văn hoá grooming lâu đời tại Anh Quốc — nơi sự chỉn chu, gọn gàng và tinh tế được xem là một phần của bản lĩnh. Toàn bộ sản phẩm FIT được sản xuất tại Anh. [Chủ thương hiệu xác minh: lịch sử sáng lập/London story trước khi xuất bản.]</p><!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:image {"className":"fite-media"} --><figure class="wp-block-image fite-media"><img src="%1$s" alt="Dầu gội FIT Active Shampoo" loading="lazy"/></figure><!-- /wp:image -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"fite-split fite-split--flip","layout":{"type":"default"}} -->
<div class="wp-block-group fite-split fite-split--flip">
<!-- wp:group {"className":"fite-split__copy fite-copy","layout":{"type":"default"}} -->
<div class="wp-block-group fite-split__copy fite-copy">
<!-- wp:paragraph {"className":"fite-eyebrow"} --><p class="fite-eyebrow">Chương 02</p><!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"fite-chapter-num"} --><p class="fite-chapter-num">02</p><!-- /wp:paragraph -->
<!-- wp:heading {"level":3,"className":"fite-h2"} --><h3 class="wp-block-heading fite-h2">Sức mạnh của khoa học</h3><!-- /wp:heading -->
<!-- wp:paragraph --><p>Công thức FIT kết hợp PhytoSpherix™ glycogen thực vật, Bioenergizer™ rong biển, Seveov™ chiết xuất rễ maca và hệ thống OXY-FIT-10 trong mọi sản phẩm.</p><!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:image {"className":"fite-media"} --><figure class="wp-block-image fite-media"><img src="%2$s" alt="Minh họa nang tóc dưới da đầu" loading="lazy"/></figure><!-- /wp:image -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"fite-split","layout":{"type":"default"}} -->
<div class="wp-block-group fite-split">
<!-- wp:group {"className":"fite-split__copy fite-copy","layout":{"type":"default"}} -->
<div class="wp-block-group fite-split__copy fite-copy">
<!-- wp:paragraph {"className":"fite-eyebrow"} --><p class="fite-eyebrow">Chương 03</p><!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"fite-chapter-num"} --><p class="fite-chapter-num">03</p><!-- /wp:paragraph -->
<!-- wp:heading {"level":3,"className":"fite-h2"} --><h3 class="wp-block-heading fite-h2">Từ ý tưởng đến trải nghiệm hoàn chỉnh</h3><!-- /wp:heading -->
<!-- wp:paragraph --><p>Sáu sản phẩm, tất cả đều 250 ml, phân phối độc quyền tại Việt Nam bởi Genstone Beauty.</p><!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:image {"className":"fite-media"} --><figure class="wp-block-image fite-media"><img src="%3$s" alt="Hai chai chăm sóc tóc FIT trên đá tự nhiên" loading="lazy"/></figure><!-- /wp:image -->
</div>
<!-- /wp:group -->
</div></div></div>
<!-- /wp:group -->
HTML
	,
	$fit_e_img1,
	$fit_e_img2,
	$fit_e_img3
);
