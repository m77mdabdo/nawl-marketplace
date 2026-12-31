<?php
/**
 * Plugin bootstrap: checks WooCommerce, runs upgrades and registers modules.
 *
 * @package Nawl\Core
 */

namespace Nawl\Core;

use Nawl\Core\Admin\VendorsPage;
use Nawl\Core\Auth\AdminAccess;
use Nawl\Core\Install\Upgrader;
use Nawl\Core\Vendors\ApplicationController;

defined( 'ABSPATH' ) || exit;

/**
 * Entry point called on plugins_loaded.
 */
final class Plugin {

	/**
	 * Modules registered by register(), by class name. Kept for tests and debugging.
	 *
	 * @var array<int, class-string>
	 */
	private static array $modules = array();

	/**
	 * Hooked to plugins_loaded.
	 */
	public static function boot(): void {
		self::register( class_exists( 'WooCommerce' ) );
	}

	/**
	 * Registers hooks. Without WooCommerce only the admin notice is added,
	 * so the site keeps working and nothing marketplace-specific runs.
	 *
	 * @param bool $woocommerce_active Whether WooCommerce is loaded.
	 */
	public static function register( bool $woocommerce_active ): void {
		self::$modules = array();

		if ( ! $woocommerce_active ) {
			add_action( 'admin_notices', array( self::class, 'render_missing_woocommerce_notice' ) );
			return;
		}

		Upgrader::maybe_upgrade();
		add_action( 'init', array( self::class, 'load_textdomain' ) );
		add_action( 'init', array( self::class, 'register_blocks' ) );

		$modules = array( AdminAccess::class, ApplicationController::class, VendorsPage::class );
		foreach ( $modules as $module ) {
			$module::register();
			self::$modules[] = $module;
		}
	}

	/**
	 * Modules that register() turned on.
	 *
	 * @return array<int, class-string>
	 */
	public static function modules(): array {
		return self::$modules;
	}

	/**
	 * Loads translations from the plugin's languages folder.
	 */
	public static function load_textdomain(): void {
		load_plugin_textdomain( 'nawl-core', false, dirname( plugin_basename( NAWL_CORE_FILE ) ) . '/languages' );
	}

	/**
	 * Registers the plugin's blocks from their block.json files.
	 */
	public static function register_blocks(): void {
		register_block_type( NAWL_CORE_DIR . 'blocks/vendor-apply' );
	}

	/**
	 * Declares support for WooCommerce order tables (HPOS) and cart and checkout blocks.
	 */
	public static function declare_compatibility(): void {
		if ( ! class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
			return;
		}
		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', NAWL_CORE_FILE, true );
		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'cart_checkout_blocks', NAWL_CORE_FILE, true );
	}

	/**
	 * Admin notice shown to people who can install plugins when WooCommerce is missing.
	 */
	public static function render_missing_woocommerce_notice(): void {
		if ( ! current_user_can( 'activate_plugins' ) ) {
			return;
		}
		printf(
			'<div class="notice notice-error"><p>%s</p></div>',
			esc_html__( 'Nawl Core needs WooCommerce. Install and activate WooCommerce to run the marketplace.', 'nawl-core' )
		);
	}
}
