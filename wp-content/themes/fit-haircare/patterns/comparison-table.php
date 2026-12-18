<?php
/**
 * Title: FIT — Bảng so sánh quy trình
 * Slug: fit-haircare/comparison-table
 * Description: Bảng so sánh ba bước Gội – Xả – Dưỡng theo vị trí và thời điểm dùng, không chứa giá để tránh dữ liệu cũ.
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
<!-- wp:group {"align":"full","className":"fit-c-section fit-c-section--white fit-c-compare fit-theme-keep","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull fit-c-section fit-c-section--white fit-c-compare fit-theme-keep">
<!-- wp:paragraph {"className":"fit-c-eyebrow"} -->
<p class="fit-c-eyebrow">So sánh</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":2,"className":"fit-c-title"} -->
<h2 class="wp-block-heading fit-c-title">Mỗi bước đảm nhận một vai trò</h2>
<!-- /wp:heading -->
<!-- wp:table {"className":"fit-c-compare__table"} -->
<figure class="wp-block-table fit-c-compare__table"><table><caption>So sánh ba bước trong quy trình FIT</caption><thead><tr><th scope="col">Tiêu chí</th><th scope="col">Bước 1 — Gội</th><th scope="col">Bước 2 — Xả</th><th scope="col">Bước 3 — Dưỡng</th></tr></thead><tbody><tr><th scope="row">Sản phẩm</th><td>Dầu gội Active</td><td>Dầu xả Active</td><td>Serum Phyto Boost</td></tr><tr><th scope="row">Vị trí dùng</th><td>Tóc ướt và da đầu</td><td>Thân và ngọn tóc ẩm</td><td>Da đầu, sau gội và xả</td></tr><tr><th scope="row">Xả lại với nước</th><td>Có</td><td>Có, sau 1–3 phút</td><td>Không</td></tr><tr><th scope="row">Thời điểm</th><td>Khi gội đầu</td><td>Ngay sau bước gội</td><td>Sáng và tối</td></tr></tbody></table></figure>
<!-- /wp:table -->
<!-- wp:paragraph {"className":"fit-c-note"} -->
<p class="fit-c-note">Bảng tóm tắt cách dùng để tham khảo; giá và tình trạng hàng luôn xem tại trang sản phẩm. Luôn ưu tiên hướng dẫn trên nhãn.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
HTML;
