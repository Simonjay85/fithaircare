<?php
/**
 * Plugin Name: FIT MotoHub Connector
 * Description: Queues privacy-minimized WooCommerce order snapshots for the FIT MotoHub project.
 * Version: 1.0.0
 * Requires at least: 6.9
 * Requires PHP: 8.4
 * Requires Plugins: woocommerce
 * Text Domain: fit-motohub-connector
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FIT_MOTOHUB_CONNECTOR_VERSION', '1.0.0' );
define( 'FIT_MOTOHUB_CONNECTOR_FILE', __FILE__ );
define( 'FIT_MOTOHUB_CONNECTOR_DIR', plugin_dir_path( __FILE__ ) );

require_once FIT_MOTOHUB_CONNECTOR_DIR . 'includes/payload.php';
require_once FIT_MOTOHUB_CONNECTOR_DIR . 'includes/queue.php';
require_once FIT_MOTOHUB_CONNECTOR_DIR . 'includes/transport.php';
require_once FIT_MOTOHUB_CONNECTOR_DIR . 'includes/cli.php';

register_activation_hook( __FILE__, 'fit_motohub_connector_install' );
register_deactivation_hook( __FILE__, 'fit_motohub_connector_deactivate' );
add_action( 'plugins_loaded', 'fit_motohub_connector_maybe_install', 1 );
add_action( 'plugins_loaded', 'fit_motohub_connector_bootstrap', 20 );
add_filter( 'cron_schedules', 'fit_motohub_connector_cron_schedules' );
add_action( 'fit_motohub_connector_process_queue', 'fit_motohub_connector_process_queue' );

function fit_motohub_connector_maybe_install(): void {
	if ( get_option( 'fit_motohub_connector_db_version' ) !== FIT_MOTOHUB_CONNECTOR_VERSION ) {
		fit_motohub_connector_install();
	}
}

function fit_motohub_connector_bootstrap(): void {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return;
	}

	add_action( 'woocommerce_new_order', 'fit_motohub_connector_queue_order', 30, 1 );
	add_action( 'woocommerce_checkout_order_processed', 'fit_motohub_connector_queue_order', 30, 1 );
	add_action( 'woocommerce_order_status_changed', 'fit_motohub_connector_queue_order', 30, 1 );
	add_action( 'woocommerce_order_refunded', 'fit_motohub_connector_queue_order', 30, 2 );
	fit_motohub_connector_register_cli();

	if ( ! wp_next_scheduled( 'fit_motohub_connector_process_queue' ) ) {
		wp_schedule_event( time() + 60, 'fit_five_minutes', 'fit_motohub_connector_process_queue' );
	}
}

function fit_motohub_connector_cron_schedules( array $schedules ): array {
	$schedules['fit_five_minutes'] = array(
		'interval' => 5 * MINUTE_IN_SECONDS,
		'display'  => 'FIT every five minutes',
	);
	return $schedules;
}

function fit_motohub_connector_deactivate(): void {
	wp_clear_scheduled_hook( 'fit_motohub_connector_process_queue' );
}
