<?php
namespace Nawl\Core\Tests\Unit;

use InvalidArgumentException;
use Nawl\Core\Money\Currency;
use Nawl\Core\Money\Money;
use OverflowException;
use PHPUnit\Framework\TestCase;

final class MoneyTest extends TestCase {

	/**
	 * @dataProvider to_minor_cases
	 */
	public function test_to_minor( string|int $amount, string $currency, int $expected ): void {
		$this->assertSame( $expected, Money::to_minor( $amount, $currency ) );
	}

	/**
	 * @return array<string, array{0: string|int, 1: string, 2: int}>
	 */
	public static function to_minor_cases(): array {
		return array(
			'whole riyals'         => array( '120', 'SAR', 12000 ),
			'int input'            => array( 7, 'SAR', 700 ),
			'one decimal'          => array( '12.5', 'SAR', 1250 ),
			'two decimals'         => array( '12.50', 'SAR', 1250 ),
			'halalas only'         => array( '0.05', 'SAR', 5 ),
			'negative'             => array( '-3.10', 'SAR', -310 ),
			'extra decimal rounds' => array( '10.125', 'SAR', 1013 ),
			'extra decimal down'   => array( '10.124', 'SAR', 1012 ),
			'three-decimal dinar'  => array( '1.5', 'KWD', 1500 ),
			'fils'                 => array( '0.001', 'BHD', 1 ),
			'lower-case code'      => array( '2', 'sar', 200 ),
			'zero'                 => array( '0', 'SAR', 0 ),
			'negative rounds away' => array( '-0.005', 'SAR', -1 ),
		);
	}

	/**
	 * @dataProvider bad_amounts
	 */
	public function test_to_minor_refuses_non_decimals( string $amount ): void {
		$this->expectException( InvalidArgumentException::class );
		Money::to_minor( $amount, 'SAR' );
	}

	/**
	 * @return array<string, array{0: string}>
	 */
	public static function bad_amounts(): array {
		return array(
			'empty'        => array( '' ),
			'comma'        => array( '1,200' ),
			'exponent'     => array( '1e3' ),
			'text'         => array( 'ten' ),
			'trailing dot' => array( '12.' ),
			'arabic digit' => array( '١٢' ),
		);
	}

	public function test_to_minor_refuses_unknown_currency(): void {
		$this->expectException( InvalidArgumentException::class );
		Money::to_minor( '1', 'USD' );
	}

	public function test_to_minor_refuses_overflow(): void {
		$this->expectException( OverflowException::class );
		Money::to_minor( '99999999999999999999', 'SAR' );
	}

	public function test_to_decimal(): void {
		$this->assertSame( '12.50', Money::to_decimal( 1250, 'SAR' ) );
		$this->assertSame( '0.05', Money::to_decimal( 5, 'SAR' ) );
		$this->assertSame( '-3.10', Money::to_decimal( -310, 'SAR' ) );
		$this->assertSame( '0.00', Money::to_decimal( 0, 'SAR' ) );
		$this->assertSame( '1.500', Money::to_decimal( 1500, 'KWD' ) );
		$this->assertSame( '0.001', Money::to_decimal( 1, 'OMR' ) );
	}

	public function test_round_trip(): void {
		foreach ( array( '0.01', '1.99', '1234567.89', '-0.50' ) as $amount ) {
			$this->assertSame( $amount, Money::to_decimal( Money::to_minor( $amount, 'SAR' ), 'SAR' ) );
		}
	}

	public function test_percent_rounds_half_up(): void {
		$this->assertSame( 1500, Money::percent( 10000, 1500 ) );
		$this->assertSame( 225, Money::percent( 1500, 1500 ) );
		$this->assertSame( 50, Money::percent( 333, 1500 ) );   // 49.95 halalas.
		$this->assertSame( 49, Money::percent( 329, 1500 ) );   // 49.35 halalas.
		$this->assertSame( 1, Money::percent( 1, 5000 ) );      // Exactly half.
		$this->assertSame( -50, Money::percent( -333, 1500 ) ); // Refunds round away from zero too.
		$this->assertSame( 0, Money::percent( 12345, 0 ) );
		$this->assertSame( 12345, Money::percent( 12345, 10000 ) );
	}

	/**
	 * Same numbers as scripts/check_commission.py: 100 SAR at 15% commission and 15% VAT on it.
	 */
	public function test_commission_example_matches_the_design(): void {
		$gross      = Money::to_minor( '100', 'SAR' );
		$commission = Money::percent( $gross, 1500 );
		$vat        = Money::percent( $commission, 1500 );

		$this->assertSame( '15.00', Money::to_decimal( $commission, 'SAR' ) );
		$this->assertSame( '2.25', Money::to_decimal( $vat, 'SAR' ) );
		$this->assertSame( '82.75', Money::to_decimal( $gross - $commission - $vat, 'SAR' ) );
		$this->assertSame( '85.00', Money::to_decimal( $gross - $commission, 'SAR' ) );
	}

	public function test_percent_refuses_bad_rates_and_overflow(): void {
		try {
			Money::percent( 100, 10001 );
			$this->fail( 'Rate above 100% accepted.' );
		} catch ( InvalidArgumentException $e ) {
			$this->assertStringContainsString( 'basis points', $e->getMessage() );
		}
		$this->expectException( OverflowException::class );
		Money::percent( PHP_INT_MAX, 1500 );
	}

	public function test_currency_exponents(): void {
		$this->assertSame( 2, Currency::exponent( 'SAR' ) );
		$this->assertSame( 3, Currency::exponent( 'KWD' ) );
		$this->assertTrue( Currency::is_supported( 'egp' ) );
		$this->assertFalse( Currency::is_supported( 'USD' ) );
		$this->assertContains( 'OMR', Currency::codes() );
	}
}
