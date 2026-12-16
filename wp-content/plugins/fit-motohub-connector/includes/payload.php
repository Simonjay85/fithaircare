<?php
/** Privacy-minimized order snapshot builder for the FIT sync contract. */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Convert a WooCommerce date object to an explicit UTC ISO-8601 string. */
function fit_motohub_connector_iso_date( $date ): ?string {
	if ( ! is_object( $date ) || ! method_exists( $date, 'getTimestamp' ) ) {
		return null;
	}
	$timestamp = (int) $date->getTimestamp();
	return $timestamp > 0 ? gmdate( 'Y-m-d\TH:i:s\Z', $timestamp ) : null;
}

/** Convert a WooCommerce amount to whole VND units. */
function fit_motohub_connector_vnd( $amount ): ?int {
	if ( ! is_numeric( $amount ) || (float) $amount < 0 ) {
		return null;
	}
	return (int) round( (float) $amount, 0, PHP_ROUND_HALF_UP );
}

/** Build an allowlisted payload. Customer, address, email, phone and notes are never read. */
function fit_motohub_connector_order_payload( $order, string $env ) {
	if ( ! in_array( $env, array( 'local', 'production' ), true ) ) {
		return new WP_Error( 'fit_sync_environment', 'FIT_SYNC_ENV must be local or production.' );
	}
	if ( ! is_object( $order ) || ! method_exists( $order, 'get_id' ) || ! method_exists( $order, 'get_items' ) ) {
		return new WP_Error( 'fit_sync_order', 'A valid WooCommerce order is required.' );
	}

	$order_id = absint( $order->get_id() );
	$placed   = fit_motohub_connector_iso_date( $order->get_date_created() );
	$updated  = fit_motohub_connector_iso_date( $order->get_date_modified() );
	if ( ! $order_id || ! $placed || ! $updated ) {
		return new WP_Error( 'fit_sync_order_dates', 'Order ID, creation time and update time are required.' );
	}

	$items = array();
	foreach ( $order->get_items( 'line_item' ) as $item ) {
		$product = is_object( $item ) && method_exists( $item, 'get_product' ) ? $item->get_product() : false;
		$sku     = $product && method_exists( $product, 'get_sku' ) ? strtoupper( trim( (string) $product->get_sku() ) ) : '';
		$qty     = is_object( $item ) && method_exists( $item, 'get_quantity' ) ? absint( $item->get_quantity() ) : 0;
		$subtotal     = is_object( $item ) && method_exists( $item, 'get_subtotal' ) ? (float) $item->get_subtotal() : null;
		$subtotal_tax = is_object( $item ) && method_exists( $item, 'get_subtotal_tax' ) ? (float) $item->get_subtotal_tax() : null;
		$line_total   = is_object( $item ) && method_exists( $item, 'get_total' ) ? (float) $item->get_total() : null;
		$total_tax    = is_object( $item ) && method_exists( $item, 'get_total_tax' ) ? (float) $item->get_total_tax() : null;
		$price_total  = null !== $subtotal && null !== $subtotal_tax ? fit_motohub_connector_vnd( $subtotal + $subtotal_tax ) : null;
		$actual       = null !== $line_total && null !== $total_tax ? fit_motohub_connector_vnd( $line_total + $total_tax ) : null;
		$price        = null !== $price_total && $qty > 0 ? fit_motohub_connector_vnd( $price_total / $qty ) : null;
		if ( ! preg_match( '/^[A-Z0-9][A-Z0-9._-]{0,63}$/', $sku ) || $qty < 1 || null === $price || null === $actual ) {
			return new WP_Error( 'fit_sync_order_item', 'An order line has a missing SKU, quantity or VND price.' );
		}
		$items[] = array(
			'sku'    => $sku,
			'qty'    => $qty,
			'price'  => $price,
			'actual' => $actual,
		);
	}

	$refunds = array();
	$refund_rows = method_exists( $order, 'get_refunds' ) ? $order->get_refunds() : array();
	foreach ( $refund_rows as $refund ) {
		$refund_id = is_object( $refund ) && method_exists( $refund, 'get_id' ) ? absint( $refund->get_id() ) : 0;
		$refund_at = is_object( $refund ) && method_exists( $refund, 'get_date_created' ) ? fit_motohub_connector_iso_date( $refund->get_date_created() ) : null;
		$amount    = is_object( $refund ) && method_exists( $refund, 'get_amount' ) ? fit_motohub_connector_vnd( abs( (float) $refund->get_amount() ) ) : null;
		if ( ! $refund_id || ! $refund_at || null === $amount ) {
			return new WP_Error( 'fit_sync_refund', 'A refund has a missing ID, date or VND amount.' );
		}
		$refund_items = array();
		foreach ( $refund->get_items( 'line_item' ) as $refund_item ) {
			$product = is_object( $refund_item ) && method_exists( $refund_item, 'get_product' ) ? $refund_item->get_product() : false;
			$sku     = $product && method_exists( $product, 'get_sku' ) ? strtoupper( trim( (string) $product->get_sku() ) ) : '';
			$qty     = is_object( $refund_item ) && method_exists( $refund_item, 'get_quantity' ) ? absint( $refund_item->get_quantity() ) : 0;
			if ( ! preg_match( '/^[A-Z0-9][A-Z0-9._-]{0,63}$/', $sku ) || $qty < 1 ) {
				return new WP_Error( 'fit_sync_refund_item', 'A refund line has a missing SKU or quantity.' );
			}
			$refund_items[] = array( 'sku' => $sku, 'qty' => $qty );
		}
		$refunds[] = array(
			'id'     => (string) $refund_id,
			'at'     => $refund_at,
			'amount' => $amount,
			'items'  => $refund_items,
		);
	}

	$status = strtolower( (string) $order->get_status() );
	$status = preg_replace( '/^wc-/', '', $status );
	if ( ! preg_match( '/^[a-z0-9_-]{1,32}$/', $status ) ) {
		return new WP_Error( 'fit_sync_status', 'Order status is not valid.' );
	}

	$completed = method_exists( $order, 'get_date_completed' ) ? fit_motohub_connector_iso_date( $order->get_date_completed() ) : null;
	$marked_test = method_exists( $order, 'get_meta' ) && 'yes' === $order->get_meta( '_fit_sync_test', true );
	$nonproduction_environment = function_exists( 'wp_get_environment_type' ) && in_array( wp_get_environment_type(), array( 'local', 'development', 'staging' ), true );
	$payload = array(
		'env'         => $env,
		'store'       => 'fithaircare.vn',
		'source'      => 'website',
		'id'          => (string) $order_id,
		'updatedAt'   => $updated,
		'placedAt'    => $placed,
		'completedAt' => $completed,
		'paid'        => method_exists( $order, 'is_paid' ) ? (bool) $order->is_paid() : false,
		'status'      => $status,
		'test'        => 'local' === $env || $nonproduction_environment || $marked_test,
		'items'       => $items,
		'refunds'     => $refunds,
	);

	if ( function_exists( 'apply_filters' ) ) {
		$payload['test'] = (bool) apply_filters( 'fit_motohub_connector_order_is_test', $payload['test'], $order, $env );
	}

	return $payload;
}
