<?php
namespace Nawl\Core\Tests\Integration;

use Nawl\Core\Auth\AdminAccess;
use Nawl\Core\Auth\Roles;
use WP_UnitTestCase;

final class AdminAccessTest extends WP_UnitTestCase {

	public function test_vendor_is_sent_to_the_family_dashboard(): void {
		$vendor = self::factory()->user->create_and_get( array( 'role' => Roles::VENDOR ) );
		$this->assertSame( home_url( '/vendor/' ), AdminAccess::redirect_target( $vendor, 'index.php', false ) );
		$this->assertSame( home_url( '/vendor/' ), AdminAccess::redirect_target( $vendor, 'profile.php', false ) );
	}

	public function test_ajax_and_admin_post_are_not_redirected(): void {
		$vendor = self::factory()->user->create_and_get( array( 'role' => Roles::VENDOR ) );
		$this->assertNull( AdminAccess::redirect_target( $vendor, 'admin-ajax.php', true ) );
		$this->assertNull( AdminAccess::redirect_target( $vendor, 'admin-post.php', false ) );
	}

	public function test_staff_keep_wp_admin(): void {
		foreach ( array( 'administrator', Roles::MODERATOR, 'customer', 'shop_manager' ) as $role ) {
			$user = self::factory()->user->create_and_get( array( 'role' => $role ) );
			$this->assertNull( AdminAccess::redirect_target( $user, 'index.php', false ), $role );
		}

		$both = self::factory()->user->create_and_get( array( 'role' => Roles::VENDOR ) );
		$both->add_role( Roles::MODERATOR );
		$this->assertNull( AdminAccess::redirect_target( $both, 'index.php', false ), 'A vendor who is also a moderator keeps wp-admin.' );
	}

	public function test_dashboard_url_can_be_filtered(): void {
		$vendor = self::factory()->user->create_and_get( array( 'role' => Roles::VENDOR ) );
		add_filter( 'nawl_vendor_dashboard_url', static fn() => home_url( '/ar/vendor/' ) );
		$this->assertSame( home_url( '/ar/vendor/' ), AdminAccess::redirect_target( $vendor, 'index.php', false ) );
	}

	public function test_admin_bar_hidden_only_for_vendors(): void {
		wp_set_current_user( self::factory()->user->create( array( 'role' => Roles::VENDOR ) ) );
		$this->assertFalse( AdminAccess::filter_admin_bar( true ) );

		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );
		$this->assertTrue( AdminAccess::filter_admin_bar( true ) );
		$this->assertFalse( AdminAccess::filter_admin_bar( false ) );
	}

	public function test_woocommerce_lets_moderators_into_wp_admin(): void {
		wp_set_current_user( self::factory()->user->create( array( 'role' => Roles::MODERATOR ) ) );
		$this->assertFalse( apply_filters( 'woocommerce_prevent_admin_access', true ) ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- WooCommerce hook.
		$this->assertFalse( apply_filters( 'woocommerce_disable_admin_bar', true ) ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- WooCommerce hook.

		wp_set_current_user( self::factory()->user->create( array( 'role' => 'customer' ) ) );
		$this->assertTrue( apply_filters( 'woocommerce_prevent_admin_access', true ), 'Customers stay out.' ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- WooCommerce hook.
	}
}
