<?php
/**
 * FIT Shop theme entry point. All behaviour lives in bootstrap.php so the
 * lead theme can also load this module directly (`require .../bootstrap.php`)
 * without activating fit-shop; the loader is idempotent.
 *
 * @package Fit_Shop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/bootstrap.php';
