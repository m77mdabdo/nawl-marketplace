<?php
/**
 * Custom tables. Version 1: the six marketplace tables. Version 2: ID number hash, categories and
 * decision reason on vendors, and the audit log.
 *
 * Money columns follow ADR 0003: BIGINT minor units (halalas for SAR) plus a
 * CHAR(3) ISO 4217 currency. Rates are integer basis points (1500 = 15%).
 * The SQL follows dbDelta's format: one column per line, two spaces after
 * PRIMARY KEY, KEY instead of INDEX.
 *
 * @package Nawl\Core
 */

namespace Nawl\Core\Install;

defined( 'ABSPATH' ) || exit;

/**
 * Builds CREATE TABLE statements for every Nawl table.
 */
final class Schema {

	public const VERSION = 2;

	/**
	 * Table names without the WordPress prefix.
	 *
	 * @return array<int, string>
	 */
	public static function table_names(): array {
		return array( 'nawl_vendors', 'nawl_vendor_docs', 'nawl_commissions', 'nawl_ledger', 'nawl_payouts', 'nawl_vendor_shipping', 'nawl_audit_log' );
	}

	/**
	 * CREATE TABLE statements keyed by full table name.
	 *
	 * @param string $prefix  Table prefix, for example wp_.
	 * @param string $collate Charset and collation clause from $wpdb->get_charset_collate().
	 * @return array<string, string>
	 */
	public static function tables( string $prefix, string $collate ): array {
		$sql = array();

		$sql['nawl_vendors'] = "CREATE TABLE {$prefix}nawl_vendors (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  user_id bigint(20) unsigned NOT NULL,
  store_name varchar(190) NOT NULL,
  slug varchar(190) NOT NULL,
  status varchar(20) NOT NULL DEFAULT 'pending',
  city varchar(100) NOT NULL DEFAULT '',
  phone varchar(32) NOT NULL DEFAULT '',
  bio text NULL,
  logo_id bigint(20) unsigned NOT NULL DEFAULT 0,
  banner_id bigint(20) unsigned NOT NULL DEFAULT 0,
  commission_rate_bp smallint(5) unsigned NULL DEFAULT NULL,
  payout_details_enc text NULL,
  rating_avg decimal(3,2) NOT NULL DEFAULT 0.00,
  rating_count int(10) unsigned NOT NULL DEFAULT 0,
  id_number_hash char(64) NULL DEFAULT NULL,
  categories varchar(255) NOT NULL DEFAULT '',
  status_reason text NULL,
  created_at datetime NOT NULL,
  updated_at datetime NOT NULL,
  PRIMARY KEY  (id),
  UNIQUE KEY user_id (user_id),
  UNIQUE KEY slug (slug),
  UNIQUE KEY id_number_hash (id_number_hash),
  KEY status (status),
  KEY city (city)
) {$collate};";

		$sql['nawl_vendor_docs'] = "CREATE TABLE {$prefix}nawl_vendor_docs (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  vendor_id bigint(20) unsigned NOT NULL,
  doc_type varchar(40) NOT NULL,
  country char(2) NOT NULL DEFAULT 'SA',
  person_name varchar(190) NOT NULL DEFAULT '',
  doc_number_hash char(64) NOT NULL DEFAULT '',
  issuer varchar(190) NOT NULL DEFAULT '',
  file_path varchar(255) NOT NULL DEFAULT '',
  status varchar(20) NOT NULL DEFAULT 'pending',
  issued_at date NULL DEFAULT NULL,
  expires_at date NULL DEFAULT NULL,
  reminded_at datetime NULL DEFAULT NULL,
  reviewed_by bigint(20) unsigned NULL DEFAULT NULL,
  reviewed_at datetime NULL DEFAULT NULL,
  note text NULL,
  created_at datetime NOT NULL,
  PRIMARY KEY  (id),
  KEY vendor_id (vendor_id),
  KEY status_expires (status,expires_at)
) {$collate};";

		$sql['nawl_commissions'] = "CREATE TABLE {$prefix}nawl_commissions (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  order_id bigint(20) unsigned NOT NULL,
  parent_order_id bigint(20) unsigned NOT NULL,
  vendor_id bigint(20) unsigned NOT NULL,
  currency char(3) NOT NULL,
  gross_minor bigint(20) NOT NULL,
  shipping_minor bigint(20) NOT NULL DEFAULT 0,
  rate_bp smallint(5) unsigned NOT NULL,
  commission_minor bigint(20) NOT NULL,
  vat_on_commission_minor bigint(20) NOT NULL DEFAULT 0,
  vendor_net_minor bigint(20) NOT NULL,
  status varchar(20) NOT NULL DEFAULT 'pending',
  created_at datetime NOT NULL,
  PRIMARY KEY  (id),
  UNIQUE KEY order_id (order_id),
  KEY vendor_status (vendor_id,status)
) {$collate};";

		$sql['nawl_ledger'] = "CREATE TABLE {$prefix}nawl_ledger (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  vendor_id bigint(20) unsigned NOT NULL,
  entry_type varchar(30) NOT NULL,
  currency char(3) NOT NULL,
  amount_minor bigint(20) NOT NULL,
  balance_after_minor bigint(20) NOT NULL,
  ref_type varchar(30) NOT NULL DEFAULT '',
  ref_id bigint(20) unsigned NOT NULL DEFAULT 0,
  available_at datetime NULL DEFAULT NULL,
  created_by bigint(20) unsigned NOT NULL DEFAULT 0,
  created_at datetime NOT NULL,
  PRIMARY KEY  (id),
  KEY vendor_currency (vendor_id,currency,id),
  KEY ref (ref_type,ref_id),
  KEY available_at (available_at)
) {$collate};";

		$sql['nawl_payouts'] = "CREATE TABLE {$prefix}nawl_payouts (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  vendor_id bigint(20) unsigned NOT NULL,
  currency char(3) NOT NULL,
  amount_minor bigint(20) NOT NULL,
  status varchar(20) NOT NULL DEFAULT 'requested',
  method varchar(30) NOT NULL DEFAULT '',
  transfer_ref varchar(100) NOT NULL DEFAULT '',
  admin_note text NULL,
  requested_at datetime NOT NULL,
  processed_by bigint(20) unsigned NULL DEFAULT NULL,
  processed_at datetime NULL DEFAULT NULL,
  PRIMARY KEY  (id),
  KEY vendor_status (vendor_id,status),
  KEY status (status)
) {$collate};";

		$sql['nawl_vendor_shipping'] = "CREATE TABLE {$prefix}nawl_vendor_shipping (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  vendor_id bigint(20) unsigned NOT NULL,
  city varchar(100) NOT NULL,
  currency char(3) NOT NULL,
  fee_minor bigint(20) NOT NULL DEFAULT 0,
  free_over_minor bigint(20) NULL DEFAULT NULL,
  delivery_days tinyint(3) unsigned NOT NULL DEFAULT 3,
  pickup_enabled tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY  (id),
  UNIQUE KEY vendor_city (vendor_id,city)
) {$collate};";

		$sql['nawl_audit_log'] = "CREATE TABLE {$prefix}nawl_audit_log (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  actor_id bigint(20) unsigned NOT NULL DEFAULT 0,
  action varchar(40) NOT NULL,
  object_type varchar(30) NOT NULL,
  object_id bigint(20) unsigned NOT NULL DEFAULT 0,
  note text NULL,
  created_at datetime NOT NULL,
  PRIMARY KEY  (id),
  KEY object (object_type,object_id),
  KEY actor_id (actor_id)
) {$collate};";

		$out = array();
		foreach ( $sql as $name => $statement ) {
			$out[ $prefix . $name ] = $statement;
		}
		return $out;
	}
}
