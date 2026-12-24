<?php
/**
 * Currencies Nawl can sell in and their minor-unit exponents (ADR 0003, ADR 0011).
 *
 * @package Nawl\Core
 */

namespace Nawl\Core\Money;

use InvalidArgumentException;

defined( 'ABSPATH' ) || exit;

/**
 * ISO 4217 codes with the number of decimal places of their minor unit.
 */
final class Currency {

	/**
	 * Exponent per currency: SAR 2 (halalas), KWD/BHD/OMR 3 (fils, baisa).
	 *
	 * @var array<string, int>
	 */
	private const EXPONENTS = array(
		'SAR' => 2,
		'AED' => 2,
		'QAR' => 2,
		'EGP' => 2,
		'KWD' => 3,
		'BHD' => 3,
		'OMR' => 3,
	);

	/**
	 * Decimal places of a currency's minor unit.
	 *
	 * @param string $code ISO 4217 code, any case.
	 * @return int
	 * @throws InvalidArgumentException When the currency is not supported.
	 */
	public static function exponent( string $code ): int {
		$code = strtoupper( trim( $code ) );
		if ( ! isset( self::EXPONENTS[ $code ] ) ) {
			throw new InvalidArgumentException( sprintf( 'Unsupported currency: %s', $code ) ); // phpcs:ignore WordPress.Security.EscapeOutput.ExceptionNotEscaped -- Developer-facing message, never printed.
		}
		return self::EXPONENTS[ $code ];
	}

	/**
	 * Whether Nawl supports the currency.
	 *
	 * @param string $code ISO 4217 code, any case.
	 */
	public static function is_supported( string $code ): bool {
		return isset( self::EXPONENTS[ strtoupper( trim( $code ) ) ] );
	}

	/**
	 * Supported codes.
	 *
	 * @return array<int, string>
	 */
	public static function codes(): array {
		return array_keys( self::EXPONENTS );
	}
}
