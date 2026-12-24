<?php
namespace Nawl\Core\Tests\Unit;

use Nawl\Core\Install\Schema;
use PHPUnit\Framework\TestCase;

final class SchemaTest extends TestCase {

	public function test_every_table_has_a_statement_with_the_prefix(): void {
		$tables = Schema::tables( 'wp_', 'DEFAULT CHARSET=utf8mb4' );
		$this->assertCount( 6, $tables );
		foreach ( Schema::table_names() as $name ) {
			$this->assertArrayHasKey( 'wp_' . $name, $tables );
			$this->assertStringStartsWith( 'CREATE TABLE wp_' . $name . ' (', $tables[ 'wp_' . $name ] );
		}
	}

	public function test_statements_follow_dbdelta_format(): void {
		foreach ( Schema::tables( 'wp_', '' ) as $sql ) {
			$this->assertMatchesRegularExpression( '/PRIMARY KEY  \(id\)/', $sql, 'dbDelta needs two spaces after PRIMARY KEY.' );
			$this->assertDoesNotMatchRegularExpression( '/\bINDEX\b/', $sql, 'dbDelta needs KEY, not INDEX.' );
			$this->assertStringNotContainsString( '`', $sql );
		}
	}

	public function test_money_is_never_stored_as_decimal(): void {
		foreach ( Schema::tables( 'wp_', '' ) as $sql ) {
			foreach ( explode( "\n", $sql ) as $line ) {
				if ( preg_match( '/^\s+(\w+_minor)\s/', $line, $m ) ) {
					$this->assertStringContainsString( 'bigint(20)', $line, $m[1] . ' must be an integer.' );
					$this->assertStringContainsString( 'currency char(3)', $sql, $m[1] . ' needs a currency column.' );
				}
			}
			$this->assertDoesNotMatchRegularExpression( '/_minor decimal|amount decimal|fee decimal/', $sql );
		}
	}
}
