<?php
/**
 * Pattern: legal page signpost. Policy pages are drafts until FIT approves
 * its official copy (see PLAN.md); this pattern adds NO policy terms — it
 * only points readers to the contact channels already published.
 */
$c = fit_contact_details();
$lien = fit_page_url( 'lien-he' );

return array(
	'slug'        => 'fit-pages/legal-note',
	'title'       => 'FIT Pages: Ghi chú trang chính sách',
	'description' => 'Dòng hướng dẫn liên hệ dưới nội dung chính sách (không tự soạn điều khoản).',
	'content'     =>
		'<!-- wp:group {"className":"fit-pages-legal-note","layout":{"type":"constrained"}} --><div class="wp-block-group fit-pages-legal-note">'
		. '<!-- wp:paragraph --><p>Cần hỏi về đơn hàng hoặc cách dùng sản phẩm? Liên hệ FIT qua <a href="' . esc_url( $c['phone_href'] ) . '">' . esc_html( $c['phone'] ) . '</a> hoặc <a href="' . esc_url( $lien ) . '">trang Liên hệ</a>.</p><!-- /wp:paragraph -->'
		. '</div><!-- /wp:group -->',
);
