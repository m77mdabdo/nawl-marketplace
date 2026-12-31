<?php
/**
 * Family application and the moderator's decision (onboarding flow 1).
 *
 * @package Nawl\Core
 */

namespace Nawl\Core\Vendors;

use Nawl\Core\Audit\AuditLog;
use Nawl\Core\Auth\Ownership;
use Nawl\Core\Auth\Roles;
use Nawl\Core\Config\Country;
use Nawl\Core\Money\Money;
use Nawl\Core\Support\RateLimiter;
use WP_Error;

defined( 'ABSPATH' ) || exit;

/**
 * Applies, approves, rejects and suspends.
 */
final class ApplicationService {

	public const APPLY_LIMIT  = 5;
	public const APPLY_WINDOW = HOUR_IN_SECONDS;

	/**
	 * Categories a family can choose: top-level product categories.
	 *
	 * @return array<string, string> slug => name
	 */
	public static function categories(): array {
		$terms = get_terms(
			array(
				'taxonomy'   => 'product_cat',
				'parent'     => 0,
				'hide_empty' => false,
				'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
			)
		);
		$out   = array();
		foreach ( is_array( $terms ) ? $terms : array() as $term ) {
			$out[ $term->slug ] = $term->name;
		}
		return $out;
	}

	/**
	 * Submits or resubmits a user's application.
	 *
	 * @param int                                $user_id Applicant.
	 * @param array<string, mixed>               $input   store_name, city, categories (array), id_number.
	 * @param array<string, array<string,mixed>> $files   id_document (required on first application), freelance_document.
	 * @return int|WP_Error Vendor id.
	 */
	public static function apply( int $user_id, array $input, array $files ) {
		if ( $user_id <= 0 ) {
			return new WP_Error( 'nawl_login_required', __( 'Sign in first.', 'nawl-core' ), array( 'status' => 401 ) );
		}
		if ( ! RateLimiter::hit( "apply:{$user_id}", self::APPLY_LIMIT, self::APPLY_WINDOW ) ) {
			return new WP_Error( 'nawl_rate_limited', __( 'Too many attempts. Try again in an hour.', 'nawl-core' ), array( 'status' => 429 ) );
		}

		$existing = VendorRepository::find_by_user( $user_id );
		if ( $existing && 'rejected' !== $existing->status ) {
			return new WP_Error( 'nawl_already_applied', __( 'You already have a store application.', 'nawl-core' ), array( 'status' => 409 ) );
		}

		$errors     = new WP_Error();
		$store_name = trim( sanitize_text_field( (string) ( $input['store_name'] ?? '' ) ) );
		$city       = sanitize_key( (string) ( $input['city'] ?? '' ) );
		$id_number  = Country::normalize_digits( sanitize_text_field( (string) ( $input['id_number'] ?? '' ) ) );
		$categories = array_values( array_intersect( array_map( 'sanitize_key', (array) ( $input['categories'] ?? array() ) ), array_keys( self::categories() ) ) );

		$length = mb_strlen( $store_name );
		if ( $length < 2 || $length > 60 ) {
			$errors->add( 'store_name', __( 'Write a store name of 2 to 60 characters.', 'nawl-core' ) );
		}
		if ( ! Country::is_city( $city ) ) {
			$errors->add( 'city', __( 'Choose your city.', 'nawl-core' ) );
		}
		if ( ! $categories ) {
			$errors->add( 'categories', __( 'Choose at least one thing you make.', 'nawl-core' ) );
		}
		if ( ! Country::is_valid_id_number( $id_number ) ) {
			$errors->add( 'id_number', __( 'Write the 10-digit national ID or residence number.', 'nawl-core' ) );
		}
		$id_hash = Documents::hash_number( $id_number );
		if ( ! $errors->has_errors() && VendorRepository::id_hash_taken( $id_hash, $existing ? (int) $existing->id : 0 ) ) {
			$errors->add( 'id_number', __( 'A store is already registered with this ID number.', 'nawl-core' ) );
		}
		if ( empty( $files['id_document']['tmp_name'] ) ) {
			$errors->add( 'id_document', __( 'Upload a photo of your ID.', 'nawl-core' ) );
		} else {
			$check = Documents::validate( $files['id_document'] );
			if ( is_wp_error( $check ) ) {
				$errors->add( 'id_document', $check->get_error_message() );
			}
		}
		if ( ! empty( $files['freelance_document']['tmp_name'] ) ) {
			$check = Documents::validate( $files['freelance_document'] );
			if ( is_wp_error( $check ) ) {
				$errors->add( 'freelance_document', $check->get_error_message() );
			}
		}
		if ( $errors->has_errors() ) {
			$errors->add_data( array( 'status' => 400 ) );
			return $errors;
		}

		$row = array(
			'store_name'     => $store_name,
			'slug'           => VendorRepository::unique_slug( $store_name, $existing ? (int) $existing->id : 0 ),
			'status'         => 'pending',
			'city'           => $city,
			'categories'     => implode( ',', $categories ),
			'id_number_hash' => $id_hash,
			'status_reason'  => null,
		);
		if ( $existing ) {
			VendorRepository::update( (int) $existing->id, $row );
			$vendor_id = (int) $existing->id;
		} else {
			$vendor_id = VendorRepository::create( array_merge( $row, array( 'user_id' => $user_id ) ) );
			if ( ! $vendor_id ) {
				return new WP_Error( 'nawl_apply_failed', __( 'Your application could not be saved. Try again.', 'nawl-core' ), array( 'status' => 500 ) );
			}
		}

		$person = (string) get_userdata( $user_id )->display_name;
		$stored = Documents::store(
			$vendor_id,
			'national_id',
			$files['id_document'],
			array(
				'number'      => $id_number,
				'person_name' => $person,
			)
		);
		if ( ! is_wp_error( $stored ) && ! empty( $files['freelance_document']['tmp_name'] ) ) {
			$stored = Documents::store( $vendor_id, 'freelance', $files['freelance_document'], array( 'person_name' => $person ) );
		}
		if ( is_wp_error( $stored ) ) {
			// Without its documents the application cannot be reviewed: undo, so the family can try again.
			if ( $existing ) {
				VendorRepository::update( $vendor_id, array( 'status' => 'rejected' ) );
			} else {
				VendorRepository::delete( $vendor_id );
			}
			$stored->add_data( array( 'status' => 500 ) );
			return $stored;
		}

		AuditLog::record( $existing ? 'vendor.resubmitted' : 'vendor.applied', 'vendor', $vendor_id, '', $user_id );
		self::notify_moderators( $vendor_id, $store_name );

		/**
		 * Fires after a family submits an application.
		 *
		 * @param int $vendor_id Vendor id.
		 * @param int $user_id   Applicant.
		 */
		do_action( 'nawl_vendor_applied', $vendor_id, $user_id );
		return $vendor_id;
	}

	/**
	 * A moderator's decision.
	 *
	 * @param int    $vendor_id Vendor id.
	 * @param string $status    approved, rejected or suspended.
	 * @param string $reason    Required for rejected and suspended; shown to the family.
	 * @param int    $actor_id  Moderator.
	 * @return true|WP_Error
	 */
	public static function decide( int $vendor_id, string $status, string $reason, int $actor_id ) {
		if ( ! user_can( $actor_id, 'nawl_moderate_vendors' ) ) {
			return new WP_Error( 'nawl_forbidden', __( 'You cannot review families.', 'nawl-core' ), array( 'status' => 403 ) );
		}
		$vendor = VendorRepository::find( $vendor_id );
		if ( ! $vendor ) {
			return new WP_Error( 'nawl_not_found', __( 'Family not found.', 'nawl-core' ), array( 'status' => 404 ) );
		}
		$allowed = array(
			'pending'   => array( 'approved', 'rejected' ),
			'approved'  => array( 'suspended' ),
			'suspended' => array( 'approved' ),
			'rejected'  => array(),
		);
		if ( ! in_array( $status, $allowed[ $vendor->status ] ?? array(), true ) ) {
			return new WP_Error( 'nawl_bad_transition', __( 'This decision is not possible for the family’s current status.', 'nawl-core' ), array( 'status' => 400 ) );
		}
		$reason = trim( sanitize_textarea_field( $reason ) );
		if ( 'approved' !== $status && '' === $reason ) {
			return new WP_Error( 'nawl_reason_required', __( 'Write the reason; the family will see it.', 'nawl-core' ), array( 'status' => 400 ) );
		}

		VendorRepository::update(
			$vendor_id,
			array(
				'status'        => $status,
				'status_reason' => '' === $reason ? null : $reason,
			)
		);

		$user = get_userdata( (int) $vendor->user_id );
		if ( $user ) {
			if ( 'approved' === $status ) {
				$user->add_role( Roles::VENDOR );
				self::create_default_shipping( $vendor );
			} else {
				$user->remove_role( Roles::VENDOR );
			}
			Ownership::forget_user( (int) $user->ID );
		}

		AuditLog::record( "vendor.{$status}", 'vendor', $vendor_id, $reason, $actor_id );
		self::notify_family( $vendor, $status, $reason );

		/**
		 * Fires after a moderator decides on a family.
		 *
		 * @param int    $vendor_id Vendor id.
		 * @param string $status    New status.
		 * @param int    $actor_id  Moderator.
		 */
		do_action( 'nawl_vendor_status_changed', $vendor_id, $status, $actor_id );
		return true;
	}

	/**
	 * Shipping row for the family's own city, once, with the default local fee.
	 *
	 * @param object $vendor Vendor row.
	 */
	private static function create_default_shipping( object $vendor ): void {
		global $wpdb;
		$table    = $wpdb->prefix . 'nawl_vendor_shipping';
		$existing = $wpdb->get_var( $wpdb->prepare( 'SELECT id FROM %i WHERE vendor_id = %d AND city = %s', $table, (int) $vendor->id, $vendor->city ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- One-time setup.
		if ( $existing ) {
			return;
		}
		$currency = (string) Country::current()['currency'];
		$wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery -- Custom table.
			$table,
			array(
				'vendor_id'      => (int) $vendor->id,
				'city'           => $vendor->city,
				'currency'       => $currency,
				'fee_minor'      => Money::to_minor( (string) get_option( 'nawl_default_local_fee', '20' ), $currency ),
				'delivery_days'  => 3,
				'pickup_enabled' => 1,
			)
		);
	}

	/**
	 * Emails moderators that an application is waiting.
	 *
	 * @param int    $vendor_id  Vendor id.
	 * @param string $store_name Store name.
	 */
	private static function notify_moderators( int $vendor_id, string $store_name ): void {
		$to = (string) get_option( 'admin_email' );
		/* translators: %s: store name. */
		$subject = sprintf( __( 'New family application: %s', 'nawl-core' ), $store_name );
		$body    = sprintf(
			/* translators: %s: link to the application in wp-admin. */
			__( "A family applied to sell on Nawl. Review it within 48 hours:\n%s", 'nawl-core' ),
			admin_url( 'admin.php?page=nawl-vendors&vendor=' . $vendor_id )
		);
		wp_mail( $to, $subject, $body );
	}

	/**
	 * Emails the family the decision.
	 *
	 * @param object $vendor Vendor row.
	 * @param string $status New status.
	 * @param string $reason Reason.
	 */
	private static function notify_family( object $vendor, string $status, string $reason ): void {
		$user = get_userdata( (int) $vendor->user_id );
		if ( ! $user ) {
			return;
		}
		switch ( $status ) {
			case 'approved':
				$subject = __( 'Your store on Nawl is approved', 'nawl-core' );
				/* translators: 1: store name, 2: dashboard link. */
				$body = sprintf( __( "Welcome. %1\$s is approved. Add your first product from your dashboard:\n%2\$s", 'nawl-core' ), $vendor->store_name, home_url( '/vendor/' ) );
				break;
			case 'rejected':
				$subject = __( 'About your Nawl application', 'nawl-core' );
				/* translators: 1: store name, 2: reason, 3: link to apply again. */
				$body = sprintf( __( "We could not approve %1\$s yet.\nReason: %2\$s\nFix it and apply again here:\n%3\$s", 'nawl-core' ), $vendor->store_name, $reason, home_url( '/join/' ) );
				break;
			default:
				$subject = __( 'Your store on Nawl is paused', 'nawl-core' );
				/* translators: 1: store name, 2: reason. */
				$body = sprintf( __( "%1\$s is paused and hidden from buyers.\nReason: %2\$s\nReply to this email to talk to us.", 'nawl-core' ), $vendor->store_name, $reason );
		}
		wp_mail( $user->user_email, $subject, $body );
	}
}
