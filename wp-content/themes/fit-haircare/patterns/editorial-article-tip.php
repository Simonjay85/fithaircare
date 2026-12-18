<?php
/**
 * Title: FIT Editorial — Hộp mẹo + bước đánh số (bài viết)
 * Slug: fit-haircare/editorial-article-tip
 * Description: Hộp "Mẹo nhỏ từ FIT" và danh sách bước đánh số cho bài viết kiến thức. Nội dung là placeholder biên tập — thay bằng nội dung thật của bài, không phải bài viết mẫu.
 * Categories: fit-editorial
 * Block Types: core/post-content
 *
 * @package Fit_Haircare
 */

return <<<'HTML'
<!-- wp:group {"className":"fite","layout":{"type":"default"}} -->
<div class="wp-block-group fite">
<!-- wp:heading {"level":2} --><h2 class="wp-block-heading">Quy trình chuẩn</h2><!-- /wp:heading -->
<!-- wp:list {"ordered":true,"className":"fite-steps"} -->
<ol class="wp-block-list fite-steps"><li><strong>Bước một.</strong> [Placeholder biên tập: mô tả bước đầu tiên của quy trình.]</li><li><strong>Bước hai.</strong> [Placeholder biên tập: mô tả bước tiếp theo, kèm thời lượng nếu có.]</li><li><strong>Bước ba.</strong> [Placeholder biên tập: mô tả bước hoàn thiện và lưu ý khi dùng.]</li></ol>
<!-- /wp:list -->
<!-- wp:group {"className":"fite-tip","layout":{"type":"default"}} -->
<div class="wp-block-group fite-tip"><div>
<!-- wp:paragraph --><p><strong>Mẹo nhỏ từ FIT</strong></p><!-- /wp:paragraph -->
<!-- wp:paragraph --><p>[Placeholder biên tập: một mẹo ngắn, thực tế, không cam kết hiệu quả điều trị.]</p><!-- /wp:paragraph -->
</div></div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
HTML;
