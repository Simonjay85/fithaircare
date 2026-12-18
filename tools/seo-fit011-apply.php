<?php
/**
 * FIT-011: set approved Rank Math metadata on exact contracted URLs.
 * Run with WP-CLI eval-file only after backup. Idempotent; does not touch orders, checkout or product prices.
 */
if ( ! defined( 'ABSPATH' ) || ! function_exists( 'update_post_meta' ) ) { exit( 2 ); }
$expected = 'https://fithaircare.vn';
if ( untrailingslashit( home_url() ) !== $expected || ! is_plugin_active( 'seo-by-rank-math/rank-math.php' ) ) {
    WP_CLI::error( 'Unexpected site or Rank Math not active; no changes' );
}
$products = array(
 'active-shampoo' => array(
 'Dầu gội Active Shampoo 250 ml Gừng & Trầm | FIT Haircare Việt Nam',
 'Dầu gội Active Shampoo 250 ml tại FIT Haircare Việt Nam: chọn hương Gừng (Ginger) hoặc Trầm (Oudwood). Xem giá 535.000 ₫ và hướng dẫn dùng trên chai.'
 ),
 'active-conditioner' => array(
 'Dầu xả Active Conditioner 250 ml Gừng & Trầm | FIT Haircare Việt Nam',
 'Dầu xả Active Conditioner 250 ml dùng sau bước gội: chọn Gừng (Ginger) hoặc Trầm (Oudwood) cùng dòng với dầu gội. Xem giá 625.000 ₫ tại FIT Việt Nam.'
 ),
 'phyto-boost' => array(
 'Serum Phyto Boost 250 ml – Bước 3 chăm sóc tóc | FIT Haircare Việt Nam',
 'Serum Phyto Boost 250 ml của FIT Haircare Việt Nam, dùng sau bước gội và xả theo hướng dẫn trên bao bì. Xem giá 1.500.000 ₫; có thể mua theo Bộ ba.'
 ),
 'duo' => array(
 'Bộ gội & xả Active 250 ml Gừng hoặc Trầm | FIT Haircare Việt Nam',
 'Bộ đôi Active Shampoo + Active Conditioner 250 ml cùng hương Gừng hoặc Trầm. Giá bộ 1.100.000 ₫, giảm 60.000 ₫ so với mua lẻ 1.160.000 ₫.'
 ),
 'trio' => array(
 'Bộ ba FIT Haircare 250 ml: gội, xả & serum | FIT Haircare Việt Nam',
 'Bộ ba FIT gồm Active Shampoo, Active Conditioner cùng hương và serum Phyto Boost, mỗi chai 250 ml. Giá bộ 2.400.000 ₫, giảm 260.000 ₫ so với mua lẻ.'
 ),
);
$posts = array();
$product_skus = array(
 'phyto-boost' => 'FIT-KT-250',
);
foreach ( $products as $slug => $copy ) {
 $post = null;
 if ( isset( $product_skus[ $slug ] ) ) {
  $sku = $product_skus[ $slug ];
  if ( ! function_exists( 'wc_get_product_id_by_sku' ) || ! function_exists( 'wc_get_product' ) ) {
   WP_CLI::error( "Cannot resolve $slug by stable SKU $sku; no changes" );
  }
  $product_id = absint( wc_get_product_id_by_sku( $sku ) );
  if ( $product_id ) {
   $product = wc_get_product( $product_id );
   if ( ! $product || ! $product->is_type( 'simple' ) || $product->get_sku() !== $sku ) {
    WP_CLI::error( "SKU $sku is not the expected simple product; no changes" );
   }
   $post = get_post( $product_id );
  } else {
   $post = get_page_by_path( $slug, OBJECT, 'product' );
   $product = $post ? wc_get_product( $post->ID ) : false;
   if ( ! $product || ! $product->is_type( 'simple' ) || $product->get_sku() !== $sku ) {
    WP_CLI::error( "Product $slug does not resolve to SKU $sku; no changes" );
   }
  }
 } else {
  $post = get_page_by_path( $slug, OBJECT, 'product' );
 }
 if ( ! $post || 'publish' !== $post->post_status ) { WP_CLI::error( "Product $slug missing; no changes" ); }
 if ( 'product' !== get_post_type( $post ) ) { WP_CLI::error( "Product $slug resolved outside the product post type; no changes" ); }
 $posts[] = array( $post->ID, $slug, $copy[0], $copy[1] );
}
$pages = array(
 array( get_option( 'woocommerce_shop_page_id' ), 'cua-hang', 'Cửa hàng FIT Haircare | Dầu gội, dầu xả, serum và bộ chăm sóc tóc', 'Khám phá dầu gội Active Shampoo, dầu xả Active Conditioner, serum Phyto Boost và bộ chăm sóc tóc FIT Haircare. Chọn hương Gừng hoặc Trầm theo sở thích.' ),
 array( get_option( 'page_for_posts' ), 'kien-thuc', 'Kiến thức chăm sóc tóc | FIT Haircare Việt Nam', 'Tìm hiểu cách lựa chọn dầu gội, dầu xả, serum và xây dựng thói quen chăm sóc tóc cùng FIT Haircare. Nội dung tham khảo, đối chiếu hướng dẫn trên nhãn.' )
);
foreach ( $pages as $data ) {
 $p = get_post( (int) $data[0] );
 if ( ! $p || 'publish' !== $p->post_status || $p->post_name !== $data[1] ) { WP_CLI::error( "Unexpected archive page {$data[1]}; no changes" ); }
 $posts[] = array( $p->ID, $data[1], $data[2], $data[3] );
}
foreach ( $posts as $data ) {
 update_post_meta( $data[0], 'rank_math_title', $data[2] );
 update_post_meta( $data[0], 'rank_math_description', $data[3] );
 WP_CLI::log( "{$data[1]}: updated id={$data[0]}" );
}
$opt = get_option( 'rank-math-options-titles', array() );
$opt['homepage_description'] = 'FIT Haircare Việt Nam giới thiệu dầu gội Active Shampoo, dầu xả Active Conditioner và serum Phyto Boost 250 ml. Khám phá hương Gừng, Trầm và các bộ chăm sóc tóc.';
update_option( 'rank-math-options-titles', $opt );
WP_CLI::success( 'FIT-011 Rank Math metadata saved; validate live output before acceptance.' );
