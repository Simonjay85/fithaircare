<?php
/** Idempotent FIT product seeding. */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Create missing catalog rows. Existing products and variations are reused as-is.
 * Dry-run is the default; the caller must explicitly pass true to write.
 */
function fit_commerce_seed_catalog( bool $apply = false ): array {
	$result = array(
		'dry_run' => ! $apply,
		'created' => array(),
		'existing' => array(),
		'errors' => array(),
		'images' => array(),
	);

	if ( ! class_exists( 'WooCommerce' ) || ! function_exists( 'wc_get_product' ) ) {
		$result['errors'][] = 'Cần kích hoạt WooCommerce trước khi seed.';
		return $result;
	}

	$catalog = fit_commerce_catalog();
	if ( ! $apply ) {
		foreach ( $catalog as $catalog_key => $group ) {
			$slug = fit_commerce_catalog_slug( $catalog_key, $group );

			if ( 'simple' === $group['type'] ) {
				fit_commerce_seed_simple_product( $catalog_key, $group, false, $result );
				continue;
			}

			$parent = get_page_by_path( $slug, OBJECT, 'product' );
			$result[ $parent ? 'existing' : 'created' ][] = 'Sản phẩm ' . $group['name'] . ( $parent ? ' (giữ nguyên dữ liệu hiện có)' : ' (dự kiến tạo)' );
			foreach ( $group['variations'] as $sku => $variation ) {
				$result[ fit_commerce_existing_sku_id( $sku ) ? 'existing' : 'created' ][] = $sku . ( ! empty( $variation['components'] ) ? ' (tồn kho lấy từ thành phần)' : '' );
			}
		}
		return $result;
	}

	$terms = fit_commerce_ensure_global_attribute_terms();
	if ( is_wp_error( $terms ) ) {
		$result['errors'][] = $terms->get_error_message();
		return $result;
	}

	foreach ( $catalog as $catalog_key => $group ) {
		$slug = fit_commerce_catalog_slug( $catalog_key, $group );
		$parent_id = 0;

		if ( 'simple' === $group['type'] ) {
			fit_commerce_seed_simple_product( $catalog_key, $group, true, $result );
			continue;
		}

		$parent = get_page_by_path( $slug, OBJECT, 'product' );

		if ( $parent ) {
			$parent_product = wc_get_product( $parent->ID );
			if ( ! $parent_product || ! $parent_product->is_type( 'variable' ) ) {
				$result['errors'][] = 'Đường dẫn ' . $slug . ' đã được dùng bởi sản phẩm không phải variable; giữ nguyên dữ liệu.';
				continue;
			}
			$parent_id = $parent_product->get_id();
			$result['existing'][] = $group['name'] . ' (giữ nguyên thông tin và ảnh đã có)';
		} else {
			$parent_product = new WC_Product_Variable();
			$parent_product->set_name( $group['name'] );
			$parent_product->set_slug( $slug );
			$parent_product->set_status( 'publish' );
			$parent_product->set_description( $group['description'] );
			$parent_product->set_category_ids( fit_commerce_ensure_category( $group['category'] ) );
			$parent_product->set_manage_stock( false );
			$parent_product->update_meta_data( '_fit_catalog_seed', FIT_COMMERCE_VERSION );
			if ( ! empty( $group['bundle'] ) ) {
				$parent_product->update_meta_data( '_fit_bundle_parent', 'yes' );
			}
			$parent_id = $parent_product->save();
			if ( ! $parent_id ) {
				$result['errors'][] = 'Không tạo được sản phẩm ' . $group['name'] . '.';
				continue;
			}
		}

		$attribute_error = fit_commerce_set_parent_attribute( $parent_id, $terms );
		if ( is_wp_error( $attribute_error ) ) {
			$result['errors'][] = $attribute_error->get_error_message();
			continue;
		}

		if ( ! get_post_thumbnail_id( $parent_id ) ) {
			fit_commerce_attach_seed_image( wc_get_product( $parent_id ), $group['image'], $result );
		}

		foreach ( $group['variations'] as $sku => $variation_data ) {
			$existing_id = fit_commerce_existing_sku_id( $sku );
			if ( $existing_id ) {
				$existing_variation = wc_get_product( $existing_id );
				if ( ! $existing_variation || ! $existing_variation->is_type( 'variation' ) || $existing_variation->get_parent_id() !== $parent_id ) {
					$result['errors'][] = $sku . ' đã được dùng ở sản phẩm khác; giữ nguyên để tránh đổi liên kết.';
					continue;
				}
				$result['existing'][] = $sku . ' (giữ nguyên giá, giảm giá và tồn kho hiện có)';
				continue;
			}

			$variation = new WC_Product_Variation();
			$variation->set_parent_id( $parent_id );
			$variation->set_status( 'publish' );
			$variation->set_sku( $sku );
			$variation->set_attributes( array( 'pa_dong' => $variation_data['term'] ) );
			$variation->set_regular_price( (string) $variation_data['regular'] );
			$variation->set_sale_price( ! empty( $variation_data['sale'] ) ? (string) $variation_data['sale'] : '' );
			if ( ! empty( $variation_data['components'] ) ) {
				$variation->set_manage_stock( false );
				$variation->set_stock_status( 'outofstock' );
				$variation->update_meta_data( '_fit_bundle_components', wp_json_encode( $variation_data['components'] ) );
			} else {
				$variation->set_manage_stock( true );
				$variation->set_stock_quantity( 0 );
				$variation->set_stock_status( 'outofstock' );
				$variation->set_backorders( 'no' );
			}
			$variation->update_meta_data( '_fit_catalog_seed', FIT_COMMERCE_VERSION );
			if ( ! $variation->save() ) {
				$result['errors'][] = 'Không tạo được SKU ' . $sku . '.';
				continue;
			}
			$result['created'][] = $sku . ( ! empty( $variation_data['components'] ) ? ' (giá niêm yết ' . number_format( $variation_data['regular'], 0, ',', '.' ) . ' ₫; giá combo ' . number_format( $variation_data['sale'], 0, ',', '.' ) . ' ₫)' : ' (tồn kho khởi tạo 0, chưa mở bán đến khi nhập tồn)' );
		}

		if ( ! empty( $group['bundle'] ) ) {
			update_post_meta( $parent_id, '_fit_bundle_parent', 'yes' );
		}
	}

	return $result;
}

/** Resolve a catalog entry's public product slug without changing its stable internal key. */
function fit_commerce_catalog_slug( string $catalog_key, array $group ): string {
	$slug = isset( $group['slug'] ) ? (string) $group['slug'] : $catalog_key;
	return '' !== $slug ? $slug : $catalog_key;
}

/** Find a current or legacy path owned by a different product. */
function fit_commerce_seed_catalog_path_conflict( string $slug, array $group, int $expected_post_id = 0 ) {
	$legacy_slugs = isset( $group['legacy_slugs'] ) && is_array( $group['legacy_slugs'] ) ? $group['legacy_slugs'] : array();
	$paths        = array_values( array_unique( array_filter( array_merge( array( $slug ), $legacy_slugs ), 'is_string' ) ) );

	foreach ( $paths as $path ) {
		$post = get_page_by_path( $path, OBJECT, 'product' );
		if ( $post && (int) $post->ID !== $expected_post_id ) {
			return array(
				'slug' => $path,
				'post' => $post,
			);
		}
	}

	return false;
}

/** Seed one simple product while preferring its stable SKU and never rewriting an existing row. */
function fit_commerce_seed_simple_product( string $catalog_key, array $group, bool $apply, array &$result ): void {
	$slug        = fit_commerce_catalog_slug( $catalog_key, $group );
	$existing_id = fit_commerce_existing_sku_id( $group['sku'] );

	if ( ! $apply ) {
		if ( $existing_id ) {
			$conflict = fit_commerce_seed_catalog_path_conflict( $slug, $group, $existing_id );
			if ( $conflict ) {
				$result['errors'][] = 'Đường dẫn ' . $conflict['slug'] . ' thuộc một sản phẩm khác với SKU ' . $group['sku'] . '; giữ nguyên dữ liệu để kiểm tra thủ công.';
				return;
			}

			$result['existing'][] = 'Sản phẩm ' . $group['name'] . ' (giữ nguyên theo SKU ' . $group['sku'] . ')';
			$result['existing'][] = $group['sku'];
			return;
		}

		$conflict = fit_commerce_seed_catalog_path_conflict( $slug, $group );
		if ( $conflict ) {
			$result['errors'][] = 'Đường dẫn ' . $conflict['slug'] . ' đã được dùng nhưng chưa có SKU ' . $group['sku'] . '; kiểm tra thủ công trước khi tạo.';
			return;
		}

		$result['created'][] = 'Sản phẩm ' . $group['name'] . ' (dự kiến tạo)';
		$result['created'][] = $group['sku'] . ' (dự kiến tạo)';
		return;
	}

	if ( $existing_id ) {
		$existing_product = wc_get_product( $existing_id );
		if ( ! $existing_product || ! $existing_product->is_type( 'simple' ) ) {
			$result['errors'][] = $group['sku'] . ' đã gắn với một sản phẩm không phải simple; giữ nguyên để tránh trùng SKU.';
			return;
		}

		$conflict = fit_commerce_seed_catalog_path_conflict( $slug, $group, $existing_id );
		if ( $conflict ) {
			$result['errors'][] = 'Đường dẫn ' . $conflict['slug'] . ' thuộc một sản phẩm khác với SKU ' . $group['sku'] . '; giữ nguyên dữ liệu để kiểm tra thủ công.';
			return;
		}

		$result['existing'][] = $group['sku'] . ' (giữ nguyên giá, giảm giá, tồn kho và ảnh hiện có)';
		return;
	}

	$conflict = fit_commerce_seed_catalog_path_conflict( $slug, $group );
	if ( $conflict ) {
		$result['errors'][] = 'Đường dẫn ' . $conflict['slug'] . ' đã được dùng nhưng chưa có SKU ' . $group['sku'] . '; kiểm tra thủ công trước khi tạo.';
		return;
	}

	$product = new WC_Product_Simple();
	$product->set_name( $group['name'] );
	$product->set_slug( $slug );
	$product->set_status( 'publish' );
	$product->set_description( $group['description'] );
	$product->set_sku( $group['sku'] );
	$product->set_regular_price( (string) $group['regular'] );
	$product->set_sale_price( '' );
	$product->set_manage_stock( true );
	$product->set_stock_quantity( 0 );
	$product->set_stock_status( 'outofstock' );
	$product->set_backorders( 'no' );
	$product->set_category_ids( fit_commerce_ensure_category( $group['category'] ) );
	$product->update_meta_data( '_fit_catalog_seed', FIT_COMMERCE_VERSION );
	$product_id = $product->save();
	if ( ! $product_id ) {
		$result['errors'][] = 'Không tạo được SKU ' . $group['sku'] . '.';
		return;
	}

	fit_commerce_attach_seed_image( $product, $group['image'], $result );
	$result['created'][] = $group['sku'] . ' (tồn kho khởi tạo 0, chưa mở bán đến khi nhập tồn)';
}

function fit_commerce_existing_sku_id( string $sku ): int {
	if ( ! function_exists( 'wc_get_product_id_by_sku' ) ) {
		return 0;
	}
	return absint( wc_get_product_id_by_sku( $sku ) );
}

function fit_commerce_ensure_global_attribute_terms() {
	$attribute_name = 'dong';
	$attribute_id   = 0;
	foreach ( wc_get_attribute_taxonomies() as $attribute ) {
		if ( $attribute_name === $attribute->attribute_name ) {
			$attribute_id = (int) $attribute->attribute_id;
			break;
		}
	}

	if ( ! $attribute_id ) {
		$created = wc_create_attribute(
			array(
				'name'         => 'Dòng',
				'slug'         => $attribute_name,
			'type'         => 'select',
			'order_by'     => 'menu_order',
			'has_archives' => false,
			)
		);
		if ( is_wp_error( $created ) ) {
			return $created;
		}
		$attribute_id = (int) $created;
	}

	$taxonomy = wc_attribute_taxonomy_name( $attribute_name );
	if ( ! taxonomy_exists( $taxonomy ) ) {
		register_taxonomy( $taxonomy, array( 'product' ), array( 'hierarchical' => false, 'show_ui' => false, 'query_var' => true, 'rewrite' => false ) );
	}

	$terms = array();
	foreach ( array( 'ginger' => 'Gừng · Ginger', 'oudwood' => 'Trầm · Oudwood' ) as $slug => $name ) {
		$term = term_exists( $slug, $taxonomy );
		if ( ! $term ) {
			$term = wp_insert_term( $name, $taxonomy, array( 'slug' => $slug ) );
		}
		if ( is_wp_error( $term ) ) {
			return $term;
		}
		$terms[ $slug ] = (int) ( is_array( $term ) ? $term['term_id'] : $term );
	}

	return array( 'id' => $attribute_id, 'taxonomy' => $taxonomy, 'terms' => $terms );
}

function fit_commerce_set_parent_attribute( int $parent_id, array $attribute_data ) {
	$product = wc_get_product( $parent_id );
	if ( ! $product || ! $product->is_type( 'variable' ) ) {
		return new WP_Error( 'fit_attribute_parent', 'Sản phẩm biến thể không tồn tại.' );
	}

	$attributes = $product->get_attributes();
	$current    = $attributes[ $attribute_data['taxonomy'] ] ?? null;
	$options    = $current instanceof WC_Product_Attribute ? $current->get_options() : array();
	$options    = array_values( array_unique( array_merge( array_map( 'absint', $options ), array_values( $attribute_data['terms'] ) ) ) );

	$attribute = new WC_Product_Attribute();
	$attribute->set_id( (int) $attribute_data['id'] );
	$attribute->set_name( $attribute_data['taxonomy'] );
	$attribute->set_options( $options );
	$attribute->set_position( 0 );
	$attribute->set_visible( true );
	$attribute->set_variation( true );
	$attributes[ $attribute_data['taxonomy'] ] = $attribute;
	$product->set_attributes( $attributes );
	$product->save();

	return true;
}

function fit_commerce_ensure_category( string $name ): array {
	$existing = term_exists( $name, 'product_cat' );
	if ( ! $existing ) {
		$existing = wp_insert_term( $name, 'product_cat' );
	}
	if ( is_wp_error( $existing ) ) {
		return array();
	}
	return array( (int) ( is_array( $existing ) ? $existing['term_id'] : $existing ) );
}

function fit_commerce_attach_seed_image( $product, string $relative_path, array &$result ): void {
	if ( ! $product || $product->get_image_id() ) {
		return;
	}
	$image_id = fit_commerce_import_image_asset( $relative_path );
	if ( is_wp_error( $image_id ) ) {
		$result['errors'][] = $image_id->get_error_message();
		return;
	}
	if ( $image_id ) {
		$product->set_image_id( (int) $image_id );
		$product->save();
		$result['images'][] = $product->get_name() . ' ← ' . basename( $relative_path );
	}
}

function fit_commerce_import_image_asset( string $relative_path ) {
	$path = FIT_COMMERCE_DIR . ltrim( $relative_path, '/' );
	if ( ! is_file( $path ) ) {
		return new WP_Error( 'fit_image_missing', 'Thiếu ảnh sản phẩm cục bộ: ' . basename( $relative_path ) . '.' );
	}

	$existing = get_posts(
		array(
			'post_type'      => 'attachment',
			'post_status'    => 'inherit',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_key'       => '_fit_source_asset',
			'meta_value'     => $relative_path,
		)
	);
	if ( ! empty( $existing ) ) {
		return (int) $existing[0];
	}

	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$upload = wp_upload_bits( basename( $path ), null, file_get_contents( $path ) );
	if ( ! empty( $upload['error'] ) ) {
		return new WP_Error( 'fit_image_upload', 'Không thể nhập ảnh ' . basename( $path ) . ' vào thư viện media.' );
	}
	$attachment_id = wp_insert_attachment(
		array(
			'post_mime_type' => $upload['type'],
			'post_title'     => 'FIT ' . pathinfo( basename( $path ), PATHINFO_FILENAME ),
			'post_status'    => 'inherit',
		),
		$upload['file']
	);
	if ( is_wp_error( $attachment_id ) || ! $attachment_id ) {
		return new WP_Error( 'fit_image_attachment', 'Không tạo được ảnh media ' . basename( $path ) . '.' );
	}
	$metadata = wp_generate_attachment_metadata( $attachment_id, $upload['file'] );
	if ( is_array( $metadata ) ) {
		wp_update_attachment_metadata( $attachment_id, $metadata );
	}
	update_post_meta( $attachment_id, '_fit_source_asset', $relative_path );
	return (int) $attachment_id;
}
