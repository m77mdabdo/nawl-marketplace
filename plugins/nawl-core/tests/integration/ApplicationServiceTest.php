<?php
namespace Nawl\Core\Tests\Integration;

use Nawl\Core\Audit\AuditLog;
use Nawl\Core\Auth\Roles;
use Nawl\Core\Vendors\ApplicationService;
use Nawl\Core\Vendors\Documents;
use Nawl\Core\Vendors\VendorRepository;

final class ApplicationServiceTest extends VendorTestCase {

	public function test_empty_application_lists_every_field_error(): void {
		$result = ApplicationService::apply( $this->applicant(), array(), array() );

		$this->assertWPError( $result );
		$this->assertSame( 400, $result->get_error_data()['status'] );
		foreach ( array( 'store_name', 'city', 'categories', 'id_number', 'id_document' ) as $code ) {
			$this->assertContains( $code, $result->get_error_codes(), $code );
		}
	}

	public function test_signed_out_user_cannot_apply(): void {
		$result = ApplicationService::apply( 0, $this->valid_input(), array( 'id_document' => $this->jpeg() ) );
		$this->assertSame( 'nawl_login_required', $result->get_error_code() );
	}

	public function test_valid_application_is_pending_with_private_documents(): void {
		$user_id = $this->applicant();
		$id      = ApplicationService::apply( $user_id, $this->valid_input(), array( 'id_document' => $this->jpeg() ) );

		$this->assertIsInt( $id );
		$vendor = VendorRepository::find( $id );
		$this->assertSame( 'pending', $vendor->status );
		$this->assertSame( 'riyadh', $vendor->city );
		$this->assertSame( 'food', $vendor->categories );
		$this->assertSame( 64, strlen( $vendor->id_number_hash ) );
		$this->assertStringNotContainsString( '1012345678', (string) $vendor->id_number_hash );
		$this->assertFalse( user_can( $user_id, 'nawl_manage_own_products' ), 'No vendor rights before approval.' );

		$docs = Documents::for_vendor( $id );
		$this->assertCount( 1, $docs );
		$this->assertSame( 'national_id', $docs[0]->doc_type );
		$this->assertMatchesRegularExpression( '/^[A-Za-z0-9]{32}(-[0-9]+)?\.jpg$/', $docs[0]->file_path, 'Random file name.' );
		$this->assertFileExists( Documents::private_dir() . $docs[0]->file_path );

		$this->assertSame( 'vendor.applied', AuditLog::for_object( 'vendor', $id )[0]->action );
		$this->assertStringContainsString( 'مطبخ أم فهد', tests_retrieve_phpmailer_instance()->get_sent()->subject );
	}

	public function test_photo_is_kept_when_the_server_has_no_image_editor(): void {
		add_filter( 'wp_image_editors', '__return_empty_array' );
		$id = ApplicationService::apply( $this->applicant(), $this->valid_input(), array( 'id_document' => $this->jpeg() ) );
		remove_filter( 'wp_image_editors', '__return_empty_array' );

		$this->assertIsInt( $id, 'A server without GD or Imagick must still accept ID photos.' );
		$doc = Documents::for_vendor( $id )[0];
		$this->assertFileEquals( DIR_TESTDATA . '/images/canola.jpg', Documents::private_dir() . $doc->file_path );
	}

	public function test_private_folder_is_guarded(): void {
		$dir = Documents::private_dir();
		$this->assertStringContainsString( 'Require all denied', (string) file_get_contents( $dir . '.htaccess' ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		$this->assertFileExists( $dir . 'index.php' );
	}

	public function test_second_application_is_blocked(): void {
		$user_id = $this->applicant();
		ApplicationService::apply( $user_id, $this->valid_input(), array( 'id_document' => $this->jpeg() ) );
		$again = ApplicationService::apply( $user_id, $this->valid_input(), array( 'id_document' => $this->jpeg() ) );

		$this->assertSame( 'nawl_already_applied', $again->get_error_code() );
		$this->assertSame( 409, $again->get_error_data()['status'] );
	}

	public function test_one_store_per_id_number_even_with_arabic_digits(): void {
		ApplicationService::apply( $this->applicant(), $this->valid_input( '1012345678' ), array( 'id_document' => $this->jpeg() ) );
		$other = ApplicationService::apply( $this->applicant(), $this->valid_input( '١٠١٢٣٤٥٦٧٨' ), array( 'id_document' => $this->jpeg() ) );

		$this->assertWPError( $other );
		$this->assertContains( 'id_number', $other->get_error_codes() );
	}

	public function test_bad_id_number_is_refused(): void {
		$result = ApplicationService::apply( $this->applicant(), $this->valid_input( '3012345678' ), array( 'id_document' => $this->jpeg() ) );
		$this->assertContains( 'id_number', $result->get_error_codes() );
	}

	public function test_rate_limit_after_five_attempts(): void {
		$user_id = $this->applicant();
		for ( $i = 0; $i < ApplicationService::APPLY_LIMIT; $i++ ) {
			ApplicationService::apply( $user_id, array(), array() );
		}
		$result = ApplicationService::apply( $user_id, $this->valid_input(), array( 'id_document' => $this->jpeg() ) );
		$this->assertSame( 429, $result->get_error_data()['status'] );
	}

	/**
	 * @dataProvider bad_files
	 */
	public function test_bad_files_are_refused( string $name, string $contents ): void {
		$result = ApplicationService::apply( $this->applicant(), $this->valid_input(), array( 'id_document' => $this->upload( $name, null, $contents ) ) );
		$this->assertWPError( $result );
		$this->assertContains( 'id_document', $result->get_error_codes(), $name );
	}

	/**
	 * @return array<string, array{0: string, 1: string}>
	 */
	public static function bad_files(): array {
		return array(
			'php as jpg'  => array( 'id.jpg', '<?php echo "x";' ),
			'svg'         => array( 'id.svg', '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>' ),
			'text as pdf' => array( 'id.pdf', 'not a pdf' ),
			'php file'    => array( 'id.php', '<?php echo "x";' ),
			'html'        => array( 'id.html', '<script>alert(1)</script>' ),
		);
	}

	public function test_pdf_with_real_header_is_accepted(): void {
		$pdf    = "%PDF-1.4\n1 0 obj << /Type /Catalog >> endobj\ntrailer << /Root 1 0 R >>\n%%EOF\n";
		$result = ApplicationService::apply( $this->applicant(), $this->valid_input(), array( 'id_document' => $this->upload( 'id.pdf', null, $pdf ) ) );
		$this->assertIsInt( $result );
	}

	public function test_moderator_approves_and_family_becomes_vendor(): void {
		$user_id   = $this->applicant();
		$vendor_id = ApplicationService::apply( $user_id, $this->valid_input(), array( 'id_document' => $this->jpeg() ) );
		reset_phpmailer_instance();

		$this->assertTrue( ApplicationService::decide( $vendor_id, 'approved', '', $this->moderator() ) );

		$user = get_userdata( $user_id );
		$this->assertContains( Roles::VENDOR, $user->roles );
		$this->assertContains( 'customer', $user->roles, 'Still a buyer too.' );
		$this->assertTrue( user_can( $user_id, 'nawl_manage_own_products' ) );
		wp_set_current_user( $user_id );
		$this->assertSame( $vendor_id, nawl_current_vendor_id() );

		global $wpdb;
		$shipping = $wpdb->get_row( $wpdb->prepare( 'SELECT * FROM %i WHERE vendor_id = %d', $wpdb->prefix . 'nawl_vendor_shipping', $vendor_id ) ); // phpcs:ignore WordPress.DB
		$this->assertSame( 'riyadh', $shipping->city );
		$this->assertSame( '2000', (string) $shipping->fee_minor );

		$this->assertSame( 'vendor.approved', AuditLog::for_object( 'vendor', $vendor_id )[0]->action );
		$mail = tests_retrieve_phpmailer_instance()->get_sent();
		$this->assertSame( $user->user_email, $mail->to[0][0] );
	}

	public function test_only_moderators_decide(): void {
		$vendor_id = ApplicationService::apply( $this->applicant(), $this->valid_input(), array( 'id_document' => $this->jpeg() ) );
		$vendor    = self::factory()->user->create( array( 'role' => Roles::VENDOR ) );
		$customer  = self::factory()->user->create( array( 'role' => 'customer' ) );

		foreach ( array( $vendor, $customer ) as $actor ) {
			$result = ApplicationService::decide( $vendor_id, 'approved', '', $actor );
			$this->assertSame( 403, $result->get_error_data()['status'] );
		}
		$this->assertSame( 'pending', VendorRepository::find( $vendor_id )->status );
	}

	public function test_reject_needs_a_reason_and_family_can_apply_again(): void {
		$user_id   = $this->applicant();
		$vendor_id = ApplicationService::apply( $user_id, $this->valid_input(), array( 'id_document' => $this->jpeg() ) );
		$moderator = $this->moderator();

		$this->assertSame( 'nawl_reason_required', ApplicationService::decide( $vendor_id, 'rejected', ' ', $moderator )->get_error_code() );
		$this->assertTrue( ApplicationService::decide( $vendor_id, 'rejected', 'صورة الهوية غير واضحة', $moderator ) );
		$this->assertSame( 'صورة الهوية غير واضحة', VendorRepository::find( $vendor_id )->status_reason );

		$again = ApplicationService::apply( $user_id, $this->valid_input(), array( 'id_document' => $this->jpeg() ) );
		$this->assertSame( $vendor_id, $again, 'Same vendor row, back to pending.' );
		$this->assertSame( 'pending', VendorRepository::find( $vendor_id )->status );
		$this->assertNull( VendorRepository::find( $vendor_id )->status_reason );
	}

	public function test_suspend_removes_vendor_rights(): void {
		$user_id   = $this->applicant();
		$vendor_id = ApplicationService::apply( $user_id, $this->valid_input(), array( 'id_document' => $this->jpeg() ) );
		$moderator = $this->moderator();
		ApplicationService::decide( $vendor_id, 'approved', '', $moderator );

		$this->assertTrue( ApplicationService::decide( $vendor_id, 'suspended', 'Complaint under review', $moderator ) );
		$this->assertFalse( user_can( $user_id, 'nawl_manage_own_products' ) );
		$this->assertSame( 'nawl_bad_transition', ApplicationService::decide( $vendor_id, 'rejected', 'x', $moderator )->get_error_code() );
	}
}
