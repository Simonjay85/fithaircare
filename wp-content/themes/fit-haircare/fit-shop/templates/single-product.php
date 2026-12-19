<?php
/**
 * Single product detail. Contract products (the FIT catalog) get the
 * FIT Shop layout; any other product falls back to WooCommerce's own
 * single-product template inside the shop container.
 * Price, stock, variations and add-to-cart always come from WooCommerce.
 *
 * @package Fit_Shop
 */

defined( 'ABSPATH' ) || exit;
require_once FIT_SHOP_DIR . 'inc/gallery.php';
require_once FIT_SHOP_DIR . 'inc/purchase-guide.php';
get_header();
$fit_shop_contact = fit_shop_contact_details();
?>
<main id="main-content" class="fs-main fs-product-page">
<?php
while ( have_posts() ) :
	the_post();
	global $product;
	if ( post_password_required() ) {
		echo '<div class="fs-container fs-section">' . get_the_password_form() . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		continue;
	}
	$fit_shop_key = fit_shop_product_group_key( $product );
	if ( ! $fit_shop_key ) {
		echo '<div class="fs-container fs-section">';
		wc_get_template_part( 'content', 'single-product' );
		echo '</div>';
		continue;
	}

	// WooCommerce-owned media first: featured image, gallery and each
	// variation's own image. Theme plates are fallback only, used when
	// WooCommerce has no image for this product/variation. Attachment
	// assignments are never changed here.
	$fit_shop_image_source = function ( $attachment_id ) {
		if ( ! $attachment_id || ! function_exists( 'wp_get_attachment_image_url' ) ) {
			return array();
		}
		$src = wp_get_attachment_image_url( $attachment_id, 'large' );
		if ( ! $src ) {
			$src = wp_get_attachment_image_url( $attachment_id, 'full' );
		}
		if ( ! $src ) {
			return array();
		}
		return array(
			'src'    => (string) $src,
			'full'   => (string) ( wp_get_attachment_image_url( $attachment_id, 'full' ) ?: $src ),
			'thumb'  => (string) ( wp_get_attachment_image_url( $attachment_id, 'woocommerce_thumbnail' ) ?: $src ),
			'srcset' => function_exists( 'wp_get_attachment_image_srcset' ) ? (string) wp_get_attachment_image_srcset( $attachment_id, 'large' ) : '',
			'sizes'  => function_exists( 'wp_get_attachment_image_sizes' ) ? (string) wp_get_attachment_image_sizes( $attachment_id, 'large' ) : '',
		);
	};
	$fit_shop_main_id      = method_exists( $product, 'get_image_id' ) ? (int) $product->get_image_id() : 0;
	$fit_shop_main_media   = $fit_shop_image_source( $fit_shop_main_id );
	$fit_shop_main_url     = ! empty( $fit_shop_main_media['src'] ) ? $fit_shop_main_media['src'] : fit_shop_product_image_url( $product, 'large' );
	$fit_shop_variation_media = array();
	$fit_shop_gallery_media = array();
	$fit_shop_add_gallery_media = function ( $media ) use ( &$fit_shop_gallery_media ) {
		if ( empty( $media['src'] ) ) {
			return;
		}
		foreach ( $fit_shop_gallery_media as $existing ) {
			if ( $existing['src'] === $media['src'] ) {
				return;
			}
		}
		$fit_shop_gallery_media[] = $media;
	};
	if ( $fit_shop_main_url ) {
		if ( empty( $fit_shop_main_media['src'] ) ) {
			$fit_shop_main_media = array( 'src' => $fit_shop_main_url, 'full' => $fit_shop_main_url, 'thumb' => $fit_shop_main_url, 'srcset' => '', 'sizes' => '' );
		}
		$fit_shop_add_gallery_media( $fit_shop_main_media );
	}
	if ( method_exists( $product, 'get_gallery_image_ids' ) && function_exists( 'wp_get_attachment_image_url' ) ) {
		foreach ( (array) $product->get_gallery_image_ids() as $fit_shop_attachment_id ) {
			$fit_shop_gallery_item = $fit_shop_image_source( (int) $fit_shop_attachment_id );
			$fit_shop_add_gallery_media( $fit_shop_gallery_item );
		}
	}
	if ( $product->is_type( 'variable' ) && method_exists( $product, 'get_available_variations' ) && function_exists( 'wc_get_product' ) ) {
		foreach ( (array) $product->get_available_variations() as $fit_shop_variation_row ) {
			$fit_shop_variation_id = isset( $fit_shop_variation_row['variation_id'] ) ? (int) $fit_shop_variation_row['variation_id'] : 0;
			$fit_shop_attributes   = isset( $fit_shop_variation_row['attributes'] ) && is_array( $fit_shop_variation_row['attributes'] ) ? $fit_shop_variation_row['attributes'] : array();
			$fit_shop_variation    = $fit_shop_variation_id ? wc_get_product( $fit_shop_variation_id ) : false;
			$fit_shop_media        = $fit_shop_variation ? $fit_shop_image_source( (int) $fit_shop_variation->get_image_id() ) : array();
			if ( empty( $fit_shop_media['src'] ) ) {
				continue;
			}
			$fit_shop_add_gallery_media( $fit_shop_media );
			foreach ( $fit_shop_attributes as $fit_shop_attribute_value ) {
				$fit_shop_variation_media[ (string) $fit_shop_attribute_value ] = $fit_shop_media;
			}
		}
	}
	// The campaign cutouts are editorial presentation assets. WooCommerce
	// remains responsible for the selected variation, price, stock and cart.
	$fit_shop_campaign_files = array(
		'serum' => 'phyto', 'keep-thick' => 'keep',
		'shampoo' => 'shampoo', 'conditioner' => 'conditioner',
		'duo' => 'shampoo', 'trio' => 'shampoo',
	);
	$fit_shop_sku = (string) $product->get_sku();
	$fit_shop_is_oud = (bool) preg_match( '/(?:-O|-OUD(?:-250)?)$/i', $fit_shop_sku );
	$fit_shop_scent_label = in_array( $fit_shop_key, array( 'shampoo', 'conditioner', 'duo', 'trio' ), true ) && ! $product->is_type( 'variable' )
		? ( $fit_shop_is_oud ? 'Trầm Hương' : 'Gừng' ) : '';
	$fit_shop_campaign_file = isset( $fit_shop_campaign_files[ $fit_shop_key ] ) ? $fit_shop_campaign_files[ $fit_shop_key ] : '';
	if ( $fit_shop_is_oud && in_array( $fit_shop_key, array( 'shampoo', 'conditioner', 'duo', 'trio' ), true ) ) {
		$fit_shop_campaign_file .= '-oud';
	}
	$fit_shop_campaign_src = $fit_shop_campaign_file ? fit_shop_theme_asset_url_if_exists( 'assets/images/campaign/' . $fit_shop_campaign_file . '.webp' ) : '';
	if ( $fit_shop_campaign_src ) {
		$fit_shop_campaign_media = array( 'src' => $fit_shop_campaign_src, 'full' => $fit_shop_campaign_src, 'thumb' => $fit_shop_campaign_src, 'srcset' => '', 'sizes' => '' );
		$fit_shop_campaign_media['alt'] = $product->get_name();
		$fit_shop_curated = $product->is_type( 'simple' ) ? fit_shop_gallery_set( $fit_shop_sku, $fit_shop_campaign_media ) : array();
		if ( $fit_shop_curated ) {
			$fit_shop_gallery_media = $fit_shop_curated;
		} else {
			array_unshift( $fit_shop_gallery_media, $fit_shop_campaign_media );
		}
		$fit_shop_main_media = $fit_shop_campaign_media;
		$fit_shop_main_url = $fit_shop_campaign_src;
		foreach ( $fit_shop_variation_media as $fit_shop_value => $fit_shop_existing_media ) {
			$fit_shop_oud = (bool) preg_match( '/oud|tram|trầm/i', $fit_shop_value );
			$fit_shop_variant_file = $fit_shop_campaign_file . ( $fit_shop_oud ? '-oud' : '' );
			$fit_shop_variant_src = fit_shop_theme_asset_url_if_exists( 'assets/images/campaign/' . $fit_shop_variant_file . '.webp' );
			if ( $fit_shop_variant_src ) {
				$fit_shop_variation_media[ $fit_shop_value ] = array( 'src' => $fit_shop_variant_src, 'full' => $fit_shop_variant_src );
			}
		}
	}
	$fit_shop_slides = array();
	if ( ! $fit_shop_gallery_media ) {
		foreach ( array( false, true ) as $fit_shop_lifestyle ) {
			$fit_shop_frame = fit_shop_plate_src( $fit_shop_key, $fit_shop_lifestyle );
			if ( $fit_shop_frame && ! in_array( $fit_shop_frame[0], $fit_shop_slides, true ) ) {
				$fit_shop_slides[] = $fit_shop_frame[0];
			}
		}
	}
	$fit_shop_has_thumbs = count( $fit_shop_gallery_media ) > 1 || ( ! $fit_shop_gallery_media && count( $fit_shop_slides ) > 1 );
	$fit_shop_variable   = $product->is_type( 'variable' );
	$fit_shop_saving     = fit_shop_product_saving_text( $product );
	$fit_shop_in_stock   = $product->is_in_stock();
	$fit_shop_ship       = fit_shop_shipping_summary();
	$fit_shop_parts      = array(
		'serum'       => array( 'serum' ),
		'keep-thick'  => array( 'serum' ),
		'shampoo'     => array( 'shampoo' ),
		'conditioner' => array( 'conditioner' ),
		'duo'         => array( 'shampoo', 'conditioner' ),
		'trio'        => array( 'shampoo', 'conditioner', 'serum' ),
	);
	$fit_shop_part_keys = isset( $fit_shop_parts[ $fit_shop_key ] ) ? $fit_shop_parts[ $fit_shop_key ] : array( $fit_shop_key );
	$fit_shop_detail    = function_exists( 'fit_product_detail_data' ) ? fit_product_detail_data( $fit_shop_key ) : array();
	$fit_shop_display_names = array(
		'serum'       => 'FIT Phyto Boost',
		'keep-thick'  => 'FIT Keep-Thick',
		'shampoo'     => 'Active Shampoo',
		'conditioner' => 'Active Conditioner',
		'duo'         => 'Bộ đôi Active Gội + Xả',
		'trio'        => 'Bộ ba chăm sóc tóc FIT',
	);
	$fit_shop_display_name = isset( $fit_shop_display_names[ $fit_shop_key ] ) ? $fit_shop_display_names[ $fit_shop_key ] : get_the_title();
	$fit_shop_content   = fit_shop_pdp_content( $fit_shop_key, $fit_shop_part_keys, is_array( $fit_shop_detail ) ? $fit_shop_detail : array() );
	// The 2027 catalogue distinguishes PhytoSpherix from the marine complex
	// in Keep-Thick. Avoid displaying the legacy shared serum INCI.
	if ( 'serum' === $fit_shop_key ) {
		$fit_shop_detail = array();
		$fit_shop_content['short_fallback'] = 'Serum tóc và da đầu Phyto Boost với PhytoSpherix™ (glycogen thực vật), collagen và hyaluronic acid theo catalogue FIT.';
		$fit_shop_content['highlights'] = array(
			array( 'icon' => 'drop', 'title' => 'Serum da đầu', 'text' => 'Massage nhẹ lên da đầu, dùng sáng và tối theo hướng dẫn.' ),
			array( 'icon' => 'leaf', 'title' => 'PhytoSpherix™', 'text' => 'Glycogen thực vật chiết xuất từ ngô ngọt.' ),
			array( 'icon' => 'check', 'title' => 'Collagen', 'text' => 'Thành phần được dùng để hỗ trợ độ chắc khỏe của tóc.' ),
			array( 'icon' => 'box', 'title' => 'Hyaluronic acid', 'text' => 'Thành phần dưỡng ẩm trong công thức công bố.' ),
		);
		$fit_shop_content['science']['title'] = 'Glycogen thực vật và chăm sóc da đầu.';
		$fit_shop_content['science']['lead'] = 'Catalogue FIT 2027 giới thiệu PhytoSpherix™, collagen, vitamin B5, gừng và hyaluronic acid trong công thức Phyto Boost.';
		$fit_shop_content['science']['cards'] = array(
			array( 'label' => 'Glycogen thực vật', 'title' => 'PhytoSpherix™', 'text' => 'Glycogen thực vật chiết xuất từ ngô ngọt, được FIT giới thiệu trong công thức chăm sóc da đầu.' ),
			array( 'label' => 'Thành phần', 'title' => 'Collagen', 'text' => 'Catalogue mô tả vai trò hỗ trợ độ chắc khỏe của tóc.' ),
			array( 'label' => 'Dưỡng ẩm', 'title' => 'Hyaluronic acid', 'text' => 'Được catalogue giới thiệu trong nhóm thành phần dưỡng ẩm cho da đầu.' ),
		);
	}
	if ( 'keep-thick' === $fit_shop_key ) {
		$fit_shop_content['short_fallback'] = 'Serum chăm sóc da đầu Keep-Thick với Bioenergizer™, peptide + cỏ ba lá và caffeine trong công thức công bố.';
		$fit_shop_content['usage_answer'] = 'Massage nhẹ nhàng lên da đầu, dùng sáng và tối theo hướng dẫn trên nhãn chai.';
		$fit_shop_content['routine']['steps'] = fit_shop_pdp_routine_steps( array( 'serum' ) );
		$fit_shop_content['highlights'] = array(
			array( 'icon' => 'drop', 'title' => 'Serum da đầu', 'text' => 'Thoa trực tiếp lên da đầu sau bước gội và xả.' ),
			array( 'icon' => 'leaf', 'title' => 'Bioenergizer™', 'text' => 'Tổ hợp chiết xuất rong biển trong công thức công bố.' ),
			array( 'icon' => 'check', 'title' => 'Peptide + cỏ ba lá', 'text' => 'Acetyl Tetrapeptide-3 và Trifolium pratense trong INCI.' ),
			array( 'icon' => 'box', 'title' => '250 ml', 'text' => 'Dùng sáng và tối theo hướng dẫn trên nhãn.' ),
		);
		$fit_shop_content['science']['lead'] = 'Các thành phần được trình bày theo tài liệu nguyên liệu. Nồng độ trong thành phẩm chưa được công bố.';
		$fit_shop_content['science']['title'] = 'Tổ hợp rong biển Bioenergizer™.';
		$fit_shop_content['science']['cards'] = array(
			array( 'label' => 'Tổ hợp rong biển', 'title' => 'Bioenergizer™', 'text' => 'Kết hợp Pro-Vitamin B5 với Laminaria digitata và Pelvetia canaliculata theo catalogue FIT.' ),
			array( 'label' => 'Thành phần', 'title' => 'Peptide + cỏ ba lá', 'text' => 'Acetyl Tetrapeptide-3 và Trifolium pratense xuất hiện trong INCI công bố.' ),
			array( 'label' => 'Thành phần', 'title' => 'Bạch quả', 'text' => 'Ginkgo có trong danh sách thành phần của Keep-Thick.' ),
		);
	}
	$fit_scent = $fit_shop_is_oud ? 'oudwood' : 'ginger';
	$fit_options = fit_purchase_choices( $product, $fit_shop_key, $fit_scent );
	$fit_scent_copy = $fit_shop_is_oud ? 'Hương gỗ trầm dịu, ấm và sâu.' : 'Hương gừng cay nhẹ, tươi ấm.';
	$fit_leads = array(
		'serum' => 'Dưỡng da đầu với PhytoSpherix™ từ ngô ngọt, collagen và axit hyaluronic. Dùng sau bước gội và xả.',
		'keep-thick' => 'Serum dành cho người quan tâm đến tóc thưa, với phức hợp rong biển Bioenergizer™ và chiết xuất bạch quả.',
		'shampoo' => 'Làm sạch tóc và da đầu với dầu gội Active. ' . $fit_scent_copy,
		'conditioner' => 'Làm mềm thân và ngọn tóc, giúp tóc dễ chải hơn sau khi gội. ' . $fit_scent_copy,
		'duo' => 'Hai bước cho mỗi lần gội. Bạn có một chai dầu gội và một chai dầu xả Active cùng hương.',
		'trio' => 'Dầu gội và dầu xả Active cùng hương, kèm serum Phyto Boost cho bước chăm sóc da đầu.',
	);
	$fit_shop_short = $fit_options ? $fit_leads[ $fit_shop_key ] : ( $fit_shop_content['short_fallback'] ?? $product->get_short_description() );
	$fit_shop_locale    = function_exists( 'determine_locale' ) ? determine_locale() : get_locale();
	$fit_shop_is_vi      = 0 === strcasecmp( substr( (string) $fit_shop_locale, 0, 2 ), 'vi' );
	$fit_shop_woo_label_fallback = static function ( $translation, $text, $domain ) use ( $fit_shop_is_vi ) {
		if ( ! $fit_shop_is_vi || 'woocommerce' !== $domain || $translation !== $text ) {
			return $translation;
		}
		$labels = array(
			'Add to cart'                => 'Thêm vào giỏ hàng',
			'Additional information'     => 'Thông tin bổ sung',
			'Description'                => 'Mô tả',
			'Product Details'            => 'Chi tiết sản phẩm',
			'Reviews'                    => 'Đánh giá',
			'Reviews (%d)'               => 'Đánh giá (%d)',
		);
		return isset( $labels[ $text ] ) ? $labels[ $text ] : $translation;
	};

	$fit_swap = null;
	if ( $fit_options ) {
		$fit_swap_key = $fit_shop_scent_label ? $fit_shop_key : ( 'serum' === $fit_shop_key ? 'keep-thick' : 'serum' );
		$fit_swap = fit_contract_variant( $fit_swap_key, $fit_shop_is_oud ? 'ginger' : ( $fit_shop_scent_label ? 'oudwood' : '' ) );
	}
	?>
<?php fit_native_cut( '+purchase' ); ?>
	<div class="fs-container">
		<?php
		$fit_crumb_title = $fit_shop_display_name;
		if ( $fit_shop_scent_label ) {
			$fit_crumb_title .= ' · ' . $fit_shop_scent_label;
		}
		fit_shop_breadcrumbs(
			array(
				array( 'Cửa hàng', fit_shop_url() ),
				array(
					fit_shop_product_category_label( $product, $fit_shop_key ),
					fit_shop_category_url( fit_shop_product_filter_key( $product, $fit_shop_key ) ),
				),
				array( $fit_crumb_title, null ),
			)
		);
		?>
		<?php do_action( 'woocommerce_before_single_product' ); ?>
		<article id="product-<?php the_ID(); ?>" <?php wc_product_class( 'fs-pdp', $product ); ?>>
<?php fit_native_cut( 'images' ); ?>
			<section class="fs-pdp__gallery" aria-label="Ảnh sản phẩm">
				<div class="fs-pdp__gallery-grid<?php echo $fit_shop_has_thumbs ? ' has-thumbs' : ''; ?>">
					<button type="button" class="fs-pdp__photo<?php echo $fit_shop_campaign_src ? ' is-campaign' : ''; ?>" data-fit-shop-zoom data-campaign-group="<?php echo esc_attr( $fit_shop_key ); ?>" data-campaign-scent="<?php echo $fit_shop_is_oud ? 'oud' : 'ginger'; ?>" aria-label="Phóng to ảnh">
						<?php if ( $fit_shop_main_url ) : ?>
							<img class="fs-plate fs-pdp__photo-img" src="<?php echo esc_url( $fit_shop_main_url ); ?>"<?php echo ! empty( $fit_shop_main_media['srcset'] ) ? ' srcset="' . esc_attr( $fit_shop_main_media['srcset'] ) . '"' : ''; ?><?php echo ! empty( $fit_shop_main_media['sizes'] ) ? ' sizes="' . esc_attr( $fit_shop_main_media['sizes'] ) . '"' : ''; ?> data-fit-shop-full-src="<?php echo esc_url( $fit_shop_main_media['full'] ); ?>" alt="<?php echo esc_attr( $product->get_name() ); ?>" loading="eager" decoding="async" fetchpriority="high">
						<?php else : ?>
							<?php echo fit_shop_plate( $fit_shop_key, false, true, 'fs-plate fs-pdp__photo-img' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<?php endif; ?>
						<span class="fs-pdp__zoom" aria-hidden="true"><?php echo fit_shop_icon( 'zoom' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					</button>
					<?php if ( count( $fit_shop_gallery_media ) > 1 ) : ?>
						<div class="fs-pdp__thumbs" role="group" aria-label="Thư viện ảnh sản phẩm">
							<?php foreach ( $fit_shop_gallery_media as $fit_shop_i => $fit_shop_gallery_item ) : ?>
								<button type="button"<?php if ( 0 === $fit_shop_i && $fit_shop_campaign_src ) : ?> class="is-campaign" data-campaign-group="<?php echo esc_attr( $fit_shop_key ); ?>" data-campaign-scent="<?php echo $fit_shop_is_oud ? 'oud' : 'ginger'; ?>"<?php endif; ?> data-fit-shop-thumb="<?php echo esc_url( $fit_shop_gallery_item['src'] ); ?>" data-fit-shop-src="<?php echo esc_url( $fit_shop_gallery_item['src'] ); ?>" data-fit-shop-full-src="<?php echo esc_url( $fit_shop_gallery_item['full'] ); ?>" data-photo-alt="<?php echo esc_attr( $fit_shop_gallery_item['alt'] ?? $product->get_name() ); ?>" data-fit-shop-srcset="<?php echo esc_attr( $fit_shop_gallery_item['srcset'] ); ?>" data-fit-shop-sizes="<?php echo esc_attr( $fit_shop_gallery_item['sizes'] ); ?>" aria-pressed="<?php echo $fit_shop_i ? 'false' : 'true'; ?>" aria-label="<?php echo esc_attr( 'Xem ảnh ' . ( $fit_shop_i + 1 ) . ' · ' . ( $fit_shop_gallery_item['alt'] ?? $product->get_name() ) ); ?>"><img class="fs-plate" src="<?php echo esc_url( $fit_shop_gallery_item['thumb'] ); ?>" alt="" loading="eager" decoding="async"></button>
							<?php endforeach; ?>
						</div>
					<?php elseif ( count( $fit_shop_slides ) > 1 ) : ?>
						<div class="fs-pdp__thumbs" role="group" aria-label="Thư viện ảnh sản phẩm">
							<?php foreach ( $fit_shop_slides as $fit_shop_i => $fit_shop_src ) : ?>
								<button type="button" data-fit-shop-thumb="<?php echo esc_url( fit_shop_asset_url( 'images/' . $fit_shop_src ) ); ?>" aria-pressed="<?php echo $fit_shop_i ? 'false' : 'true'; ?>" aria-label="Xem ảnh <?php echo esc_attr( (string) ( $fit_shop_i + 1 ) ); ?>"><img class="fs-plate" src="<?php echo esc_url( fit_shop_asset_url( 'images/' . $fit_shop_src ) ); ?>" alt="" loading="eager" decoding="async"></button>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>
				<?php if ( $fit_shop_has_thumbs ) : ?>
					<div class="fs-gallery-nav">
						<button type="button" data-gallery-move="-1" aria-label="Ảnh trước">←</button>
						<span data-gallery-count aria-live="polite">1 / <?php echo count( $fit_shop_gallery_media ?: $fit_shop_slides ); ?></span>
						<button type="button" data-gallery-move="1" aria-label="Ảnh tiếp theo">→</button>
					</div>
				<?php endif; ?>
				<dialog class="fs-pdp__zoom-dialog" data-fit-shop-zoom-dialog data-campaign-group="<?php echo esc_attr( $fit_shop_key ); ?>" data-campaign-scent="<?php echo $fit_shop_is_oud ? 'oud' : 'ginger'; ?>" aria-label="Ảnh phóng to">
					<button type="button" data-fit-shop-zoom-close aria-label="Đóng"><?php echo fit_shop_icon( 'close' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
					<img alt="" data-fit-shop-zoom-img>
					<span class="fs-zoom-count" data-gallery-count></span>
					<button type="button" data-slide="-1" aria-label="Ảnh trước">‹</button>
					<button type="button" data-slide="1" aria-label="Ảnh tiếp theo">›</button>
				</dialog>
			</section>

<?php fit_native_cut( 'order' ); ?>
			<section class="fs-pdp__info" id="fit-buy" tabindex="-1">
				<p class="fs-pdp__meta"><?php echo esc_html( fit_shop_product_category_label( $product, $fit_shop_key ) . ' · ' . fit_shop_group_volume( $fit_shop_key ) ); ?></p>
				<h1 class="product_title"><?php echo esc_html( $fit_shop_display_name ); ?></h1>
				<div class="fs-pdp__price fs-price">
					<?php echo wp_kses_post( $product->get_price_html() ); ?>
					<?php if ( $fit_shop_saving ) : ?><span class="fs-badge"><?php echo esc_html( $fit_shop_saving ); ?></span><?php endif; ?>
				</div>
				<?php if ( $product->get_review_count() > 0 ) : ?>
					<a class="fs-pdp__rating" href="#reviews"><?php echo esc_html( wc_format_decimal( $product->get_average_rating(), 1 ) . ' / 5 · ' . $product->get_review_count() . ' đánh giá' ); ?></a>
				<?php endif; ?>
				<?php if ( ! empty( $fit_options[ $fit_shop_key ]['saving'] ) ) : ?>
					<a class="fit-saving" href="#chon-fit">Tiết kiệm <?php echo wp_kses_post( wc_price( $fit_options[ $fit_shop_key ]['saving'] ) ); ?> so với mua lẻ →</a>
				<?php endif; ?>
				<div class="fs-pdp__desc"><?php echo wp_kses_post( wpautop( $fit_shop_short ) ); ?></div>
				<?php if ( $fit_swap && $fit_swap->is_type( 'simple' ) && 'publish' === $fit_swap->get_status() && $fit_swap->is_visible() ) : ?>
					<div class="fit-pick">
						<div><strong><?php echo $fit_shop_scent_label ? 'Chọn hương' : 'Chọn serum'; ?></strong>
						<a href="<?php echo $fit_shop_scent_label ? esc_url( home_url( '/so-sanh/' ) ) : '#chon-fit'; ?>">So sánh →</a></div>
						<nav aria-label="<?php echo $fit_shop_scent_label ? 'Chọn hương' : 'Chọn serum'; ?>">
							<?php
							$fit_labels = $fit_shop_scent_label ? array( 'Gừng', 'Trầm Hương' ) : array( 'Phyto Boost', 'Keep-Thick' );
							$fit_selected = $fit_shop_is_oud || 'keep-thick' === $fit_shop_key ? 1 : 0;
							foreach ( $fit_labels as $index => $label ) :
								if ( $index === $fit_selected ) :
									?>
									<span aria-current="page">✓ <?php echo esc_html( $label ); ?></span>
								<?php else : ?>
									<a href="<?php echo esc_url( get_permalink( $fit_swap->get_id() ) ); ?>"><?php echo esc_html( $label ); ?></a>
								<?php endif; ?>
							<?php endforeach; ?>
						</nav>
					</div>
				<?php elseif ( $fit_shop_scent_label ) : ?>
					<p class="fs-pdp__scent-label"><?php echo esc_html( $fit_shop_scent_label ); ?></p>
				<?php endif; ?>
				<?php if ( $fit_shop_variable ) : ?>
					<div class="fs-pdp__choices">
						<p class="fs-pdp__choices-head"><span>Chọn hương</span></p>
						<div class="fs-scent-options" role="radiogroup" aria-label="Chọn hương" data-fit-shop-scent-options data-fit-shop-variation-images="<?php echo esc_attr( wp_json_encode( $fit_shop_variation_media ) ); ?>"></div>
						<p class="fs-pdp__scent-note" data-fit-shop-scent-note role="status" aria-live="polite"></p>
					</div>
				<?php endif; ?>

				<div class="fs-pdp__cart" data-fit-shop-cart-area>
					<?php
					// Add a Vietnamese fallback only when WooCommerce has no translation for the string.
					add_filter( 'gettext_woocommerce', $fit_shop_woo_label_fallback, 20, 3 );
					woocommerce_template_single_add_to_cart();
					remove_filter( 'gettext_woocommerce', $fit_shop_woo_label_fallback, 20 );
					?>
					<p class="fs-stock-note" data-fit-shop-stock-note role="status" aria-live="polite"<?php echo $fit_shop_in_stock ? ' hidden' : ''; ?>>
						<?php if ( ! $fit_shop_in_stock ) : ?>Sản phẩm đang tạm hết hàng. <a href="<?php echo esc_url( $fit_shop_contact['zalo'] ); ?>" target="_blank" rel="noopener">Nhắn FIT qua Zalo</a> để được báo khi có hàng.<?php endif; ?>
					</p>
				</div>
				<?php if ( $fit_options && 'VND' === get_woocommerce_currency() ) : ?>
					<output class="fit-subtotal" data-unit="<?php echo esc_attr( $fit_options[ $fit_shop_key ]['price'] ); ?>" hidden></output>
				<?php endif; ?>
				<p class="fs-pdp__sku" data-fit-shop-sku>Mã sản phẩm · <?php echo esc_html( $product->get_sku() ); ?></p>
				<nav class="fit-jumps" aria-label="Tìm hiểu sản phẩm">
					<?php if ( count( $fit_options ) > 1 ) : ?><a href="#chon-fit"><?php echo $fit_shop_scent_label ? 'Mua lẻ hay bộ?' : 'So sánh serum'; ?></a><?php endif; ?>
					<?php if ( ! empty( $fit_shop_content['routine'] ) ) : ?><a href="#fit-use">Cách dùng</a><?php endif; ?>
					<?php if ( ! empty( $fit_shop_content['science'] ) ) : ?><a href="#fit-formula">Thành phần</a><?php endif; ?>
					<a href="#pdp-faq">Hỏi đáp</a>
				</nav>
			</section>

<?php fit_native_cut( 'support' ); ?>
			<div class="fit-order-info" role="group" aria-label="Giao hàng và hỗ trợ">
				<div class="fit-order-row">
					<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 17V5h12v12H9m-7 0h2m10-9h4l4 5v4h-2m-6 0h2m-2-4h8"/><circle cx="6.5" cy="17.5" r="2.25"/><circle cx="18" cy="17.5" r="2.25"/></svg>
					<div>
						<strong>Giao hàng toàn quốc</strong>
						<p>Phí giao hàng <span><?php echo wp_kses_post( wc_price( $fit_shop_ship['fee'] ) ); ?></span></p>
						<p>Miễn phí từ <span><?php echo wp_kses_post( wc_price( $fit_shop_ship['free_over'] ) ); ?></span></p>
					</div>
				</div>
				<div class="fit-order-row fit-order-support">
					<?php echo fit_shop_icon( 'chat' ); ?>
					<div>
						<strong>Tư vấn sản phẩm</strong>
						<a class="fit-order-phone" href="<?php echo esc_url( $fit_shop_contact['phone_href'] ); ?>"><?php echo esc_html( $fit_shop_contact['phone'] ); ?></a>
					</div>
					<a class="fit-order-zalo" href="<?php echo esc_url( $fit_shop_contact['zalo'] ); ?>" target="_blank" rel="noopener">Nhắn Zalo <span aria-hidden="true">↗</span></a>
				</div>
				<div class="fit-order-row">
					<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2 3.5 5.5V11c0 5.2 3.5 8.8 8.5 11 5-2.2 8.5-5.8 8.5-11V5.5Z"/><path d="m8 11.5 2.7 2.7 5.5-5.6"/></svg>
					<div>
						<strong>Công ty Genstone Beauty</strong>
						<p>Nhập khẩu và phân phối độc quyền tại Việt Nam</p>
					</div>
				</div>
			</div>

			<?php if ( ! empty( $fit_shop_content['highlights'] ) ) : ?>
<?php fit_native_cut( 'benefits' ); ?>
				<section class="fit-feature-summary" aria-labelledby="fs-pdp-highlights-title">
					<h2 id="fs-pdp-highlights-title">Điểm nổi bật</h2>
					<ul class="fs-pdp-highlights__grid">
						<?php foreach ( $fit_shop_content['highlights'] as $fit_shop_highlight ) : ?>
							<li class="fs-pdp-highlight">
								<span class="fs-pdp-highlight__icon" aria-hidden="true"><?php echo fit_shop_icon( isset( $fit_shop_highlight['icon'] ) ? $fit_shop_highlight['icon'] : 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
								<h3><?php echo esc_html( $fit_shop_highlight['title'] ); ?></h3>
								<p><?php echo esc_html( $fit_shop_highlight['text'] ); ?></p>
							</li>
						<?php endforeach; ?>
					</ul>
				</section>
			<?php endif; ?>
<?php fit_native_cut( '-purchase' ); ?>
		</article>
	</div>

<?php fit_native_cut( 'compare' ); ?>
	<?php if ( count( $fit_options ) > 1 ) { require FIT_SHOP_DIR . 'template-parts/purchase-guide.php'; } ?>

	<?php if ( ! empty( $fit_shop_content['science'] ) ) : ?>
		<?php
		$fit_shop_science = $fit_shop_content['science'];
		$fit_textures = array(
			'serum' => 'serum', 'keep-thick' => 'marine', 'conditioner' => 'cream',
			'shampoo' => 'lather', 'duo' => $fit_shop_is_oud ? 'oud' : 'ginger',
			'trio' => $fit_shop_is_oud ? 'oud' : 'ginger',
		);
		if ( isset( $fit_textures[ $fit_shop_key ] ) ) {
			$fit_shop_science['media'] = get_template_directory_uri() . '/assets/images/product-gallery/' . $fit_textures[ $fit_shop_key ] . '.webp';
			$fit_shop_science['media_alt'] = '';
		}
		?>
<?php fit_native_cut( 'science' ); ?>
		<section id="fit-formula" class="fs-section fs-pdp-science" aria-labelledby="fs-pdp-science-title">
			<div class="fs-container">
				<div class="fs-pdp-science__intro">
					<div class="fs-pdp-section-head">
						<p class="fs-pdp-kicker"><?php echo esc_html( $fit_shop_science['kicker'] ); ?></p>
						<h2 id="fs-pdp-science-title"><?php echo esc_html( $fit_shop_science['title'] ); ?></h2>
						<p><?php echo esc_html( $fit_shop_science['lead'] ); ?></p>
					</div>
					<?php if ( ! empty( $fit_shop_science['media'] ) ) : ?>
						<div class="fs-pdp-science__media">
							<img src="<?php echo esc_url( $fit_shop_science['media'] ); ?>" alt="<?php echo esc_attr( $fit_shop_science['media_alt'] ); ?>" loading="lazy" decoding="async">
						</div>
					<?php endif; ?>
				</div>
				<?php if ( ! empty( $fit_shop_science['cards'] ) ) : ?>
					<div class="fs-pdp-science__cards">
						<?php foreach ( $fit_shop_science['cards'] as $fit_shop_card ) : ?>
							<details class="fs-pdp-evidence-card">
								<summary>
								<span class="fs-pdp-evidence-card__label"><?php echo esc_html( $fit_shop_card['label'] ); ?></span>
								<strong><?php echo esc_html( $fit_shop_card['title'] ); ?></strong>
								</summary>
								<?php if ( ! empty( $fit_shop_card['inci'] ) ) : ?><p class="fs-pdp-evidence-card__inci"><?php echo esc_html( $fit_shop_card['inci'] ); ?></p><?php endif; ?>
								<p><?php echo esc_html( $fit_shop_card['text'] ); ?></p>
								<?php if ( ! empty( $fit_shop_card['note'] ) ) : ?><p class="fs-pdp-evidence-card__note"><?php echo esc_html( $fit_shop_card['note'] ); ?></p><?php endif; ?>
								<?php if ( ! empty( $fit_shop_card['url'] ) ) : ?>
									<a class="fs-text-link" href="<?php echo esc_url( $fit_shop_card['url'] ); ?>" target="_blank" rel="noopener">Nguồn: <?php echo esc_html( $fit_shop_card['source'] ?: 'nghiên cứu' ); ?> <?php echo fit_shop_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
								<?php endif; ?>
							</details>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( ! empty( $fit_shop_content['routine'] ) ) : ?>
		<?php $fit_shop_routine = $fit_shop_content['routine']; ?>
<?php fit_native_cut( 'routine' ); ?>
		<section id="fit-use" class="fs-section fs-pdp-routine" aria-labelledby="fs-pdp-routine-title">
			<div class="fs-container fs-pdp-routine__grid">
				<div class="fs-pdp-routine__media" aria-hidden="true">
					<?php if ( ! empty( $fit_shop_routine['media_main'] ) ) : ?>
						<img class="fs-pdp-routine__img" src="<?php echo esc_url( $fit_shop_routine['media_main'] ); ?>" alt="" loading="lazy" decoding="async">
					<?php endif; ?>
					<?php if ( ! empty( $fit_shop_routine['media_texture'] ) ) : ?>
						<img class="fs-pdp-routine__texture" src="<?php echo esc_url( $fit_shop_routine['media_texture'] ); ?>" alt="" loading="lazy" decoding="async">
					<?php endif; ?>
				</div>
				<div class="fs-pdp-routine__content">
					<header class="fs-pdp-section-head">
						<p class="fs-pdp-kicker"><?php echo esc_html( $fit_shop_routine['kicker'] ); ?></p>
						<h2 id="fs-pdp-routine-title"><?php echo esc_html( 'Cách dùng ' . $fit_shop_display_name ); ?></h2>
						<p><?php echo esc_html( $fit_shop_routine['lead'] ); ?></p>
					</header>
					<ol class="fs-pdp-routine__steps">
						<?php foreach ( $fit_shop_routine['steps'] as $fit_shop_step_i => $fit_shop_step ) : ?>
							<li>
								<span class="fs-pdp-routine__number" aria-hidden="true"><?php echo esc_html( str_pad( (string) ( $fit_shop_step_i + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
								<div>
									<?php
									$step_photos = array(
										'serum' => array( 'pump', 'massage-square', 'ritual-man' ),
										'keep-thick' => array( 'pump', 'massage-square', 'ritual-man' ),
										'shampoo' => array( 'fine', 'scalp', 'dry' ),
										'conditioner' => array( 'pump', 'massage-square', 'fine' ),
										'duo' => array( 'scalp', 'fine' ),
										'trio' => array( 'scalp', 'fine', 'massage-square' ),
									);
									$photo = $step_photos[ $fit_shop_key ][ $fit_shop_step_i ] ?? 'ritual-man';
									?>
									<img class="fs-pdp-routine__illustration" src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/campaign/' . $photo . '.webp' ); ?>" alt="" loading="lazy">
									<p class="fs-pdp-routine__label"><?php echo esc_html( $fit_shop_step['label'] ); ?></p>
									<h3><?php echo esc_html( $fit_shop_step['title'] ); ?></h3>
									<p><?php echo esc_html( $fit_shop_step['text'] ); ?></p>
								</div>
							</li>
						<?php endforeach; ?>
					</ol>
				</div>
			</div>
		</section>
	<?php endif; ?>

<?php fit_native_cut( 'faq' ); ?>
	<section class="fs-section fs-pdp-faq" id="pdp-faq" aria-labelledby="fs-pdp-faq-title">
		<div class="fs-container fs-pdp-faq__container">
			<header class="fs-pdp-section-head fs-pdp-section-head--center">
				<p class="fs-pdp-kicker">Câu hỏi thường gặp</p>
				<h2 id="fs-pdp-faq-title">Giải đáp về <?php echo esc_html( $fit_shop_display_name ); ?></h2>
			</header>
			<div class="fs-accordion fs-pdp-faq__accordion">
				<details open>
					<summary>Sản phẩm này nên dùng như thế nào? <?php echo fit_shop_icon( 'plus' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></summary>
					<div class="fs-accordion__content">
						<p><?php echo esc_html( isset( $fit_shop_content['usage_answer'] ) ? $fit_shop_content['usage_answer'] : $fit_shop_content['routine']['lead'] ); ?></p>
						<p>Đọc hướng dẫn trên nhãn chai để xác định cách thoa, lượng dùng và tần suất chính xác cho từng sản phẩm.</p>
					</div>
				</details>
				<?php if ( ! empty( $fit_shop_detail['inci'] ) && is_array( $fit_shop_detail['inci'] ) ) : ?>
					<details>
						<summary>Thành phần INCI đầy đủ <?php echo fit_shop_icon( 'plus' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></summary>
						<div class="fs-accordion__content">
							<?php foreach ( $fit_shop_detail['inci'] as $fit_shop_inci ) : ?>
								<p><strong><?php echo esc_html( $fit_shop_inci['title'] ); ?></strong></p>
								<p class="fs-pdp-faq__inci"><?php echo esc_html( $fit_shop_inci['text'] ); ?></p>
							<?php endforeach; ?>
						</div>
					</details>
				<?php endif; ?>
				<?php if ( $fit_shop_variable ) : ?>
					<details>
						<summary>Gừng hay Trầm khác nhau thế nào? <?php echo fit_shop_icon( 'plus' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></summary>
						<div class="fs-accordion__content">
							<p>Hương Gừng cay ấm. Trầm Hương mang mùi gỗ dịu và sâu.<?php echo count( $fit_shop_part_keys ) > 1 ? ' Dầu gội và dầu xả trong bộ cùng một hương.' : ''; ?> Hai hương dùng cùng công thức chăm sóc; hương chỉ khác ở tinh dầu tạo mùi.</p>
						</div>
					</details>
				<?php endif; ?>
				<details>
					<summary>Nghiên cứu thành phần có đồng nghĩa sản phẩm hiệu quả không? <?php echo fit_shop_icon( 'plus' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></summary>
					<div class="fs-accordion__content">
						<p>Không. Nghiên cứu trên một chất riêng lẻ chỉ cho biết chất đó đã được kiểm tra trong điều kiện nào. Hiệu quả của thành phẩm còn phụ thuộc nồng độ, công thức nền, cách dùng và đặc điểm da đầu của từng người. Vì FIT chưa công bố nồng độ từng hoạt chất, trang này không quy kết quả nghiên cứu thành cam kết hiệu quả của sản phẩm.</p>
					</div>
				</details>
				<details>
					<summary>Hỗ trợ trước khi đặt hàng <?php echo fit_shop_icon( 'plus' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></summary>
					<div class="fs-accordion__content">
						<p>Kiểm tra hương, dung tích và giá trước khi thêm vào giỏ. Nếu cần hỏi về giao hàng, đổi trả hoặc cách dùng, <a href="<?php echo esc_url( fit_shop_page_url( 'lien-he' ) ); ?>">liên hệ FIT</a>.</p>
						<?php $fit_shop_policies = fit_shop_policy_links(); ?>
						<?php if ( $fit_shop_policies ) : ?>
							<ul><?php foreach ( $fit_shop_policies as $fit_shop_policy_url => $fit_shop_policy_title ) : ?><li><a href="<?php echo esc_url( $fit_shop_policy_url ); ?>"><?php echo esc_html( $fit_shop_policy_title ); ?></a></li><?php endforeach; ?></ul>
						<?php endif; ?>
					</div>
				</details>
			</div>
		</div>
	</section>


	<?php
	$fit_shop_related_ids = array();
	foreach ( fit_shop_catalog_groups() as $fit_shop_group_key => $fit_shop_group ) {
		if ( $fit_shop_group_key !== $fit_shop_key && ! empty( $fit_shop_group['product'] ) ) {
			$companion = $fit_shop_group['product'];
			if ( $fit_shop_scent_label && in_array( $fit_shop_group_key, array( 'shampoo', 'conditioner', 'duo', 'trio' ), true ) && $fit_options ) {
				if ( ! isset( $fit_options[ $fit_shop_group_key ] ) ) {
					continue;
				}
				$companion = $fit_options[ $fit_shop_group_key ]['product'];
			}
			$fit_shop_related_ids[] = (int) $companion->get_id();
		}
	}
	if ( $fit_shop_related_ids ) {
		?>
<?php fit_native_cut( 'related' ); ?>
		<section class="fs-section fs-pdp__related" aria-label="Sản phẩm kết hợp">
			<div class="fs-container">
				<?php
				echo fit_shop_render_products_block( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					array(
						'heading'         => 'Khám phá thêm từ FIT',
						'source'          => 'manual',
						'products'        => array_slice( $fit_shop_related_ids, 0, 4 ),
						'columns'         => 4,
						'limit'           => 4,
						'showViewAll'     => false,
						'showDescription' => false,
						'compactCombos'   => true,
					)
				);
				?>
			</div>
		</section>
		<?php
	}
	?>

<?php fit_native_cut( 'reviews' ); ?>
	<section class="fs-section fs-pdp__tabs" aria-label="Thông tin sản phẩm">
		<div class="fs-container">
			<?php
			$fit_shop_attribute_label_fallback = static function ( $label, $attribute_name, $attribute_product = null ) use ( $fit_shop_is_vi ) {
				$attribute = preg_replace( '/^pa_/', '', strtolower( (string) $attribute_name ) );
				$visible_label = strtolower( trim( wp_strip_all_tags( (string) $label ) ) );
				if ( $fit_shop_is_vi && 'dong' === $attribute && in_array( $visible_label, array( 'dong', 'dòng' ), true ) ) {
					return 'Hương';
				}
				return $label;
			};
			// Display a contextual label for pa_dong without renaming WooCommerce's attribute or terms.
			$fit_shop_drop_description_tab = static function ( $tabs ) {
				unset( $tabs['description'] );
				return $tabs;
			};
			add_filter( 'woocommerce_product_tabs', $fit_shop_drop_description_tab, 20 );
			add_filter( 'woocommerce_attribute_label', $fit_shop_attribute_label_fallback, 20, 3 );
			add_filter( 'gettext_woocommerce', $fit_shop_woo_label_fallback, 20, 3 );
			woocommerce_output_product_data_tabs();
			remove_filter( 'woocommerce_product_tabs', $fit_shop_drop_description_tab, 20 );
			remove_filter( 'gettext_woocommerce', $fit_shop_woo_label_fallback, 20 );
			remove_filter( 'woocommerce_attribute_label', $fit_shop_attribute_label_fallback, 20 );
			?>
		</div>
	</section>

<?php fit_native_cut( 'bar' ); ?>
	<div class="fs-buybar" data-fit-shop-buybar hidden>
		<div class="fs-buybar__info"><strong><?php echo esc_html( isset( $guide_titles[ $fit_shop_key ] ) && $fit_shop_scent_label ? $guide_titles[ $fit_shop_key ] . ' · ' . $fit_shop_scent_label : $fit_shop_display_name ); ?></strong><span class="fs-price"><?php echo wp_kses_post( $product->get_price_html() ); ?></span></div>
		<a class="fs-buybar__zalo" href="<?php echo esc_url( $fit_shop_contact['zalo'] ); ?>">Zalo</a>
		<button type="button" class="fs-button fs-buybar__action" data-fit-shop-buybar-action<?php echo $fit_shop_in_stock ? '' : ' disabled'; ?>><?php echo $fit_shop_in_stock ? ( $fit_shop_variable ? 'Chọn hương' : 'Thêm vào giỏ' ) : 'Tạm hết hàng'; ?></button>
	</div>
	<?php do_action( 'woocommerce_after_single_product' ); ?>
<?php endwhile; ?>
</main>
<?php get_footer(); ?>
