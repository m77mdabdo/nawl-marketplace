<?php
namespace Nawl\Core\Tests\Integration;

use Automattic\WooCommerce\Utilities\FeaturesUtil;
use Nawl\Core\Admin\VendorsPage;
use Nawl\Core\Auth\AdminAccess;
use Nawl\Core\Plugin;
use Nawl\Core\Vendors\ApplicationController;
use WP_UnitTestCase;

final class PluginTest extends WP_UnitTestCase {

	public function test_plugin_loads_with_woocommerce(): void {
		$this->assertTrue( class_exists( 'WooCommerce' ) );
		$this->assertTrue( defined( 'NAWL_CORE_VERSION' ) );
		$this->assertNotFalse( has_action( 'admin_init', array( AdminAccess::class, 'maybe_redirect' ) ) );
		$this->assertTrue( function_exists( 'nawl_current_vendor_id' ) );
	}

	public function test_declares_hpos_and_blocks_compatibility(): void {
		$basename = 'nawl-core/nawl-core.php';
		$this->assertSame( $basename, plugin_basename( NAWL_CORE_FILE ) );
		foreach ( array( 'custom_order_tables', 'cart_checkout_blocks' ) as $feature ) {
			$plugins = FeaturesUtil::get_compatible_plugins_for_feature( $feature );
			$this->assertContains( $basename, $plugins['compatible'], $feature );
		}
	}

	public function test_without_woocommerce_only_the_notice_is_added(): void {
		remove_all_actions( 'admin_notices' );
		remove_all_actions( 'admin_init' );

		Plugin::register( false );

		$this->assertNotFalse( has_action( 'admin_notices', array( Plugin::class, 'render_missing_woocommerce_notice' ) ) );
		$this->assertFalse( has_action( 'admin_init', array( AdminAccess::class, 'maybe_redirect' ) ) );
		$this->assertSame( array(), Plugin::modules() );

		Plugin::register( true );
		$this->assertSame( array( AdminAccess::class, ApplicationController::class, VendorsPage::class ), Plugin::modules() );
	}

	public function test_missing_woocommerce_notice_shows_only_to_plugin_managers(): void {
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );
		ob_start();
		Plugin::render_missing_woocommerce_notice();
		$this->assertStringContainsString( 'needs WooCommerce', (string) ob_get_clean() );

		wp_set_current_user( self::factory()->user->create( array( 'role' => 'subscriber' ) ) );
		ob_start();
		Plugin::render_missing_woocommerce_notice();
		$this->assertSame( '', ob_get_clean() );
	}
}
