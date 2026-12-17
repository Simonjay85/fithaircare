<?php
/**
 * FIT Shop presentation helpers: contact details, breadcrumbs, icons,
 * navigation fallbacks and policy links. Display only.
 *
 * @package Fit_Shop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'fit_shop_contact_details' ) ) {
	/**
	 * Published contact details (same values as the live storefront).
	 * Filterable via `fit_shop_contact_details` / `fit_contact_details`.
	 */
	function fit_shop_contact_details() {
		$details = array(
			'phone'          => '0769 679 184',
			'phone_href'     => 'tel:+84769679184',
			'zalo'           => 'https://zalo.me/0769679184',
			'facebook'       => 'https://www.facebook.com/fithaircarevietnam',
			'facebook_name'  => 'FIT Haircare Việt Nam',
			'instagram'      => 'https://www.instagram.com/fithaircare.vn',
			'instagram_name' => '@fithaircare.vn',
			'address'        => '90/5 Yên Thế, phường Tân Sơn Hòa, TPHCM',
			'tax_id'         => '0315755766',
		);
		if ( has_filter( 'fit_contact_details' ) ) {
			$details = apply_filters( 'fit_contact_details', $details );
		}
		return apply_filters( 'fit_shop_contact_details', $details );
	}
}

if ( ! function_exists( 'fit_shop_policy_links' ) ) {
	/** Published policy pages only, so commerce footers never link to a draft or 404. */
	function fit_shop_policy_links() {
		$slugs = array(
			'chinh-sach-bao-mat'  => 'Chính sách bảo mật',
			'bao-mat'             => 'Chính sách bảo mật',
			'giao-hang'           => 'Chính sách giao hàng',
			'chinh-sach-thanh-toan' => 'Chính sách thanh toán',
			'doi-tra'             => 'Chính sách đổi trả',
			'dieu-khoan'          => 'Điều khoản mua hàng',
		);
		$links = array();
		foreach ( $slugs as $slug => $fallback ) {
			$page = get_page_by_path( $slug );
			if ( $page && 'publish' === $page->post_status ) {
				$title = get_the_title( $page );
				if ( ! in_array( $title, $links, true ) ) {
					$links[ get_permalink( $page ) ] = $title ? $title : $fallback;
				}
			}
		}
		$privacy = (int) get_option( 'wp_page_for_privacy_policy' );
		if ( $privacy && 'publish' === get_post_status( $privacy ) ) {
			$links[ get_permalink( $privacy ) ] = get_the_title( $privacy );
		}
		return $links;
	}
}

if ( ! function_exists( 'fit_shop_breadcrumbs' ) ) {
	/** Breadcrumb trail. Items: array of [ label, url|null ]. */
	function fit_shop_breadcrumbs( $items ) {
		if ( ! $items ) {
			return;
		}
		array_unshift( $items, array( 'Trang chủ', home_url( '/' ) ) );
		echo '<nav class="fs-breadcrumbs" aria-label="Đường dẫn"><ol>';
		$last = count( $items ) - 1;
		foreach ( $items as $i => $item ) {
			$label = isset( $item[0] ) ? $item[0] : '';
			$url   = isset( $item[1] ) ? $item[1] : '';
			echo '<li>';
			if ( $url && $i !== $last ) {
				echo '<a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a>';
			} else {
				echo '<span' . ( $i === $last ? ' aria-current="page"' : '' ) . '>' . esc_html( $label ) . '</span>';
			}
			echo '</li>';
		}
		echo '</ol></nav>';
	}
}

if ( ! function_exists( 'fit_shop_icon' ) ) {
	/** Inline stroke icons (decorative; buttons carry text or aria-labels). */
	function fit_shop_icon( $name ) {
		$icons = array(
			'arrow' => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg>',
			'bag'   => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 8h14l1 13H4L5 8Z"/><path d="M9 9V6a3 3 0 0 1 6 0v3"/></svg>',
			'down'  => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="m6 9 6 6 6-6"/></svg>',
			'close' => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="m6 6 12 12M18 6 6 18"/></svg>',
			'minus' => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h14"/></svg>',
			'menu'  => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M3 7h18M3 12h18M3 17h18"/></svg>',
			'plus'  => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 5v14M5 12h14"/></svg>',
			'search' => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 5 5"/></svg>',
			'phone' => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2Z"/></svg>',
			'chat'  => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M4 5h16v11H9l-5 4V5Z"/><path d="M8 10h8M8 13h5"/></svg>',
			'drop'  => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 3s6 6.4 6 11a6 6 0 0 1-12 0c0-4.6 6-11 6-11Z"/></svg>',
			'check' => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg>',
			'box'   => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M3 7.5 12 3l9 4.5v9L12 21l-9-4.5v-9Z"/><path d="m3 7.5 9 4.5 9-4.5M12 12v9"/></svg>',
			'user'  => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><circle cx="12" cy="8" r="4"/><path d="M4 21c1.5-4 5-6 8-6s6.5 2 8 6"/></svg>',
			'zoom'  => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M14 4h6v6M10 20H4v-6M20 4l-7 7M4 20l7-7"/></svg>',
		);
		return isset( $icons[ $name ] ) ? $icons[ $name ] : '';
	}
}

if ( ! function_exists( 'fit_shop_primary_nav_fallback' ) ) {
	function fit_shop_primary_nav_fallback() {
		$links = array(
			'Cửa hàng' => fit_shop_url(),
			'Serum Keep-Thick' => fit_shop_group_product_url( 'serum' ),
			'Dầu gội'  => fit_shop_category_url( 'dau-goi' ),
			'Dầu xả'   => fit_shop_category_url( 'dau-xa' ),
			'Combo'    => fit_shop_category_url( 'combo' ),
			'Kiến thức' => fit_shop_page_url( 'kien-thuc' ),
			'Về FIT'   => fit_shop_page_url( 've-fit' ),
			'Liên hệ'  => fit_shop_page_url( 'lien-he' ),
		);
		$current = untrailingslashit( home_url( $GLOBALS['wp']->request ?? '' ) );
		echo '<ul class="fs-nav__list">';
		foreach ( $links as $label => $url ) {
			$is_current = untrailingslashit( $url ) === $current;
			echo '<li' . ( $is_current ? ' class="current-menu-item"' : '' ) . '><a href="' . esc_url( $url ) . '"' . ( $is_current ? ' aria-current="page"' : '' ) . '>' . esc_html( $label ) . '</a></li>';
		}
		echo '</ul>';
	}
}

if ( ! function_exists( 'fit_shop_footer_nav_fallback' ) ) {
	function fit_shop_footer_nav_fallback() {
		$links = array(
			'Tất cả sản phẩm' => fit_shop_url(),
			'Serum Keep-Thick' => fit_shop_group_product_url( 'serum' ),
			'Giỏ hàng' => fit_shop_cart_url(),
			'Tài khoản' => fit_shop_account_url(),
			'Liên hệ' => fit_shop_page_url( 'lien-he' ),
			'Thành phần' => fit_shop_page_url( 'thanh-phan' ),
			'Tra cứu đơn hàng' => fit_shop_page_url( 'tra-cuu-don-hang' ),
		);
		echo '<ul class="fs-footer-nav">';
		foreach ( $links as $label => $url ) {
			echo '<li><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
		}
		echo '</ul>';
	}
}

if ( ! function_exists( 'fit_shop_body_classes' ) ) {
	function fit_shop_body_classes( $classes ) {
		$classes[] = 'fit-shop-site';
		if ( function_exists( 'is_product' ) && is_product() ) {
			$classes[] = 'fit-shop-product';
		}
		if ( function_exists( 'is_cart' ) && is_cart() ) {
			$classes[] = 'fit-shop-cart';
		}
		if ( function_exists( 'is_checkout' ) && is_checkout() ) {
			$classes[] = 'fit-shop-checkout';
		}
		if ( function_exists( 'is_account_page' ) && is_account_page() ) {
			$classes[] = 'fit-shop-account';
		}
		return $classes;
	}
	add_filter( 'body_class', 'fit_shop_body_classes' );
}
