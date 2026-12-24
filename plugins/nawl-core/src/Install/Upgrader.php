<?php
/**
 * Creates and upgrades the custom tables, versioned by the nawl_db_version option.
 *
 * @package Nawl\Core
 */

namespace Nawl\Core\Install;

defined( 'ABSPATH' ) || exit;

/**
 * Runs dbDelta() when the stored schema version is older than the code.
 */
final class Upgrader {

	public const OPTION = 'nawl_db_version';

	/**
	 * Installs or upgrades the schema if the stored version is behind.
	 *
	 * @return bool True when an upgrade ran.
	 */
	public static function maybe_upgrade(): bool {
		$installed = (int) get_option( self::OPTION, 0 );
		if ( $installed >= Schema::VERSION ) {
			return false;
		}
		self::install();
		update_option( self::OPTION, Schema::VERSION, true );
		return true;
	}

	/**
	 * Runs dbDelta() for every table. Safe to run again: unchanged tables are left alone.
	 *
	 * @param string|null $prefix Table prefix; defaults to the site's prefix.
	 * @return array<string, string> dbDelta() change messages; empty when nothing changed.
	 */
	public static function install( ?string $prefix = null ): array {
		global $wpdb;

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';

		$prefix = $prefix ?? $wpdb->prefix;
		return dbDelta( array_values( Schema::tables( $prefix, $wpdb->get_charset_collate() ) ) );
	}
}
