<?php
/**
 * Audit log: who decided what and when (threat model V4; task 30 builds the viewer on top).
 *
 * @package Nawl\Core
 */

namespace Nawl\Core\Audit;

defined( 'ABSPATH' ) || exit;

/**
 * Append-only decision records.
 */
final class AuditLog {

	/**
	 * Writes one entry.
	 *
	 * @param string   $action      What happened, for example vendor.approved.
	 * @param string   $object_type Object type, for example vendor.
	 * @param int      $object_id   Object id.
	 * @param string   $note        Reason or details.
	 * @param int|null $actor_id    User who acted; defaults to the current user.
	 * @return int Entry id, 0 on failure.
	 */
	public static function record( string $action, string $object_type, int $object_id, string $note = '', ?int $actor_id = null ): int {
		global $wpdb;
		$ok = $wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery -- Custom append-only table.
			$wpdb->prefix . 'nawl_audit_log',
			array(
				'actor_id'    => $actor_id ?? get_current_user_id(),
				'action'      => $action,
				'object_type' => $object_type,
				'object_id'   => $object_id,
				'note'        => $note,
				'created_at'  => current_time( 'mysql', true ),
			),
			array( '%d', '%s', '%s', '%d', '%s', '%s' )
		);
		return $ok ? (int) $wpdb->insert_id : 0;
	}

	/**
	 * Entries for one object, newest first.
	 *
	 * @param string $object_type Object type.
	 * @param int    $object_id   Object id.
	 * @return array<int, object>
	 */
	public static function for_object( string $object_type, int $object_id ): array {
		global $wpdb;
		return (array) $wpdb->get_results( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Fresh audit data.
			$wpdb->prepare( 'SELECT * FROM %i WHERE object_type = %s AND object_id = %d ORDER BY id DESC', $wpdb->prefix . 'nawl_audit_log', $object_type, $object_id )
		);
	}
}
