<?php
namespace Nawl\Core\Tests\Integration;

use Nawl\Core\Support\RateLimiter;
use WP_UnitTestCase;

/**
 * Helpers for application tests: fake uploads and a clean rate limit.
 */
abstract class VendorTestCase extends WP_UnitTestCase {

	/**
	 * Temp files to delete after each test.
	 *
	 * @var array<int, string>
	 */
	private array $temp_files = array();

	/**
	 * Files in the private folder before the test, so the test's own files can be removed.
	 *
	 * @var array<int, string>
	 */
	private array $private_before = array();

	public function set_up(): void {
		parent::set_up();
		$this->private_before = (array) glob( \Nawl\Core\Vendors\Documents::private_dir() . '*' );
		add_filter( 'nawl_require_uploaded_file', '__return_false' );
		// wp-env serves tests on localhost:8889, which makes WordPress's default sender
		// wordpress@localhost:8889, an address PHPMailer refuses. Use a valid one.
		add_filter( 'wp_mail_from', static fn() => 'nawl@example.org' );
		reset_phpmailer_instance();
		if ( ! term_exists( 'food', 'product_cat' ) ) {
			wp_insert_term( 'أكل وحلويات', 'product_cat', array( 'slug' => 'food' ) );
		}
	}

	public function tear_down(): void {
		$created = array_diff( (array) glob( \Nawl\Core\Vendors\Documents::private_dir() . '*' ), $this->private_before );
		foreach ( array_merge( $this->temp_files, $created ) as $file ) {
			if ( file_exists( $file ) ) {
				unlink( $file ); // phpcs:ignore WordPress.WP.AlternativeFunctions.unlink_unlink
			}
		}
		parent::tear_down();
	}

	/**
	 * A $_FILES entry from a copy of a file, or from raw contents.
	 *
	 * @return array<string, mixed>
	 */
	protected function upload( string $name, ?string $source = null, ?string $contents = null ): array {
		$tmp = wp_tempnam( $name );
		if ( null !== $source ) {
			copy( $source, $tmp );
		} else {
			file_put_contents( $tmp, (string) $contents ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents
		}
		$this->temp_files[] = $tmp;
		return array(
			'name'     => $name,
			'type'     => '',
			'tmp_name' => $tmp,
			'error'    => 0,
			'size'     => filesize( $tmp ),
		);
	}

	/**
	 * A real JPEG upload from the WordPress test data.
	 *
	 * @return array<string, mixed>
	 */
	protected function jpeg(): array {
		return $this->upload( 'id-front.jpg', DIR_TESTDATA . '/images/canola.jpg' );
	}

	/**
	 * Valid application input.
	 *
	 * @return array<string, mixed>
	 */
	protected function valid_input( string $id_number = '1012345678' ): array {
		return array(
			'store_name' => 'مطبخ أم فهد',
			'city'       => 'riyadh',
			'categories' => array( 'food' ),
			'id_number'  => $id_number,
		);
	}

	protected function applicant(): int {
		$user_id = self::factory()->user->create( array( 'role' => 'customer' ) );
		RateLimiter::reset( "apply:{$user_id}" );
		return $user_id;
	}

	protected function moderator(): int {
		return self::factory()->user->create( array( 'role' => 'nawl_moderator' ) );
	}
}
