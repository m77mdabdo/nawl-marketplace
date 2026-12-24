<?php
namespace Nawl\Core\Tests\Integration;

use Nawl\Core\Install\Schema;
use Nawl\Core\Install\Upgrader;
use WP_UnitTestCase;

final class SchemaInstallTest extends WP_UnitTestCase {

	private const FRESH_PREFIX = 'wptests_fresh_';

	public function tear_down(): void {
		global $wpdb;
		foreach ( Schema::table_names() as $name ) {
			$wpdb->query( $wpdb->prepare( 'DROP TABLE IF EXISTS %i', self::FRESH_PREFIX . $name ) ); // phpcs:ignore WordPress.DB
		}
		parent::tear_down();
	}

	/**
	 * Expected indexes per table: name => columns in order.
	 *
	 * @return array<string, array<string, string>>
	 */
	private static function expected_indexes(): array {
		return array(
			'nawl_vendors'         => array(
				'PRIMARY' => 'id',
				'user_id' => 'user_id',
				'slug'    => 'slug',
				'status'  => 'status',
				'city'    => 'city',
			),
			'nawl_vendor_docs'     => array(
				'PRIMARY'        => 'id',
				'vendor_id'      => 'vendor_id',
				'status_expires' => 'status,expires_at',
			),
			'nawl_commissions'     => array(
				'PRIMARY'       => 'id',
				'order_id'      => 'order_id',
				'vendor_status' => 'vendor_id,status',
			),
			'nawl_ledger'          => array(
				'PRIMARY'         => 'id',
				'vendor_currency' => 'vendor_id,currency,id',
				'ref'             => 'ref_type,ref_id',
				'available_at'    => 'available_at',
			),
			'nawl_payouts'         => array(
				'PRIMARY'       => 'id',
				'vendor_status' => 'vendor_id,status',
				'status'        => 'status',
			),
			'nawl_vendor_shipping' => array(
				'PRIMARY'     => 'id',
				'vendor_city' => 'vendor_id,city',
			),
		);
	}

	/**
	 * Index name => columns for a table.
	 *
	 * @return array<string, string>
	 */
	private static function indexes_of( string $table ): array {
		global $wpdb;
		$rows = $wpdb->get_results( $wpdb->prepare( 'SHOW INDEX FROM %i', $table ) ); // phpcs:ignore WordPress.DB
		$out  = array();
		foreach ( $rows as $row ) {
			$out[ $row->Key_name ][ (int) $row->Seq_in_index ] = $row->Column_name; // phpcs:ignore WordPress.NamingConventions.ValidVariableName
		}
		return array_map(
			static function ( array $cols ): string {
				ksort( $cols );
				return implode( ',', $cols );
			},
			$out
		);
	}

	public function test_activation_created_every_table_with_its_indexes(): void {
		global $wpdb;
		$this->assertSame( Schema::VERSION, (int) get_option( Upgrader::OPTION ) );

		foreach ( self::expected_indexes() as $name => $indexes ) {
			$indexes_found = self::indexes_of( $wpdb->prefix . $name );
			ksort( $indexes );
			ksort( $indexes_found );
			$this->assertSame( $indexes, $indexes_found, $name );
		}
	}

	public function test_unique_keys_are_unique(): void {
		global $wpdb;
		$unique = array();
		foreach ( $wpdb->get_results( $wpdb->prepare( 'SHOW INDEX FROM %i', $wpdb->prefix . 'nawl_vendors' ) ) as $row ) { // phpcs:ignore WordPress.DB
			$unique[ $row->Key_name ] = 0 === (int) $row->Non_unique; // phpcs:ignore WordPress.NamingConventions.ValidVariableName
		}
		$this->assertTrue( $unique['user_id'] );
		$this->assertTrue( $unique['slug'] );
		$this->assertFalse( $unique['status'] );
	}

	public function test_running_install_again_changes_nothing(): void {
		$this->assertSame( array(), Upgrader::install() );
		$this->assertFalse( Upgrader::maybe_upgrade() );
	}

	public function test_upgrade_from_version_zero(): void {
		update_option( Upgrader::OPTION, 0 );
		$this->assertTrue( Upgrader::maybe_upgrade() );
		$this->assertSame( Schema::VERSION, (int) get_option( Upgrader::OPTION ) );
		$this->assertFalse( Upgrader::maybe_upgrade() );
	}

	public function test_install_on_an_empty_database_creates_all_tables(): void {
		global $wpdb;
		$messages = Upgrader::install( self::FRESH_PREFIX );
		$this->assertCount( 6, $messages );

		foreach ( Schema::table_names() as $name ) {
			$columns = $wpdb->get_col( $wpdb->prepare( 'DESCRIBE %i', self::FRESH_PREFIX . $name ) ); // phpcs:ignore WordPress.DB
			$this->assertContains( 'id', $columns, $name );
		}
		$this->assertSame( array(), Upgrader::install( self::FRESH_PREFIX ) );
	}

	public function test_money_columns_are_signed_bigints(): void {
		global $wpdb;
		$rows = $wpdb->get_results( $wpdb->prepare( 'DESCRIBE %i', $wpdb->prefix . 'nawl_ledger' ), OBJECT_K ); // phpcs:ignore WordPress.DB
		$this->assertStringStartsWith( 'bigint', strtolower( $rows['amount_minor']->Type ) ); // phpcs:ignore WordPress.NamingConventions.ValidVariableName
		$this->assertStringNotContainsString( 'unsigned', strtolower( $rows['amount_minor']->Type ) ); // phpcs:ignore WordPress.NamingConventions.ValidVariableName
		$this->assertStringStartsWith( 'char(3)', strtolower( $rows['currency']->Type ) ); // phpcs:ignore WordPress.NamingConventions.ValidVariableName
	}
}
