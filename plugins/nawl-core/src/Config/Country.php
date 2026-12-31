<?php
/**
 * Country data (cities, ID number format) read from config/countries/<code>.json (multi-country plan).
 *
 * @package Nawl\Core
 */

namespace Nawl\Core\Config;

defined( 'ABSPATH' ) || exit;

/**
 * The marketplace's country, set by the nawl_country option (default SA).
 */
final class Country {

	/**
	 * Loaded country data by code.
	 *
	 * @var array<string, array<string, mixed>>
	 */
	private static array $loaded = array();

	/**
	 * Data of the current country.
	 *
	 * @return array{code: string, currency: string, id_number_pattern: string, cities: array<int, array{slug: string, ar: string, en: string}>}
	 */
	public static function current(): array {
		$code = strtolower( (string) get_option( 'nawl_country', 'sa' ) );
		if ( ! preg_match( '/^[a-z]{2}$/', $code ) ) {
			$code = 'sa';
		}
		if ( ! isset( self::$loaded[ $code ] ) ) {
			$file                  = NAWL_CORE_DIR . "config/countries/{$code}.json";
			$data                  = is_readable( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : null; // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Local config file.
			self::$loaded[ $code ] = is_array( $data ) ? $data : array(
				'code'              => strtoupper( $code ),
				'currency'          => '',
				'id_number_pattern' => '',
				'cities'            => array(),
			);
		}
		/**
		 * Filters the current country's data.
		 *
		 * @param array $data Country data.
		 */
		return apply_filters( 'nawl_country_data', self::$loaded[ $code ] );
	}

	/**
	 * Cities as slug => name in the site language.
	 *
	 * @return array<string, string>
	 */
	public static function cities(): array {
		$lang   = str_starts_with( determine_locale(), 'ar' ) ? 'ar' : 'en';
		$cities = array();
		foreach ( self::current()['cities'] as $city ) {
			$cities[ $city['slug'] ] = $city[ $lang ];
		}
		return $cities;
	}

	/**
	 * Whether a slug is one of the country's cities.
	 *
	 * @param string $slug City slug.
	 */
	public static function is_city( string $slug ): bool {
		return isset( self::cities()[ $slug ] );
	}

	/**
	 * Whether an ID number has the country's format. Digits only; Arabic-Indic digits are converted first.
	 *
	 * @param string $number ID number as typed.
	 */
	public static function is_valid_id_number( string $number ): bool {
		$pattern = self::current()['id_number_pattern'];
		return '' !== $pattern && 1 === preg_match( '/' . str_replace( '/', '\/', $pattern ) . '/', self::normalize_digits( $number ) );
	}

	/**
	 * Converts Arabic-Indic and Persian digits to ASCII and drops spaces.
	 *
	 * @param string $value Input.
	 */
	public static function normalize_digits( string $value ): string {
		$ascii = array( '0', '1', '2', '3', '4', '5', '6', '7', '8', '9' );
		$value = str_replace( array( '٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩' ), $ascii, $value );
		$value = str_replace( array( '۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹' ), $ascii, $value );
		return (string) preg_replace( '/\s+/', '', $value );
	}
}
