<?php
/**
 * Pattern: Query Loop grid for the journal (/kien-thuc/). Live archive
 * templates keep the PHP post-card loop so pagination and the featured
 * story promotion stay identical; this pattern serves editor-built pages.
 */
return array(
	'slug'        => 'fit-pages/post-grid',
	'title'       => 'FIT Pages: Lưới bài viết Kiến thức',
	'description' => 'Lưới bài viết với ảnh bìa, tiêu đề, ngày và trích đoạn.',
	'content'     =>
		'<!-- wp:query {"queryId":1,"query":{"perPage":6,"postType":"post"},"className":"fit-pages-post-grid-pattern"} -->'
		. '<div class="wp-block-query fit-pages-post-grid-pattern">'
		. '<!-- wp:post-template {"className":"fit-pages-post-grid-pattern__items"} -->'
		. '<!-- wp:group {"className":"fit-pages-post-grid-pattern__item","layout":{"type":"constrained"}} --><div class="wp-block-group fit-pages-post-grid-pattern__item">'
		. '<!-- wp:post-featured-image {"isLink":true} /-->'
		. '<!-- wp:post-title {"isLink":true,"level":3} /-->'
		. '<!-- wp:post-date /-->'
		. '<!-- wp:post-excerpt /-->'
		. '</div><!-- /wp:group -->'
		. '<!-- /wp:post-template -->'
		. '<!-- wp:query-pagination --><!-- wp:query-pagination-previous /--><!-- wp:query-pagination-numbers /--><!-- wp:query-pagination-next /--><!-- /wp:query-pagination -->'
		. '</div><!-- /wp:query -->',
);
