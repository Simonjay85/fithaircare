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
			'name'   => 'Phyto Boost',
			'text'   => 'Dùng serum sau bước gội và xả theo hướng dẫn trên chai.',
		),
	);
}

/**
 * Science, actives, usage and INCI content for product pages.
 *
 * Source: FIT Haircare Catalogue 2027 (VI), Genstone Beauty — exclusive
 * FIT Haircare distributor in Vietnam. Study figures are attributed to
 * FIT's published research in the rendered source note.
 */
function fit_product_detail_data( $group_key ) {
	$actives = array(
		'shampoo'     => array(
			array( 'Vitamin B5 (Panthenol)', 'Làm tóc chắc khỏe và dày hơn.' ),
			array( 'Caffeine', 'Ngăn chặn DHT (dihydrotestosterone) và hỗ trợ giảm rụng tóc.' ),
			array( 'Seveov™ — chiết xuất rễ Maca', 'Hỗ trợ kích thích mọc tóc mới từ củ tóc.' ),
			array( 'Gừng (bản Gừng)', 'Kích thích tuần hoàn và sức khỏe da đầu.' ),
			array( 'Tinh dầu trầm hương — Oud (bản Trầm)', 'Kháng viêm, cải thiện tuần hoàn và hỗ trợ phục hồi.' ),
			array( 'OXY-FIT-10', 'Hệ thống cung cấp oxy — nuôi dưỡng tái tạo tế bào da đầu.' ),
		),
		'conditioner' => array(
			array( 'Hydrogenated Wheat Protein', 'Tăng độ bóng cho tóc.' ),
			array( 'Keratin Amino Acids', 'Tăng độ chắc của thân tóc.' ),
			array( 'Vitamin B5 (Panthenol)', 'Làm tóc dày và chắc khỏe hơn.' ),
			array( 'Seveov™ — chiết xuất rễ Maca', 'Hỗ trợ kích thích mọc tóc mới.' ),
			array( 'Caffeine', 'Ngăn chặn DHT và hỗ trợ giảm rụng tóc.' ),
			array( 'Gừng (bản Gừng)', 'Kích thích tuần hoàn và sức khỏe da đầu.' ),
			array( 'Tinh dầu trầm hương — Oud (bản Trầm)', 'Kháng viêm, cải thiện tuần hoàn và hỗ trợ phục hồi.' ),
			array( 'OXY-FIT-10', 'Hệ thống cung cấp oxy — nuôi dưỡng tái tạo tế bào da.' ),
		),
		'serum'       => array(
			array( 'Bioenergizer™ — Laminaria digitata', 'Làm dày tóc và hỗ trợ kích thích mọc tóc mới.' ),
			array( 'Pelvetia canaliculata', 'Làm tóc chắc khỏe.' ),
			array( 'Acetyl Tetrapeptide-3', 'Ngăn chặn DHT (dihydrotestosterone).' ),
			array( 'Collagen biển', 'Hỗ trợ giảm rụng tóc và tăng độ chắc khỏe.' ),
			array( 'Vitamin B5 (Panthenol)', 'Trong tổ hợp Bioenergizer™ — dưỡng ẩm và làm tóc trông dày hơn.' ),
			array( 'OXY-FIT-10', 'Hệ thống cung cấp oxy — nuôi dưỡng tái tạo tế bào da.' ),
		),
	);
	$inci_text = array(
		'shampoo'     => 'Aqua (Water), Disodium Lauryl Sulfosuccinate, Sodium Lauroamphohydroxypropylsulfonate, Cocamidopropyl Hydroxysultaine, Cocamide Mipa, Cocamidopropyl Betaine, Decyl Glucoside, Panthenol (Vitamin B5), Silicone Quaternium 8, Caffeine, Lepidium Meyenii Root Extract, Polyquaternium 7, Cocodimonium Hydroxypropyl Hydrolyzed Wheat Protein, Citric Acid, Sodium Chloride, Zingiber Officinale (Ginger) / Aquilaria Agallocha Stem Extract (Oud), Limonene, Linalool, Citral, Benzyl Alcohol, Dehydroacetic Acid.',
		'conditioner' => 'Aqua (Water), Cetearyl Alcohol, Cetrimonium Chloride, Behentrimonium Chloride, Glycerine, Glyceryl Stearate, Grape Seed Oil, Collagen Amino Acids, Keratin Amino Acids, Vitamin E Acetate, D Panthenol (Vitamin B5), Dimethicone, Caffeine, Lepidium Meyenii Root Extract, Silicone Quaternium 8, Croton Lechleri Resin Extract, Panax Ginseng Root Extract, Creatine, Citric Acid, Lactic Acid, Zingiber Officinale (Ginger) / Aquilaria Agallocha Stem Extract (Oud), Limonene, Linalool, Citral, Benzyl Alcohol, Dehydroacetic Acid.',
		'serum'       => 'Aqua (Water), Butylene Glycol, Dextran, Acetyl Tetrapeptide-3, Trifolium Pratense (Clover) Flower Extract, Polysorbate 20, Sucrose Laurate, Caffeine, Thiamin (Vitamin B1), Laminaria Digitata, Pelvetia Canaliculata, Collagen, Ginkgo, Sodium Benzoate, Potassium Sorbate.',
	);
	$usage_steps = array(
		'shampoo'     => array( 'Xoay nắp để mở/khóa.', 'Massage lên tóc ướt. Xả sạch và lặp lại.', 'Để đạt hiệu quả tối đa, dùng cùng FIT Active Conditioner.' ),
		'conditioner' => array( 'Xoay nắp để mở/khóa.', 'Massage lên tóc ẩm. Để 1–3 phút. Xả sạch.', 'Để đạt hiệu quả tối đa, dùng cùng FIT Active Shampoo.' ),
		'serum'       => array( 'Xoay nắp để mở/khóa.', 'Massage nhẹ nhàng lên da đầu.', 'Dùng sáng và tối.' ),
	);
	$part_titles = array(
		'shampoo'     => 'Active Shampoo',
		'conditioner' => 'Active Conditioner',
		'serum'       => 'Phyto Boost',
	);
	$seveov_block = array(
		'title'  => 'Seveov™ — chiết xuất rễ maca',
		'text'   => 'Sự phát triển của tóc bắt đầu ở củ tóc, nơi tín hiệu từ nhú bì kích thích tăng sinh tế bào keratinocyte — quá trình tạo ra sợi tóc mới. Seveov™ là chiết xuất rễ maca (Lepidium meyenii) từ dãy Andes, Peru, được nghiên cứu về khả năng hỗ trợ quá trình này đồng thời bảo vệ củ tóc. Trong một nghiên cứu thực nghiệm 8 ngày, mô bì được xử lý bằng chiết xuất rễ maca cho thấy mật độ collagen tăng so với mẫu đối chứng — collagen là nền cấu trúc quan trọng của da đầu khỏe mạnh.',
		'stats'  => array(
			array( '+93%', 'Tóc mọc so với mẫu đối chứng' ),
			array( '+169%', 'Tăng sinh tế bào ở củ tóc' ),
			array( '+36%', 'Tăng sinh tế bào ở bao bảo vệ' ),
		),
		'source' => 'Số liệu theo công bố của FIT từ các nghiên cứu phòng thí nghiệm trên Seveov™, so với mẫu không xử lý.',
	);
	$bio_block = array(
		'title'  => 'Bioenergizer™ — sức mạnh từ rong biển',
		'text'   => 'Phyto Boost dùng Bioenergizer™ — tổ hợp Pro-Vitamin B5 với hai chiết xuất rong biển nâu Laminaria digitata và Pelvetia canaliculata. Đây là những loài thực vật biển đã phát triển khả năng chống chịu đáng kinh ngạc trong môi trường khắc nghiệt: Pelvetia chịu được thời gian phơi ngoài không khí khi thủy triều xuống, trong khi Laminaria phát triển mạnh dưới nước trước những dòng hải lưu mạnh. Tổ hợp này giúp nuôi dưỡng da đầu, duy trì độ ẩm và hỗ trợ mái tóc chắc khỏe, đầy đặn hơn.',
		'stats'  => array(
			array( '+27%', 'Tốc độ mọc tóc' ),
			array( '+10%', 'Số sợi tóc' ),
		),
		'source' => 'Nghiên cứu 90 ngày trên 20 tình nguyện viên dùng serum chứa Laminaria digitata và Pelvetia canaliculata, đo bằng trichoscopy — theo công bố của FIT Anh Quốc.',
	);
	$shorts = array(
		'shampoo'     => 'Dầu gội hằng ngày với caffeine, Seveov™ maca và OXY-FIT-10 — làm sạch nhẹ nhàng, hỗ trợ tóc chắc khỏe, đầy đặn hơn. Chọn hương Gừng hoặc Trầm.',
		'conditioner' => 'Dầu xả giúp tóc mềm mượt, chắc khỏe và dày hơn với caffeine, Seveov™ maca và OXY-FIT-10. Chọn hương Gừng hoặc Trầm.',
		'serum'       => 'Serum da đầu Phyto Boost với Bioenergizer™ rong biển, collagen và OXY-FIT-10 — hỗ trợ giảm rụng, cho tóc đầy đặn hơn. Dùng sáng và tối.',
		'duo'         => 'Bộ gội + xả Active 250 ml với caffeine, Seveov™ maca và OXY-FIT-10. Chọn hương Gừng hoặc Trầm cho cả hai chai.',
		'trio'        => 'Bộ ba chăm sóc tóc FIT: dầu gội, dầu xả và serum Phyto Boost, mỗi chai 250 ml. Chọn hương Gừng hoặc Trầm cho dầu gội và dầu xả.',
	);
	$faqs = array(
		'shampoo'     => 'Dầu gội Active dùng hằng ngày được. Công thức thông minh tự điều chỉnh theo mọi loại tóc; để đạt hiệu quả tối đa, dùng cùng dầu xả Active và lặp lại bước gội mỗi lần.',
		'conditioner' => 'Dùng dầu xả sau mỗi lần gội: massage lên tóc ẩm, để 1–3 phút rồi xả sạch. Dùng cùng dầu gội Active để đạt hiệu quả tối đa.',
		'serum'       => 'Serum Phyto Boost dùng sáng và tối, massage nhẹ nhàng lên da đầu sau bước gội và xả. Serum là bước riêng, không thay thế dầu gội và dầu xả.',
		'duo'         => 'Bộ đôi gồm dầu gội và dầu xả Active, mỗi chai 250 ml, cùng một hương. Dùng hằng ngày theo hướng dẫn trên từng chai để đạt hiệu quả tối đa.',
		'trio'        => 'Bộ ba gồm dầu gội, dầu xả và serum Phyto Boost, mỗi chai 250 ml. Dầu gội dùng hằng ngày, serum dùng sáng và tối sau bước gội xả.',
	);
	$parts_map = array(
		'shampoo'     => array( 'shampoo' ),
		'conditioner' => array( 'conditioner' ),
		'serum'       => array( 'serum' ),
		'duo'         => array( 'shampoo', 'conditioner' ),
		'trio'        => array( 'shampoo', 'conditioner', 'serum' ),
	);
	$parts = isset( $parts_map[ $group_key ] ) ? $parts_map[ $group_key ] : array();
	$actives_out = array();
	$usage_out = array();
	$inci_out = array();
	foreach ( $parts as $part ) {
		$actives_out[] = array( 'title' => $part_titles[ $part ], 'items' => $actives[ $part ] );
		$usage_out[]   = array( 'title' => $part_titles[ $part ], 'steps' => $usage_steps[ $part ] );
		$inci_out[]    = array( 'title' => $part_titles[ $part ], 'text' => $inci_text[ $part ] );
	}
	$blocks = array();
	if ( in_array( 'shampoo', $parts, true ) || in_array( 'conditioner', $parts, true ) ) {
		$blocks[] = $seveov_block;
	}
	if ( in_array( 'serum', $parts, true ) ) {
		$blocks[] = $bio_block;
	}
	return array(
		'short'   => isset( $shorts[ $group_key ] ) ? $shorts[ $group_key ] : '',
		'faq'     => isset( $faqs[ $group_key ] ) ? $faqs[ $group_key ] : '',
		'blocks'  => $blocks,
		'actives' => $actives_out,
		'usage'   => $usage_out,
		'inci'    => $inci_out,
	);
}

/**
 * Flat shipping fee and free-shipping threshold from the WooCommerce
 * shipping zones. Falls back to the site's current rates.
 */
function fit_shipping_summary() {
	$fee = 30000;
	$free_over = 1000000;
	if ( class_exists( 'WC_Shipping_Zones' ) ) {
		foreach ( (array) WC_Shipping_Zones::get_zones() as $zone ) {
			$methods = isset( $zone['shipping_methods'] ) ? (array) $zone['shipping_methods'] : array();
			foreach ( $methods as $method ) {
				if ( ! is_object( $method ) ) {
					continue;
				}
				if ( 'flat_rate' === $method->id && isset( $method->cost ) && (float) $method->cost > 0 ) {
					$fee = (float) $method->cost;
				}
				if ( 'free_shipping' === $method->id && isset( $method->min_amount ) && (float) $method->min_amount > 0 ) {
					$free_over = (float) $method->min_amount;
				}
			}
		}
	}
	return array( 'fee' => $fee, 'free_over' => $free_over );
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
	$sku = $product->get_sku();
	$plates = array(
		'FIT-AS-G' => 'shampoo', 'FIT-AS-O' => 'shampoo-oud',
		'FIT-AC-G' => 'conditioner', 'FIT-AC-O' => 'conditioner-oud',
		'FIT-KT-250' => 'phyto', 'FIT-KT' => 'keep',
	);
	if ( isset( $plates[ $sku ] ) ) {
		return sprintf( '<img class="fit-cart-photo" src="%s" width="96" height="96" alt="%s">', esc_url( fit_asset_url( 'images/campaign/' . $plates[ $sku ] . '.webp' ) ), esc_attr( fit_vn_cart_label( $product ) ) );
	}
	if ( $product->get_image_id() ) {
		return $product->get_image( 'woocommerce_thumbnail', array( 'decoding' => 'async' ) );
	}
	$key = fit_product_group_key( $product );
	if ( $key ) {
		return fit_plate( $key );
	}
	return $product->get_image( 'woocommerce_thumbnail', array( 'loading' => 'lazy', 'decoding' => 'async' ) );
}
