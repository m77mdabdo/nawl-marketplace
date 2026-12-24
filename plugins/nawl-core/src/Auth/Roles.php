<?php
/**
 * Marketplace roles and capabilities (system design, "Actors and roles").
 *
 * Code checks capabilities, never role names.
 *
 * @package Nawl\Core
 */

namespace Nawl\Core\Auth;

defined( 'ABSPATH' ) || exit;

/**
 * Adds, syncs and removes the Nawl roles.
 */
final class Roles {

	public const VENDOR    = 'nawl_vendor';
	public const MODERATOR = 'nawl_moderator';

	/**
	 * Capabilities of an approved family.
	 *
	 * @var array<int, string>
	 */
	public const VENDOR_CAPS = array(
		'read',
		'upload_files',
		'nawl_manage_own_products',
		'nawl_view_own_orders',
		'nawl_update_own_order_status',
		'nawl_view_own_ledger',
		'nawl_request_payout',
	);

	/**
	 * Capabilities of marketplace staff.
	 *
	 * @var array<int, string>
	 */
	public const MODERATOR_CAPS = array(
		'read',
		'nawl_moderate_vendors',
		'nawl_moderate_products',
		'nawl_view_all_orders',
	);

	/**
	 * Nawl capabilities the administrator gets on top of WordPress's own.
	 *
	 * @var array<int, string>
	 */
	public const ADMIN_CAPS = array(
		'nawl_manage_own_products',
		'nawl_view_own_orders',
		'nawl_update_own_order_status',
		'nawl_view_own_ledger',
		'nawl_request_payout',
		'nawl_moderate_vendors',
		'nawl_moderate_products',
		'nawl_view_all_orders',
		'nawl_manage_payouts',
		'nawl_manage_settings',
	);

	/**
	 * Makes the roles hold exactly the listed capabilities. Users keep their roles.
	 */
	public static function sync(): void {
		self::replace_role( self::VENDOR, __( 'Family (vendor)', 'nawl-core' ), self::VENDOR_CAPS );
		self::replace_role( self::MODERATOR, __( 'Marketplace moderator', 'nawl-core' ), self::MODERATOR_CAPS );

		$admin = get_role( 'administrator' );
		if ( $admin ) {
			foreach ( self::ADMIN_CAPS as $cap ) {
				$admin->add_cap( $cap );
			}
		}
	}

	/**
	 * Removes the roles and the administrator's Nawl capabilities.
	 */
	public static function remove(): void {
		remove_role( self::VENDOR );
		remove_role( self::MODERATOR );

		$admin = get_role( 'administrator' );
		if ( $admin ) {
			foreach ( self::ADMIN_CAPS as $cap ) {
				$admin->remove_cap( $cap );
			}
		}
	}

	/**
	 * Recreates a role with an exact capability list.
	 *
	 * @param string             $role Role slug.
	 * @param string             $name Display name.
	 * @param array<int, string> $caps Capabilities.
	 */
	private static function replace_role( string $role, string $name, array $caps ): void {
		remove_role( $role );
		add_role( $role, $name, array_fill_keys( $caps, true ) );
	}
}
