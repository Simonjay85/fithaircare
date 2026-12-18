<?php
/**
 * Title: FIT — Thẻ thành phần
 * Slug: fit-haircare/ingredient-cards
 * Description: Thẻ thành phần công bố trong dầu gội Active, không khẳng định công dụng; dẫn tới trang thành phần để đối chiếu nhãn.
 * Categories: fit-components
 * Block Types: core/post-content
 *
 * Additive Phase 4 pattern (DESIGN.md). Returns block markup string;
 * registered in fit_haircare_register_component_patterns() following the
 * existing patterns/fit-home-*.php convention.
 *
 * @package Fit_Haircare
 */

$fit_c_ingredients_url = function_exists( 'fit_page_url' ) ? esc_url( fit_page_url( 'thanh-phan' ) ) : '/thanh-phan/';

return sprintf(
	<<<'HTML'
<!-- wp:group {"align":"full","className":"fit-c-section fit-c-ingredient","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull fit-c-section fit-c-ingredient">
<!-- wp:paragraph {"className":"fit-c-eyebrow"} -->
<p class="fit-c-eyebrow">Thành phần</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":2,"className":"fit-c-title"} -->
<h2 class="wp-block-heading fit-c-title">Có gì trong công thức FIT?</h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"fit-c-lead"} -->
<p class="fit-c-lead">Ba thành phần được nêu trong thông tin sản phẩm dầu gội Active. Trang thành phần trình bày chi tiết để bạn đối chiếu trước khi chọn.</p>
<!-- /wp:paragraph -->
<!-- wp:columns {"className":"fit-c-cards"} -->
<div class="wp-block-columns fit-c-cards">
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:group {"className":"fit-c-card","layout":{"type":"default"}} -->
<div class="wp-block-group fit-c-card">
<!-- wp:paragraph {"className":"fit-c-card__kicker"} -->
<p class="fit-c-card__kicker">Dầu gội Active</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3,"className":"fit-c-card__title"} -->
<h3 class="wp-block-heading fit-c-card__title">Caffeine</h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"fit-c-card__text"} -->
<p class="fit-c-card__text">Thành phần được công bố trong công thức dầu gội Active. Đối chiếu danh sách thành phần đầy đủ trên nhãn sản phẩm.</p>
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
<p class="fit-c-card__kicker">Dầu gội Active</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3,"className":"fit-c-card__title"} -->
<h3 class="wp-block-heading fit-c-card__title">Seveov™ maca</h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"fit-c-card__text"} -->
<p class="fit-c-card__text">Thành phần được công bố trong công thức dầu gội Active. Đối chiếu danh sách thành phần đầy đủ trên nhãn sản phẩm.</p>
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
<p class="fit-c-card__kicker">Dầu gội Active</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3,"className":"fit-c-card__title"} -->
<h3 class="wp-block-heading fit-c-card__title">OXY-FIT-10</h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"fit-c-card__text"} -->
<p class="fit-c-card__text">Thành phần được công bố trong công thức dầu gội Active. Đối chiếu danh sách thành phần đầy đủ trên nhãn sản phẩm.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"fit-c-btn--outline"} -->
<div class="wp-block-button fit-c-btn--outline"><a class="wp-block-button__link wp-element-button" href="%1$s">Xem trang thành phần</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
HTML
	,
	$fit_c_ingredients_url
);
