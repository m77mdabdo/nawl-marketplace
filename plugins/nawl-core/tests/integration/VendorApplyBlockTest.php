<?php
namespace Nawl\Core\Tests\Integration;

use Nawl\Core\Vendors\ApplicationService;

final class VendorApplyBlockTest extends VendorTestCase {

	private function render(): string {
		return do_blocks( '<!-- wp:nawl/vendor-apply /-->' );
	}

	public function test_block_is_registered(): void {
		$this->assertTrue( \WP_Block_Type_Registry::get_instance()->is_registered( 'nawl/vendor-apply' ) );
	}

	public function test_signed_out_visitor_is_asked_to_sign_in(): void {
		wp_set_current_user( 0 );
		$html = $this->render();
		$this->assertStringContainsString( 'wp-login.php', $html );
		$this->assertStringNotContainsString( '<form', $html );
	}

	public function test_signed_in_user_gets_the_form_with_a_nonce(): void {
		wp_set_current_user( $this->applicant() );
		$html = $this->render();
		$this->assertStringContainsString( 'enctype="multipart/form-data"', $html );
		$this->assertStringContainsString( 'name="_wpnonce"', $html );
		$this->assertStringContainsString( 'value="nawl_vendor_apply"', $html );
		$this->assertStringContainsString( 'value="riyadh"', $html );
		$this->assertStringContainsString( 'value="food"', $html );
	}

	public function test_pending_family_sees_status_not_form(): void {
		$user_id = $this->applicant();
		ApplicationService::apply( $user_id, $this->valid_input(), array( 'id_document' => $this->jpeg() ) );
		wp_set_current_user( $user_id );
		$html = $this->render();
		$this->assertStringContainsString( 'role="status"', $html );
		$this->assertStringNotContainsString( '<form', $html );
	}

	public function test_rejected_family_sees_reason_and_form(): void {
		$user_id   = $this->applicant();
		$vendor_id = ApplicationService::apply( $user_id, $this->valid_input(), array( 'id_document' => $this->jpeg() ) );
		ApplicationService::decide( $vendor_id, 'rejected', 'صورة الهوية غير واضحة', self::factory()->user->create( array( 'role' => 'nawl_moderator' ) ) );
		wp_set_current_user( $user_id );
		$html = $this->render();
		$this->assertStringContainsString( 'صورة الهوية غير واضحة', $html );
		$this->assertStringContainsString( '<form', $html );
		$this->assertStringContainsString( 'value="مطبخ أم فهد"', $html, 'Store name is kept.' );
	}

	public function test_form_errors_come_back_once(): void {
		$user_id = $this->applicant();
		wp_set_current_user( $user_id );
		set_transient(
			'nawl_apply_form_' . $user_id,
			array(
				'errors' => array( 'city' => 'Choose your city.' ),
				'input'  => array( 'store_name' => 'بيت سلمى' ),
			),
			60
		);
		$html = $this->render();
		$this->assertStringContainsString( 'aria-invalid="true" aria-describedby="nawl-err-city"', $html );
		$this->assertStringContainsString( 'value="بيت سلمى"', $html );
		$this->assertStringNotContainsString( 'nawl-err-city', $this->render(), 'Shown once.' );
	}
}
