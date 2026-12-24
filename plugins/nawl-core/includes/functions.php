<?php
/**
 * Public helper functions.
 *
 * @package Nawl\Core
 */

use Nawl\Core\Auth\Ownership;

defined( 'ABSPATH' ) || exit;

/**
 * Vendor id of the current user, or 0.
 *
 * @return int
 */
function nawl_current_vendor_id(): int {
	return Ownership::vendor_id_for_user( get_current_user_id() );
}

/**
 * Whether the current user's vendor owns an object.
 *
 * @param string   $type    Object type: product, order, payout, vendor_doc, vendor_shipping.
 * @param int      $id      Object id.
 * @param int|null $user_id User id; defaults to the current user.
 * @return bool
 */
function nawl_user_owns( string $type, int $id, ?int $user_id = null ): bool {
	return Ownership::user_owns( $type, $id, $user_id ?? get_current_user_id() );
}
