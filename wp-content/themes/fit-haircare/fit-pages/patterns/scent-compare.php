<?php
/**
 * Pattern: Gừng vs Trầm comparison (copy from the /so-sanh/ page body in
 * tools/setup.php, expanded only with the scent descriptors already used
 * on the live ingredients page).
 */
$ginger  = fit_group_product_url( 'shampoo', 'ginger' );
$oudwood = fit_group_product_url( 'shampoo', 'oudwood' );
$img_g   = fit_asset_url( 'images/aroma-ginger.webp' );
$img_o   = fit_asset_url( 'images/aroma-oudwood.webp' );
$shop    = fit_shop_url();

return array(
	'slug'        => 'fit-pages/scent-compare',
	'title'       => 'FIT Pages: So sánh Gừng và Trầm',
	'description' => 'Hai phiên bản hương với ảnh thật và liên kết sản phẩm tương ứng.',
	'content'     =>
		'<!-- wp:group {"className":"fit-pages-scent-pattern","layout":{"type":"constrained"}} --><div class="wp-block-group fit-pages-scent-pattern">'
		. '<!-- wp:columns --><div class="wp-block-columns">'
		. '<!-- wp:column --><div class="wp-block-column">'
		. '<!-- wp:image {"url":"' . $img_g . '","alt":"Dầu gội FIT hương Gừng cùng củ gừng tươi","sizeSlug":"full"} --><figure class="wp-block-image size-full"><img src="' . $img_g . '" alt="Dầu gội FIT hương Gừng cùng củ gừng tươi"/></figure><!-- /wp:image -->'
		. '<!-- wp:heading {"level":2} --><h2 class="wp-block-heading">Gừng · Ginger</h2><!-- /wp:heading -->'
		. '<!-- wp:paragraph --><p>Hương gừng cay nhẹ. Phù hợp nếu bạn thích một mùi hương tươi ấm cho buổi sáng.</p><!-- /wp:paragraph -->'
		. '<!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button {"className":"fit-pages-btn-green"} --><div class="wp-block-button fit-pages-btn-green"><a class="wp-block-button__link wp-element-button" href="' . $ginger . '">Xem Active Shampoo Ginger</a></div><!-- /wp:button --></div><!-- /wp:buttons -->'
		. '</div><!-- /wp:column -->'
		. '<!-- wp:column --><div class="wp-block-column">'
		. '<!-- wp:image {"url":"' . $img_o . '","alt":"Bộ gội xả FIT hương Trầm và gỗ trầm","sizeSlug":"full"} --><figure class="wp-block-image size-full"><img src="' . $img_o . '" alt="Bộ gội xả FIT hương Trầm và gỗ trầm"/></figure><!-- /wp:image -->'
		. '<!-- wp:heading {"level":2} --><h2 class="wp-block-heading">Trầm · Oudwood</h2><!-- /wp:heading -->'
		. '<!-- wp:paragraph --><p>Hương gỗ trầm ấm. Cả hai dòng đều có dầu gội và dầu xả 250 ml.</p><!-- /wp:paragraph -->'
		. '<!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button {"className":"fit-pages-btn-green"} --><div class="wp-block-button fit-pages-btn-green"><a class="wp-block-button__link wp-element-button" href="' . $oudwood . '">Xem Active Shampoo Oudwood</a></div><!-- /wp:button --></div><!-- /wp:buttons -->'
		. '</div><!-- /wp:column -->'
		. '</div><!-- /wp:columns -->'
		. '<!-- wp:paragraph --><p><a href="' . $shop . '">Xem sản phẩm</a></p><!-- /wp:paragraph -->'
		. '</div><!-- /wp:group -->',
);
