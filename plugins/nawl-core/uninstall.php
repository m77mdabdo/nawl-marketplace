<?php
/**
 * Runs when the plugin is deleted from wp-admin.
 *
 * Roles always go. Tables and options go only when the owner turned on
 * "delete data on uninstall", so deleting the plugin by mistake never loses order or money data.
 *
 * @package Nawl\Core
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

require_once __DIR__ . '/src/Autoloader.php';
\Nawl\Core\Autoloader::register( __DIR__ . '/src/' );

\Nawl\Core\Install\Installer::uninstall();
