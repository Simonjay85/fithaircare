<?php
/**
 * Pattern: contact channels from fit_contact_details() — the same single
 * source the header, footer and contact template read. No invented form:
 * FIT tư vấn qua điện thoại/Zalo, Facebook và Instagram như trang hiện tại.
 */
$c = fit_contact_details();
$tracking = fit_page_url( 'tra-cuu-don-hang' );

return array(
	'slug'        => 'fit-pages/contact-channels',
	'title'       => 'FIT Pages: Kênh liên hệ',
	'description' => 'Điện thoại/Zalo, Facebook, Instagram và liên kết tra cứu đơn hàng.',
	'content'     =>
		'<!-- wp:group {"className":"fit-pages-contact-channels","layout":{"type":"constrained"}} --><div class="wp-block-group fit-pages-contact-channels">'
		. '<!-- wp:paragraph --><p>Điện thoại &amp; Zalo: <a href="' . esc_url( $c['phone_href'] ) . '">' . esc_html( $c['phone'] ) . '</a></p><!-- /wp:paragraph -->'
		. '<!-- wp:paragraph --><p><a href="' . esc_url( $c['zalo'] ) . '" target="_blank" rel="noopener">Nhắn Zalo</a> · <a href="tel:+84769679184">Gọi ngay</a></p><!-- /wp:paragraph -->'
		. '<!-- wp:paragraph --><p>Facebook: <a href="' . esc_url( $c['facebook'] ) . '" target="_blank" rel="noopener">' . esc_html( $c['facebook_name'] ) . '</a> — Tư vấn chọn sản phẩm, cách dùng và đơn hàng qua tin nhắn.</p><!-- /wp:paragraph -->'
		. '<!-- wp:paragraph --><p>Instagram: <a href="' . esc_url( $c['instagram'] ) . '" target="_blank" rel="noopener">' . esc_html( $c['instagram_name'] ) . '</a> — Hình ảnh sản phẩm và cập nhật mới nhất từ FIT.</p><!-- /wp:paragraph -->'
		. '<!-- wp:paragraph --><p>Trụ sở: ' . esc_html( $c['address'] ) . '<br>MST: ' . esc_html( $c['tax_id'] ) . '</p><!-- /wp:paragraph -->'
		. '<!-- wp:paragraph --><p><strong>Đã có đơn hàng?</strong> <a href="' . esc_url( $tracking ) . '">Tra cứu trạng thái xử lý và giao hàng bằng mã đơn của bạn</a>.</p><!-- /wp:paragraph -->'
		. '</div><!-- /wp:group -->',
);
