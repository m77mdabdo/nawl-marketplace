<?php
/**
 * Router for PHP's built-in server on the local Mac only.
 *
 * Document root is htdocs, so symlinked plugin and theme folders (which point into
 * htdocs/nawl-marketplace) stay inside it and their files are served. Only /nawl-dev/
 * is served; other projects in htdocs are not exposed on this port.
 *
 * Run: php -S localhost:8080 -t <htdocs> scripts/dev/router.php
 *
 * @package Nawl\Dev
 */

/**
 * Path part of a URL, without WordPress loaded.
 *
 * @param string $url Request URI.
 * @return string
 */
function nawl_dev_url_path( string $url ): string {
	return (string) parse_url( $url, PHP_URL_PATH ); // phpcs:ignore WordPress.WP.AlternativeFunctions.parse_url_parse_url -- WordPress is not loaded yet.
}

$nawl_root = rtrim( (string) $_SERVER['DOCUMENT_ROOT'], '/' );
$nawl_path = rawurldecode( nawl_dev_url_path( (string) ( $_SERVER['REQUEST_URI'] ?? '/' ) ) );

if ( str_contains( $nawl_path, '..' ) || str_contains( $nawl_path, "\0" ) ) {
	http_response_code( 404 );
	return true;
}
if ( '/nawl-dev' !== $nawl_path && ! str_starts_with( $nawl_path, '/nawl-dev/' ) ) {
	// Old links without /nawl-dev (the site moved there): send them to the same page on the site.
	$nawl_query = (string) parse_url( (string) ( $_SERVER['REQUEST_URI'] ?? '' ), PHP_URL_QUERY ); // phpcs:ignore WordPress.WP.AlternativeFunctions.parse_url_parse_url -- WordPress is not loaded yet.
	header( 'Location: /nawl-dev' . $nawl_path . ( '' === $nawl_query ? '' : '?' . $nawl_query ), true, 302 );
	return true;
}

// Same rule as uploads/nawl-private/.htaccess on Apache and docs/ops/private-files.md on Nginx.
if ( str_contains( $nawl_path, '/uploads/nawl-private/' ) ) {
	http_response_code( 403 );
	return true;
}

$nawl_file = $nawl_root . $nawl_path;
if ( is_file( $nawl_file ) ) {
	return false;
}
if ( is_dir( $nawl_file ) && is_file( rtrim( $nawl_file, '/' ) . '/index.php' ) ) {
	return false;
}

$_SERVER['SCRIPT_NAME']     = '/nawl-dev/index.php';
$_SERVER['SCRIPT_FILENAME'] = $nawl_root . '/nawl-dev/index.php';
chdir( $nawl_root . '/nawl-dev' );
require $nawl_root . '/nawl-dev/index.php';
