<?php
/**
 * Money in integer minor units. No floating point anywhere (ADR 0003).
 *
 * @package Nawl\Core
 */

namespace Nawl\Core\Money;

use InvalidArgumentException;
use OverflowException;

defined( 'ABSPATH' ) || exit;

/**
 * Converts decimal strings to minor units and back, and takes percentages
 * with half-up rounding (halves round away from zero).
 */
final class Money {

	private const BASIS_POINTS = 10000;

	/**
	 * Converts a decimal amount to minor units, for example "12.5" SAR to 1250.
	 *
	 * Extra decimals beyond the currency's exponent are rounded half-up, so
	 * "10.125" SAR is 1013. Floats are refused: pass WooCommerce's string amounts.
	 *
	 * @param string|int $amount   Decimal amount such as "12.50", "-3" or 7.
	 * @param string     $currency ISO 4217 code.
	 * @return int
	 * @throws InvalidArgumentException When the amount is not a plain decimal number.
	 * @throws OverflowException When the result does not fit in a 64-bit integer.
	 */
	public static function to_minor( string|int $amount, string $currency ): int {
		$exponent = Currency::exponent( $currency );
		$amount   = trim( (string) $amount );

		if ( ! preg_match( '/^([+-]?)(\d+)(?:\.(\d+))?$/', $amount, $parts ) ) {
			throw new InvalidArgumentException( sprintf( 'Not a decimal amount: "%s"', $amount ) ); // phpcs:ignore WordPress.Security.EscapeOutput.ExceptionNotEscaped -- Developer-facing message, never printed.
		}

		$negative = '-' === $parts[1];
		$whole    = ltrim( $parts[2], '0' );
		$fraction = $parts[3] ?? '';

		$kept  = str_pad( substr( $fraction, 0, $exponent ), $exponent, '0' );
		$extra = substr( $fraction, $exponent );

		$digits = ltrim( $whole . $kept, '0' );
		if ( '' === $digits ) {
			$digits = '0';
		}

		if ( strlen( $digits ) > 18 ) {
			throw new OverflowException( 'Amount too large.' );
		}

		$minor = (int) $digits;
		if ( '' !== $extra && (int) $extra[0] >= 5 ) {
			++$minor;
		}

		return $negative ? -$minor : $minor;
	}

	/**
	 * Formats minor units as a plain decimal string, for example 1250 SAR to "12.50".
	 *
	 * @param int    $minor    Amount in minor units.
	 * @param string $currency ISO 4217 code.
	 * @return string
	 */
	public static function to_decimal( int $minor, string $currency ): string {
		$exponent = Currency::exponent( $currency );
		$sign     = $minor < 0 ? '-' : '';
		$digits   = str_pad( ltrim( (string) $minor, '-' ), $exponent + 1, '0', STR_PAD_LEFT );

		if ( 0 === $exponent ) {
			return $sign . $digits;
		}
		return $sign . substr( $digits, 0, -$exponent ) . '.' . substr( $digits, -$exponent );
	}

	/**
	 * Takes a percentage given in basis points (1500 = 15%), rounded half-up.
	 *
	 * @param int $minor        Amount in minor units.
	 * @param int $basis_points Rate, 0 to 10000.
	 * @return int
	 * @throws InvalidArgumentException When the rate is outside 0..10000.
	 * @throws OverflowException When the multiplication would overflow.
	 */
	public static function percent( int $minor, int $basis_points ): int {
		if ( $basis_points < 0 || $basis_points > self::BASIS_POINTS ) {
			throw new InvalidArgumentException( 'Rate must be between 0 and 10000 basis points.' );
		}
		if ( 0 !== $basis_points && abs( $minor ) > intdiv( PHP_INT_MAX, $basis_points ) ) {
			throw new OverflowException( 'Amount too large for this rate.' );
		}

		$product  = abs( $minor ) * $basis_points;
		$quotient = intdiv( $product, self::BASIS_POINTS );
		if ( ( $product % self::BASIS_POINTS ) * 2 >= self::BASIS_POINTS ) {
			++$quotient;
		}
		return $minor < 0 ? -$quotient : $quotient;
	}
}
