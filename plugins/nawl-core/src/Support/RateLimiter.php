<?php
/**
 * Fixed-window rate limit on transients (object cache when present).
 *
 * @package Nawl\Core
 */

namespace Nawl\Core\Support;

defined( 'ABSPATH' ) || exit;

/**
 * Counts attempts per key inside a time window.
 */
final class RateLimiter {

	/**
	 * Records one attempt and says whether it is allowed.
	 *
	 * @param string $key    Action and actor, for example apply:42.
	 * @param int    $limit  Attempts allowed per window.
	 * @param int    $window Window length in seconds.
	 */
	public static function hit( string $key, int $limit, int $window ): bool {
		$name  = 'nawl_rl_' . md5( $key );
		$count = (int) get_transient( $name );
		if ( $count >= $limit ) {
			return false;
		}
		set_transient( $name, $count + 1, $window );
		return true;
	}

	/**
	 * Clears a key, for tests and after a successful action.
	 *
	 * @param string $key Key used with hit().
	 */
	public static function reset( string $key ): void {
		delete_transient( 'nawl_rl_' . md5( $key ) );
	}
}
