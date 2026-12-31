<?php
/**
 * Admin page Nawl > Family applications (design admin-01).
 *
 * @package Nawl\Core
 */

namespace Nawl\Core\Admin;

use Nawl\Core\Audit\AuditLog;
use Nawl\Core\Config\Country;
use Nawl\Core\Vendors\ApplicationService;
use Nawl\Core\Vendors\Documents;
use Nawl\Core\Vendors\VendorRepository;

defined( 'ABSPATH' ) || exit;

/**
 * Lists applications by status and records decisions.
 */
final class VendorsPage {

	public const SLUG = 'nawl-vendors';

	/**
	 * Hooks the menu and the decision handler.
	 */
	public static function register(): void {
		add_action( 'admin_menu', array( self::class, 'menu' ) );
		add_action( 'admin_post_nawl_vendor_decide', array( self::class, 'handle_decision' ) );
	}

	/**
	 * Reasons offered when rejecting; the family sees the text.
	 *
	 * @return array<int, string>
	 */
	public static function reject_reasons(): array {
		return array(
			__( 'The ID photo is not clear.', 'nawl-core' ),
			__( 'The document has expired.', 'nawl-core' ),
			__( 'This category is not allowed yet.', 'nawl-core' ),
		);
	}

	/**
	 * Adds the top-level Nawl menu with this page.
	 */
	public static function menu(): void {
		$counts = VendorRepository::counts();
		$badge  = $counts['pending'] ? ' <span class="awaiting-mod"><span class="pending-count">' . (int) $counts['pending'] . '</span></span>' : '';
		add_menu_page( __( 'Nawl', 'nawl-core' ), __( 'Nawl', 'nawl-core' ) . $badge, 'nawl_moderate_vendors', self::SLUG, array( self::class, 'render' ), 'dashicons-store', 56 );
		add_submenu_page( self::SLUG, __( 'Family applications', 'nawl-core' ), __( 'Family applications', 'nawl-core' ) . $badge, 'nawl_moderate_vendors', self::SLUG, array( self::class, 'render' ) );
	}

	/**
	 * Page output: one vendor when ?vendor= is set, otherwise the list.
	 */
	public static function render(): void {
		if ( ! current_user_can( 'nawl_moderate_vendors' ) ) {
			wp_die( esc_html__( 'You cannot review families.', 'nawl-core' ), 403 );
		}
		// phpcs:disable WordPress.Security.NonceVerification.Recommended -- Read-only navigation parameters.
		$vendor_id = isset( $_GET['vendor'] ) ? absint( $_GET['vendor'] ) : 0;
		$status    = isset( $_GET['status'] ) ? sanitize_key( $_GET['status'] ) : 'pending';
		$notice    = isset( $_GET['nawl_notice'] ) ? sanitize_key( $_GET['nawl_notice'] ) : '';
		$error     = isset( $_GET['nawl_error'] ) ? sanitize_text_field( wp_unslash( $_GET['nawl_error'] ) ) : '';
		// phpcs:enable
		echo '<div class="wrap">';
		if ( 'saved' === $notice ) {
			echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__( 'Decision saved. The family was emailed.', 'nawl-core' ) . '</p></div>';
		}
		if ( '' !== $error ) {
			echo '<div class="notice notice-error"><p>' . esc_html( $error ) . '</p></div>';
		}
		$vendor = $vendor_id ? VendorRepository::find( $vendor_id ) : null;
		if ( $vendor ) {
			self::render_vendor( $vendor );
		} else {
			self::render_list( in_array( $status, VendorRepository::STATUSES, true ) ? $status : 'pending' );
		}
		echo '</div>';
	}

	/**
	 * Status tabs and the table.
	 *
	 * @param string $status Selected status.
	 */
	private static function render_list( string $status ): void {
		$counts = VendorRepository::counts();
		$labels = self::status_labels();
		$cities = Country::cities();
		$cats   = ApplicationService::categories();

		echo '<h1>' . esc_html__( 'Family applications', 'nawl-core' ) . '</h1>';
		/* translators: %d: number of applications waiting. */
		echo '<p>' . esc_html( sprintf( _n( '%d application waiting. Target: a decision within 48 hours.', '%d applications waiting. Target: a decision within 48 hours.', $counts['pending'], 'nawl-core' ), $counts['pending'] ) ) . '</p>';
		echo '<ul class="subsubsub">';
		$links = array();
		foreach ( $labels as $key => $label ) {
			$url     = add_query_arg(
				array(
					'page'   => self::SLUG,
					'status' => $key,
				),
				admin_url( 'admin.php' )
			);
			$current = $key === $status ? ' class="current" aria-current="page"' : '';
			$links[] = '<li><a href="' . esc_url( $url ) . '"' . $current . '>' . esc_html( $label ) . ' <span class="count">(' . (int) $counts[ $key ] . ')</span></a>';
		}
		echo implode( ' | </li>', $links ) . '</li></ul>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Each part escaped above.

		$rows = VendorRepository::list_by_status( $status, 1, 100 );
		echo '<table class="wp-list-table widefat fixed striped"><thead><tr>';
		foreach ( array( __( 'Family', 'nawl-core' ), __( 'City', 'nawl-core' ), __( 'Category', 'nawl-core' ), __( 'Documents', 'nawl-core' ), __( 'Time waiting', 'nawl-core' ) ) as $head ) {
			echo '<th scope="col">' . esc_html( $head ) . '</th>';
		}
		echo '</tr></thead><tbody>';
		if ( ! $rows ) {
			echo '<tr><td colspan="5">' . esc_html__( 'Nothing here.', 'nawl-core' ) . '</td></tr>';
		}
		foreach ( $rows as $row ) {
			$url   = add_query_arg(
				array(
					'page'   => self::SLUG,
					'vendor' => (int) $row->id,
				),
				admin_url( 'admin.php' )
			);
			$names = array_map( static fn( $slug ) => $cats[ $slug ] ?? $slug, array_filter( explode( ',', (string) $row->categories ) ) );
			$docs  = count( Documents::for_vendor( (int) $row->id ) );
			$hours = (int) floor( ( time() - (int) strtotime( $row->created_at . ' UTC' ) ) / HOUR_IN_SECONDS );
			echo '<tr>';
			echo '<td><strong><a href="' . esc_url( $url ) . '">' . esc_html( $row->store_name ) . '</a></strong></td>';
			echo '<td>' . esc_html( $cities[ $row->city ] ?? $row->city ) . '</td>';
			echo '<td>' . esc_html( implode( '، ', $names ) ) . '</td>';
			echo '<td>' . ( $docs ? esc_html__( 'Complete', 'nawl-core' ) : '<strong>' . esc_html__( 'Missing', 'nawl-core' ) . '</strong>' ) . '</td>';
			/* translators: %d: hours since the application. */
			echo '<td>' . esc_html( sprintf( _n( '%d hour', '%d hours', $hours, 'nawl-core' ), $hours ) ) . '</td>';
			echo '</tr>';
		}
		echo '</tbody></table>';
	}

	/**
	 * One application with documents, history and the decision form.
	 *
	 * @param object $vendor Vendor row.
	 */
	private static function render_vendor( object $vendor ): void {
		$user   = get_userdata( (int) $vendor->user_id );
		$cities = Country::cities();
		$cats   = ApplicationService::categories();
		$labels = self::status_labels();

		echo '<p><a href="' . esc_url( admin_url( 'admin.php?page=' . self::SLUG . '&status=' . $vendor->status ) ) . '">' . esc_html__( '← All applications', 'nawl-core' ) . '</a></p>';
		echo '<h1>' . esc_html( $vendor->store_name ) . ' <span class="title-count">' . esc_html( $labels[ $vendor->status ] ?? $vendor->status ) . '</span></h1>';
		echo '<table class="form-table" role="presentation"><tbody>';
		$fields = array(
			__( 'Owner', 'nawl-core' )       => $user ? $user->display_name . ' (' . $user->user_email . ')' : '—',
			__( 'City', 'nawl-core' )        => $cities[ $vendor->city ] ?? $vendor->city,
			__( 'Category', 'nawl-core' )    => implode( '، ', array_map( static fn( $s ) => $cats[ $s ] ?? $s, array_filter( explode( ',', (string) $vendor->categories ) ) ) ),
			__( 'Applied', 'nawl-core' )     => self::local_date( $vendor->created_at, true ),
			__( 'Last reason', 'nawl-core' ) => (string) $vendor->status_reason,
		);
		foreach ( $fields as $label => $value ) {
			echo '<tr><th scope="row">' . esc_html( $label ) . '</th><td>' . esc_html( '' === $value ? '—' : $value ) . '</td></tr>';
		}
		echo '</tbody></table>';

		echo '<h2>' . esc_html__( 'Documents', 'nawl-core' ) . '</h2>';
		echo '<p class="description">' . esc_html__( 'For review only. Never share them.', 'nawl-core' ) . '</p><ul>';
		$types = array(
			'national_id'        => __( 'National ID', 'nawl-core' ),
			'freelance'          => __( 'Freelance document', 'nawl-core' ),
			'productive_family'  => __( 'Productive family certificate', 'nawl-core' ),
			'health_certificate' => __( 'Health certificate', 'nawl-core' ),
			'food_licence'       => __( 'Food licence', 'nawl-core' ),
		);
		$docs  = Documents::for_vendor( (int) $vendor->id );
		if ( ! $docs ) {
			echo '<li>' . esc_html__( 'No documents.', 'nawl-core' ) . '</li>';
		}
		foreach ( $docs as $doc ) {
			$url = add_query_arg( '_wpnonce', wp_create_nonce( 'wp_rest' ), rest_url( 'nawl/v1/vendor/documents/' . (int) $doc->id . '/file' ) );
			echo '<li><a href="' . esc_url( $url ) . '">' . esc_html( $types[ $doc->doc_type ] ?? $doc->doc_type ) . '</a> · ' . esc_html( self::local_date( $doc->created_at ) ) . '</li>';
		}
		echo '</ul>';

		$allowed = array(
			'pending'   => array( 'approved', 'rejected' ),
			'approved'  => array( 'suspended' ),
			'suspended' => array( 'approved' ),
			'rejected'  => array(),
		)[ $vendor->status ] ?? array();
		if ( $allowed ) {
			echo '<h2>' . esc_html__( 'Decision', 'nawl-core' ) . '</h2>';
			echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
			echo '<input type="hidden" name="action" value="nawl_vendor_decide"><input type="hidden" name="vendor" value="' . (int) $vendor->id . '">';
			wp_nonce_field( 'nawl_vendor_decide_' . (int) $vendor->id );
			if ( in_array( 'rejected', $allowed, true ) || in_array( 'suspended', $allowed, true ) ) {
				echo '<p><label for="nawl-reason-preset"><strong>' . esc_html__( 'Reason (the family sees it)', 'nawl-core' ) . '</strong></label><br><select id="nawl-reason-preset" name="reason_preset"><option value="">' . esc_html__( 'Choose a reason…', 'nawl-core' ) . '</option>';
				foreach ( self::reject_reasons() as $i => $text ) {
					echo '<option value="' . (int) $i . '">' . esc_html( $text ) . '</option>';
				}
				echo '</select></p><p><label for="nawl-reason">' . esc_html__( 'Or write it', 'nawl-core' ) . '</label><br><textarea id="nawl-reason" name="reason" rows="3" class="large-text"></textarea></p>';
			}
			echo '<p>';
			$buttons = array(
				'approved'  => array( __( 'Approve', 'nawl-core' ), 'button button-primary' ),
				'rejected'  => array( __( 'Reject with the reason', 'nawl-core' ), 'button' ),
				'suspended' => array( __( 'Suspend with the reason', 'nawl-core' ), 'button' ),
			);
			foreach ( $allowed as $choice ) {
				echo '<button type="submit" name="status" value="' . esc_attr( $choice ) . '" class="' . esc_attr( $buttons[ $choice ][1] ) . '">' . esc_html( $buttons[ $choice ][0] ) . '</button> ';
			}
			echo '</p><p class="description">' . esc_html__( 'Every decision is recorded with your name and the time, and the family is emailed.', 'nawl-core' ) . '</p></form>';
		}

		echo '<h2>' . esc_html__( 'History', 'nawl-core' ) . '</h2><ul>';
		foreach ( AuditLog::for_object( 'vendor', (int) $vendor->id ) as $entry ) {
			$actor = get_userdata( (int) $entry->actor_id );
			echo '<li>' . esc_html( self::local_date( $entry->created_at, true ) . ' · ' . $entry->action . ' · ' . ( $actor ? $actor->display_name : '—' ) . ( $entry->note ? ' · ' . $entry->note : '' ) ) . '</li>';
		}
		echo '</ul>';
	}

	/**
	 * Handles the decision form.
	 */
	public static function handle_decision(): void {
		$vendor_id = isset( $_POST['vendor'] ) ? absint( $_POST['vendor'] ) : 0;
		check_admin_referer( 'nawl_vendor_decide_' . $vendor_id );
		if ( ! current_user_can( 'nawl_moderate_vendors' ) ) {
			wp_die( esc_html__( 'You cannot review families.', 'nawl-core' ), 403 );
		}
		$status = isset( $_POST['status'] ) ? sanitize_key( $_POST['status'] ) : '';
		$reason = isset( $_POST['reason'] ) ? sanitize_textarea_field( wp_unslash( $_POST['reason'] ) ) : '';
		$preset = isset( $_POST['reason_preset'] ) && '' !== $_POST['reason_preset'] ? absint( $_POST['reason_preset'] ) : -1;
		if ( '' === trim( $reason ) && isset( self::reject_reasons()[ $preset ] ) ) {
			$reason = self::reject_reasons()[ $preset ];
		}
		$result = ApplicationService::decide( $vendor_id, $status, $reason, get_current_user_id() );
		$args   = array(
			'page'   => self::SLUG,
			'vendor' => $vendor_id,
		);
		if ( is_wp_error( $result ) ) {
			$args['nawl_error'] = rawurlencode( $result->get_error_message() );
		} else {
			$args['nawl_notice'] = 'saved';
		}
		wp_safe_redirect( add_query_arg( $args, admin_url( 'admin.php' ) ) );
		exit;
	}

	/**
	 * A stored UTC datetime in the site's time zone and language.
	 *
	 * @param string $gmt       MySQL datetime in UTC.
	 * @param bool   $with_time Whether to add the time.
	 */
	private static function local_date( string $gmt, bool $with_time = false ): string {
		$format = get_option( 'date_format' ) . ( $with_time ? ' ' . get_option( 'time_format' ) : '' );
		return (string) wp_date( $format, (int) strtotime( $gmt . ' UTC' ) );
	}

	/**
	 * Status labels.
	 *
	 * @return array<string, string>
	 */
	public static function status_labels(): array {
		return array(
			'pending'   => __( 'Waiting', 'nawl-core' ),
			'approved'  => __( 'Approved', 'nawl-core' ),
			'rejected'  => __( 'Rejected', 'nawl-core' ),
			'suspended' => __( 'Suspended', 'nawl-core' ),
		);
	}
}
