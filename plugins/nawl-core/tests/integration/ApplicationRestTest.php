<?php
namespace Nawl\Core\Tests\Integration;

use Nawl\Core\Auth\Roles;
use Nawl\Core\Vendors\ApplicationController;
use Nawl\Core\Vendors\ApplicationService;
use Nawl\Core\Vendors\Documents;
use WP_REST_Request;

final class ApplicationRestTest extends VendorTestCase {

	public function set_up(): void {
		parent::set_up();
		do_action( 'rest_api_init' ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Core hook, fired for the test.
	}

	private function dispatch( string $method, string $route, array $params = array(), array $files = array() ): \WP_REST_Response {
		$request = new WP_REST_Request( $method, '/nawl/v1' . $route );
		foreach ( $params as $key => $value ) {
			$request->set_param( $key, $value );
		}
		$request->set_file_params( $files );
		return rest_get_server()->dispatch( $request );
	}

	public function test_routes_exist(): void {
		$routes = rest_get_server()->get_routes( 'nawl/v1' );
		foreach ( array( '/nawl/v1/vendor/apply', '/nawl/v1/vendor/application', '/nawl/v1/admin/vendors/(?P<id>\d+)', '/nawl/v1/vendor/documents/(?P<id>\d+)/file' ) as $route ) {
			$this->assertArrayHasKey( $route, $routes );
		}
	}

	public function test_apply_needs_sign_in(): void {
		wp_set_current_user( 0 );
		$this->assertSame( 401, $this->dispatch( 'POST', '/vendor/apply', $this->valid_input() )->get_status() );
	}

	public function test_apply_and_read_status(): void {
		wp_set_current_user( $this->applicant() );
		$response = $this->dispatch( 'POST', '/vendor/apply', $this->valid_input(), array( 'id_document' => $this->jpeg() ) );
		$this->assertSame( 201, $response->get_status() );
		$this->assertSame( 'pending', $response->get_data()['status'] );
		$this->assertArrayNotHasKey( 'id_number_hash', $response->get_data(), 'The hash never leaves the server.' );
		$this->assertSame(
			array( 'id', 'store_name', 'slug', 'status', 'city', 'categories', 'submitted_at', 'decision_due_at', 'rejection_reason' ),
			array_keys( $response->get_data() ),
			'Matches the Application schema in docs/api/openapi.yaml.'
		);
		$data = $response->get_data();
		$this->assertSame( 2 * DAY_IN_SECONDS, strtotime( $data['decision_due_at'] ) - strtotime( $data['submitted_at'] ) );

		$status = $this->dispatch( 'GET', '/vendor/application' );
		$this->assertSame( 200, $status->get_status() );
		$this->assertSame( 'مطبخ أم فهد', $status->get_data()['store_name'] );
	}

	public function test_validation_errors_are_400(): void {
		wp_set_current_user( $this->applicant() );
		$this->assertSame( 400, $this->dispatch( 'POST', '/vendor/apply', array( 'store_name' => 'x' ) )->get_status() );
	}

	public function test_only_moderators_can_patch(): void {
		$vendor_id = ApplicationService::apply( $this->applicant(), $this->valid_input(), array( 'id_document' => $this->jpeg() ) );

		wp_set_current_user( self::factory()->user->create( array( 'role' => Roles::VENDOR ) ) );
		$this->assertSame( 403, $this->dispatch( 'PATCH', "/admin/vendors/{$vendor_id}", array( 'status' => 'approved' ) )->get_status() );

		wp_set_current_user( $this->moderator() );
		$response = $this->dispatch( 'PATCH', "/admin/vendors/{$vendor_id}", array( 'status' => 'approved' ) );
		$this->assertSame( 200, $response->get_status() );
		$this->assertSame( 'approved', $response->get_data()['status'] );
	}

	public function test_documents_only_for_owner_and_moderator(): void {
		$owner     = $this->applicant();
		$vendor_id = ApplicationService::apply( $owner, $this->valid_input(), array( 'id_document' => $this->jpeg() ) );
		$doc_id    = (int) Documents::for_vendor( $vendor_id )[0]->id;
		$route     = "/vendor/documents/{$doc_id}/file";

		$other_family = $this->applicant();
		ApplicationService::apply( $other_family, $this->valid_input( '2012345678' ), array( 'id_document' => $this->jpeg() ) );

		foreach ( array( $other_family, self::factory()->user->create( array( 'role' => 'customer' ) ) ) as $stranger ) {
			wp_set_current_user( $stranger );
			$this->assertSame( 403, $this->dispatch( 'GET', $route )->get_status() );
		}
		wp_set_current_user( $owner );
		$this->assertSame( 403, $this->dispatch( 'GET', '/vendor/documents/999999/file' )->get_status(), 'Missing ids look the same as foreign ones.' );

		foreach ( array( $owner, $this->moderator() ) as $reader ) {
			wp_set_current_user( $reader );
			$response = $this->dispatch( 'GET', $route );
			$this->assertSame( 200, $response->get_status() );
			$headers = $response->get_headers();
			$this->assertStringStartsWith( 'attachment;', $headers['Content-Disposition'] );
			$this->assertSame( 'nosniff', $headers['X-Content-Type-Options'] );
			$this->assertSame( 'private, no-store', $headers['Cache-Control'] );
			$this->assertFileExists( $response->get_data()['_nawl_file'] );
		}
	}

	public function test_serve_file_streams_only_marked_responses(): void {
		$this->assertFalse( ApplicationController::serve_file( false, new \WP_REST_Response( array( 'ok' => true ), 200 ) ) );
		$this->assertTrue( ApplicationController::serve_file( true, null ) );
	}
}
