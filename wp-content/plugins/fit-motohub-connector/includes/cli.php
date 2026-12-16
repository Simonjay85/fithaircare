<?php
/** Local WP-CLI operations for connector backfill, queue processing and logs. */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function fit_motohub_connector_register_cli(): void {
	if ( ! defined( 'WP_CLI' ) || ! WP_CLI || ! class_exists( 'WP_CLI' ) ) {
		return;
	}
	WP_CLI::add_command( 'fit-motohub-connector backfill', 'fit_motohub_connector_cli_backfill' );
	WP_CLI::add_command( 'fit-motohub-connector retry', 'fit_motohub_connector_cli_retry' );
	WP_CLI::add_command( 'fit-motohub-connector process', 'fit_motohub_connector_cli_process' );
	WP_CLI::add_command( 'fit-motohub-connector log', 'fit_motohub_connector_cli_log' );
}

/**
 * Backfill one order or an inclusive order-ID range. Default mode is read-only;
 * --apply adds valid snapshots to the local queue and does not send immediately.
 */
function fit_motohub_connector_cli_backfill( array $args, array $assoc_args ): void {
	$start = isset( $args[0] ) ? absint( $args[0] ) : 0;
	$end   = isset( $assoc_args['to'] ) ? absint( $assoc_args['to'] ) : $start;
	if ( ! $start || ! $end || $end < $start || ( $end - $start ) > 5000 ) {
		WP_CLI::error( 'Cú pháp: wp fit-motohub-connector backfill <order-id> [--to=<order-id>] [--apply]; khoảng tối đa 5.001 ID.' );
	}

	$apply   = isset( $assoc_args['apply'] );
	$queued  = 0;
	$skipped = 0;
	$errors  = 0;
	for ( $order_id = $start; $order_id <= $end; $order_id++ ) {
		$order = wc_get_order( $order_id );
		if ( ! $order ) {
			$skipped++;
			continue;
		}
		$payload = fit_motohub_connector_order_payload( $order, defined( 'FIT_SYNC_ENV' ) ? (string) FIT_SYNC_ENV : '' );
		if ( is_wp_error( $payload ) ) {
			WP_CLI::warning( 'Đơn #' . $order_id . ': ' . $payload->get_error_code() );
			$errors++;
			continue;
		}
		if ( ! $apply ) {
			WP_CLI::log( 'Hợp lệ: đơn #' . $order_id . ', trạng thái ' . $payload['status'] . ', ' . count( $payload['items'] ) . ' dòng.' );
			$queued++;
			continue;
		}
		$result = fit_motohub_connector_enqueue_order( $order );
		if ( is_wp_error( $result ) ) {
			WP_CLI::warning( 'Đơn #' . $order_id . ': ' . $result->get_error_code() );
			$errors++;
			continue;
		}
		WP_CLI::log( 'Đã đưa đơn #' . $order_id . ' vào hàng đợi nội bộ, mục #' . $result . '.' );
		$queued++;
	}

	WP_CLI::log( sprintf( '%s; hợp lệ/đã xếp hàng: %d, bỏ qua: %d, lỗi: %d.', $apply ? 'Hoàn tất backfill' : 'Xem trước, chưa ghi', $queued, $skipped, $errors ) );
	if ( $errors ) {
		WP_CLI::halt( 1, 'Có đơn cần xử lý trước khi backfill hoàn tất.' );
	}
}

function fit_motohub_connector_cli_retry( array $args, array $assoc_args ): void {
	$queue_id = isset( $args[0] ) ? absint( $args[0] ) : 0;
	if ( ! $queue_id ) {
		WP_CLI::error( 'Cú pháp: wp fit-motohub-connector retry <queue-id> [--apply]' );
	}
	if ( ! isset( $assoc_args['apply'] ) ) {
		WP_CLI::log( 'Xem trước; thêm --apply để đặt lại mục lỗi về pending. Cron sẽ thử gửi lại.' );
		return;
	}
	$result = fit_motohub_connector_retry_queue_item( $queue_id );
	if ( is_wp_error( $result ) ) {
		WP_CLI::error( $result->get_error_message() );
	}
	WP_CLI::success( 'Đã đưa mục #' . $queue_id . ' về pending.' );
}

function fit_motohub_connector_cli_process( array $args, array $assoc_args ): void {
	$limit = isset( $assoc_args['limit'] ) ? absint( $assoc_args['limit'] ) : 10;
	$result = fit_motohub_connector_process_queue( $limit );
	WP_CLI::log( sprintf( 'Gửi thành công: %d; chờ thử lại: %d; lỗi: %d; bỏ qua: %d.', $result['sent'], $result['retried'], $result['failed'], $result['skipped'] ) );
}

function fit_motohub_connector_cli_log( array $args, array $assoc_args ): void {
	$limit = isset( $assoc_args['limit'] ) ? absint( $assoc_args['limit'] ) : 25;
	$rows  = fit_motohub_connector_get_queue_rows( $limit );
	if ( empty( $rows ) ) {
		WP_CLI::log( 'Hàng đợi FIT đang trống.' );
		return;
	}
	WP_CLI\Utils\format_items(
		'table',
		$rows,
		array( 'id', 'order_id', 'status', 'attempts', 'next_attempt_at', 'last_http_status', 'last_error', 'created_at', 'updated_at', 'sent_at' )
	);
}
