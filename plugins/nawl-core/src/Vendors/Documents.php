<?php
/**
 * Private document storage (threat model V1, V2).
 *
 * Files live in uploads/nawl-private with random names, a deny-all .htaccess and
 * an empty index.php. They are read only through DocumentController, which checks
 * the owner or the moderator capability. Nginx sites need the rule in docs/ops/private-files.md.
 *
 * @package Nawl\Core
 */

namespace Nawl\Core\Vendors;

use Nawl\Core\Config\Country;
use WP_Error;

defined( 'ABSPATH' ) || exit;

/**
 * Validates, stores and finds vendor documents.
 */
final class Documents {

	public const TYPES = array( 'national_id', 'freelance', 'productive_family', 'health_certificate', 'food_licence' );

	public const MAX_BYTES = 10 * MB_IN_BYTES;

	/**
	 * Allowed extensions and their MIME types. SVG is never allowed.
	 *
	 * @var array<string, string>
	 */
	private const MIMES = array(
		'jpg|jpeg' => 'image/jpeg',
		'png'      => 'image/png',
		'webp'     => 'image/webp',
		'pdf'      => 'application/pdf',
	);

	/**
	 * Absolute path of the private folder, created with its guards on first use.
	 */
	public static function private_dir(): string {
		$dir = trailingslashit( wp_upload_dir( null, false )['basedir'] ) . 'nawl-private/';
		if ( ! is_dir( $dir ) ) {
			wp_mkdir_p( $dir );
		}
		if ( ! file_exists( $dir . '.htaccess' ) ) {
			file_put_contents( $dir . '.htaccess', "Require all denied\n<IfModule !mod_authz_core.c>\nDeny from all\n</IfModule>\n" ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents -- Guard file in our own folder.
		}
		if ( ! file_exists( $dir . 'index.php' ) ) {
			file_put_contents( $dir . 'index.php', "<?php\n// Silence.\n" ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents -- Guard file in our own folder.
		}
		return $dir;
	}

	/**
	 * Hash of a document or ID number: keyed, so a leaked table does not reveal numbers.
	 *
	 * @param string $number Number as typed.
	 */
	public static function hash_number( string $number ): string {
		return hash_hmac( 'sha256', Country::normalize_digits( $number ), wp_salt( 'auth' ) );
	}

	/**
	 * Checks an uploaded file: present, size, real type on the allow-list.
	 *
	 * @param array<string, mixed> $file One entry of $_FILES.
	 * @return array{ext: string, type: string}|WP_Error
	 */
	public static function validate( array $file ) {
		if ( empty( $file['tmp_name'] ) || ! empty( $file['error'] ) ) {
			return new WP_Error( 'nawl_file_missing', __( 'Choose a file to upload.', 'nawl-core' ) );
		}
		if ( (int) ( $file['size'] ?? 0 ) > self::MAX_BYTES || filesize( (string) $file['tmp_name'] ) > self::MAX_BYTES ) {
			return new WP_Error( 'nawl_file_too_big', __( 'The file is larger than 10 MB.', 'nawl-core' ), array( 'status' => 413 ) );
		}
		/**
		 * Whether the file must come from an HTTP upload. Only tests turn this off.
		 *
		 * @param bool $required Default true.
		 */
		if ( apply_filters( 'nawl_require_uploaded_file', true ) && ! is_uploaded_file( (string) $file['tmp_name'] ) ) {
			return new WP_Error( 'nawl_file_missing', __( 'Choose a file to upload.', 'nawl-core' ) );
		}
		$check = wp_check_filetype_and_ext( (string) $file['tmp_name'], (string) ( $file['name'] ?? '' ), self::MIMES );
		if ( empty( $check['ext'] ) || empty( $check['type'] ) ) {
			return new WP_Error( 'nawl_file_type', __( 'Upload a photo (JPG, PNG or WebP) or a PDF.', 'nawl-core' ) );
		}
		if ( 'application/pdf' === $check['type'] ) {
			$head = (string) file_get_contents( (string) $file['tmp_name'], false, null, 0, 5 ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Reading 5 bytes of a local temp file.
			if ( '%PDF-' !== $head ) {
				return new WP_Error( 'nawl_file_type', __( 'Upload a photo (JPG, PNG or WebP) or a PDF.', 'nawl-core' ) );
			}
		}
		return array(
			'ext'  => (string) $check['ext'],
			'type' => (string) $check['type'],
		);
	}

	/**
	 * Stores a validated upload and records it.
	 *
	 * Images are re-encoded when the server has GD or Imagick, which drops anything
	 * hidden after the image data; validate() has already checked the real type.
	 *
	 * @param int                  $vendor_id Vendor id.
	 * @param string               $doc_type  One of TYPES.
	 * @param array<string, mixed> $file      One entry of $_FILES.
	 * @param array<string, mixed> $meta      Optional number, person_name, expires_at (Y-m-d).
	 * @return int|WP_Error Document id.
	 */
	public static function store( int $vendor_id, string $doc_type, array $file, array $meta = array() ) {
		if ( ! in_array( $doc_type, self::TYPES, true ) ) {
			return new WP_Error( 'nawl_doc_type', __( 'Unknown document type.', 'nawl-core' ) );
		}
		$valid = self::validate( $file );
		if ( is_wp_error( $valid ) ) {
			return $valid;
		}

		$dir  = self::private_dir();
		$name = wp_generate_password( 32, false ) . '.' . $valid['ext'];
		$dest = $dir . $name;

		$editor = str_starts_with( $valid['type'], 'image/' ) && wp_image_editor_supports( array( 'mime_type' => $valid['type'] ) )
			? wp_get_image_editor( (string) $file['tmp_name'] )
			: null;
		if ( null !== $editor && ! is_wp_error( $editor ) ) {
			// Re-encoding drops anything hidden after the image data. Servers without GD or
			// Imagick (see docs/ops/private-files.md) keep the checked original below.
			$saved = $editor->save( $dest, $valid['type'] );
			if ( is_wp_error( $saved ) ) {
				return new WP_Error( 'nawl_file_save', __( 'The file could not be saved. Try again.', 'nawl-core' ) );
			}
			$name = basename( $saved['path'] );
		} elseif ( ! copy( (string) $file['tmp_name'], $dest ) ) {
			return new WP_Error( 'nawl_file_save', __( 'The file could not be saved. Try again.', 'nawl-core' ) );
		}

		global $wpdb;
		$wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery -- Custom table.
			$wpdb->prefix . 'nawl_vendor_docs',
			array(
				'vendor_id'       => $vendor_id,
				'doc_type'        => $doc_type,
				'country'         => strtoupper( Country::current()['code'] ),
				'person_name'     => sanitize_text_field( (string) ( $meta['person_name'] ?? '' ) ),
				'doc_number_hash' => empty( $meta['number'] ) ? '' : self::hash_number( (string) $meta['number'] ),
				'file_path'       => $name,
				'status'          => 'pending',
				'expires_at'      => empty( $meta['expires_at'] ) ? null : (string) $meta['expires_at'],
				'created_at'      => current_time( 'mysql', true ),
			)
		);
		return (int) $wpdb->insert_id;
	}

	/**
	 * One document row.
	 *
	 * @param int $id Document id.
	 * @return object|null
	 */
	public static function find( int $id ): ?object {
		global $wpdb;
		$row = $wpdb->get_row( $wpdb->prepare( 'SELECT * FROM %i WHERE id = %d', $wpdb->prefix . 'nawl_vendor_docs', $id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Access checks need fresh data.
		return $row ? $row : null;
	}

	/**
	 * Documents of a vendor, newest first.
	 *
	 * @param int $vendor_id Vendor id.
	 * @return array<int, object>
	 */
	public static function for_vendor( int $vendor_id ): array {
		global $wpdb;
		return (array) $wpdb->get_results( $wpdb->prepare( 'SELECT * FROM %i WHERE vendor_id = %d ORDER BY id DESC', $wpdb->prefix . 'nawl_vendor_docs', $vendor_id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Fresh data.
	}

	/**
	 * Absolute path of a stored document, or null if the name is not a plain file name.
	 *
	 * @param object $doc Document row.
	 */
	public static function path( object $doc ): ?string {
		$name = (string) $doc->file_path;
		if ( '' === $name || basename( $name ) !== $name || ! preg_match( '/^[A-Za-z0-9]+(-[0-9]+)?\.(jpe?g|png|webp|pdf)$/', $name ) ) {
			return null;
		}
		$path = self::private_dir() . $name;
		return is_file( $path ) ? $path : null;
	}

	/**
	 * Whether a user may read a document: its vendor's owner or a moderator.
	 *
	 * @param object $doc     Document row.
	 * @param int    $user_id User id.
	 */
	public static function user_can_read( object $doc, int $user_id ): bool {
		if ( $user_id <= 0 ) {
			return false;
		}
		if ( user_can( $user_id, 'nawl_moderate_vendors' ) ) {
			return true;
		}
		$vendor = VendorRepository::find( (int) $doc->vendor_id );
		return null !== $vendor && (int) $vendor->user_id === $user_id;
	}
}
