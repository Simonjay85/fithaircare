<?php
/**
 * Pattern: how to read a FIT label (copy from page-thanh-phan.php).
 * No concentrations or efficacy claims beyond what the live page states.
 */
$shampoo = fit_group_product_url( 'shampoo' );
$cond    = fit_group_product_url( 'conditioner' );
$serum   = fit_group_product_url( 'serum' );
$compare = fit_page_url( 'so-sanh' );
$img_g   = fit_asset_url( 'images/aroma-ginger.webp' );
$img_o   = fit_asset_url( 'images/aroma-oudwood.webp' );

return array(
	'slug'        => 'fit-pages/ingredients',
	'title'       => 'FIT Pages: Cách đọc nhãn thành phần',
	'description' => 'Ba bước đọc nhãn, điểm theo từng bước, hai hương và lưu ý dùng.',
	'content'     =>
		'<!-- wp:group {"className":"fit-pages-ingredients-pattern","layout":{"type":"constrained"}} --><div class="wp-block-group fit-pages-ingredients-pattern">'
		. '<!-- wp:heading {"level":2} --><h2 class="wp-block-heading">Đọc nhãn theo ba bước</h2><!-- /wp:heading -->'
		. '<!-- wp:list {"ordered":true} --><ol class="wp-block-list">'
		. '<li><strong>Mặt trước: tên, dòng hương, dung tích</strong> — Đọc đúng tên sản phẩm và phiên bản: “Active Shampoo” là dầu gội, “Active Conditioner” là dầu xả, “Phyto Boost” là serum. Hai chai cùng ghi Ginger vẫn là hai bước dùng khác nhau; cả bộ FIT đều 250 ml/chai.</li>'
		. '<li><strong>Mục Ingredients: tìm đúng cách viết</strong> — Tìm mục “Ingredients” hoặc “Thành phần” và đúng tên chất bạn đang hỏi (ví dụ: Panthenol, Caffeine). Tên mùi Ginger hay Oudwood không thay bảng INCI và không cho biết nồng độ của từng thành phần.</li>'
		. '<li><strong>Hướng dẫn và lưu ý của đúng chai đó</strong> — Khi dùng theo bộ, không áp hướng dẫn của dầu gội hay dầu xả cho serum — và ghi đủ tên trên nhãn khi nhờ FIT đối chiếu giúp.</li>'
		. '</ol><!-- /wp:list -->'
		. '<!-- wp:heading {"level":2} --><h2 class="wp-block-heading">Điểm thành phần theo từng bước chăm sóc</h2><!-- /wp:heading -->'
		. '<!-- wp:paragraph --><p><strong>Bước 1 · Gội — Active Shampoo.</strong> Trong công thức Active Shampoo Ginger, FIT giới thiệu <strong>gừng, caffeine, panthenol (vitamin B5) và chiết xuất rễ maca</strong>. <a href="' . $shampoo . '">Xem Active Shampoo</a></p><!-- /wp:paragraph -->'
		. '<!-- wp:paragraph --><p><strong>Bước 2 · Xả — Active Conditioner.</strong> Dầu xả có danh sách thành phần riêng trên từng chai. Hãy đối chiếu INCI của đúng chai conditioner bạn chọn (Ginger hoặc Oudwood). <a href="' . $cond . '">Xem Active Conditioner</a></p><!-- /wp:paragraph -->'
		. '<!-- wp:paragraph --><p><strong>Bước 3 · Dưỡng — Serum Phyto Boost.</strong> Đọc kỹ cách dùng, lưu ý và danh sách thành phần của Phyto Boost thay vì áp dụng hướng dẫn của hai chai còn lại trong bộ. <a href="' . $serum . '">Xem Serum Phyto Boost</a></p><!-- /wp:paragraph -->'
		. '<!-- wp:heading {"level":2} --><h2 class="wp-block-heading">Gừng và Trầm: khác hương, cùng quy trình</h2><!-- /wp:heading -->'
		. '<!-- wp:paragraph --><p>Ginger và Oudwood là hai phiên bản hương của cùng một quy trình gội — xả — dưỡng. Tên hương cho biết mùi bạn sẽ ngửi thấy, không thay cho bảng INCI; hãy đọc thành phần trên đúng chai của từng phiên bản. <a href="' . $compare . '">So sánh Gừng và Trầm</a></p><!-- /wp:paragraph -->'
		. '<!-- wp:image {"url":"' . $img_g . '","alt":"Dầu gội FIT hương Gừng cùng củ gừng tươi","sizeSlug":"full"} --><figure class="wp-block-image size-full"><img src="' . $img_g . '" alt="Dầu gội FIT hương Gừng cùng củ gừng tươi"/></figure><!-- /wp:image -->'
		. '<!-- wp:image {"url":"' . $img_o . '","alt":"Bộ gội xả FIT hương Trầm và gỗ trầm","sizeSlug":"full"} --><figure class="wp-block-image size-full"><img src="' . $img_o . '" alt="Bộ gội xả FIT hương Trầm và gỗ trầm"/></figure><!-- /wp:image -->'
		. '</div><!-- /wp:group -->',
);
