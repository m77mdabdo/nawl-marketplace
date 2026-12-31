<?php
/**
 * REST routes and the no-JavaScript form handler for applications and documents.
 *
 * Routes (namespace nawl/v1, docs/api/openapi.yaml):
 *   POST  /vendor/apply                 submit or resubmit (signed in)
 *   GET   /vendor/application           my application status
 *   PATCH /admin/vendors/{id}           approve, reject or suspend (nawl_moderate_vendors)
 *   GET   /vendor/documents/{id}/file   the file, to its owner or a moderator only
 *
 * @package Nawl\Core
 */

namespace Nawl\Core\Vendors;

use WP_Error;
use WP_REST_Request;
use WP_REST_Response;
use WP_REST_Server;

defined( 'ABSPATH' ) || exit;

/**
 * Wires HTTP to ApplicationService and Documents.
 */
final class ApplicationController {

	public const NS = 'nawl/v1';

	/**
	 * Hooks routes, the form handler and file serving.
	 */
	public static function register(): void {
		add_action( 'rest_api_init', array( self::class, 'routes' ) );
		add_action( 'admin_post_nawl_vendor_apply', array( self::class, 'handle_form' ) );
		add_filter( 'rest_pre_serve_request', array( self::class, 'serve_file' ), 10, 2 );
	}

	/**
	 * Registers the REST routes.
	 */
	public static function routes(): void {
		register_rest_route(
			self::NS,
			'/vendor/apply',
			array(
				'methods'             => WP_REST_Server::CREATABLE,
				'callback'            => array( self::class, 'apply' ),
				'permission_callback' => static fn() => is_user_logged_in(),
			)
		);
		register_rest_route(
			self::NS,
			'/vendor/application',
			array(
				'methods'             => WP_REST_Server::READABLE,
				'callback'            => array( self::class, 'application' ),
				'permission_callback' => static fn() => is_user_logged_in(),
			)
		);
		register_rest_route(
			self::NS,
			'/admin/vendors/(?P<id>\d+)',
			array(
				'methods'             => 'PATCH',
				'callback'            => array( self::class, 'decide' ),
				'permission_callback' => static fn() => current_user_can( 'nawl_moderate_vendors' ),
				'args'                => array(
					'status' => array(
						'type'     => 'string',
						'enum'     => array( 'approved', 'rejected', 'suspended' ),
						'required' => true,
					),
					'reason' => array(
						'type'    => 'string',
						'default' => '',
					),
				),
			)
		);
		register_rest_route(
			self::NS,
			'/vendor/documents/(?P<id>\d+)/file',
			array(
				'methods'             => WP_REST_Server::READABLE,
				'callback'            => array( self::class, 'file' ),
				'permission_callback' => static fn() => is_user_logged_in(),
			)
		);
	}

	/**
	 * POST /vendor/apply.
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response|WP_Error
	 */
	public static function apply( WP_REST_Request $request ) {
		$result = ApplicationService::apply( get_current_user_id(), $request->get_params(), $request->get_file_params() );
		if ( is_wp_error( $result ) ) {
			return $result;
		}
		return new WP_REST_Response( self::application_data( VendorRepository::find( $result ) ), 201 );
	}

	/**
	 * GET /vendor/application.
	 *
	 * @return WP_REST_Response|WP_Error
	 */
	public static function application() {
		$vendor = VendorRepository::find_by_user( get_current_user_id() );
		if ( ! $vendor ) {
			return new WP_Error( 'nawl_not_found', __( 'You have not applied yet.', 'nawl-core' ), array( 'status' => 404 ) );
		}
		return new WP_REST_Response( self::application_data( $vendor ), 200 );
	}

	/**
	 * PATCH /admin/vendors/{id}.
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response|WP_Error
	 */
	public static function decide( WP_REST_Request $request ) {
		$result = ApplicationService::decide( (int) $request['id'], (string) $request['status'], (string) $request['reason'], get_current_user_id() );
		if ( is_wp_error( $result ) ) {
			return $result;
		}
		return new WP_REST_Response( self::application_data( VendorRepository::find( (int) $request['id'] ) ), 200 );
	}

	/**
	 * GET /vendor/documents/{id}/file: marks the response so serve_file() streams it.
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response|WP_Error
	 */
	public static function file( WP_REST_Request $request ) {
		$doc = Documents::find( (int) $request['id'] );
		if ( ! $doc || ! Documents::user_can_read( $doc, get_current_user_id() ) ) {
			// Same answer for "missing" and "not yours", so ids cannot be probed.
			return new WP_Error( 'nawl_forbidden', __( 'You cannot open this document.', 'nawl-core' ), array( 'status' => 403 ) );
		}
		$path = Documents::path( $doc );
		if ( null === $path ) {
			return new WP_Error( 'nawl_not_found', __( 'The file is no longer stored.', 'nawl-core' ), array( 'status' => 404 ) );
		}
		$response = new WP_REST_Response( array( '_nawl_file' => $path ), 200 );
		$response->set_headers(
			array(
				'Content-Type'           => wp_check_filetype( $path )['type'] ? wp_check_filetype( $path )['type'] : 'application/octet-stream',
				'Content-Disposition'    => 'attachment; filename="' . sanitize_file_name( $doc->doc_type . '-' . $doc->id . '.' . pathinfo( $path, PATHINFO_EXTENSION ) ) . '"',
				'Cache-Control'          => 'private, no-store',
				'X-Content-Type-Options' => 'nosniff',
			)
		);
		return $response;
	}

	/**
	 * Streams a document instead of JSON-encoding the response.
	 *
	 * @param bool  $served Whether the request was already served.
	 * @param mixed $result Response.
	 * @return bool
	 */
	public static function serve_file( $served, $result ): bool {
		if ( $served || ! $result instanceof WP_REST_Response || 200 !== $result->get_status() ) {
			return (bool) $served;
		}
		$data = $result->get_data();
		if ( ! is_array( $data ) || empty( $data['_nawl_file'] ) ) {
			return (bool) $served;
		}
		header( 'Content-Length: ' . (string) filesize( $data['_nawl_file'] ) );
		readfile( $data['_nawl_file'] ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_readfile -- Streaming a checked private file.
		return true;
	}

	/**
	 * The no-JavaScript form: admin-post.php?action=nawl_vendor_apply.
	 */
	public static function handle_form(): void {
		check_admin_referer( 'nawl_vendor_apply' );
		$back = wp_get_referer() ? wp_get_referer() : home_url( '/join/' );
		$back = remove_query_arg( array( 'nawl_apply' ), $back );

		// Nonce verified above; ApplicationService sanitizes each field.
		$input  = array(
			'store_name' => wp_unslash( $_POST['store_name'] ?? '' ), // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			'city'       => wp_unslash( $_POST['city'] ?? '' ), // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			'categories' => (array) wp_unslash( $_POST['categories'] ?? array() ), // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			'id_number'  => wp_unslash( $_POST['id_number'] ?? '' ), // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		);
		$result = ApplicationService::apply( get_current_user_id(), $input, $_FILES ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotValidated -- Documents::validate() checks each file.

		if ( is_wp_error( $result ) ) {
			$errors = array();
			foreach ( $result->get_error_codes() as $code ) {
				$errors[ $code ] = $result->get_error_message( $code );
			}
			set_transient(
				'nawl_apply_form_' . get_current_user_id(),
				array(
					'errors' => $errors,
					'input'  => array_map( static fn( $v ) => is_array( $v ) ? array_map( 'sanitize_key', $v ) : sanitize_text_field( (string) $v ), array_diff_key( $input, array( 'id_number' => true ) ) ),
				),
				10 * MINUTE_IN_SECONDS
			);
			wp_safe_redirect( add_query_arg( 'nawl_apply', 'error', $back ) . '#nawl-apply' );
			exit;
		}
		wp_safe_redirect( add_query_arg( 'nawl_apply', 'sent', $back ) . '#nawl-apply' );
		exit;
	}

	/**
	 * The Application schema of docs/api/openapi.yaml.
	 *
	 * @param object|null $vendor Vendor row.
	 * @return array<string, mixed>
	 */
	public static function application_data( ?object $vendor ): array {
		if ( ! $vendor ) {
			return array();
		}
		$submitted = (int) strtotime( $vendor->created_at . ' UTC' );
		return array(
			'id'               => (int) $vendor->id,
			'store_name'       => $vendor->store_name,
			'slug'             => $vendor->slug,
			'status'           => $vendor->status,
			'city'             => $vendor->city,
			'categories'       => array_values( array_filter( explode( ',', (string) $vendor->categories ) ) ),
			'submitted_at'     => gmdate( 'c', $submitted ),
			'decision_due_at'  => gmdate( 'c', $submitted + 2 * DAY_IN_SECONDS ),
			'rejection_reason' => $vendor->status_reason,
		);
	}
}
