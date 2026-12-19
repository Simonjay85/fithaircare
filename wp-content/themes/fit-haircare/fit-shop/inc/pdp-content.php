<?php
/**
 * Editorial content model for the redesigned product detail page.
 *
 * The PDP may explain what is in the formula and how to use it, but it must
 * not turn ingredient-level research into product-level promises. Formula,
 * usage and INCI text come from the lead theme's product detail data; evidence
 * cards come from the fit-pages ingredient evidence library when available.
 *
 * @package Fit_Shop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// fit-pages normally loads before fit-shop in the lead theme. This fallback
// keeps the isolated fixture and standalone module checks honest without
// making fit-pages a hard dependency of the commerce module.
if ( ! function_exists( 'fit_ingredient' ) ) {
	$fit_shop_ingredient_data = dirname( untrailingslashit( FIT_SHOP_DIR ) ) . '/fit-pages/inc/fit-ingredients-data.php';
	if ( file_exists( $fit_shop_ingredient_data ) ) {
		require_once $fit_shop_ingredient_data;
	}
}

if ( ! function_exists( 'fit_shop_theme_asset_url' ) ) {
	/** URL for an asset in the active fit-haircare theme. */
	function fit_shop_theme_asset_url( $path ) {
		return trailingslashit( get_template_directory_uri() ) . ltrim( (string) $path, '/' );
	}
}

if ( ! function_exists( 'fit_shop_theme_asset_url_if_exists' ) ) {
	/** Asset URL only when the file exists inside the active theme. */
	function fit_shop_theme_asset_url_if_exists( $path ) {
		$path = ltrim( (string) $path, '/' );
		$file = trailingslashit( get_template_directory() ) . $path;
		return file_exists( $file ) ? fit_shop_theme_asset_url( $path ) : '';
	}
}

if ( ! function_exists( 'fit_shop_pdp_routine_steps' ) ) {
	/**
	 * Condense the brand usage instructions into a readable routine. Bundles
	 * become stage-based steps instead of repeating cap instructions.
	 *
	 * @param array<int,string> $part_keys Product parts.
	 * @return array<int,array<string,string>>
	 */
	function fit_shop_pdp_routine_steps( $part_keys ) {
		$part_keys = array_values( (array) $part_keys );
		if ( count( $part_keys ) > 1 ) {
			$steps = array();
			if ( in_array( 'shampoo', $part_keys, true ) ) {
				$steps[] = array(
					'label' => 'Active Shampoo',
					'title' => 'Làm sạch',
					'text'  => 'Massage lên tóc ướt, xả sạch và lặp lại khi cần theo hướng dẫn trên nhãn.',
				);
			}
			if ( in_array( 'conditioner', $part_keys, true ) ) {
				$steps[] = array(
					'label' => 'Active Conditioner',
					'title' => 'Dưỡng sau gội',
					'text'  => 'Massage lên tóc ẩm, để 1–3 phút rồi xả sạch.',
				);
			}
			if ( in_array( 'serum', $part_keys, true ) ) {
				$steps[] = array(
					'label' => 'Phyto Boost',
					'title' => 'Serum da đầu',
					'text'  => 'Massage nhẹ nhàng lên da đầu; dùng sáng và tối theo nhãn.',
				);
			}
			return $steps;
		}

		$part = $part_keys ? $part_keys[0] : '';
		if ( 'serum' === $part ) {
			return array(
				array( 'label' => 'Bước 1', 'title' => 'Mở nắp và thoa', 'text' => 'Xoay nắp để mở, rồi đưa serum lên vùng da đầu cần chăm sóc.' ),
				array( 'label' => 'Bước 2', 'title' => 'Massage nhẹ', 'text' => 'Dùng đầu ngón tay massage nhẹ để serum phân bố đều trên da đầu.' ),
				array( 'label' => 'Bước 3', 'title' => 'Duy trì routine', 'text' => 'Dùng sáng và tối theo hướng dẫn trên nhãn chai.' ),
			);
		}
		if ( 'conditioner' === $part ) {
			return array(
				array( 'label' => 'Bước 1', 'title' => 'Sau khi gội', 'text' => 'Xoay nắp để mở và chuẩn bị lượng dầu xả vừa đủ.' ),
				array( 'label' => 'Bước 2', 'title' => 'Thoa lên tóc ẩm', 'text' => 'Massage nhẹ lên tóc ẩm sau bước dầu gội.' ),
				array( 'label' => 'Bước 3', 'title' => 'Chờ và xả', 'text' => 'Để 1–3 phút rồi xả sạch theo hướng dẫn trên nhãn.' ),
			);
		}
		return array(
			array( 'label' => 'Bước 1', 'title' => 'Làm ướt tóc', 'text' => 'Xoay nắp để mở và làm ướt tóc trước khi thoa.' ),
			array( 'label' => 'Bước 2', 'title' => 'Massage', 'text' => 'Massage lên tóc ướt đến khi tạo bọt vừa đủ.' ),
			array( 'label' => 'Bước 3', 'title' => 'Xả sạch', 'text' => 'Xả sạch và lặp lại khi cần theo hướng dẫn trên nhãn.' ),
		);
	}
}

if ( ! function_exists( 'fit_shop_pdp_library_card' ) ) {
	/**
	 * Convert one evidence-library ingredient into the compact card shape the
	 * PDP renders. Missing entries are omitted rather than replaced by copy.
	 *
	 * @param string $slug Ingredient slug in the fit-pages evidence library.
	 * @return array<string,string>|null
	 */
	function fit_shop_pdp_library_card( $slug ) {
		if ( ! function_exists( 'fit_ingredient' ) ) {
			return null;
		}
		$ingredient = fit_ingredient( $slug );
		if ( ! is_array( $ingredient ) ) {
			return null;
		}
		$levels     = function_exists( 'fit_ingredient_evidence_levels' ) ? fit_ingredient_evidence_levels() : array();
		$level      = isset( $ingredient['evidence_level'] ) ? (string) $ingredient['evidence_level'] : '';
		$level_text = $level;
		if ( $level && isset( $levels[ $level ]['short'] ) ) {
			$level_text = $level . ' · ' . $levels[ $level ]['short'];
		}
		$study = ! empty( $ingredient['studies'] ) && is_array( $ingredient['studies'] ) ? reset( $ingredient['studies'] ) : array();
		return array(
			'label'  => 'Mức bằng chứng ' . $level_text,
			'title'  => isset( $ingredient['name'] ) ? (string) $ingredient['name'] : (string) $slug,
			'inci'   => isset( $ingredient['inci'] ) ? (string) $ingredient['inci'] : '',
			'text'   => isset( $ingredient['say'] ) ? (string) $ingredient['say'] : ( isset( $ingredient['summary'] ) ? (string) $ingredient['summary'] : '' ),
			'note'   => isset( $ingredient['evidence_note'] ) ? (string) $ingredient['evidence_note'] : '',
			'url'    => isset( $study['url'] ) ? (string) $study['url'] : '',
			'source' => isset( $study['source'] ) ? (string) $study['source'] : '',
		);
	}
}

if ( ! function_exists( 'fit_shop_pdp_content' ) ) {
	/**
	 * Content model keyed by contract product group. The copy deliberately
	 * separates facts (INCI, usage, volume) from evidence strength.
	 *
	 * @param string $group_key Contract group key.
	 * @param array  $part_keys Parts included in the product.
	 * @param array  $detail    Lead theme product detail data, when available.
	 * @return array<string,mixed>
	 */
	function fit_shop_pdp_content( $group_key, $part_keys, $detail = array() ) {
		$group_key  = (string) $group_key;
		$part_keys  = array_values( (array) $part_keys );
		$is_variable_scented = in_array( $group_key, array( 'shampoo', 'conditioner', 'duo', 'trio' ), true );
		$highlights = array(
			'serum' => array(
				array( 'icon' => 'drop', 'title' => 'Bước serum riêng', 'text' => 'Thoa trực tiếp lên da đầu sau bước gội và xả.' ),
				array( 'icon' => 'leaf', 'title' => 'Tổ hợp rong biển', 'text' => 'Bioenergizer™ với panthenol, Laminaria digitata và Pelvetia canaliculata trong INCI.' ),
				array( 'icon' => 'check', 'title' => 'Peptide + cỏ ba lá', 'text' => 'Acetyl Tetrapeptide-3 và Trifolium pratense trong công thức công bố.' ),
				array( 'icon' => 'box', 'title' => '250 ml', 'text' => 'Dung tích cho routine sáng và tối theo hướng dẫn trên nhãn.' ),
			),
			'shampoo' => array(
				array( 'icon' => 'drop', 'title' => 'Bước làm sạch', 'text' => 'Massage lên tóc ướt, xả sạch và lặp lại khi cần.' ),
				array( 'icon' => 'check', 'title' => 'Caffeine + panthenol', 'text' => 'Hai thành phần quen thuộc trong danh sách INCI công bố.' ),
				array( 'icon' => 'leaf', 'title' => 'Seveov™ maca', 'text' => 'Chiết xuất rễ maca theo công bố công thức của hãng.' ),
				array( 'icon' => 'box', 'title' => 'Hai lựa chọn hương', 'text' => 'Gừng cay ấm hoặc Trầm gỗ trầm lắng; công thức chăm sóc giữ nguyên.' ),
			),
			'conditioner' => array(
				array( 'icon' => 'drop', 'title' => 'Bước dưỡng sau gội', 'text' => 'Thoa lên tóc ẩm, để 1–3 phút rồi xả sạch.' ),
				array( 'icon' => 'check', 'title' => 'Protein + amino acids', 'text' => 'Hydrogenated wheat protein và keratin amino acids trong INCI.' ),
				array( 'icon' => 'leaf', 'title' => 'Caffeine + maca', 'text' => 'Cùng nhóm hoạt chất công bố với bước dầu gội Active.' ),
				array( 'icon' => 'box', 'title' => 'Hai lựa chọn hương', 'text' => 'Gừng cay ấm hoặc Trầm gỗ trầm lắng; công thức chăm sóc giữ nguyên.' ),
			),
			'duo' => array(
				array( 'icon' => 'drop', 'title' => 'Đủ hai bước', 'text' => 'Một chai dầu gội và một chai dầu xả, mỗi chai 250 ml.' ),
				array( 'icon' => 'check', 'title' => 'Cùng một hương', 'text' => 'Hai chai trong bộ dùng cùng lựa chọn Gừng hoặc Trầm.' ),
				array( 'icon' => 'leaf', 'title' => 'Nền công thức Active', 'text' => 'Caffeine, panthenol và Seveov™ maca theo INCI công bố.' ),
				array( 'icon' => 'box', 'title' => 'Routine rõ ràng', 'text' => 'Làm sạch trước, dưỡng sau gội; đọc nhãn từng chai để dùng đúng.' ),
			),
			'trio' => array(
				array( 'icon' => 'drop', 'title' => 'Đủ ba bước', 'text' => 'Dầu gội, dầu xả và serum Phyto Boost, mỗi chai 250 ml.' ),
				array( 'icon' => 'check', 'title' => 'Một routine liền mạch', 'text' => 'Làm sạch, dưỡng sau gội rồi serum trực tiếp lên da đầu.' ),
				array( 'icon' => 'leaf', 'title' => 'Active + Phyto Boost', 'text' => 'Kết hợp nhóm caffeine/maca với tổ hợp rong biển trong serum.' ),
				array( 'icon' => 'box', 'title' => 'Hai hương cho gội xả', 'text' => 'Dầu gội và dầu xả cùng Gừng hoặc Trầm theo lựa chọn.' ),
			),
		);

		$science_slugs = array( 'caffeine', 'panthenol' );
		if ( 'serum' !== $group_key ) {
			$science_slugs = array( 'caffeine', 'maca', 'panthenol' );
		}
		$science_cards = array();
		foreach ( $science_slugs as $science_slug ) {
			$science_card = fit_shop_pdp_library_card( $science_slug );
			if ( $science_card ) {
				$science_cards[] = $science_card;
			}
		}
		if ( 'serum' === $group_key ) {
			$science_cards[] = array(
				'label'  => 'Tài liệu nguyên liệu',
				'title'  => 'Bioenergizer™',
				'inci'   => 'Panthenol · Laminaria digitata · Pelvetia canaliculata',
				'text'   => 'Tổ hợp nguyên liệu do SEPPIC cung cấp; FIT công bố tên trong INCI nhưng không công bố nồng độ trong thành phẩm.',
				'note'   => 'Không suy ra kết quả lâm sàng của chai Phyto Boost từ tài liệu nguyên liệu.',
				'url'    => 'https://www.seppic.com/product/bioenergizer-p-bg-pf',
				'source' => 'SEPPIC',
			);
		}

		$science_lead = 'Các nghiên cứu dưới đây nói về chất riêng lẻ, không phải thử nghiệm trên chính sản phẩm FIT. Vì nồng độ trong thành phẩm chưa được công bố, không thể quy kết quả nghiên cứu thành cam kết hiệu quả của chai bạn mua.';
		if ( 'serum' === $group_key ) {
			$science_lead = 'Phyto Boost công bố Bioenergizer™, peptide + cỏ ba lá, caffeine và panthenol. Các nghiên cứu dưới đây nói về chất riêng lẻ, không phải thử nghiệm trên chính chai Phyto Boost; FIT cũng chưa công bố nồng độ từng hoạt chất.';
		} elseif ( in_array( $group_key, array( 'duo', 'trio' ), true ) ) {
			$science_lead = 'Các bước trong bộ dùng chung nhóm caffeine, maca và panthenol. Các nghiên cứu dưới đây nói về chất riêng lẻ, không phải thử nghiệm trên chính bộ sản phẩm; FIT chưa công bố nồng độ từng hoạt chất.';
		}

		$routine_media_main = 'assets/images/ritual-shampoo.webp';
		$routine_media_texture = 'assets/images/journal-textures.webp';
		if ( 'serum' === $group_key || 'trio' === $group_key ) {
			$routine_media_main = 'inc/fit-interactions/assets/images/ritual-serum-scene.webp';
			$routine_media_texture = 'inc/fit-interactions/assets/images/ritual-serum-texture.webp';
		} elseif ( 'conditioner' === $group_key ) {
			$routine_media_main = 'assets/images/ritual-conditioner.webp';
		} elseif ( 'duo' === $group_key ) {
			$routine_media_main = 'assets/images/journal-pair.webp';
		}

		$routine_lead = 'Các bước dưới đây tóm tắt hướng dẫn của hãng. Nhãn chai luôn là nguồn cuối cùng cho cách thoa, lượng dùng và tần suất.';
		$usage_answer = 'Massage Active Shampoo lên tóc ướt, xả sạch và lặp lại khi cần. Có thể dùng hằng ngày nếu da đầu dung nạp tốt; nhãn chai là hướng dẫn cuối cùng.';
		if ( 'serum' === $group_key ) {
			$usage_answer = 'Xoay nắp để mở, massage nhẹ nhàng lên da đầu và dùng sáng/tối theo nhãn. Serum là bước riêng, không thay thế dầu gội và dầu xả.';
		} elseif ( 'conditioner' === $group_key ) {
			$usage_answer = 'Dùng sau gội: massage lên tóc ẩm, để 1–3 phút rồi xả sạch. Tần suất và lượng dùng chính xác theo nhãn chai.';
		} elseif ( 'duo' === $group_key ) {
			$usage_answer = 'Dùng theo trình tự gội rồi xả: dầu gội trên tóc ướt, xả sạch; dầu xả trên tóc ẩm, để 1–3 phút rồi xả sạch. Đọc nhãn từng chai cho lượng dùng và tần suất.';
		} elseif ( 'trio' === $group_key ) {
			$usage_answer = 'Dùng theo trình tự gội → xả → serum: làm sạch, dưỡng tóc ẩm 1–3 phút, sau đó massage serum lên da đầu sáng/tối theo nhãn. Đọc nhãn từng chai cho lượng dùng và tần suất.';
		}
		if ( count( $part_keys ) > 1 ) {
			$routine_lead = 'Bộ sản phẩm được sắp theo trình tự làm sạch → dưỡng → serum. Nhãn từng chai luôn là nguồn cuối cùng cho cách thoa, lượng dùng và tần suất.';
		}

		$short_fallback = isset( $detail['short'] ) ? (string) $detail['short'] : '';
		if ( 'serum' === $group_key ) {
			$short_fallback = 'Serum da đầu Phyto Boost với Bioenergizer™ rong biển, peptide + cỏ ba lá, caffeine và collagen trong INCI công bố. Dùng sáng và tối theo hướng dẫn trên nhãn.';
		} elseif ( 'shampoo' === $group_key ) {
			$short_fallback = 'Dầu gội hằng ngày với caffeine, panthenol và Seveov™ maca trong INCI công bố. Chọn hương Gừng hoặc Trầm.';
		} elseif ( 'conditioner' === $group_key ) {
			$short_fallback = 'Dầu xả sau gội với protein, keratin amino acids, caffeine và panthenol trong INCI công bố. Chọn hương Gừng hoặc Trầm.';
		} elseif ( 'duo' === $group_key ) {
			$short_fallback = 'Bộ gội và xả Active 250 ml với cùng một lựa chọn hương Gừng hoặc Trầm cho cả hai chai.';
		} elseif ( 'trio' === $group_key ) {
			$short_fallback = 'Bộ ba gồm dầu gội, dầu xả và serum Phyto Boost, mỗi chai 250 ml; dầu gội và dầu xả cùng hương Gừng hoặc Trầm.';
		}

		return array(
			'short_fallback' => $short_fallback,
			'usage_answer'   => $usage_answer,
			'highlights'     => isset( $highlights[ $group_key ] ) ? $highlights[ $group_key ] : array(),
			'science'        => array(
				'kicker'    => 'Công thức & bằng chứng',
				'title'     => 'Thành phần nổi bật, nói đúng mức bằng chứng.',
				'lead'      => $science_lead,
				'media'     => fit_shop_theme_asset_url_if_exists( 'assets/images/journal-textures.webp' ),
				'media_alt' => 'Kết cấu gel và kem dưỡng FIT',
				'cards'     => $science_cards,
			),
			'routine'        => array(
				'kicker'     => 'Cách sử dụng',
				'title'      => 'Một routine rõ ràng, dễ duy trì.',
				'lead'       => $routine_lead,
				'steps'      => fit_shop_pdp_routine_steps( $part_keys ),
				'media_main' => fit_shop_theme_asset_url_if_exists( $routine_media_main ),
				'media_alt'  => 'Người dùng massage sản phẩm lên da đầu trong phòng tắm',
				'media_texture' => fit_shop_theme_asset_url_if_exists( $routine_media_texture ),
				'media_texture_alt' => 'Giọt serum và mặt nước',
			),
			'is_scented'     => $is_variable_scented,
		);
	}
}
