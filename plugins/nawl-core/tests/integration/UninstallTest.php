<?php
namespace Nawl\Core\Tests\Integration;

use Nawl\Core\Auth\Roles;
use Nawl\Core\Install\Installer;
use Nawl\Core\Install\Upgrader;
use WP_UnitTestCase;

/**
 * Inside the test suite DROP TABLE only drops temporary tables, so the table
 * drop itself is checked against the development site by scripts/dev/xampp-check.sh.
 */
final class UninstallTest extends WP_UnitTestCase {

	public function tear_down(): void {
		Roles::sync();
		update_option( Upgrader::OPTION, \Nawl\Core\Install\Schema::VERSION );
		update_option( Installer::DELETE_DATA_OPTION, 'no' );
		parent::tear_down();
	}

	public function test_default_keeps_data_and_removes_roles(): void {
		$this->assertSame( 'no', get_option( Installer::DELETE_DATA_OPTION ) );

		Installer::uninstall();

		$this->assertNull( get_role( Roles::VENDOR ) );
		$this->assertNull( get_role( Roles::MODERATOR ) );
		$this->assertFalse( get_role( 'administrator' )->has_cap( 'nawl_manage_payouts' ) );
		$this->assertNotFalse( get_option( Upgrader::OPTION ), 'Schema version kept, so data is kept.' );
	}

	public function test_delete_data_setting_removes_options(): void {
		update_option( Installer::DELETE_DATA_OPTION, 'yes' );

		Installer::uninstall();

		$this->assertFalse( get_option( Upgrader::OPTION ) );
		$this->assertFalse( get_option( Installer::DELETE_DATA_OPTION ) );
	}
}
