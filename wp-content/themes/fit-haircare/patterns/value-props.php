<?php
/**
 * Title: FIT — Giá trị cốt lõi
 * Slug: fit-haircare/value-props
 * Description: Ba thẻ giá trị: quy trình rõ ràng, thành phần minh bạch, chọn theo nhu cầu. Không cam kết hiệu quả y tế.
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
<!-- wp:group {"align":"full","className":"fit-c-section fit-c-section--white","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull fit-c-section fit-c-section--white">
<!-- wp:paragraph {"className":"fit-c-eyebrow"} -->
<p class="fit-c-eyebrow">Vì sao chọn FIT</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":2,"className":"fit-c-title"} -->
<h2 class="wp-block-heading fit-c-title">Chăm sóc có hệ thống, không dàn trải</h2>
<!-- /wp:heading -->
<!-- wp:columns {"className":"fit-c-cards"} -->
<div class="wp-block-columns fit-c-cards">
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:group {"className":"fit-c-card","layout":{"type":"default"}} -->
<div class="wp-block-group fit-c-card">
<!-- wp:paragraph {"className":"fit-c-card__kicker"} -->
<p class="fit-c-card__kicker">Rõ ràng</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3,"className":"fit-c-card__title"} -->
<h3 class="wp-block-heading fit-c-card__title">Quy trình ba bước</h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"fit-c-card__text"} -->
<p class="fit-c-card__text">Gội, xả và dưỡng da đầu theo thứ tự cố định, dễ duy trì mỗi ngày và dễ bổ sung đúng bước còn thiếu.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:group {"className":"fit-c-card","layout":{"type":"default"}} -->
<div class="wp-block-group fit-c-card">
<!-- wp:paragraph {"className":"fit-c-card__kicker"} -->
<p class="fit-c-card__kicker">Minh bạch</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3,"className":"fit-c-card__title"} -->
<h3 class="wp-block-heading fit-c-card__title">Đối chiếu thành phần</h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"fit-c-card__text"} -->
<p class="fit-c-card__text">Thông tin thành phần và cách dùng được trình bày để bạn đối chiếu với nhãn sản phẩm trước khi chọn.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:group {"className":"fit-c-card","layout":{"type":"default"}} -->
<div class="wp-block-group fit-c-card">
<!-- wp:paragraph {"className":"fit-c-card__kicker"} -->
<p class="fit-c-card__kicker">Phù hợp</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3,"className":"fit-c-card__title"} -->
<h3 class="wp-block-heading fit-c-card__title">Chọn theo nhu cầu</h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"fit-c-card__text"} -->
<p class="fit-c-card__text">Bắt đầu từ tình trạng tóc và da đầu của bạn, sau đó chọn bước chăm sóc tương ứng thay vì mua dàn trải.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->
HTML;
