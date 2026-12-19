<?php
/** Render imported builder copy without changing the stored posts. */
defined( 'ABSPATH' ) || exit;

function fit_vn_public_copy( $content ) {
	if ( is_admin() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) || ! is_string( $content ) ) {
		return $content;
	}
	// WordPress typography can encode the builder's quotation marks.
	$content = preg_replace_callback( '~\[(?:section|button|title|ux_video)\b[^\]]*\]~iu', static function ( $tag ) {
		return str_replace( array( '&#8221;', '&#8220;', '&quot;', '&rdquo;', '&ldquo;' ), '"', $tag[0] );
	}, $content );
	// Old Flatsome sections explicitly marked hidden should stay hidden.
	$content = preg_replace( '~\[section\b[^\]]*visibility=["“”]hidden["“”][^\]]*\].*?\[/section\]~isu', '', $content );
	$content = preg_replace( '~\[/?(?:row(?:_inner)?|col(?:_inner)?|section|gap|ux_(?:text|image|slider|gallery|banner|products)|logo|divider|text_box|message_box|blog_posts|ez-toc)\b[^\]]*\]~iu', '', $content );
	$content = preg_replace( '~\[contact-form-7\b[^\]]*\]~i', '<a class="fit-button fit-legacy-contact" href="' . esc_url( home_url( '/lien-he/' ) ) . '">Mở biểu mẫu liên hệ FIT</a>', $content );
	$content = preg_replace_callback(
		'~\[(button|title|ux_video)\b([^\]]*)\]~iu',
		static function ( $m ) {
			preg_match( '~\btext=["“”]([^"“”]+)~u', $m[2], $text );
			$label = str_replace( 'SHOP NGAY', 'Mua ngay', $text[1] ?? 'Xem video' );
			if ( 'title' === $m[1] ) {
				return '<strong>' . esc_html( $label ) . '</strong>';
			}
			preg_match( '~\b(?:url|link)=["“”]([^"“”]+)~u', $m[2], $url );
			$href = $url[1] ?? '';
			if ( in_array( $href, array( "/tin-tuc", "/tin-tuc/" ), true ) ) { $href = home_url( "/kien-thuc/" ); }
			$href = str_replace( array( '/cau-chuyen-thuong-hieu/', '/danh-muc/skincare/', '/danh-muc/body/' ), array( '/ve-fit/', '/danh-muc/cham-soc-da/', '/danh-muc/cham-soc-co-the/' ), $href );
			if ( ! preg_match( '~^https://(?:fithaircare\.vn|youtu\.be|(?:www\.)?youtube\.com)/~i', $href ) ) {
				$href = home_url( 'button' === $m[1] ? '/cua-hang/' : '/kien-thuc/' );
			}
			return '<a class="fit-text-link" href="' . esc_url( $href ) . '">' . esc_html( $label ) . '</a>';
		}, $content
	);
	// Repair repeated URLs copied from the previous visual editor.
	$content = preg_replace( '~href="(https?://[^"\s]+)(?:\s+|%20)\1"~iu', 'href="$1"', $content );
	$content = preg_replace( '~<p[^>]*>(?:\s|<br\s*/?>|&nbsp;)*</p>~i', '', $content );
	$content = preg_replace( '~<(/?)h1\b~i', '<$1h2', $content );
	$content = strtr( $content, array(
		'tinh thần grooming' => 'phong cách chăm sóc cá nhân',
		'Feedback 1:' => 'Ý kiến 1:',
		'Feedback 2:' => 'Ý kiến 2:',
		'Hotline:' => 'Điện thoại:',
		'qua hotline' => 'qua điện thoại',
		'Review từ khách hàng' => 'Đánh giá của khách hàng',
		'Review Từ Khách Hàng' => 'Đánh giá của khách hàng',
		'REVIEW VỀ SERUM' => 'ĐÁNH GIÁ SERUM',
		'REVIEW DẦU GỘI' => 'ĐÁNH GIÁ DẦU GỘI',
	) );
	return $content;
}

function fit_vn_legacy_content( $html ) {
	if ( ! is_singular( array( 'post', 'page', 'product' ) ) || is_front_page() || ! in_the_loop() || ( function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() ) ) ) {
		return $html;
	}
	$html = fit_vn_public_copy( $html );
	if ( is_page( 'bao-chi' ) ) {
		$html = strtr( $html, array(
			'>Features<' => '>Báo chí viết về FIT<',
			'>Quotes<' => '>Trích dẫn báo chí (bản dịch tiếng Việt)<',
			'Best Body Maintenance Product &#8211; Nominated' => 'Đề cử sản phẩm chăm sóc cơ thể tốt nhất',
			'Best Body Maintenance Product – Nominated' => 'Đề cử sản phẩm chăm sóc cơ thể tốt nhất',
			'Ensure(s) you will look your very best.' => 'Giúp bạn trông thật chỉn chu.',
			'I love the idea of having a range of serums, it gives skincare a new edge. It’s definitely going in my pages!' => 'Tôi thích ý tưởng phát triển một dòng serum. Điều đó tạo nét mới cho việc chăm sóc da. Tôi nhất định sẽ viết về dòng sản phẩm này!',
			'100% Non shiny. Sinks beautifully into the lips.' => 'Hoàn toàn không bóng. Thấm vào môi rất dễ chịu.',
			'Simply amazing. Five stars.' => 'Thật tuyệt vời. Năm sao.',
			'I think I can work with this brand as it is very City-friendly.' => 'Tôi nghĩ mình có thể làm việc với thương hiệu này vì nó rất phù hợp với cuộc sống đô thị.',
			'Loving this product so much!' => 'Tôi rất thích sản phẩm này!',
		) );
		$html = preg_replace( '~It’s great to see a skincare brand taking it to the(?:\s|&nbsp;)+next level in terms of ingredients and performance\.~u', 'Thật vui khi thấy một thương hiệu chăm sóc da tiến thêm một bước về thành phần và hiệu quả.', $html );
	}
	return $html;
}
add_filter( 'the_content', 'fit_vn_legacy_content', 18 );
add_filter( 'get_the_excerpt', 'fit_vn_public_copy', 8 );
add_filter( 'the_title', static function ( $title ) {
	return is_admin() ? $title : str_replace( array( 'REVIEW VỀ SERUM', 'REVIEW DẦU GỘI' ), array( 'ĐÁNH GIÁ SERUM', 'ĐÁNH GIÁ DẦU GỘI' ), $title );
}, 20 );
add_filter( 'wp_get_attachment_link', static function ( $link, $id ) {
	if ( is_admin() || ! str_contains( $link, '<img' ) || str_contains( $link, 'aria-label=' ) || ! str_contains( $link, 'alt=""' ) ) {
		return $link;
	}
	return str_replace( '<a ', '<a aria-label="' . esc_attr( 'Xem ảnh ' . get_the_title( $id ) ) . '" ', $link );
}, 20, 2 );

/** Localize the generic journal category on the storefront only. */
add_filter( 'get_the_categories', static function ( $categories ) {
	if ( is_admin() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
		return $categories;
	}
	foreach ( $categories as $i => $category ) {
		if ( 'Blog' === $category->name ) {
			$categories[ $i ] = clone $category;
			$categories[ $i ]->name = 'Kiến thức';
		}
	}
	return $categories;
} );

/** Keep wide comparison tables keyboard-scrollable on small screens. */
add_filter( 'the_content', static function ( $content ) {
	if ( is_admin() || ! is_singular( 'post' ) || ! str_contains( $content, '<table' ) ) {
		return $content;
	}
	return preg_replace( '/<table\b(?![^>]*\btabindex=)/i', '<table tabindex="0"', $content );
}, 21 );
