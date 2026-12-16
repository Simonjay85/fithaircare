<?php
/** Local durable queue and privacy-safe delivery log. */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function fit_motohub_connector_table(): string {
	global $wpdb;
	return $wpdb->prefix . 'fit_motohub_sync_queue';
}

function fit_motohub_connector_install(): void {
	global $wpdb;
	if ( ! isset( $wpdb ) || ! method_exists( $wpdb, 'get_charset_collate' ) || ! defined( 'ABSPATH' ) ) {
		return;
	}

	require_once ABSPATH . 'wp-admin/includes/upgrade.php';
	if ( ! function_exists( 'dbDelta' ) ) {
		return;
	}

	$table           = fit_motohub_connector_table();
	$charset_collate = $wpdb->get_charset_collate();
	$sql             = "CREATE TABLE {$table} (
		id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
		order_id bigint(20) unsigned NOT NULL,
		event_key char(64) NOT NULL,
		payload longtext NOT NULL,
		status varchar(20) NOT NULL DEFAULT 'pending',
		attempts smallint(5) unsigned NOT NULL DEFAULT 0,
		next_attempt_at datetime NULL,
		last_http_status smallint(5) unsigned NOT NULL DEFAULT 0,
		last_error varchar(100) NOT NULL DEFAULT '',
		created_at datetime NOT NULL,
		updated_at datetime NOT NULL,
		sent_at datetime NULL,
		PRIMARY KEY  (id),
		UNIQUE KEY event_key (event_key),
		KEY order_id (order_id),
		KEY status_next_attempt (status,next_attempt_at)
	) {$charset_collate};";
	dbDelta( $sql );
	update_option( 'fit_motohub_connector_db_version', FIT_MOTOHUB_CONNECTOR_VERSION, false );
}

/** Queue a WooCommerce order after checkout, a status change, or a refund. */
function fit_motohub_connector_queue_order( $order_id, ...$unused ): void {
	$order = is_object( $order_id ) ? $order_id : wc_get_order( absint( $order_id ) );
	// WooCommerce may create the order shell before saving line items.
	if ( ! $order || ! $order->get_items( 'line_item' ) ) {
		return;
	}
	$result = fit_motohub_connector_enqueue_order( $order );
	if ( is_wp_error( $result ) ) {
		fit_motohub_connector_log_error( 'order_' . absint( $order->get_id() ), $result->get_error_code() );
	}
}

/** Store a payload snapshot. The unique payload hash makes hooks and backfills idempotent. */
function fit_motohub_connector_enqueue_order( $order ) {
	global $wpdb;
	$env = defined( 'FIT_SYNC_ENV' ) ? (string) FIT_SYNC_ENV : '';
	$payload = fit_motohub_connector_order_payload( $order, $env );
	if ( is_wp_error( $payload ) ) {
		return $payload;
	}

	$encoded = wp_json_encode( $payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE );
	if ( ! is_string( $encoded ) || '' === $encoded ) {
		return new WP_Error( 'fit_sync_encode', 'Could not encode the order snapshot.' );
	}
	$event_key = hash( 'sha256', $payload['id'] . '|' . $encoded );
	$now       = current_time( 'mysql', true );
	$table     = fit_motohub_connector_table();
	$inserted  = $wpdb->insert(
		$table,
		array(
			'order_id'   => (int) $payload['id'],
			'event_key'  => $event_key,
			'payload'    => $encoded,
			'status'     => 'pending',
			'attempts'   => 0,
			'created_at' => $now,
			'updated_at' => $now,
		),
		array( '%d', '%s', '%s', '%s', '%d', '%s', '%s' )
	);
	if ( $inserted ) {
		return (int) $wpdb->insert_id;
	}

	$existing_id = $wpdb->get_var( $wpdb->prepare( "SELECT id FROM {$table} WHERE event_key = %s LIMIT 1", $event_key ) );
	if ( $existing_id ) {
		return (int) $existing_id;
	}
	return new WP_Error( 'fit_sync_queue_write', 'Could not store the order snapshot in the local queue.' );
}

function fit_motohub_connector_log_error( string $reference, string $error_code ): void {
	if ( function_exists( 'error_log' ) ) {
		error_log( 'FIT MotoHub Connector: ' . sanitize_key( $reference ) . ' ' . sanitize_key( $error_code ) );
	}
}

/** Return only operational fields; payload contents are deliberately omitted from the log. */
function fit_motohub_connector_get_queue_rows( int $limit = 25 ): array {
	global $wpdb;
	$limit = min( 100, max( 1, $limit ) );
	$table = fit_motohub_connector_table();
	$rows  = $wpdb->get_results(
		$wpdb->prepare(
			"SELECT id, order_id, status, attempts, next_attempt_at, last_http_status, last_error, created_at, updated_at, sent_at FROM {$table} ORDER BY id DESC LIMIT %d",
			$limit
		),
		ARRAY_A
	);
	return is_array( $rows ) ? $rows : array();
}

function fit_motohub_connector_retry_queue_item( int $queue_id ) {
	global $wpdb;
	if ( $queue_id < 1 ) {
		return new WP_Error( 'fit_sync_queue_id', 'Queue ID must be positive.' );
	}
	$table   = fit_motohub_connector_table();
	$updated = $wpdb->update(
		$table,
		array(
			'status'           => 'pending',
			'attempts'         => 0,
			'next_attempt_at'  => null,
			'last_http_status' => 0,
			'last_error'       => '',
			'updated_at'       => current_time( 'mysql', true ),
		),
		array( 'id' => $queue_id, 'status' => 'failed' ),
		array( '%s', '%d', '%s', '%d', '%s', '%s' ),
		array( '%d', '%s' )
	);
	if ( 1 === $updated ) {
		return true;
	}
	return new WP_Error( 'fit_sync_queue_retry', 'Queue item was not found or is not in failed state.' );
}
