<?php
/**
 * Pattern: search box (core/search). The live search results template
 * keeps its hand-written GET form with the product-search branch; this
 * pattern is for editors placing a search box inside page content.
 */
return array(
	'slug'        => 'fit-pages/search-form',
	'title'       => 'FIT Pages: Ô tìm kiếm',
	'description' => 'Ô tìm kiếm cho nội dung trang (trang kết quả dùng form riêng của theme).',
	'content'     =>
		'<!-- wp:group {"className":"fit-pages-search-pattern","layout":{"type":"constrained"}} --><div class="wp-block-group fit-pages-search-pattern">'
		. '<!-- wp:heading {"level":2} --><h2 class="wp-block-heading">Tìm kiếm</h2><!-- /wp:heading -->'
		. '<!-- wp:search {"label":"Tìm kiếm","placeholder":"Dầu gội, dầu xả, serum…","buttonText":"Tìm kiếm","showLabel":false} /-->'
		. '</div><!-- /wp:group -->',
);
