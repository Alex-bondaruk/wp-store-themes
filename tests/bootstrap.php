<?php
/**
 * Unit test bootstrap: autoloading and WordPress constants.
 *
 * @package StoreKit
 */

require_once dirname( __DIR__ ) . '/vendor/autoload.php';

// Plugin files start with an ABSPATH check.
define( 'ABSPATH', __DIR__ . '/' );

require_once dirname( __DIR__ ) . '/tests/Unit/TestCase.php';
