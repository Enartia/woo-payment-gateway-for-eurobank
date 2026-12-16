<?php
/**
 * Bootstrap for the unit tests. They run without WordPress or WooCommerce: tests/stubs.php
 * defines the functions and classes the tested code calls.
 */

define( 'ABSPATH', __DIR__ . '/' );

require __DIR__ . '/stubs.php';

// Same mapping as the autoloader in woocommerce-eurobank-payment-gateway.php.
spl_autoload_register(
	function ( $class ) {
		$prefix = 'Papaki\\Eurobank\\WooCommerce\\';
		if ( 0 !== strncmp( $prefix, $class, strlen( $prefix ) ) ) {
			return;
		}

		$file = dirname( __DIR__ ) . '/classes/' . str_replace( '\\', '/', substr( $class, strlen( $prefix ) ) ) . '.php';
		if ( file_exists( $file ) ) {
			require $file;
		}
	}
);
