<?php
/** Styles for the five informational pages and the FIT Journal only. */
defined( 'ABSPATH' ) || exit;

add_action( 'wp_enqueue_scripts', static function () {
    $asset = 'assets/css/guide.css';
    if ( is_readable( FIT_HAIRCARE_DIR . $asset ) ) {
        $after = wp_style_is( 'fit-collection', 'enqueued' ) ? 'fit-collection' : 'fit-haircare-theme';
        wp_enqueue_style( 'fit-guide', FIT_HAIRCARE_URI . $asset, array( $after ), (string) filemtime( FIT_HAIRCARE_DIR . $asset ) );
    }
}, 120 );
