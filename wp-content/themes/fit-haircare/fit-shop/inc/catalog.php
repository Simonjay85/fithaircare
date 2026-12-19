<?php
/**
 * FIT Shop catalog helpers — WooCommerce is the only source of truth for
 * names, prices, stock and SKUs. The groups below mirror the fit-commerce
 * catalog contract (_lookup keys only_) and define the storefront order:
 * Serum Phyto Boost first, then shampoo, conditioner, then combos.
 *
 * @package Fit_Shop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'fit_shop_contract_catalog' ) ) {
	/**
	 * Contract groups keyed by storefront role, in display order.
	 * Phyto Boost (serum) is always first.
	 */
	function fit_shop_contract_catalog() {
		return array(
			'serum' => array(
				'skus'   => array( 'FIT-KT-250' ),
				'label'  => 'Serum',
				'filter' => 'serum',
				'image'  => 'product-serum.webp',
				'alt'    => 'Serum Phyto Boost FIT',
				'volume' => '250 ml',
			),
			'keep-thick' => array(
				'skus'   => array( 'FIT-KT' ),
				'label'  => 'Serum',
				'filter' => 'serum',
				'image'  => 'product-serum.webp',
				'alt'    => 'Serum Keep-Thick FIT',
				'volume' => '250 ml',
			),
			'shampoo' => array(
				'skus'   => array( 'FIT-SH-GIN-250', 'FIT-SH-OUD-250', 'FIT-AS-G', 'FIT-AS-O' ),
				'label'  => 'Dầu gội',
				'filter' => 'dau-goi',
				'image'  => 'product-shampoo.webp',
				'alt'    => 'Dầu gội Active Shampoo',
				'volume' => '250 ml',
			),
			'conditioner' => array(
				'skus'   => array( 'FIT-CO-GIN-250', 'FIT-CO-OUD-250', 'FIT-AC-G', 'FIT-AC-O' ),
				'label'  => 'Dầu xả',
				'filter' => 'dau-xa',
				'image'  => 'product-conditioner.webp',
				'alt'    => 'Dầu xả Active Conditioner',
				'volume' => '250 ml',
			),
			'duo' => array(
				'skus'   => array( 'FIT-DUO-GIN', 'FIT-DUO-OUD', 'FIT-CH2-G', 'FIT-CH2-O' ),
				'label'  => 'Bộ sản phẩm',
				'filter' => 'combo',
				'image'  => 'combo-duo.webp',
				'alt'    => 'Bộ gội và xả FIT',
				'volume' => '2 × 250 ml',
			),
			'trio' => array(
				'skus'   => array( 'FIT-TRIO-GIN', 'FIT-TRIO-OUD', 'FIT-CH3-G', 'FIT-CH3-O' ),
				'label'  => 'Bộ sản phẩm',
				'filter' => 'combo',
				'image'  => '17.webp',
				'alt'    => 'Bộ ba chăm sóc tóc FIT',
				'volume' => '3 × 250 ml',
			),
		);
	}
}

if ( ! function_exists( 'fit_shop_exact_product_for_sku' ) ) {
	function fit_shop_exact_product_for_sku( $sku ) {
		static $products = array();
		$sku = (string) $sku;
		if ( array_key_exists( $sku, $products ) ) {
			return $products[ $sku ];
		}
		if ( ! function_exists( 'wc_get_product_id_by_sku' ) || ! function_exists( 'wc_get_product' ) ) {
			return false;
		}
		$product_id = wc_get_product_id_by_sku( $sku );
		$products[ $sku ] = $product_id ? wc_get_product( $product_id ) : false;
		return $products[ $sku ];
	}
}

if ( ! function_exists( 'fit_shop_product_parent_for_sku' ) ) {
	function fit_shop_product_parent_for_sku( $sku ) {
		$product = fit_shop_exact_product_for_sku( $sku );
		if ( ! $product ) {
			return false;
		}
		if ( $product->is_type( 'variation' ) ) {
			$product = wc_get_product( $product->get_parent_id() );
		}
		return $product ?: false;
	}
}

if ( ! function_exists( 'fit_shop_catalog_product' ) ) {
	function fit_shop_catalog_product( $group_key ) {
		static $products = array();
		if ( array_key_exists( $group_key, $products ) ) {
			return $products[ $group_key ];
		}
		$groups = fit_shop_contract_catalog();
		if ( ! isset( $groups[ $group_key ] ) ) {
			return false;
		}
		foreach ( $groups[ $group_key ]['skus'] as $sku ) {
			$product = fit_shop_product_parent_for_sku( $sku );
			if ( $product ) {
				$products[ $group_key ] = $product;
				return $products[ $group_key ];
			}
		}
		$products[ $group_key ] = false;
		return $products[ $group_key ];
	}
}

if ( ! function_exists( 'fit_shop_catalog_groups' ) ) {
	/** Contract groups with resolved products, Phyto Boost first. */
	function fit_shop_catalog_groups() {
		$groups = fit_shop_contract_catalog();
		foreach ( $groups as $key => $group ) {
			$groups[ $key ]['product'] = fit_shop_catalog_product( $key );
		}
		return $groups;
	}
}

if ( ! function_exists( 'fit_shop_ordered_catalog_products' ) ) {
	/**
	 * Resolved contract products in storefront order: serum first,
	 * then shampoo, conditioner, duo, trio. Missing products are omitted.
	 *
	 * @param int $limit Max products to return (0 = all).
	 * @return array<int,object> WooCommerce product objects.
	 */
	function fit_shop_ordered_catalog_products( $limit = 0 ) {
		$products = array();
		foreach ( fit_shop_catalog_groups() as $group ) {
			if ( ! empty( $group['product'] ) ) {
				$products[] = $group['product'];
			}
		}
		if ( $limit > 0 ) {
			$products = array_slice( $products, 0, $limit );
		}
		return $products;
	}
}

if ( ! function_exists( 'fit_shop_product_group_key' ) ) {
	function fit_shop_product_group_key( $product ) {
		if ( ! is_object( $product ) || ! method_exists( $product, 'get_id' ) ) {
			return '';
		}
		$product_id = (int) $product->get_id();
		foreach ( fit_shop_contract_catalog() as $key => $group ) {
			$group_product = fit_shop_catalog_product( $key );
			if ( $group_product && (int) $group_product->get_id() === $product_id ) {
				return $key;
			}
			if ( $product->is_type( 'variation' ) && $group_product && (int) $product->get_parent_id() === (int) $group_product->get_id() ) {
				return $key;
			}
		}
		$sku = method_exists( $product, 'get_sku' ) ? (string) $product->get_sku() : '';
		if ( '' !== $sku ) {
			foreach ( fit_shop_contract_catalog() as $key => $group ) {
				if ( in_array( $sku, (array) ( $group['skus'] ?? array() ), true ) ) {
					return $key;
				}
			}
		}
		return '';
	}
}

if ( ! function_exists( 'fit_shop_product_filter_key' ) ) {
	function fit_shop_product_filter_key( $product, $group_key = '' ) {
		if ( ! $group_key ) {
			$group_key = fit_shop_product_group_key( $product );
		}
		$groups = fit_shop_contract_catalog();
		if ( $group_key && isset( $groups[ $group_key ]['filter'] ) ) {
			return $groups[ $group_key ]['filter'];
		}
		if ( is_object( $product ) && method_exists( $product, 'get_id' ) ) {
			$terms = get_the_terms( $product->get_id(), 'product_cat' );
			if ( is_array( $terms ) ) {
				$slugs = wp_list_pluck( $terms, 'slug' );
				foreach ( array( 'dau-goi', 'dau-xa', 'serum', 'combo' ) as $slug ) {
					if ( in_array( $slug, $slugs, true ) ) {
						return $slug;
					}
				}
			}
		}
		return 'khac';
	}
}

if ( ! function_exists( 'fit_shop_asset_url' ) ) {
	function fit_shop_asset_url( $path ) {
		return FIT_SHOP_URI . 'assets/' . ltrim( (string) $path, '/' );
	}
}

if ( ! function_exists( 'fit_shop_plate_src' ) ) {
	/** Per-group photography: [studio image, ritual image, alt]. */
	function fit_shop_plate_src( $key, $lifestyle = false ) {
		$frames = array(
			'serum'       => array( 'product-serum.webp', 'ritual-serum.webp', 'Serum Phyto Boost FIT' ),
			'keep-thick'  => array( 'product-serum.webp', 'ritual-serum.webp', 'Serum Keep-Thick FIT' ),
			'shampoo'     => array( 'product-shampoo.webp', 'ritual-shampoo.webp', 'Active Shampoo' ),
			'conditioner' => array( 'product-conditioner.webp', 'ritual-conditioner.webp', 'Active Conditioner' ),
			'duo'         => array( 'combo-duo.webp', 'combo-duo.webp', 'Bộ gội và xả FIT' ),
			'trio'        => array( '17.webp', '17.webp', 'Bộ ba chăm sóc tóc FIT' ),
		);
		if ( ! isset( $frames[ $key ] ) ) {
			return false;
		}
		$frame = $frames[ $key ];
		return array( $lifestyle ? $frame[1] : $frame[0], $frame[2] );
	}
}

if ( ! function_exists( 'fit_shop_plate' ) ) {
	function fit_shop_plate( $key, $lifestyle = false, $eager = false, $class = 'fs-plate' ) {
		$frame = fit_shop_plate_src( $key, $lifestyle );
		if ( ! $frame ) {
			return '';
		}
		return sprintf(
			'<img class="%s" src="%s" alt="%s" loading="%s" decoding="async">',
			esc_attr( $class ),
			esc_url( fit_shop_asset_url( 'images/' . $frame[0] ) ),
			esc_attr( $frame[1] ),
			$eager ? 'eager' : 'lazy'
		);
	}
}

if ( ! function_exists( 'fit_shop_product_image_url' ) ) {
	/**
	 * Real WooCommerce image URL for a product/variation (attachment data
	 * owned by WooCommerce/media library). Returns '' when the product has
	 * no image — callers must not invent or reassign image attachments.
	 */
	function fit_shop_product_image_url( $product, $size = 'large' ) {
		if ( ! $product || ! method_exists( $product, 'get_image_id' ) || ! $product->get_image_id() ) {
			return '';
		}
		if ( ! function_exists( 'wp_get_attachment_image_url' ) ) {
			return '';
		}
		return (string) wp_get_attachment_image_url( $product->get_image_id(), $size );
	}
}

if ( ! function_exists( 'fit_shop_product_media' ) ) {
	/**
	 * Card/PDP/cart media: the product's own WooCommerce image first
	 * (for a variation, that variation's image) — never reassigned.
	 * Group photography from the theme is only a fallback when WooCommerce
	 * has no image for that exact product/variation.
	 */
	function fit_shop_product_media( $product, $group_key = '', $size = 'woocommerce_thumbnail' ) {
		if ( $product && method_exists( $product, 'get_image_id' ) && $product->get_image_id() ) {
			return $product->get_image(
				$size,
				array(
					'class'    => 'fs-product-media__image',
					'loading'  => 'lazy',
					'decoding' => 'async',
				)
			);
		}
		// Fallback only: no WooCommerce image for this exact product/variation.
		$group_key = $group_key ?: fit_shop_product_group_key( $product );
		$plate     = fit_shop_plate( $group_key );
		if ( $plate ) {
			return $plate;
		}
		$alt = $product && method_exists( $product, 'get_name' ) ? $product->get_name() : 'Sản phẩm FIT Haircare';
		return '<span class="fs-product-media__fallback" role="img" aria-label="' . esc_attr( $alt ) . '"></span>';
	}
}

if ( ! function_exists( 'fit_shop_product_thumb' ) ) {
	/** Cart media: the line item's own WooCommerce image first, plate fallback only. */
	function fit_shop_product_thumb( $product ) {
		if ( ! $product ) {
			return '';
		}
		if ( method_exists( $product, 'get_image_id' ) && $product->get_image_id() ) {
			return $product->get_image( 'woocommerce_thumbnail', array( 'loading' => 'lazy', 'decoding' => 'async' ) );
		}
		$key = fit_shop_product_group_key( $product );
		if ( $key ) {
			return fit_shop_plate( $key );
		}
		return $product->get_image( 'woocommerce_thumbnail', array( 'loading' => 'lazy', 'decoding' => 'async' ) );
	}
}

if ( ! function_exists( 'fit_shop_variation_image_urls' ) ) {
	/**
	 * Map of attribute value => WooCommerce image URL for a variable
	 * product's variations ('' when a variation has no image of its own).
	 * Read live from variation objects; attachments are never reassigned.
	 *
	 * @return array<string,string>
	 */
	function fit_shop_variation_image_urls( $product ) {
		$urls = array();
		if ( ! $product || ! $product->is_type( 'variable' ) || ! method_exists( $product, 'get_available_variations' ) ) {
			return $urls;
		}
		if ( ! function_exists( 'wc_get_product' ) ) {
			return $urls;
		}
		foreach ( (array) $product->get_available_variations() as $variation_data ) {
			$variation_id = isset( $variation_data['variation_id'] ) ? (int) $variation_data['variation_id'] : 0;
			$attributes   = isset( $variation_data['attributes'] ) && is_array( $variation_data['attributes'] ) ? $variation_data['attributes'] : array();
			if ( ! $variation_id || ! $attributes ) {
				continue;
			}
			$variation = wc_get_product( $variation_id );
			$url       = $variation ? fit_shop_product_image_url( $variation ) : '';
			foreach ( $attributes as $value ) {
				$urls[ (string) $value ] = $url;
			}
		}
		return $urls;
	}
}

if ( ! function_exists( 'fit_shop_product_category_label' ) ) {
	function fit_shop_product_category_label( $product, $group_key = '' ) {
		$groups = fit_shop_contract_catalog();
		$group_key = $group_key ?: fit_shop_product_group_key( $product );
		if ( $group_key && isset( $groups[ $group_key ]['label'] ) ) {
			return $groups[ $group_key ]['label'];
		}
		if ( $product && method_exists( $product, 'get_id' ) ) {
			$terms = get_the_terms( $product->get_id(), 'product_cat' );
			if ( is_array( $terms ) && ! empty( $terms ) ) {
				return $terms[0]->name;
			}
		}
		return 'FIT Haircare';
	}
}

if ( ! function_exists( 'fit_shop_group_volume' ) ) {
	function fit_shop_group_volume( $group_key ) {
		$groups = fit_shop_contract_catalog();
		return isset( $groups[ $group_key ]['volume'] ) ? $groups[ $group_key ]['volume'] : '250 ml';
	}
}

if ( ! function_exists( 'fit_shop_product_saving_text' ) ) {
	/** Savings derived from the product's own regular/sale prices in WooCommerce. */
	function fit_shop_product_saving_text( $product ) {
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
}

if ( ! function_exists( 'fit_shop_product_scents' ) ) {
	/** Scent names offered by a variable product, read from its attributes. */
	function fit_shop_product_scents( $product ) {
		if ( ! $product || ! $product->is_type( 'variable' ) ) {
			return '';
		}
		$names = array();
		foreach ( $product->get_variation_attributes() as $attribute => $values ) {
			foreach ( (array) $values as $value ) {
				$term  = taxonomy_exists( $attribute ) ? get_term_by( 'slug', $value, $attribute ) : false;
				$label = $term ? $term->name : $value;
				$label = trim( preg_replace( '/\s*·.*$/u', '', (string) $label ) );
				if ( $label ) {
					$names[] = $label;
				}
			}
		}
		return implode( ' · ', array_unique( $names ) );
	}
}

if ( ! function_exists( 'fit_shop_shipping_summary' ) ) {
	/** Flat shipping fee and free-shipping threshold read from WooCommerce shipping zones. */
	function fit_shop_shipping_summary() {
		$fee       = 30000;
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
}

if ( ! function_exists( 'fit_shop_page_url' ) ) {
	function fit_shop_page_url( $slug ) {
		return home_url( '/' . trim( (string) $slug, '/' ) . '/' );
	}
}

if ( ! function_exists( 'fit_shop_url' ) ) {
	function fit_shop_url() {
		if ( function_exists( 'wc_get_page_id' ) ) {
			$page_id = wc_get_page_id( 'shop' );
			if ( $page_id && $page_id > 0 ) {
				return get_permalink( $page_id );
			}
		}
		return fit_shop_page_url( 'cua-hang' );
	}
}

if ( ! function_exists( 'fit_shop_cart_url' ) ) {
	/** Delegates to the lead theme's fit_cart_url() when it is loaded. */
	function fit_shop_cart_url() {
		if ( function_exists( 'fit_cart_url' ) ) {
			return fit_cart_url();
		}
		if ( function_exists( 'wc_get_cart_url' ) ) {
			return wc_get_cart_url();
		}
		return fit_shop_page_url( 'gio-hang' );
	}
}

if ( ! function_exists( 'fit_shop_checkout_url' ) ) {
	/** Delegates to the lead theme's fit_checkout_url() when it is loaded. */
	function fit_shop_checkout_url() {
		if ( function_exists( 'fit_checkout_url' ) ) {
			return fit_checkout_url();
		}
		if ( function_exists( 'wc_get_checkout_url' ) ) {
			return wc_get_checkout_url();
		}
		return fit_shop_page_url( 'thanh-toan' );
	}
}

if ( ! function_exists( 'fit_shop_account_url' ) ) {
	/** Delegates to the lead theme's fit_account_url() when it is loaded. */
	function fit_shop_account_url() {
		if ( function_exists( 'fit_account_url' ) ) {
			return fit_account_url();
		}
		if ( function_exists( 'wc_get_page_id' ) ) {
			$page_id = wc_get_page_id( 'myaccount' );
			if ( $page_id && $page_id > 0 ) {
				return get_permalink( $page_id );
			}
		}
		return fit_shop_page_url( 'tai-khoan' );
	}
}

if ( ! function_exists( 'fit_shop_category_url' ) ) {
	/** Shop URL pre-filtered to a contract filter key (?danh-muc=slug). */
	function fit_shop_category_url( $filter ) {
		return add_query_arg( 'danh-muc', sanitize_title( $filter ), fit_shop_url() );
	}
}

if ( ! function_exists( 'fit_shop_product_scent_options' ) ) {
	/** Raw pa_dong option slugs exposed by this WooCommerce variable parent. */
	function fit_shop_product_scent_options( $product ) {
		if ( ! $product || ! method_exists( $product, 'is_type' ) || ! $product->is_type( 'variable' ) || ! method_exists( $product, 'get_variation_attributes' ) ) {
			return array();
		}
		$attributes = (array) $product->get_variation_attributes();
		$values     = array();
		foreach ( array( 'attribute_pa_dong', 'pa_dong' ) as $key ) {
			if ( isset( $attributes[ $key ] ) ) {
				$values = (array) $attributes[ $key ];
				break;
			}
		}
		$values = array_map( 'strval', $values );
		$values = array_filter( $values, static function ( $value ) { return '' !== $value; } );
		return array_values( array_unique( $values ) );
	}
}

if ( ! function_exists( 'fit_shop_variation_scent_value' ) ) {
	/**
	 * Raw scent value attached to this exact variation, preferring the
	 * parent-generated variation row and then the variation's own attributes.
	 */
	function fit_shop_variation_scent_value( $product, $parent ) {
		if ( ! $product || ! method_exists( $product, 'get_id' ) ) {
			return '';
		}
		if ( $parent && method_exists( $parent, 'get_available_variations' ) ) {
			foreach ( (array) $parent->get_available_variations() as $row ) {
				if ( empty( $row['variation_id'] ) || (int) $row['variation_id'] !== (int) $product->get_id() ) {
					continue;
				}
				$attributes = isset( $row['attributes'] ) && is_array( $row['attributes'] ) ? $row['attributes'] : array();
				foreach ( array( 'attribute_pa_dong', 'pa_dong' ) as $key ) {
					if ( isset( $attributes[ $key ] ) && '' !== (string) $attributes[ $key ] ) {
						return (string) $attributes[ $key ];
					}
				}
			}
		}
		if ( method_exists( $product, 'get_attributes' ) ) {
			$attributes = (array) $product->get_attributes();
			foreach ( array( 'attribute_pa_dong', 'pa_dong' ) as $key ) {
				if ( isset( $attributes[ $key ] ) && '' !== (string) $attributes[ $key ] ) {
					return (string) $attributes[ $key ];
				}
			}
		}
		return '';
	}
}

if ( ! function_exists( 'fit_shop_contract_variation_scent' ) ) {
	/** Known canonical scent for a contract variation SKU, if any. */
	function fit_shop_contract_variation_scent( $product ) {
		if ( ! $product || ! method_exists( $product, 'get_sku' ) ) {
			return '';
		}
		$sku = (string) $product->get_sku();
		$groups = fit_shop_contract_catalog();
		foreach ( array( 'shampoo', 'conditioner', 'duo', 'trio' ) as $group_key ) {
			if ( ! isset( $groups[ $group_key ] ) ) {
				continue;
			}
			$group = $groups[ $group_key ];
			foreach ( $group['skus'] as $index => $contract_sku ) {
				if ( $contract_sku === $sku ) {
					return 0 === $index ? 'ginger' : ( 1 === $index ? 'oudwood' : '' );
				}
			}
		}
		return '';
	}
}

if ( ! function_exists( 'fit_shop_canonical_scent_slug' ) ) {
	/** Canonical art identity for known option slugs; unknown real options stay unmapped. */
	function fit_shop_canonical_scent_slug( $scent ) {
		$aliases = array(
			'ginger'  => 'ginger',
			'gung'    => 'ginger',
			'oudwood' => 'oudwood',
			'tram'    => 'oudwood',
		);
		$scent = (string) $scent;
		return isset( $aliases[ $scent ] ) ? $aliases[ $scent ] : '';
	}
}

if ( ! function_exists( 'fit_shop_product_scent_slug' ) ) {
	/**
	 * Actual pa_dong option value for a variation, resolved against its Woo
	 * parent. Display names are deliberately ignored: sanitizing a localized
	 * name such as "Gừng" does not recover the parent's "ginger" option slug.
	 * Known contract SKUs may supply the canonical value only when that value
	 * exists in the parent's real option set; mismatched rows fail closed.
	 */
	function fit_shop_product_scent_slug( $product ) {
		if ( ! $product || ! is_object( $product ) || ! method_exists( $product, 'is_type' ) || ! $product->is_type( 'variation' ) || ! method_exists( $product, 'get_parent_id' ) || ! function_exists( 'wc_get_product' ) ) {
			return '';
		}
		$parent = wc_get_product( $product->get_parent_id() );
		$options = fit_shop_product_scent_options( $parent );
		if ( ! $options ) {
			return '';
		}
		$expected = fit_shop_contract_variation_scent( $product );
		$value    = fit_shop_variation_scent_value( $product, $parent );
		if ( '' !== $value ) {
			$value_identity = fit_shop_canonical_scent_slug( $value );
			if ( $expected && $value_identity && $expected !== $value_identity ) {
				return '';
			}
			if ( in_array( $value, $options, true ) ) {
				return $value;
			}
			if ( $expected && $expected === $value_identity && in_array( $expected, $options, true ) ) {
				return $expected;
			}
			return '';
		}
		return $expected && in_array( $expected, $options, true ) ? $expected : '';
	}
}

if ( ! function_exists( 'fit_shop_catalog_scent_variation' ) ) {
	/**
	 * Exact WooCommerce variation for a contract group + scent slug,
	 * resolved by SKU lookup and verified against the variation's own
	 * attribute. Returns false when the catalog has no such variation.
	 */
	function fit_shop_catalog_scent_variation( $group_key, $scent ) {
		$groups = fit_shop_contract_catalog();
		if ( ! isset( $groups[ $group_key ]['skus'] ) ) {
			return false;
		}
		$scent          = (string) $scent;
		$wanted_identity = fit_shop_canonical_scent_slug( $scent );
		foreach ( $groups[ $group_key ]['skus'] as $sku ) {
			$product = fit_shop_exact_product_for_sku( $sku );
			if ( $product && $product->is_type( 'variation' ) ) {
				$actual_option   = fit_shop_product_scent_slug( $product );
				$actual_identity = fit_shop_canonical_scent_slug( $actual_option ) ?: fit_shop_contract_variation_scent( $product );
				if ( $actual_option && ( $scent === $actual_option || ( $wanted_identity && $wanted_identity === $actual_identity ) ) ) {
					return $product;
				}
			}
		}
		return false;
	}
}

if ( ! function_exists( 'fit_shop_homepage_shelf_products' ) ) {
	/**
	 * Homepage shelf in display order: Serum first, then the
	 * Active Shampoo ginger and oudwood variations. Everything is
	 * resolved from WooCommerce by contract SKU; a missing variation
	 * falls back to the shampoo parent so the shelf never invents data.
	 *
	 * @return array<int,object>
	 */
	function fit_shop_homepage_shelf_products() {
		$products        = array();
		$seen            = array();
		$append          = static function ( $product ) use ( &$products, &$seen ) {
			if ( $product && ! isset( $seen[ (int) $product->get_id() ] ) ) {
				$seen[ (int) $product->get_id() ] = true;
				$products[]                        = $product;
			}
		};
		$append( fit_shop_catalog_product( 'serum' ) );
		$has_shampoo_variation = false;
		foreach ( array( 'ginger', 'oudwood' ) as $scent ) {
			$variation = fit_shop_catalog_scent_variation( 'shampoo', $scent );
			if ( $variation ) {
				$has_shampoo_variation = true;
				$append( $variation );
			}
		}
		if ( ! $has_shampoo_variation ) {
			$append( fit_shop_catalog_product( 'shampoo' ) );
		}
		return $products;
	}
}

if ( ! function_exists( 'fit_shop_card_art_url' ) ) {
	/**
	 * Card artwork for mapped contract products: shampoo variations with
	 * confirmed scent option values use their matching artwork (sharp bottle
	 * photography on icy-water scenes). Known English/Vietnamese slugs map to
	 * an art identity, while the Woo option value itself stays untouched.
	 * Conflicting variation identity and option values fail closed. The serum maps to '' so its card
	 * always uses the product's own WooCommerce image — WooCommerce owns
	 * the current packaging photography, and no baked-label artwork may
	 * override it. Returns '' for anything unmapped (including the
	 * generic shampoo parent) so callers fall back to the WooCommerce
	 * image.
	 */
	function fit_shop_card_art_url( $product, $group_key = '', $scent = '' ) {
		if ( ! $product ) {
			return '';
		}
		$group_key = $group_key ?: fit_shop_product_group_key( $product );
		$file      = '';
		if ( 'shampoo' === $group_key && method_exists( $product, 'is_type' ) && $product->is_type( 'variation' ) ) {
			$actual_scent      = fit_shop_product_scent_slug( $product );
			$actual_identity   = fit_shop_canonical_scent_slug( $actual_scent );
			$sku_identity      = fit_shop_contract_variation_scent( $product );
			$actual_identity   = $actual_identity ?: $sku_identity;
			$requested_scent   = (string) $scent;
			$requested_identity = fit_shop_canonical_scent_slug( $requested_scent );
			if ( ! $actual_scent || ! $actual_identity || ( $sku_identity && $actual_identity !== $sku_identity ) || ( $requested_scent && $requested_scent !== $actual_scent && ( ! $requested_identity || $requested_identity !== $actual_identity ) ) ) {
				return '';
			}
			if ( 'ginger' === $actual_identity ) {
				$file = 'card-art-ginger.webp';
			} elseif ( 'oudwood' === $actual_identity ) {
				$file = 'card-art-oudwood.webp';
			}
		}
		if ( '' === $file ) {
			return '';
		}
		$theme_dir = function_exists( 'get_template_directory' ) ? rtrim( (string) get_template_directory(), '/' ) : rtrim( dirname( FIT_SHOP_DIR ), '/' );
		if ( ! file_exists( $theme_dir . '/assets/images/' . $file ) ) {
			return '';
		}
		if ( function_exists( 'get_template_directory_uri' ) ) {
			$theme_uri = rtrim( (string) get_template_directory_uri(), '/' );
		} else {
			$theme_uri = rtrim( dirname( rtrim( FIT_SHOP_URI, '/' ) ), '/' );
		}
		return $theme_uri . '/assets/images/' . $file;
	}
}

if ( ! function_exists( 'fit_shop_product_display_name' ) ) {
	/**
	 * Card title from WooCommerce data. A variation with its own distinct
	 * WooCommerce name keeps it; otherwise the parent name is combined
	 * with the scent term label read from WooCommerce (e.g. the
	 * "Ginger" segment of the pa_dong term name), so scent cards are
	 * distinguishable without hard-coding product names.
	 */
	function fit_shop_product_display_name( $product, $scent = '' ) {
		if ( ! $product || ! method_exists( $product, 'get_name' ) ) {
			return '';
		}
		$name = (string) $product->get_name();
		if ( ! method_exists( $product, 'is_type' ) || ! $product->is_type( 'variation' ) ) {
			return $name;
		}
		$scent = $scent ?: fit_shop_product_scent_slug( $product );
		if ( '' === $scent ) {
			return $name;
		}
		$parent_name = $name;
		if ( method_exists( $product, 'get_parent_id' ) && function_exists( 'wc_get_product' ) ) {
			$parent = wc_get_product( $product->get_parent_id() );
			if ( $parent && method_exists( $parent, 'get_name' ) ) {
				$parent_name = (string) $parent->get_name();
			}
		}
		if ( '' !== $name && $name !== $parent_name ) {
			return $name;
		}
		$label = $scent;
		if ( function_exists( 'taxonomy_exists' ) && taxonomy_exists( 'pa_dong' ) && function_exists( 'get_term_by' ) ) {
			$term = get_term_by( 'slug', $scent, 'pa_dong' );
			if ( $term && ! empty( $term->name ) ) {
				$segments = array_map( 'trim', explode( '·', (string) $term->name ) );
				$segments = array_values( array_filter( $segments ) );
				if ( $segments ) {
					$label = (string) end( $segments );
				}
			}
		}
		return trim( $parent_name . ' ' . $label );
	}
}

if ( ! function_exists( 'fit_shop_group_product_url' ) ) {
	function fit_shop_group_product_url( $group_key, $scent = '' ) {
		$product = fit_shop_catalog_product( $group_key );
		if ( ! $product ) {
			return fit_shop_url();
		}
		$url = get_permalink( $product->get_id() );
		$scent = (string) $scent;
		if ( $scent && $product->is_type( 'variable' ) && in_array( $scent, fit_shop_product_scent_options( $product ), true ) ) {
			$url = add_query_arg( 'attribute_pa_dong', $scent, $url );
		}
		return $url;
	}
}

/** Resolve category members once per SKU via the shared WooCommerce lookup. */
function fit_shop_filter_product_ids( $filter ) {
	$ids = array();
	foreach ( fit_shop_contract_catalog() as $group ) {
		if ( $filter !== $group['filter'] ) {
			continue;
		}
		foreach ( $group['skus'] as $sku ) {
			$item = fit_shop_product_parent_for_sku( $sku );
			if ( $item ) {
				$ids[] = $item->get_id();
			}
		}
	}
	return array_values( array_unique( $ids ) );
}
