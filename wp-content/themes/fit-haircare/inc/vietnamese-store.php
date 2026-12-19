<?php
/** Vietnamese storefront labels. Keep order data, SKUs and custom notices intact. */
defined( 'ABSPATH' ) || exit;

function fit_vn_privacy_notice( $text, $type ) {
	$notices = array(
		'checkout' => array(
			'Your personal data will be used to process your order, support your experience throughout this website, and for other purposes described in our [privacy_policy].',
			'Chúng tôi sử dụng dữ liệu cá nhân của bạn để xử lý đơn hàng, hỗ trợ bạn khi sử dụng website và cho các mục đích khác được nêu trong [privacy_policy].',
		),
		'registration' => array(
			'Your personal data will be used to support your experience throughout this website, to manage access to your account, and for other purposes described in our [privacy_policy].',
			'Chúng tôi sử dụng dữ liệu cá nhân của bạn để hỗ trợ bạn khi sử dụng website, quản lý quyền truy cập tài khoản và cho các mục đích khác được nêu trong [privacy_policy].',
		),
	);
	return isset( $notices[ $type ] ) && trim( $text ) === $notices[ $type ][0] ? $notices[ $type ][1] : $text;
}
add_filter( 'woocommerce_get_privacy_policy_text', 'fit_vn_privacy_notice', 30, 2 );

add_filter( 'woocommerce_checkout_coupon_message', static function ( $html ) {
	return str_replace(
		array( 'Have a coupon?', 'Bạn có mã ưu đãi?', 'Ấn vào đây để nhập mã', 'Click here to enter your code', 'Enter your coupon code', 'Nhập mã giảm giá của bạn' ),
		array( 'Bạn có mã giảm giá?', 'Bạn có mã giảm giá?', 'Nhập mã giảm giá', 'Nhập mã giảm giá', 'Nhập mã giảm giá', 'Nhập mã giảm giá' ),
		$html
	);
} );

function fit_vn_cart_label( $product ) {
	if ( ! $product || ! method_exists( $product, 'get_sku' ) ) {
		return '';
	}
	$labels = array(
		'FIT-KT-250' => 'Serum Phyto Boost · 250 ml',
		'FIT-KT'     => 'Serum Keep-Thick · 250 ml',
		'FIT-AS-G'   => 'Dầu gội Active · Gừng · 250 ml',
		'FIT-AS-O'   => 'Dầu gội Active · Trầm Hương · 250 ml',
		'FIT-AC-G'   => 'Dầu xả Active · Gừng · 250 ml',
		'FIT-AC-O'   => 'Dầu xả Active · Trầm Hương · 250 ml',
		'FIT-CH2-G'  => 'Bộ gội và xả hương Gừng · 2 × 250 ml',
		'FIT-CH2-O'  => 'Bộ gội và xả · Trầm Hương · 2 × 250 ml',
		'FIT-CH3-G'  => 'Bộ gội, xả và serum · Gừng · 3 × 250 ml',
		'FIT-CH3-O'  => 'Bộ gội, xả và serum · Trầm Hương · 3 × 250 ml',
	);
	return $labels[ $product->get_sku() ] ?? '';
}

add_filter( 'woocommerce_cart_item_name', static function ( $name, $item ) {
	$label = fit_vn_cart_label( $item['data'] ?? null );
	if ( ! $label ) {
		return $name;
	}
	// WooCommerce supplies an anchor on the cart and plain text at checkout.
	return str_contains( $name, '<a ' ) ? preg_replace( '~(<a\b[^>]*>).*?(</a>)~is', '$1' . esc_html( $label ) . '$2', $name, 1 ) : esc_html( $label );
}, 10, 2 );

add_filter( 'woocommerce_default_address_fields', static function ( $fields ) {
	foreach ( array( 'address_1' => 'Số nhà và tên đường', 'address_2' => 'Tên tòa nhà, tầng, căn hộ' ) as $key => $placeholder ) {
		if ( isset( $fields[ $key ] ) ) {
			$fields[ $key ]['placeholder'] = $placeholder;
		}
	}
	return $fields;
} );

add_filter( 'woocommerce_product_add_to_cart_description', static function ( $label, $product ) {
	if ( ! is_admin() && $product->is_type( 'simple' ) ) {
		return $product->add_to_cart_text() . ' · ' . $product->get_name();
	}
	return $label;
}, 20, 2 );

add_filter( 'gettext_woocommerce', static function ( $translated, $source ) {
	if ( 'Cart totals' === $source && ! is_admin() ) {
		return 'Tóm tắt đơn hàng';
	}
	if ( ( is_admin() && ! wp_doing_ajax() ) || $source !== $translated ) {
		return $translated;
	}
	$labels = array(
		'First name' => 'Tên', 'Last name' => 'Họ', 'Company name' => 'Tên công ty',
		'Country / Region' => 'Quốc gia / Khu vực', 'Street address' => 'Địa chỉ',
		'Town / City' => 'Tỉnh / Thành phố', 'Postcode / ZIP' => 'Mã bưu điện', 'Phone' => 'Số điện thoại',
		'State / County' => 'Tỉnh / Thành phố', 'Email address' => 'Địa chỉ email', 'optional' => 'không bắt buộc',
		'Notes about your order, e.g. special notes for delivery.' => 'Ghi chú cho đơn hàng, chẳng hạn như chỉ dẫn giao hàng.',
		'privacy policy' => 'chính sách riêng tư', 'terms and conditions' => 'điều khoản và điều kiện',
		'Username or email address' => 'Tên tài khoản hoặc email', 'Password' => 'Mật khẩu',
		'Dashboard' => 'Tổng quan', 'Orders' => 'Đơn hàng', 'Downloads' => 'Tải xuống', 'Addresses' => 'Địa chỉ',
		'Account details' => 'Thông tin tài khoản', 'Log out' => 'Đăng xuất', 'Logout' => 'Đăng xuất',
		'Lost your password?' => 'Quên mật khẩu?', 'Reset password' => 'Đặt lại mật khẩu',
		'Remember me' => 'Ghi nhớ đăng nhập', 'Login' => 'Đăng nhập', 'Log in' => 'Đăng nhập', 'Register' => 'Đăng ký',
		'Cart totals' => 'Tổng giỏ hàng', 'Cart' => 'Giỏ hàng', 'View cart' => 'Xem giỏ hàng',
		'Quantity' => 'Số lượng', 'Subtotal' => 'Tạm tính', 'Total' => 'Tổng cộng', 'Product' => 'Sản phẩm',
		'Update cart' => 'Cập nhật giỏ hàng', 'Apply coupon' => 'Áp dụng', 'Coupon code' => 'Mã giảm giá',
		'Proceed to checkout' => 'Tiến hành thanh toán', 'Return to shop' => 'Quay lại cửa hàng',
		'Place order' => 'Đặt hàng', 'Billing details' => 'Thông tin thanh toán', 'Your order' => 'Đơn hàng của bạn',
		'Ship to a different address?' => 'Giao hàng đến địa chỉ khác?', 'Order notes' => 'Ghi chú đơn hàng',
		'Cash on delivery' => 'Thanh toán khi nhận hàng', 'Shipping' => 'Giao hàng',
		'Show password' => 'Hiện mật khẩu', 'Hide password' => 'Ẩn mật khẩu',
		'Select an option…' => 'Chọn một tùy chọn…', 'Default sorting' => 'Sắp xếp mặc định',
		'No products were found matching your selection.' => 'Không tìm thấy sản phẩm phù hợp.',
		'Related products' => 'Sản phẩm liên quan', 'Additional information' => 'Thông tin bổ sung',
		'Add to cart' => 'Thêm vào giỏ hàng', 'Read more' => 'Xem chi tiết', 'Select options' => 'Chọn phiên bản',
		'Reviews' => 'Đánh giá', 'Description' => 'Mô tả', 'Sale!' => 'Giảm giá!',
	);
	return $labels[ $source ] ?? $translated;
}, 30, 2 );

// An imported WooCommerce installation may still point at a draft policy.
add_filter( 'woocommerce_privacy_policy_page_id', static function ( $page_id ) {
	if ( $page_id && 'publish' === get_post_status( $page_id ) ) {
		return $page_id;
	}
	$page = get_page_by_path( 'chinh-sach-bao-mat' );
	return $page && 'publish' === $page->post_status ? (int) $page->ID : 0;
} );

/** Match the cart's short SKU label while WooCommerce keeps quantities and links. */
function fit_vn_added_item_label( $title, $product_id ) {
	$label = fit_vn_cart_label( wc_get_product( $product_id ) );
	return $label ? '“' . $label . '”' : $title;
}
add_filter( 'woocommerce_add_to_cart_item_name_in_quotes', 'fit_vn_added_item_label', 10, 2 );

/** Use the corresponding FIT lifestyle photo only within the full cart. */
add_filter( 'woocommerce_cart_item_thumbnail', static function ( $image, $item ) {
	if ( ! is_cart() || empty( $item['data'] ) ) {
		return $image;
	}
	$files = array(
		'FIT-KT-250' => 'phyto', 'FIT-KT' => 'keep',
		'FIT-AS-G' => 'shampoo', 'FIT-AS-O' => 'shampoo-oud',
		'FIT-AC-G' => 'conditioner', 'FIT-AC-O' => 'conditioner-oud',
	);
	$file = $files[ $item['data']->get_sku() ] ?? '';
	if ( ! $file ) {
		return $image;
	}
	return sprintf(
		'<img src="%s" alt="%s" width="120" height="120" decoding="async">',
		esc_url( fit_asset_url( 'images/campaign/shelf-' . $file . '.webp' ) ),
		esc_attr( fit_vn_cart_label( $item['data'] ) )
	);
}, 30, 2 );
