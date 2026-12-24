<?php
/**
 * PSR-4 autoloader for the Nawl\Core namespace.
 *
 * The plugin has no runtime Composer dependencies, so it ships this loader
 * instead of a vendor folder.
 *
 * @package Nawl\Core
 */

namespace Nawl\Core;

defined( 'ABSPATH' ) || exit;

/**
 * Maps Nawl\Core\Foo\Bar to src/Foo/Bar.php.
 */
final class Autoloader {

	private const PREFIX = 'Nawl\\Core\\';

	/**
	 * Base folder of the namespace, with a trailing slash.
	 *
	 * @var string
	 */
	private static string $base_dir = '';

	/**
	 * Registers the loader once.
	 *
	 * @param string $base_dir Folder that holds the namespace root.
	 */
	public static function register( string $base_dir ): void {
		if ( '' !== self::$base_dir ) {
			return;
		}
		self::$base_dir = rtrim( $base_dir, '/\\' ) . '/';
		spl_autoload_register( array( self::class, 'load' ) );
	}

	/**
	 * Loads one class file if it belongs to the namespace.
	 *
	 * @param string $class_name Fully qualified class name.
	 */
	public static function load( string $class_name ): void {
		if ( ! str_starts_with( $class_name, self::PREFIX ) ) {
			return;
		}
		$relative = substr( $class_name, strlen( self::PREFIX ) );
		if ( ! preg_match( '/^[A-Za-z0-9_\\\\]+$/', $relative ) ) {
			return;
		}
		$file = self::$base_dir . str_replace( '\\', '/', $relative ) . '.php';
		if ( is_readable( $file ) ) {
			require_once $file;
		}
	}
}
