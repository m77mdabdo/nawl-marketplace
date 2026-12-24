<?php
/**
 * Activation and uninstall.
 *
 * @package Nawl\Core
 */

namespace Nawl\Core\Install;

use Nawl\Core\Auth\Roles;

defined( 'ABSPATH' ) || exit;

/**
 * Activation creates tables and roles; uninstall removes roles and, only if the
 * owner allowed it, the data.
 */
final class Installer {

	public const DELETE_DATA_OPTION = 'nawl_delete_data_on_uninstall';

	/**
	 * Options the plugin owns, removed with the data.
	 *
	 * @var array<int, string>
	 */
	private const OPTIONS = array( Upgrader::OPTION, self::DELETE_DATA_OPTION );

	/**
	 * Hooked by register_activation_hook().
	 */
	public static function activate(): void {
		Upgrader::maybe_upgrade();
		Roles::sync();
		add_option( self::DELETE_DATA_OPTION, 'no', '', false );
	}

	/**
	 * Called from uninstall.php.
	 */
	public static function uninstall(): void {
		Roles::remove();

		if ( 'yes' !== get_option( self::DELETE_DATA_OPTION, 'no' ) ) {
			return;
		}

		self::drop_tables();
		foreach ( self::OPTIONS as $option ) {
			delete_option( $option );
		}
	}

	/**
	 * Drops every Nawl table.
	 */
	private static function drop_tables(): void {
		global $wpdb;

		foreach ( Schema::table_names() as $name ) {
			$table = $wpdb->prefix . $name;
			// Table names come from a fixed list; %i escapes the identifier.
			$wpdb->query( $wpdb->prepare( 'DROP TABLE IF EXISTS %i', $table ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.DirectDatabaseQuery.SchemaChange
		}
	}
}
