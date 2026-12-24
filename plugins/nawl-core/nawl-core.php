<?php
/**
 * Plugin Name:       Nawl Core
 * Description:       Marketplace logic for Nawl: families, their stores, orders, commission and payouts.
 * Version:           0.1.0
 * Requires at least: 6.6
 * Requires PHP:      8.2
 * Requires Plugins:  woocommerce
 * Author:            Mohamed Abdo
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       nawl-core
 * Domain Path:       /languages
 * WC requires at least: 9.0
 *
 * @package Nawl\Core
 */

defined( 'ABSPATH' ) || exit;

define( 'NAWL_CORE_VERSION', '0.1.0' );
define( 'NAWL_CORE_FILE', __FILE__ );
define( 'NAWL_CORE_DIR', plugin_dir_path( __FILE__ ) );

require_once NAWL_CORE_DIR . 'src/Autoloader.php';
\Nawl\Core\Autoloader::register( NAWL_CORE_DIR . 'src/' );
require_once NAWL_CORE_DIR . 'includes/functions.php';

register_activation_hook( __FILE__, array( \Nawl\Core\Install\Installer::class, 'activate' ) );
add_action( 'before_woocommerce_init', array( \Nawl\Core\Plugin::class, 'declare_compatibility' ) );
add_action( 'plugins_loaded', array( \Nawl\Core\Plugin::class, 'boot' ) );
