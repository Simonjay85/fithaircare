<?php
/**
 * Shared presentation helpers: contact details, breadcrumbs, policy links,
 * section headings and the three-step ritual cards.
 *
 * Contact details below are the ones already published on fithaircare.vn/lien-he/.
 * Change them here and every template (header menu, footer, contact page) follows.
 *
 * @package Fit_Haircare
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function fit_contact_details() {
	return apply_filters(
		'fit_contact_details',
		array(
			'phone'         => '0769 679 184',
			'phone_href'    => 'tel:+84769679184',
			'zalo'          => 'https://zalo.me/0769679184',
			'facebook'      => 'https://www.facebook.com/fithaircarevietnam',
			'facebook_name' => 'FIT Haircare Việt Nam',
			'instagram'     => 'https://www.instagram.com/fithaircare.vn',
			'instagram_name'=> '@fithaircare.vn',
			'address'       => '90/5 Yên Thế, phường Tân Sơn Hòa, TPHCM',
			'tax_id'        => '0315755766',
		)
	);
}

/**
 * Published policy pages only, so the footer never links to a draft or a 404.
 */
function fit_policy_links() {
	$slugs = array(
		'chinh-sach-bao-mat'    => 'Chính sách bảo mật',
		'bao-mat'               => 'Chính sách bảo mật',
		'giao-hang'             => 'Chính sách giao hàng',
		'chinh-sach-thanh-toan' => 'Chính sách thanh toán',
		'doi-tra'               => 'Chính sách đổi trả',
		'dieu-khoan'            => 'Điều khoản mua hàng',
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

/**
 * Breadcrumb trail. Items: array of array( label, url|null ).
 * Visual only; structured data stays with the SEO plugin.
 */
function fit_breadcrumbs( $items ) {
	if ( ! $items ) {
		return;
	}
	array_unshift( $items, array( 'Trang chủ', home_url( '/' ) ) );
	echo '<nav class="fit-breadcrumbs" aria-label="Đường dẫn"><ol>';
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

/**
 * Three-step ritual data, shared by the homepage and product pages.
 */
function fit_ritual_steps() {
	return array(
		'shampoo'     => array(
			'number' => '01',
			'step'   => 'Làm sạch',
			'name'   => 'Active Shampoo',
			'text'   => 'Làm ướt tóc, xoa dầu gội nhẹ nhàng rồi xả sạch.',
		),
		'conditioner' => array(
			'number' => '02',
			'step'   => 'Dưỡng thân tóc',
			'name'   => 'Active Conditioner',
			'text'   => 'Sau khi gội, thoa dầu xả lên thân và ngọn tóc rồi xả sạch.',
		),
		'serum'       => array(
			'number' => '03',
			'step'   => 'Bước serum',
			'name'   => 'Keep-Thick',
			'text'   => 'Dùng serum sau bước gội và xả theo hướng dẫn trên chai.',
		),
	);
}

function fit_ritual_cards( $heading_level = 'h3', $current = '' ) {
	$heading_level = in_array( $heading_level, array( 'h2', 'h3' ), true ) ? $heading_level : 'h3';
	echo '<div class="fit-ritual-grid">';
	foreach ( fit_ritual_steps() as $key => $step ) {
		$product = fit_catalog_product( $key );
		$url     = $product ? get_permalink( $product->get_id() ) : fit_shop_url();
		$name    = $product ? $product->get_name() : $step['name'];
		$classes = 'fit-ritual-card' . ( $current === $key ? ' is-current' : '' );
		?>
		<article class="<?php echo esc_attr( $classes ); ?>">
			<a class="fit-ritual-card__media" href="<?php echo esc_url( $url ); ?>" tabindex="-1" aria-hidden="true"><?php echo fit_plate( $key, true ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
			<div class="fit-ritual-card__body">
				<p class="fit-ritual-card__step"><span><?php echo esc_html( $step['number'] ); ?></span><?php echo esc_html( $step['step'] ); ?></p>
				<<?php echo $heading_level; // phpcs:ignore ?> class="fit-ritual-card__title"><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $name ); ?></a></<?php echo $heading_level; // phpcs:ignore ?>>
				<p class="fit-ritual-card__text"><?php echo esc_html( $step['text'] ); ?></p>
				<div class="fit-ritual-card__foot">
					<?php if ( $product && $product->get_price_html() ) : ?><span class="fit-price"><?php echo wp_kses_post( $product->get_price_html() ); ?></span><?php endif; ?>
					<?php if ( $current === $key ) : ?><span class="fit-chip">Đang xem</span><?php else : ?><a class="fit-text-link" href="<?php echo esc_url( $url ); ?>">Xem sản phẩm <?php echo fit_icon( 'arrow' ); // phpcs:ignore ?></a><?php endif; ?>
				</div>
			</div>
		</article>
		<?php
	}
	echo '</div>';
}

/**
 * Savings line derived from the product's own regular and sale prices.
 */
function fit_product_saving_text( $product ) {
	if ( ! $product || ! $product->is_on_sale() ) {
		return '';
	}
	if ( $product->is_type( 'variable' ) ) {
		$regular = (float) $product->get_variation_regular_price( 'min', true );
		$sale    = (float) $product->get_variation_sale_price( 'min', true );
	} else {
		$regular = (float) wc_get_price_to_display( $product, array( 'price' => $product->get_regular_price() ) );
		$sale    = (float) wc_get_price_to_display( $product, array( 'price' => $product->get_sale_price() ) );
	}
	if ( $regular <= 0 || $sale <= 0 || $sale >= $regular ) {
		return '';
	}
	return 'Tiết kiệm ' . wp_strip_all_tags( wc_price( $regular - $sale ) );
}

/**
 * "250 ml" / "2 × 250 ml" volume label for a catalog group.
 */
function fit_group_volume( $group_key ) {
	$counts = array( 'duo' => 2, 'trio' => 3 );
	return isset( $counts[ $group_key ] ) ? $counts[ $group_key ] . ' × 250 ml' : '250 ml';
}

/**
 * Scent names offered by a variable product ("Gừng · Trầm").
 */
function fit_product_scents( $product ) {
	if ( ! $product || ! $product->is_type( 'variable' ) ) {
		return '';
	}
	$names = array();
	foreach ( $product->get_variation_attributes() as $attribute => $values ) {
		foreach ( (array) $values as $value ) {
			$term = taxonomy_exists( $attribute ) ? get_term_by( 'slug', $value, $attribute ) : false;
			$label = $term ? $term->name : $value;
			$label = trim( preg_replace( '/\s*·.*$/u', '', (string) $label ) );
			if ( $label ) {
				$names[] = $label;
			}
		}
	}
	return implode( ' · ', array_unique( $names ) );
}

/**
 * Theme product photo for cart rows and the drawer (per-SKU art, never the collage).
 */
function fit_product_thumb( $product ) {
	if ( ! $product ) {
		return '';
	}
	$key = fit_product_group_key( $product );
	if ( $key ) {
		return fit_plate( $key );
	}
	return $product->get_image( 'woocommerce_thumbnail', array( 'loading' => 'lazy', 'decoding' => 'async' ) );
}
