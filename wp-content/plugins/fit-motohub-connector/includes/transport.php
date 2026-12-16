<?php
/** HMAC transport and retry worker. */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Validate explicit endpoint and environment configuration before any HTTP request. */
function fit_motohub_connector_config() {
	$env = defined( 'FIT_SYNC_ENV' ) ? (string) FIT_SYNC_ENV : '';
	if ( ! in_array( $env, array( 'local', 'production' ), true ) ) {
		return new WP_Error( 'fit_sync_environment', 'FIT_SYNC_ENV must be set to local or production.' );
	}
	if ( ! defined( 'FIT_SYNC_SECRET' ) || ! is_string( FIT_SYNC_SECRET ) || strlen( FIT_SYNC_SECRET ) < 32 ) {
		return new WP_Error( 'fit_sync_secret', 'FIT_SYNC_SECRET must contain at least 32 characters.' );
	}
	if ( ! defined( 'FIT_SYNC_URL' ) || ! is_string( FIT_SYNC_URL ) || '' === trim( FIT_SYNC_URL ) ) {
		return new WP_Error( 'fit_sync_url', 'FIT_SYNC_URL must contain the complete MotoHub sync endpoint.' );
	}

	$url   = trim( FIT_SYNC_URL );
	$parts = wp_parse_url( $url );
	if ( ! is_array( $parts ) || empty( $parts['scheme'] ) || empty( $parts['host'] ) || isset( $parts['user'] ) || isset( $parts['pass'] ) || isset( $parts['query'] ) || isset( $parts['fragment'] ) ) {
		return new WP_Error( 'fit_sync_url_invalid', 'FIT_SYNC_URL must be an absolute endpoint without credentials or query parameters.' );
	}
	if ( '/wp-json/motohub-fit/v1/sync' !== ( $parts['path'] ?? '' ) ) {
		return new WP_Error( 'fit_sync_url_path', 'FIT_SYNC_URL must point to /wp-json/motohub-fit/v1/sync.' );
	}

	$host       = strtolower( trim( $parts['host'], '[]' ) );
	$is_loopback = in_array( $host, array( 'localhost', '127.0.0.1', '::1' ), true );
	$is_local_host = $is_loopback || str_ends_with( $host, '.localhost' ) || str_ends_with( $host, '.local' ) || str_ends_with( $host, '.test' );
	if ( 'local' === $env && ! $is_local_host ) {
		return new WP_Error( 'fit_sync_local_host', 'A local FIT environment may only send to loopback, .localhost, .local or .test hosts.' );
	}
	if ( 'production' === $env && ( 'https' !== strtolower( $parts['scheme'] ) || $is_local_host ) ) {
		return new WP_Error( 'fit_sync_production_url', 'A production FIT environment requires an HTTPS non-local endpoint.' );
	}
	if ( ! in_array( strtolower( $parts['scheme'] ), array( 'http', 'https' ), true ) || ( isset( $parts['port'] ) && ( (int) $parts['port'] < 1 || (int) $parts['port'] > 65535 ) ) ) {
		return new WP_Error( 'fit_sync_url_scheme', 'FIT_SYNC_URL must use a valid HTTP or HTTPS URL.' );
	}

	if ( function_exists( 'wp_get_environment_type' ) ) {
		$wp_env = wp_get_environment_type();
		if ( ( 'production' === $env && 'production' !== $wp_env ) || ( 'local' === $env && 'production' === $wp_env ) ) {
			return new WP_Error( 'fit_sync_environment_mismatch', 'FIT_SYNC_ENV does not match the WordPress environment type.' );
		}
	}

	return array( 'env' => $env, 'secret' => FIT_SYNC_SECRET, 'url' => $url );
}

function fit_motohub_connector_sign( string $timestamp, string $body, string $secret ): string {
	return hash_hmac( 'sha256', $timestamp . '.' . $body, $secret );
}

/** Process due queue rows. Responses and errors are recorded without logging response bodies. */
function fit_motohub_connector_process_queue( int $limit = 10 ): array {
	global $wpdb;
	$table = fit_motohub_connector_table();
	$now   = current_time( 'mysql', true );
	$stale = gmdate( 'Y-m-d H:i:s', time() - 900 );
	$wpdb->query(
		$wpdb->prepare(
			"UPDATE {$table} SET status = %s, updated_at = %s WHERE status = %s AND updated_at < %s",
			'pending',
			$now,
			'processing',
			$stale
		)
	);

	$limit = min( 100, max( 1, $limit ) );
	$ids   = $wpdb->get_col(
		$wpdb->prepare(
			"SELECT id FROM {$table} WHERE status = %s AND (next_attempt_at IS NULL OR next_attempt_at <= %s) ORDER BY id ASC LIMIT %d",
			'pending',
			$now,
			$limit
		)
	);
	$result = array( 'sent' => 0, 'retried' => 0, 'failed' => 0, 'skipped' => 0 );

	foreach ( $ids as $queue_id ) {
		$claimed = $wpdb->query(
			$wpdb->prepare(
				"UPDATE {$table} SET status = %s, attempts = attempts + 1, updated_at = %s WHERE id = %d AND status = %s AND (next_attempt_at IS NULL OR next_attempt_at <= %s)",
				'processing',
				$now,
				(int) $queue_id,
				'pending',
				$now
			)
		);
		if ( 1 !== $claimed ) {
			$result['skipped']++;
			continue;
		}

		$row = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$table} WHERE id = %d LIMIT 1", (int) $queue_id ), ARRAY_A );
		if ( ! is_array( $row ) ) {
			$result['failed']++;
			continue;
		}
		$payload = json_decode( (string) $row['payload'], true );
		$config  = fit_motohub_connector_config();
		if ( is_wp_error( $config ) ) {
			fit_motohub_connector_finish_attempt( $row, false, 0, $config->get_error_code(), false );
			$result['failed']++;
			continue;
		}
		if ( ! is_array( $payload ) || ( $payload['env'] ?? null ) !== $config['env'] ) {
			fit_motohub_connector_finish_attempt( $row, false, 0, 'environment_mismatch', false );
			$result['failed']++;
			continue;
		}

		$body      = wp_json_encode( $payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE );
		$timestamp = (string) time();
		if ( ! is_string( $body ) || '' === $body ) {
			fit_motohub_connector_finish_attempt( $row, false, 0, 'payload_encode', false );
			$result['failed']++;
			continue;
		}
		$response = wp_remote_post(
			$config['url'],
			array(
				'timeout'             => 15,
				'redirection'         => 0,
				'blocking'            => true,
				'sslverify'           => true,
				'limit_response_size' => 4096,
				'headers'             => array(
					'Content-Type'  => 'application/json; charset=utf-8',
					'Accept'        => 'application/json',
					'X-FIT-Timestamp' => $timestamp,
					'X-FIT-Signature' => fit_motohub_connector_sign( $timestamp, $body, $config['secret'] ),
				),
				'body'                => $body,
			)
		);

		if ( is_wp_error( $response ) ) {
			$final_status = fit_motohub_connector_finish_attempt( $row, false, 0, 'network_error', true );
			$result[ 'pending' === $final_status ? 'retried' : 'failed' ]++;
			continue;
		}

		$http_status = (int) wp_remote_retrieve_response_code( $response );
		if ( $http_status >= 200 && $http_status < 300 ) {
			fit_motohub_connector_finish_attempt( $row, true, $http_status, '', false );
			$result['sent']++;
			continue;
		}

		$retryable = in_array( $http_status, array( 408, 425, 429 ), true ) || ( $http_status >= 500 && $http_status <= 599 );
		$final_status = fit_motohub_connector_finish_attempt( $row, false, $http_status, 'http_' . $http_status, $retryable );
		$result[ 'pending' === $final_status ? 'retried' : 'failed' ]++;
	}

	return $result;
}

function fit_motohub_connector_finish_attempt( array $row, bool $sent, int $http_status, string $error, bool $retryable ): string {
	global $wpdb;
	$table    = fit_motohub_connector_table();
	$attempts = (int) $row['attempts'];
	$max      = 8;
	$can_retry = $retryable && $attempts < $max;
	$status    = $sent ? 'sent' : ( $can_retry ? 'pending' : 'failed' );
	$next      = null;
	if ( $can_retry ) {
		$delay = min( 21600, 60 * ( 2 ** min( 8, max( 0, $attempts - 1 ) ) ) );
		$next  = gmdate( 'Y-m-d H:i:s', time() + $delay );
	}
	$wpdb->update(
		$table,
		array(
			'status'           => $status,
			'next_attempt_at'  => $next,
			'last_http_status' => $http_status,
			'last_error'       => sanitize_key( $error ),
			'updated_at'       => current_time( 'mysql', true ),
			'sent_at'          => $sent ? current_time( 'mysql', true ) : null,
		),
		array( 'id' => (int) $row['id'], 'status' => 'processing' ),
		array( '%s', '%s', '%d', '%s', '%s', '%s' ),
		array( '%d', '%s' )
	);
	return $status;
}
