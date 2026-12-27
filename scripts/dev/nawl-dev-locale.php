<?php
/**
 * Plugin Name: Nawl dev locale switch
 * Description: Local sites only. Add ?nawl_lang=en_US to a URL to see that page in English.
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
