<?php
namespace Nawl\Core\Tests\Integration;

use Nawl\Core\Auth\Ownership;
use Nawl\Core\Auth\Roles;
use WP_UnitTestCase;

final class OwnershipTest extends WP_UnitTestCase {

	private int $user_a;
	private int $user_b;
	private int $vendor_a;
	private int $vendor_b;

	public function set_up(): void {
		parent::set_up();
		$this->user_a   = self::factory()->user->create( array( 'role' => Roles::VENDOR ) );
		$this->user_b   = self::factory()->user->create( array( 'role' => Roles::VENDOR ) );
		$this->vendor_a = $this->insert_vendor( $this->user_a, 'umm-fahad' );
		$this->vendor_b = $this->insert_vendor( $this->user_b, 'bait-salma' );
	}

	private function insert_vendor( int $user_id, string $slug ): int {
		global $wpdb;
		$wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery
			$wpdb->prefix . 'nawl_vendors',
			array(
				'user_id'    => $user_id,
				'store_name' => $slug,
				'slug'       => $slug,
				'status'     => 'approved',
				'created_at' => current_time( 'mysql', true ),
				'updated_at' => current_time( 'mysql', true ),
			)
		);
		Ownership::forget_user( $user_id );
		return (int) $wpdb->insert_id;
	}

	public function test_vendor_id_for_user(): void {
		$this->assertSame( $this->vendor_a, Ownership::vendor_id_for_user( $this->user_a ) );
		$this->assertSame( 0, Ownership::vendor_id_for_user( self::factory()->user->create() ) );
		$this->assertSame( 0, Ownership::vendor_id_for_user( 0 ) );

		wp_set_current_user( $this->user_b );
		$this->assertSame( $this->vendor_b, nawl_current_vendor_id() );
	}

	public function test_product_ownership_includes_variations(): void {
		$product = new \WC_Product_Variable();
		$product->set_name( 'Date maamoul' );
		$product->update_meta_data( '_nawl_vendor_id', $this->vendor_a );
		$product->save();

		$variation = new \WC_Product_Variation();
		$variation->set_parent_id( $product->get_id() );
		$variation->save();

		$this->assertTrue( nawl_user_owns( 'product', $product->get_id(), $this->user_a ) );
		$this->assertTrue( nawl_user_owns( 'product', $variation->get_id(), $this->user_a ) );
		$this->assertFalse( nawl_user_owns( 'product', $product->get_id(), $this->user_b ) );
	}

	public function test_order_ownership(): void {
		$order = wc_create_order();
		$order->update_meta_data( '_nawl_vendor_id', $this->vendor_b );
		$order->save();

		$this->assertTrue( nawl_user_owns( 'order', $order->get_id(), $this->user_b ) );
		$this->assertFalse( nawl_user_owns( 'order', $order->get_id(), $this->user_a ) );
	}

	public function test_table_backed_ownership(): void {
		global $wpdb;
		$wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery
			$wpdb->prefix . 'nawl_payouts',
			array(
				'vendor_id'    => $this->vendor_a,
				'currency'     => 'SAR',
				'amount_minor' => 50000,
				'requested_at' => current_time( 'mysql', true ),
			)
		);
		$payout_id = (int) $wpdb->insert_id;

		$this->assertTrue( nawl_user_owns( 'payout', $payout_id, $this->user_a ) );
		$this->assertFalse( nawl_user_owns( 'payout', $payout_id, $this->user_b ) );
	}

	public function test_unknown_and_missing_objects_are_never_owned(): void {
		$this->assertFalse( nawl_user_owns( 'product', 999999, $this->user_a ) );
		$this->assertFalse( nawl_user_owns( 'payout', 999999, $this->user_a ) );
		$this->assertFalse( nawl_user_owns( 'post', 1, $this->user_a ) );
		$this->assertFalse( nawl_user_owns( 'order', 0, $this->user_a ) );

		$order = wc_create_order();
		$this->assertFalse( nawl_user_owns( 'order', $order->get_id(), self::factory()->user->create() ), 'User with no vendor row owns nothing, even an order with no vendor.' );
	}
}
