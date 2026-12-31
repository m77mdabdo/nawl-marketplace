<?php
/**
 * Reads and writes the nawl_vendors table.
 *
 * @package Nawl\Core
 */

namespace Nawl\Core\Vendors;

use Nawl\Core\Auth\Ownership;

defined( 'ABSPATH' ) || exit;

/**
 * Vendor rows as objects.
 */
final class VendorRepository {

	public const STATUSES = array( 'pending', 'approved', 'rejected', 'suspended' );

	/**
	 * Full table name.
	 */
	private static function table(): string {
		global $wpdb;
		return $wpdb->prefix . 'nawl_vendors';
	}

	/**
	 * One vendor by id.
	 *
	 * @param int $id Vendor id.
	 * @return object|null
	 */
	public static function find( int $id ): ?object {
		global $wpdb;
		$row = $wpdb->get_row( $wpdb->prepare( 'SELECT * FROM %i WHERE id = %d', self::table(), $id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Fresh row for decisions.
		return $row ? $row : null;
	}

	/**
	 * The vendor row of a user.
	 *
	 * @param int $user_id User id.
	 * @return object|null
	 */
	public static function find_by_user( int $user_id ): ?object {
		global $wpdb;
		$row = $wpdb->get_row( $wpdb->prepare( 'SELECT * FROM %i WHERE user_id = %d', self::table(), $user_id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Fresh row for decisions.
		return $row ? $row : null;
	}

	/**
	 * Whether another vendor already registered this ID number hash.
	 *
	 * @param string $hash      ID number hash.
	 * @param int    $except_id Vendor id to ignore (the applicant's own row).
	 */
	public static function id_hash_taken( string $hash, int $except_id = 0 ): bool {
		global $wpdb;
		return (bool) $wpdb->get_var( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Uniqueness check needs fresh data.
			$wpdb->prepare( 'SELECT id FROM %i WHERE id_number_hash = %s AND id <> %d', self::table(), $hash, $except_id )
		);
	}

	/**
	 * A slug from the store name that no other vendor uses.
	 *
	 * @param string $store_name Store name, any script.
	 * @param int    $except_id  Vendor id allowed to keep its slug.
	 */
	public static function unique_slug( string $store_name, int $except_id = 0 ): string {
		global $wpdb;
		$base = sanitize_title( $store_name );
		if ( '' === $base ) {
			$base = 'store';
		}
		$base = substr( $base, 0, 180 );
		$slug = $base;
		for ( $i = 2; $i < 100; $i++ ) {
			$taken = $wpdb->get_var( $wpdb->prepare( 'SELECT id FROM %i WHERE slug = %s AND id <> %d', self::table(), $slug, $except_id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Uniqueness check.
			if ( ! $taken ) {
				return $slug;
			}
			$slug = "{$base}-{$i}";
		}
		return $base . '-' . wp_generate_password( 6, false );
	}

	/**
	 * Inserts a vendor row.
	 *
	 * @param array<string, mixed> $data Column values.
	 * @return int New vendor id, 0 on failure.
	 */
	public static function create( array $data ): int {
		global $wpdb;
		$now  = current_time( 'mysql', true );
		$data = array_merge(
			array(
				'status'     => 'pending',
				'created_at' => $now,
				'updated_at' => $now,
			),
			$data
		);
		$ok   = $wpdb->insert( self::table(), $data ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery -- Custom table.
		if ( ! $ok ) {
			return 0;
		}
		Ownership::forget_user( (int) $data['user_id'] );
		return (int) $wpdb->insert_id;
	}

	/**
	 * Updates columns of a vendor row.
	 *
	 * @param int                  $id   Vendor id.
	 * @param array<string, mixed> $data Column values.
	 */
	public static function update( int $id, array $data ): bool {
		global $wpdb;
		$data['updated_at'] = current_time( 'mysql', true );
		return false !== $wpdb->update( self::table(), $data, array( 'id' => $id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Custom table.
	}

	/**
	 * Deletes a vendor row; used only to undo an application whose documents failed to save.
	 *
	 * @param int $id Vendor id.
	 */
	public static function delete( int $id ): void {
		global $wpdb;
		$vendor = self::find( $id );
		$wpdb->delete( self::table(), array( 'id' => $id ), array( '%d' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Custom table.
		if ( $vendor ) {
			Ownership::forget_user( (int) $vendor->user_id );
		}
	}

	/**
	 * Vendors with a status, oldest application first.
	 *
	 * @param string $status   One of STATUSES.
	 * @param int    $page     Page number from 1.
	 * @param int    $per_page Rows per page.
	 * @return array<int, object>
	 */
	public static function list_by_status( string $status, int $page = 1, int $per_page = 20 ): array {
		global $wpdb;
		$offset = max( 0, ( $page - 1 ) * $per_page );
		return (array) $wpdb->get_results( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Admin list, fresh data.
			$wpdb->prepare( 'SELECT * FROM %i WHERE status = %s ORDER BY created_at ASC, id ASC LIMIT %d OFFSET %d', self::table(), $status, $per_page, $offset )
		);
	}

	/**
	 * Number of vendors per status.
	 *
	 * @return array<string, int>
	 */
	public static function counts(): array {
		global $wpdb;
		$rows   = (array) $wpdb->get_results( $wpdb->prepare( 'SELECT status, COUNT(*) AS n FROM %i GROUP BY status', self::table() ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Admin counts.
		$counts = array_fill_keys( self::STATUSES, 0 );
		foreach ( $rows as $row ) {
			$counts[ $row->status ] = (int) $row->n;
		}
		return $counts;
	}
}
