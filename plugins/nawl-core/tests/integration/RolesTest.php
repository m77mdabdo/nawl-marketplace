<?php
namespace Nawl\Core\Tests\Integration;

use Nawl\Core\Auth\Roles;
use WP_UnitTestCase;

final class RolesTest extends WP_UnitTestCase {

	/**
	 * Capabilities of a role that are switched on, sorted.
	 *
	 * @return array<int, string>
	 */
	private static function caps_of( string $role ): array {
		$caps = array_keys( array_filter( get_role( $role )->capabilities ) );
		sort( $caps );
		return $caps;
	}

	/**
	 * @return array<int, string>
	 */
	private static function sorted( array $caps ): array {
		sort( $caps );
		return $caps;
	}

	public function test_vendor_has_exactly_the_listed_capabilities(): void {
		$this->assertSame( self::sorted( Roles::VENDOR_CAPS ), self::caps_of( Roles::VENDOR ) );
	}

	public function test_moderator_has_exactly_the_listed_capabilities(): void {
		$this->assertSame( self::sorted( Roles::MODERATOR_CAPS ), self::caps_of( Roles::MODERATOR ) );
	}

	public function test_capability_matrix(): void {
		$vendor    = self::factory()->user->create_and_get( array( 'role' => Roles::VENDOR ) );
		$moderator = self::factory()->user->create_and_get( array( 'role' => Roles::MODERATOR ) );
		$admin     = self::factory()->user->create_and_get( array( 'role' => 'administrator' ) );
		$customer  = self::factory()->user->create_and_get( array( 'role' => 'customer' ) );

		$matrix = array(
			'nawl_manage_own_products'     => array( true, false, true, false ),
			'nawl_view_own_orders'         => array( true, false, true, false ),
			'nawl_update_own_order_status' => array( true, false, true, false ),
			'nawl_view_own_ledger'         => array( true, false, true, false ),
			'nawl_request_payout'          => array( true, false, true, false ),
			'nawl_moderate_vendors'        => array( false, true, true, false ),
			'nawl_moderate_products'       => array( false, true, true, false ),
			'nawl_view_all_orders'         => array( false, true, true, false ),
			'nawl_manage_payouts'          => array( false, false, true, false ),
			'nawl_manage_settings'         => array( false, false, true, false ),
			'upload_files'                 => array( true, false, true, false ),
			'edit_posts'                   => array( false, false, true, false ),
		);

		foreach ( $matrix as $cap => $expected ) {
			$this->assertSame( $expected[0], $vendor->has_cap( $cap ), "vendor {$cap}" );
			$this->assertSame( $expected[1], $moderator->has_cap( $cap ), "moderator {$cap}" );
			$this->assertSame( $expected[2], $admin->has_cap( $cap ), "administrator {$cap}" );
			$this->assertSame( $expected[3], $customer->has_cap( $cap ), "customer {$cap}" );
		}
	}

	public function test_sync_removes_extra_capabilities_and_keeps_users(): void {
		$user_id = self::factory()->user->create( array( 'role' => Roles::VENDOR ) );
		get_role( Roles::VENDOR )->add_cap( 'manage_options' );

		Roles::sync();

		$this->assertSame( self::sorted( Roles::VENDOR_CAPS ), self::caps_of( Roles::VENDOR ) );
		$user = get_userdata( $user_id );
		$this->assertContains( Roles::VENDOR, $user->roles );
		$this->assertFalse( $user->has_cap( 'manage_options' ) );
	}
}
