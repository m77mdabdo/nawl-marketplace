<?php
/**
 * Plugin Name: Nawl dev tools
 * Description: Local sites only. ?nawl_lang=en_US shows a page in English; ?nawl_dev_login=family|moderator|out signs in as a local test account (or out) without typing a password.
 *
 * @package Nawl\Dev
 */

if ( 'local' !== wp_get_environment_type() ) {
	return;
}

add_filter(
	'locale',
	static function ( $locale ) {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only display switch on a local site.
		return ( isset( $_GET['nawl_lang'] ) && 'en_US' === $_GET['nawl_lang'] ) ? 'en_US' : $locale;
	}
);

add_action(
	'init',
	static function () {
		// phpcs:disable WordPress.Security.NonceVerification.Recommended -- Local test accounts only.
		if ( ! isset( $_GET['nawl_dev_login'] ) ) {
			return;
		}
		$remote = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
		if ( ! in_array( $remote, array( '127.0.0.1', '::1' ), true ) ) {
			return;
		}
		$who = sanitize_key( $_GET['nawl_dev_login'] );
		// phpcs:enable
		if ( 'out' === $who ) {
			wp_logout();
		} elseif ( in_array( $who, array( 'family', 'moderator' ), true ) ) {
			$user = get_user_by( 'login', $who );
			if ( $user ) {
				wp_set_current_user( $user->ID );
				wp_set_auth_cookie( $user->ID );
			}
		}
		wp_safe_redirect( remove_query_arg( 'nawl_dev_login' ) );
		exit;
	}
);
