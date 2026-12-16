<?php
/** Standalone tests for the order payload contract and data minimization. */

define( 'ABSPATH', __DIR__ . '/' );
$fit_test_environment = 'staging';

class WP_Error {
	private string $error_code;
	public function __construct( string $code, string $message = '' ) { $this->error_code = $code; }
	public function get_error_code(): string { return $this->error_code; }
}

function absint( $value ): int { return abs( (int) $value ); }
function wp_get_environment_type(): string { global $fit_test_environment; return $fit_test_environment; }
function apply_filters( $tag, $value, ...$args ) { return $value; }

require_once dirname( __DIR__ ) . '/includes/payload.php';

function fit_payload_assert( bool $condition, string $message ): void {
	if ( ! $condition ) {
		throw new RuntimeException( $message );
	}
}

class FitTestDate {
	public function __construct( private int $timestamp ) {}
	public function getTimestamp(): int { return $this->timestamp; }
}

class FitTestProduct {
	public function __construct( private string $sku ) {}
	public function get_sku(): string { return $this->sku; }
}

class FitTestItem {
	public function __construct(
		private string $sku,
		private int $quantity,
		private float $subtotal,
		private float $subtotal_tax,
		private float $total,
		private float $total_tax
	) {}
	public function get_product(): FitTestProduct { return new FitTestProduct( $this->sku ); }
	public function get_quantity(): int { return $this->quantity; }
	public function get_subtotal(): float { return $this->subtotal; }
	public function get_subtotal_tax(): float { return $this->subtotal_tax; }
	public function get_total(): float { return $this->total; }
	public function get_total_tax(): float { return $this->total_tax; }
}

class FitTestRefund {
	public function get_id(): int { return 991; }
	public function get_date_created(): FitTestDate { return new FitTestDate( 1797465600 ); }
	public function get_amount(): float { return -100000; }
	public function get_items( string $type ): array { return array( new FitTestItem( 'FIT-DUO-GIN', -1, 0, 0, 0, 0 ) ); }
}

class FitTestOrder {
	public function get_id(): int { return 1234; }
	public function get_date_created(): FitTestDate { return new FitTestDate( 1797379200 ); }
	public function get_date_modified(): FitTestDate { return new FitTestDate( 1797465600 ); }
	public function get_date_completed(): FitTestDate { return new FitTestDate( 1797465600 ); }
	public function get_items( string $type ): array {
		return array(
			new FitTestItem( 'FIT-DUO-GIN', 1, 1100000, 0, 1000000, 0 ),
			new FitTestItem( 'FIT-TRIO-OUD', 1, 2400000, 0, 2250000, 0 ),
			new FitTestItem( 'FIT-CO-GIN-250', 2, 100000, 10000, 80000, 8000 ),
		);
	}
	public function get_refunds(): array { return array( new FitTestRefund() ); }
	public function get_status(): string { return 'wc-on-hold'; }
	public function is_paid(): bool { return true; }
	public function get_meta( string $key, bool $single = true ) { return ''; }
}

$payload = fit_motohub_connector_order_payload( new FitTestOrder(), 'production' );
fit_payload_assert( ! ( $payload instanceof WP_Error ), 'A complete WooCommerce order should produce a payload.' );
fit_payload_assert( '1234' === $payload['id'] && 'on-hold' === $payload['status'], 'Order ID and status must use the portal contract representation.' );
fit_payload_assert( 'production' === $payload['env'] && true === $payload['test'], 'A staging runtime must mark its snapshot as test data even when the payload environment is production.' );
fit_payload_assert( 1100000 === $payload['items'][0]['price'], 'Duo price must come from the immutable order line, not the struck-through catalog price.' );
fit_payload_assert( 2400000 === $payload['items'][1]['price'], 'Trio price must come from the immutable order line, not the struck-through catalog price.' );
fit_payload_assert( 55000 === $payload['items'][2]['price'] && 88000 === $payload['items'][2]['actual'], 'Unit pre-voucher price and discounted line total must include tax.' );
fit_payload_assert( 100000 === $payload['refunds'][0]['amount'] && 1 === $payload['refunds'][0]['items'][0]['qty'], 'Refund amounts and quantities must be positive VND values.' );

$encoded = json_encode( $payload );
fit_payload_assert( false === strpos( $encoded, 'email' ) && false === strpos( $encoded, 'address' ) && false === strpos( $encoded, 'phone' ), 'Payload must not contain customer contact or address fields.' );

fwrite( STDOUT, "FIT MotoHub payload contract checks passed.\n" );
