<?php
/**
 * Integration tests: WordPress test suite with WooCommerce and nawl-core loaded.
 *
 * Run inside wp-env: npm run test:php (WP_TESTS_DIR is set by the tests-cli container).
 *
 * @package Nawl\Core
 */

$nawl_tests_dir = getenv( 'WP_TESTS_DIR' );
if ( ! $nawl_tests_dir ) {
	$nawl_tests_dir = rtrim( sys_get_temp_dir(), '/\\' ) . '/wordpress-tests-lib';
}
if ( ! file_exists( $nawl_tests_dir . '/includes/functions.php' ) ) {
	fwrite( STDERR, "WordPress test library not found in {$nawl_tests_dir}. Run the tests through wp-env: npm run test:php\n" ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fwrite, WordPress.Security.EscapeOutput.OutputNotEscaped
	exit( 1 );
}

define( 'WP_TESTS_PHPUNIT_POLYFILLS_PATH', dirname( __DIR__, 3 ) . '/vendor/yoast/phpunit-polyfills' ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedConstantFound -- Read by the WordPress test suite.

require_once $nawl_tests_dir . '/includes/functions.php';

tests_add_filter(
	'muplugins_loaded',
	static function (): void {
		require WP_PLUGIN_DIR . '/woocommerce/woocommerce.php';
		// The plugin folder may be a symlink to the repo; register it so plugin_basename() is nawl-core/nawl-core.php.
		wp_register_plugin_realpath( WP_PLUGIN_DIR . '/nawl-core/nawl-core.php' );
		require WP_PLUGIN_DIR . '/nawl-core/nawl-core.php';
	}
);

tests_add_filter(
	'setup_theme',
	static function (): void {
		\WC_Install::install();
		\Nawl\Core\Install\Installer::activate();
	}
);

require $nawl_tests_dir . '/includes/bootstrap.php';

require_once __DIR__ . '/integration/VendorTestCase.php';
