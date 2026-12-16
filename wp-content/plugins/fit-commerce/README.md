# FIT Commerce

FIT Commerce defines the nine FIT SKUs, creates only missing WooCommerce catalog rows, and manages bundle inventory against component stock. It declares HPOS compatibility and stores its idempotency records in a plugin-owned table.

## Safe catalog seed

Run a read-only preview first:

```sh
wp fit-commerce seed
```

Create missing products and variations only after reviewing that preview:

```sh
wp fit-commerce seed --apply
```

Existing products and variations keep their current SKU ownership, prices, sale prices, stock and images. Newly created component products start at zero stock. Newly created bundles use the catalog list/sale pairs: Duo 1,160,000/1,100,000 VND and Trio 2,660,000/2,400,000 VND. Add component inventory before opening sales.

The global `pa_dong` taxonomy is created through WooCommerce's attribute API during the first seed. The plugin registers a fallback taxonomy on later requests only if the corresponding global attribute already exists.

## Checks

Run the standalone catalog, dry-run seed, and stock refund/cancellation checks with:

```sh
php tests/test-catalog-seed.php
php tests/test-stock-reconciliation.php
```

In WordPress, run `wp fit-commerce seed` again after installation to inspect the real catalog state. The standalone check does not connect to a WordPress database.
