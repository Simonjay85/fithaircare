<?php
/**
 * Pattern: "Hiểu về nang tóc" split linking to the journal (/kien-thuc/).
 * Copy mirrors the homepage fh-article section verbatim.
 */
$img  = fit_asset_url( 'images/follicle.webp' );
$link = fit_page_url( 'kien-thuc' );

return array(
	'slug'        => 'fit-pages/follicle-teaser',
	'title'       => 'FIT Pages: Hiểu về nang tóc',
	'description' => 'Khối giới thiệu kiến thức nang tóc, liên kết tới trang Kiến thức.',
	'content'     =>
		'<!-- wp:group {"className":"fit-pages-follicle","layout":{"type":"constrained"}} --><div class="wp-block-group fit-pages-follicle">'
		. '<!-- wp:columns {"className":"fit-pages-follicle__grid"} --><div class="wp-block-columns fit-pages-follicle__grid">'
		. '<!-- wp:column --><div class="wp-block-column">'
		. '<!-- wp:image {"url":"' . $img . '","alt":"Minh họa nang tóc dưới da đầu","sizeSlug":"full","className":"fit-pages-follicle__media"} --><figure class="wp-block-image size-full fit-pages-follicle__media"><img src="' . $img . '" alt="Minh họa nang tóc dưới da đầu"/></figure><!-- /wp:image -->'
		. '</div><!-- /wp:column -->'
		. '<!-- wp:column --><div class="wp-block-column">'
		. '<!-- wp:paragraph {"className":"fit-pages-eyebrow"} --><p class="fit-pages-eyebrow">FIT Haircare</p><!-- /wp:paragraph -->'
		. '<!-- wp:heading {"level":2} --><h2 class="wp-block-heading">Hiểu về nang tóc</h2><!-- /wp:heading -->'
		. '<!-- wp:paragraph --><p>Tìm hiểu chu kỳ phát triển của tóc và cách chăm sóc da đầu đúng cách mỗi ngày.</p><!-- /wp:paragraph -->'
		. '<!-- wp:paragraph --><p><a href="' . $link . '">Đọc bài viết</a></p><!-- /wp:paragraph -->'
		. '</div><!-- /wp:column -->'
		. '</div><!-- /wp:columns -->'
		. '</div><!-- /wp:group -->',
);
