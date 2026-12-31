<?php
/**
 * Keeps families out of wp-admin: they work in the frontend dashboard at /vendor.
 *
 * @package Nawl\Core
 */

namespace Nawl\Core\Auth;

use WP_User;

defined( 'ABSPATH' ) || exit;

/**
 * Redirects vendor-only users away from wp-admin and hides their admin bar.
 */
final class AdminAccess {

	/**
	 * Hooks the redirect and the admin bar filter.
	 */
	public static function register(): void {
		add_action( 'admin_init', array( self::class, 'maybe_redirect' ) );
		add_filter( 'show_admin_bar', array( self::class, 'filter_admin_bar' ) );
		add_filter( 'woocommerce_prevent_admin_access', array( self::class, 'let_moderators_in' ) );
		add_filter( 'woocommerce_disable_admin_bar', array( self::class, 'let_moderators_in' ) );
	}

	/**
	 * WooCommerce keeps users without edit_posts out of wp-admin; moderators work there.
	 *
	 * @param bool $prevent Whether WooCommerce would block or hide.
	 */
	public static function let_moderators_in( bool $prevent ): bool {
		return $prevent && ! current_user_can( 'nawl_moderate_vendors' );
	}

	/**
	 * Whether the user may only work as a family, so wp-admin is closed to them.
	 *
	 * @param WP_User $user User.
	 */
	public static function is_vendor_only( WP_User $user ): bool {
		if ( 0 === $user->ID || ! in_array( Roles::VENDOR, (array) $user->roles, true ) ) {
			return false;
		}
		// Anyone who can also edit content or moderate is staff and keeps wp-admin.
		return ! $user->has_cap( 'edit_posts' ) && ! $user->has_cap( 'nawl_moderate_vendors' );
	}

	/**
	 * Where a vendor-only user is sent, or null when they may stay.
	 *
	 * @param WP_User $user        User.
	 * @param string  $script_name Basename of the admin script being run.
	 * @param bool    $is_ajax     Whether this is an admin-ajax.php request.
	 * @return string|null
	 */
	public static function redirect_target( WP_User $user, string $script_name, bool $is_ajax ): ?string {
		if ( $is_ajax || 'admin-post.php' === $script_name || ! self::is_vendor_only( $user ) ) {
			return null;
		}
		/**
		 * Filters the URL of the family dashboard.
		 *
		 * @param string $url Dashboard URL.
		 */
		return (string) apply_filters( 'nawl_vendor_dashboard_url', home_url( '/vendor/' ) );
	}

	/**
	 * Hooked to admin_init.
	 */
	public static function maybe_redirect(): void {
		$script = isset( $_SERVER['SCRIPT_NAME'] ) ? basename( sanitize_text_field( wp_unslash( $_SERVER['SCRIPT_NAME'] ) ) ) : '';
		$target = self::redirect_target( wp_get_current_user(), $script, wp_doing_ajax() );
		if ( null === $target ) {
			return;
		}
		wp_safe_redirect( $target );
		exit;
	}

	/**
	 * Hides the admin bar for vendor-only users.
	 *
	 * @param bool $show Whether WordPress would show it.
	 */
	public static function filter_admin_bar( bool $show ): bool {
		return $show && ! self::is_vendor_only( wp_get_current_user() );
	}
}
