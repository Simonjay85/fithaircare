<?php
/**
 * Plugin Name: FIT Gutenberg Blocks
 * Description: Editable FIT Haircare patterns, using native WordPress blocks. Does not change any existing template, product, or checkout.
 * Version: 0.1.0
 * Requires at least: 6.4
 * Requires PHP: 8.0
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function fitgb_register_patterns() {
    if ( get_template() !== 'fit-haircare' ) { return; }
    register_block_pattern_category( 'fit-haircare', array( 'label' => 'FIT Haircare' ) );
    $patterns = array(
        'hero' => 'FIT · Ảnh mở đầu và nút khám phá',
        'compare' => 'FIT · Chọn hương Gừng hoặc Trầm',
        'routine' => 'FIT · Quy trình chăm tóc 3 bước',
        'faq' => 'FIT · Câu hỏi mở rộng',
        'catalog' => 'FIT · Dẫn đến bộ sưu tập',
        'journal' => 'FIT · Bố cục trang Kiến thức',
        'support' => 'FIT · Hướng dẫn liên hệ',
        'homepage' => 'FIT · Bố cục trang chủ',
        'guide-page' => 'FIT · Bố cục bài hướng dẫn',
    );
    foreach ( $patterns as $key => $title ) {
        $file = __DIR__ . '/patterns/' . $key . '.html';
        if ( ! is_readable( $file ) ) { continue; }
        $content = file_get_contents( $file );
        if ( false === $content ) { continue; }
        register_block_pattern( 'fit-haircare/' . $key, array(
            'title' => $title,
            'categories' => array( 'fit-haircare' ),
            'postTypes' => str_contains( $key, 'page' ) || in_array( $key, array( 'hero', 'journal' ), true ) ? array( 'page' ) : array( 'page', 'post' ),
            'content' => strtr( $content, array(
                '%%HOME%%' => esc_url( untrailingslashit( home_url() ) ),
                '%%ASSETS%%' => esc_url( get_template_directory_uri() . '/assets/images' ),
            ) ),
        ) );
    }
}
add_action( 'init', 'fitgb_register_patterns' );

function fitgb_block_styles() {
    if ( get_template() !== 'fit-haircare' ) { return; }
    wp_enqueue_style( 'fitgb-patterns', plugins_url( 'patterns.css', __FILE__ ), array(), (string) filemtime( __DIR__ . '/patterns.css' ) );
}
add_action( 'enqueue_block_assets', 'fitgb_block_styles' );

function fitgb_page_templates( $templates ) {
    if ( get_template() === 'fit-haircare' ) { $templates['fitgb-editorial'] = 'FIT · Trang Gutenberg'; }
    return $templates;
}
add_filter( 'theme_page_templates', 'fitgb_page_templates' );

function fitgb_pick_template( $template ) {
    if ( get_template() !== 'fit-haircare' || ! is_page() || is_home() ) { return $template; }
    if ( function_exists( 'is_woocommerce' ) && ( is_woocommerce() || is_cart() || is_checkout() || is_account_page() ) ) { return $template; }
    if ( is_page( array( 'tra-cuu-don-hang', 'lien-he' ) ) || 'fitgb-editorial' !== get_page_template_slug( get_queried_object_id() ) ) { return $template; }
    return __DIR__ . '/editorial.php';
}
add_filter( 'template_include', 'fitgb_pick_template', 80 );

/** Render editable blocks for the two classic virtual page templates only. */
function fitgb_render_editorial_page( int $id, string $class ): bool {
    $routes = array( 'fitgb-home-lead' => 'trang-chu', 'fitgb-journal-extra' => 'kien-thuc' );
    $post = get_post( $id );
    if ( ! isset( $routes[$class] ) || ! $post || $post->post_name !== $routes[$class] || $post->post_status !== 'publish' || $post->post_type !== 'page' || ! has_block( 'core/group', $post ) || ! str_contains( $post->post_content, 'fit-g' ) ) { return false; }
    printf( '<div class="fit-container %s">', esc_attr( $class ) );
    echo apply_filters( 'the_content', $post->post_content ); // Standard WordPress rendering of editable page blocks.
    echo '</div>';
    return true;
}

require_once __DIR__ . '/dna/fit-dna.php';
