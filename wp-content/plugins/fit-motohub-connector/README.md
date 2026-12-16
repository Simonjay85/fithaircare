# FIT MotoHub Connector

This plugin queues WooCommerce order snapshots locally and sends them to the FIT MotoHub sync endpoint with an HMAC-SHA256 signature. It only emits the allowlisted fields in the contract: environment, store, source, order ID and dates, paid/status/test flags, SKU quantities and VND amounts, and refund IDs/dates/amounts/items. It never reads or transmits customer names, email, phone, address, payment details, order notes or free-form metadata.

## Configuration

Define these constants in `wp-config.php` from the site's secret-management environment:

```php
define( 'FIT_SYNC_ENV', 'local' ); // exactly local or production
define( 'FIT_SYNC_SECRET', getenv( 'FIT_SYNC_SECRET' ) ); // shared secret, at least 32 characters
define( 'FIT_SYNC_URL', 'http://127.0.0.1:8080/wp-json/motohub-fit/v1/sync' );
```

The portal must use the same secret and accept `X-FIT-Timestamp` plus `X-FIT-Signature`, where the signature is lowercase hexadecimal HMAC-SHA256 over `<unix timestamp>.<exact raw request body>`. The portal should reject timestamps more than 300 seconds from its clock, invalid signatures and a body `env` that differs from its configured environment.

For local mode, the endpoint host must be loopback, `.localhost`, `.local` or `.test`. Production mode requires HTTPS, a non-local host, and WordPress environment type `production`. Local, development and staging orders are marked `test=true`; with `FIT_SYNC_ENV=local`, staging must point at a local/test MotoHub endpoint. The sender does not follow redirects.

## Amounts and statuses

For every order line, `price` is the immutable order-line subtotal before vouchers plus subtotal tax, divided by quantity and rounded to whole VND. It does not read catalog regular/current price, so Duo and Trio lines retain their charged pre-voucher values of 1,100,000 and 2,400,000 VND. `actual` is the post-discount order-line total plus total tax, before refunds. Refund amounts are positive VND and quantities are positive counts.

`status` is the WooCommerce order status slug with an optional `wc-` prefix removed (for example, `on-hold`). No WooCommerce label or customer-facing text is sent.

## Queue operations

The plugin queues snapshots when an order is created, checked out, changes status, or receives a refund. WP-Cron retries transient network and HTTP failures with exponential backoff, up to eight attempts. The local queue log stores no response body or personal data.

Preview one order or an ID range without writing:

```sh
wp fit-motohub-connector backfill 123 --to=150
```

Queue a reviewed backfill; this does not send immediately:

```sh
wp fit-motohub-connector backfill 123 --to=150 --apply
```

Inspect recent queue state, retry a terminal failure, or process due rows manually:

```sh
wp fit-motohub-connector log --limit=25
wp fit-motohub-connector retry 41 --apply
wp fit-motohub-connector process --limit=10
```

`process` performs outbound HTTP requests. The connector remains idle until a valid endpoint and secret are configured and queue work is due.

## Checks

Run the standalone payload contract checks with:

```sh
php tests/test-payload.php
```

This does not connect to WordPress, WooCommerce or MotoHub.
