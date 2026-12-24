<?php
/**
 * Unit tests: pure PHP, no WordPress.
 *
 * @package Nawl\Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', sys_get_temp_dir() . '/' ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedConstantFound -- WordPress's own constant, faked for unit tests.
}

require_once dirname( __DIR__, 3 ) . '/vendor/autoload.php';
