<?php
/**
 * Ownership checks: a family may only touch its own objects (system design, security checklist).
 *
 * @package Nawl\Core
 */

namespace Nawl\Core\Auth;

defined( 'ABSPATH' ) || exit;

/**
 * Resolves the vendor id of a user and of each kind of object.
 */
final class Ownership {

	private const CACHE_GROUP = 'nawl_vendor_ids';

	/**
	 * Object types with an owner, mapped to the custom table that holds vendor_id.
	 *
	 * @var array<string, string>
	 */
	private const TABLE_TYPES = array(
		'payout'          => 'nawl_payouts',
		'vendor_doc'      => 'nawl_vendor_docs',
		'vendor_shipping' => 'nawl_vendor_shipping',
	);

	/**
	 * Vendor id of a user, whatever the vendor's status. Capabilities decide what the status allows.
	 *
	 * @param int $user_id User id.
	 * @return int Vendor id, or 0 when the user has no vendor row.
	 */
	public static function vendor_id_for_user( int $user_id ): int {
		if ( $user_id <= 0 ) {
			return 0;
		}

		$cached = wp_cache_get( $user_id, self::CACHE_GROUP );
		if ( false !== $cached ) {
			return (int) $cached;
		}

		global $wpdb;
		$vendor_id = (int) $wpdb->get_var( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery -- Custom table; result cached below.
			$wpdb->prepare( 'SELECT id FROM %i WHERE user_id = %d', $wpdb->prefix . 'nawl_vendors', $user_id )
		);
		wp_cache_set( $user_id, $vendor_id, self::CACHE_GROUP );
		return $vendor_id;
	}

	/**
	 * Forgets the cached vendor id of a user, after a vendor row is created or deleted.
	 *
	 * @param int $user_id User id.
	 */
	public static function forget_user( int $user_id ): void {
		wp_cache_delete( $user_id, self::CACHE_GROUP );
	}

	/**
	 * Vendor id that owns an object, or 0 when unknown.
	 *
	 * @param string $type Object type: product, order, payout, vendor_doc, vendor_shipping.
	 * @param int    $id   Object id.
	 * @return int
	 */
	public static function owner_vendor_id( string $type, int $id ): int {
		if ( $id <= 0 ) {
			return 0;
		}

		if ( 'product' === $type ) {
			$product = function_exists( 'wc_get_product' ) ? wc_get_product( $id ) : null;
			if ( ! $product ) {
				return 0;
			}
			$parent_id = $product->get_parent_id();
			if ( $parent_id > 0 ) {
				return self::owner_vendor_id( 'product', $parent_id );
			}
			return (int) $product->get_meta( '_nawl_vendor_id' );
		}

		if ( 'order' === $type ) {
			$order = function_exists( 'wc_get_order' ) ? wc_get_order( $id ) : false;
			return $order ? (int) $order->get_meta( '_nawl_vendor_id' ) : 0;
		}

		if ( isset( self::TABLE_TYPES[ $type ] ) ) {
			global $wpdb;
			return (int) $wpdb->get_var( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Ownership must read fresh data.
				$wpdb->prepare( 'SELECT vendor_id FROM %i WHERE id = %d', $wpdb->prefix . self::TABLE_TYPES[ $type ], $id )
			);
		}

		return 0;
	}

	/**
	 * Whether a user's vendor owns an object. Unknown types and missing objects are never owned.
	 *
	 * @param string $type    Object type.
	 * @param int    $id      Object id.
	 * @param int    $user_id User id.
	 */
	public static function user_owns( string $type, int $id, int $user_id ): bool {
		$vendor_id = self::vendor_id_for_user( $user_id );
		return $vendor_id > 0 && self::owner_vendor_id( $type, $id ) === $vendor_id;
	}
}
