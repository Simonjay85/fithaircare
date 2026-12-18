<?php
/**
 * `fit/products` — dynamic, editable Gutenberg block for FIT products.
 *
 * Server-rendered: the editor preview (ServerSideRender) and the frontend
 * both call blocks/products/render.php, so prices, stock badges and links
 * always come from live WooCommerce data. Attributes are editable in the
 * block inspector (blocks/products/index.js): source product set, category
 * slug, manual product selection, columns, limit, ordering and toggles.
 *
 * Default source `featured` is the homepage shelf: Serum Keep-Thick,
 * then the Active Shampoo ginger and oudwood variations, followed by
 * the remaining contract products (so the homepage instance with
 * limit=3 shows exactly those three cards). Source `catalog` keeps
 * the five parent contract products.
 *
 * @package Fit_Shop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'fit_shop_register_products_block' ) ) {
	function fit_shop_register_products_block() {
		if ( ! function_exists( 'register_block_type_from_metadata' ) ) {
			return;
		}
		$metadata = FIT_SHOP_DIR . 'blocks/products/block.json';
		if ( ! file_exists( $metadata ) ) {
			return;
		}
		register_block_type_from_metadata(
			$metadata,
			array(
				'render_callback' => 'fit_shop_render_products_block',
			)
		);
	}
	add_action( 'init', 'fit_shop_register_products_block' );
}

if ( ! function_exists( 'fit_shop_resolve_block_products' ) ) {
	/**
	 * Resolve the block's product set from its attributes.
	 *
	 * @param array $attrs Block attributes.
	 * @return array<int,object> WooCommerce products in display order.
	 */
	function fit_shop_resolve_block_products( $attrs ) {
		$source   = isset( $attrs['source'] ) ? sanitize_key( $attrs['source'] ) : 'featured';
		$limit    = isset( $attrs['limit'] ) ? absint( $attrs['limit'] ) : 6;
		$order_by = isset( $attrs['order'] ) ? sanitize_key( $attrs['order'] ) : 'keepThickFirst';
		$products = array();

		if ( 'manual' === $source && ! empty( $attrs['products'] ) && is_array( $attrs['products'] ) ) {
			foreach ( $attrs['products'] as $product_id ) {
				$product = function_exists( 'wc_get_product' ) ? wc_get_product( absint( $product_id ) ) : false;
				if ( $product && $product->exists() && $product->is_type( array( 'simple', 'variable' ) ) ) {
					$products[] = $product;
				}
			}
			return $limit > 0 ? array_slice( $products, 0, $limit ) : $products;
		}

		if ( 'category' === $source && ! empty( $attrs['category'] ) && function_exists( 'wc_get_products' ) ) {
			$args = array(
				'status'   => 'publish',
				'limit'    => $limit > 0 ? $limit : -1,
				'category' => array( sanitize_title( $attrs['category'] ) ),
				'orderby'  => 'menu_order',
				'order'    => 'ASC',
			);
			if ( 'priceAsc' === $order_by ) {
				$args['orderby'] = 'price';
				$args['order']   = 'ASC';
			} elseif ( 'priceDesc' === $order_by ) {
				$args['orderby'] = 'price';
				$args['order']   = 'DESC';
			} elseif ( 'titleAsc' === $order_by ) {
				$args['orderby'] = 'title';
				$args['order']   = 'ASC';
			}
			$products = wc_get_products( $args );
			if ( 'keepThickFirst' === $order_by ) {
				$products = fit_shop_sort_keep_thick_first( $products );
			}
			return is_array( $products ) ? $products : array();
		}

		// catalog: the five parent contract products. featured (default):
		// the homepage shelf first (Serum, then shampoo ginger/oudwood
		// variations), then the contract products the shelf does not
		// already represent, so limit=3 is exactly the shelf.
		$products = 'catalog' === $source ? fit_shop_ordered_catalog_products( $limit ) : fit_shop_featured_shelf_products( $limit );
		if ( 'priceAsc' === $order_by || 'priceDesc' === $order_by ) {
			usort(
				$products,
				static function ( $a, $b ) use ( $order_by ) {
					$pa = $a && method_exists( $a, 'get_price' ) ? (float) $a->get_price() : 0.0;
					$pb = $b && method_exists( $b, 'get_price' ) ? (float) $b->get_price() : 0.0;
					return 'priceAsc' === $order_by ? $pa <=> $pb : $pb <=> $pa;
				}
			);
		} elseif ( 'titleAsc' === $order_by ) {
			usort(
				$products,
				static function ( $a, $b ) {
					return strcmp( (string) $a->get_name(), (string) $b->get_name() );
				}
			);
		}
		return $products;
	}
}

if ( ! function_exists( 'fit_shop_featured_shelf_products' ) ) {
	/**
	 * Featured block set: homepage shelf (Serum Keep-Thick, Active
	 * Shampoo Ginger, Active Shampoo Oudwood) followed by any contract
	 * products not already represented by the shelf (parent included).
	 *
	 * @param int $limit Max products to return (0 = all).
	 * @return array<int,object>
	 */
	function fit_shop_featured_shelf_products( $limit = 0 ) {
		$products     = fit_shop_homepage_shelf_products();
		$represented  = array();
		foreach ( $products as $product ) {
			$represented[ (int) $product->get_id() ] = true;
			if ( method_exists( $product, 'get_parent_id' ) && $product->get_parent_id() ) {
				$represented[ (int) $product->get_parent_id() ] = true;
			}
		}
		foreach ( fit_shop_ordered_catalog_products() as $product ) {
			if ( ! isset( $represented[ (int) $product->get_id() ] ) ) {
				$products[] = $product;
			}
		}
		if ( $limit > 0 ) {
			$products = array_slice( $products, 0, $limit );
		}
		return $products;
	}
}

if ( ! function_exists( 'fit_shop_sort_keep_thick_first' ) ) {
	/** Stable sort placing contract serum (SKU FIT-KT-250) products first. */
	function fit_shop_sort_keep_thick_first( $products ) {
		if ( ! is_array( $products ) ) {
			return array();
		}
		$is_serum = static function ( $product ) {
			if ( ! $product || ! method_exists( $product, 'get_sku' ) ) {
				return false;
			}
			if ( 'FIT-KT-250' === $product->get_sku() ) {
				return true;
			}
			return 'serum' === fit_shop_product_group_key( $product );
		};
		usort(
			$products,
			static function ( $a, $b ) use ( $is_serum ) {
				$sa = $is_serum( $a ) ? 0 : 1;
				$sb = $is_serum( $b ) ? 0 : 1;
				return $sa <=> $sb;
			}
		);
		return $products;
	}
}

if ( ! function_exists( 'fit_shop_render_products_block' ) ) {
	/**
	 * Render callback for fit/products (also called directly by templates,
	 * e.g. related products on the PDP).
	 *
	 * @param array  $attrs    Block attributes.
	 * @param string $content  Inner content (unused; block is dynamic).
	 * @param object $block    Block instance.
	 * @return string
	 */
	function fit_shop_render_products_block( $attrs, $content = '', $block = null ) {
		ob_start();
		include FIT_SHOP_DIR . 'blocks/products/render.php';
		return (string) ob_get_clean();
	}
}

if ( ! function_exists( 'fit_shop_block_editor_assets' ) ) {
	function fit_shop_block_editor_assets() {
		$script_file = FIT_SHOP_DIR . 'blocks/products/index.js';
		$version     = file_exists( $script_file ) ? (string) filemtime( $script_file ) : FIT_SHOP_VERSION;
		wp_enqueue_script(
			'fit-shop-products-block',
			FIT_SHOP_URI . 'blocks/products/index.js',
			array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-i18n', 'wp-server-side-render' ),
			$version,
			true
		);

		$options = array();
		foreach ( fit_shop_ordered_catalog_products() as $product ) {
			$options[] = array(
				'id'    => (int) $product->get_id(),
				'label' => $product->get_name(),
				'sku'   => $product->get_sku(),
			);
		}
		if ( function_exists( 'wc_get_products' ) ) {
			$extra = wc_get_products(
				array(
					'status' => 'publish',
					'limit'  => 50,
					'type'   => array( 'simple', 'variable' ),
				)
			);
			if ( is_array( $extra ) ) {
				$seen = wp_list_pluck( $options, 'id' );
				foreach ( $extra as $product ) {
					if ( ! in_array( (int) $product->get_id(), $seen, true ) ) {
						$options[] = array(
							'id'    => (int) $product->get_id(),
							'label' => $product->get_name(),
							'sku'   => $product->get_sku(),
						);
					}
				}
			}
		}
		wp_localize_script( 'fit-shop-products-block', 'FIT_SHOP_EDITOR', array( 'productOptions' => $options ) );
	}
	add_action( 'enqueue_block_editor_assets', 'fit_shop_block_editor_assets' );
}
