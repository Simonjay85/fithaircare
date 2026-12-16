<?php
/**
 * Plugin Name: FIT Commerce
 * Description: Danh mục FIT Haircare, tồn kho combo theo thành phần và seed sản phẩm an toàn cho WooCommerce.
 * Version: 1.0.0
 * Requires at least: 6.9
 * Requires PHP: 8.4
 * Requires Plugins: woocommerce
 * Text Domain: fit-commerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FIT_COMMERCE_VERSION', '1.0.0' );
define( 'FIT_COMMERCE_FILE', __FILE__ );
define( 'FIT_COMMERCE_DIR', plugin_dir_path( __FILE__ ) );

require_once FIT_COMMERCE_DIR . 'includes/catalog.php';
require_once FIT_COMMERCE_DIR . 'includes/stock.php';
require_once FIT_COMMERCE_DIR . 'includes/seed.php';
require_once FIT_COMMERCE_DIR . 'includes/cli.php';

register_activation_hook( __FILE__, 'fit_commerce_install' );
add_action( 'plugins_loaded', 'fit_commerce_maybe_install', 1 );
add_action( 'plugins_loaded', 'fit_commerce_bootstrap', 20 );
add_action( 'before_woocommerce_init', 'fit_commerce_declare_hpos_compatibility' );

function fit_commerce_declare_hpos_compatibility(): void {
	if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', FIT_COMMERCE_FILE, true );
	}
}

/** Run schema upgrades before WooCommerce hooks depend on the operation table. */
function fit_commerce_maybe_install(): void {
	if ( get_option( 'fit_commerce_db_version' ) !== FIT_COMMERCE_VERSION ) {
		fit_commerce_install();
	}
}

function fit_commerce_bootstrap(): void {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return;
	}

	fit_commerce_register_hooks();
	fit_commerce_register_cli();
}

function fit_commerce_install(): void {
	global $wpdb;

	if ( ! isset( $wpdb ) || ! method_exists( $wpdb, 'get_charset_collate' ) ) {
		return;
	}

	require_once ABSPATH . 'wp-admin/includes/upgrade.php';
	if ( ! function_exists( 'dbDelta' ) ) {
		return;
	}
	$table          = $wpdb->prefix . 'fit_commerce_stock_ops';
	$charset_collate = $wpdb->get_charset_collate();
	$sql            = "CREATE TABLE {$table} (
		id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
		operation_key varchar(120) NOT NULL,
		operation_type varchar(24) NOT NULL,
		order_id bigint(20) unsigned NOT NULL DEFAULT 0,
		status varchar(20) NOT NULL,
		details longtext NULL,
		last_error varchar(100) NOT NULL DEFAULT '',
		created_at datetime NOT NULL,
		updated_at datetime NOT NULL,
		PRIMARY KEY  (id),
		UNIQUE KEY operation_key (operation_key),
		KEY order_id (order_id),
		KEY status (status)
	) {$charset_collate};";
	dbDelta( $sql );
	update_option( 'fit_commerce_db_version', FIT_COMMERCE_VERSION, false );
}
