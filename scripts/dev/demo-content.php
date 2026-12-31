<?php
/**
 * Demo content for the local site only: categories and five products with the
 * design's sample photos. Run with: wp eval-file scripts/dev/demo-content.php <repo path>
 * Safe to run again: products are matched by SKU.
 *
 * @package Nawl\Dev
 */

if ( ! defined( 'WP_CLI' ) || 'local' !== wp_get_environment_type() ) {
	return;
}

require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/image.php';

$nawl_repo     = rtrim( $args[0] ?? '', '/' );
$nawl_accounts = $args[1] ?? '';

$nawl_cats = array(
	'food'            => 'أكل وحلويات',
	'embroidery'      => 'تطريز',
	'perfume-incense' => 'عطور وبخور',
	'abayas'          => 'عبايات',
);
$nawl_cat_ids = array();
foreach ( $nawl_cats as $nawl_slug => $nawl_name ) {
	$nawl_term                  = get_term_by( 'slug', $nawl_slug, 'product_cat' );
	$nawl_cat_ids[ $nawl_slug ] = $nawl_term
		? (int) $nawl_term->term_id
		: (int) wp_insert_term( $nawl_name, 'product_cat', array( 'slug' => $nawl_slug ) )['term_id'];
}

$nawl_products = array(
	array( 'DEMO-1', 'معمول تمر بالسمن', '95', 'food', 'eid-cookie-boxes.jpg', 'من مطبخ أم فهد في الرياض.' ),
	array( 'DEMO-2', 'مبخرة فخار منقوشة', '140', 'perfume-incense', 'incense-smoke.jpg', 'من بيت سلمى في جدة.' ),
	array( 'DEMO-3', 'شال مطرّز يدويًا', '210', 'embroidery', 'embroidery-hands.jpg', 'من أم نورة في الدمام.' ),
	array( 'DEMO-4', 'دهن عود بلدي', '185', 'perfume-incense', 'attar-bottle.jpg', 'من بيت العطار في الرياض.' ),
	array( 'DEMO-5', 'كوكيز بالشوكولاتة', '70', 'food', 'cookies-bowl.jpg', 'من بيت الجوهرة في بريدة.' ),
);

foreach ( $nawl_products as $nawl_row ) {
	list( $nawl_sku, $nawl_name, $nawl_price, $nawl_cat, $nawl_photo, $nawl_desc ) = $nawl_row;
	if ( wc_get_product_id_by_sku( $nawl_sku ) ) {
		WP_CLI::log( "exists: {$nawl_sku}" );
		continue;
	}
	$nawl_product = new WC_Product_Simple();
	$nawl_product->set_name( $nawl_name );
	$nawl_product->set_sku( $nawl_sku );
	$nawl_product->set_regular_price( $nawl_price );
	$nawl_product->set_description( $nawl_desc );
	$nawl_product->set_short_description( $nawl_desc );
	$nawl_product->set_category_ids( array( $nawl_cat_ids[ $nawl_cat ] ) );
	$nawl_product->set_stock_status( 'instock' );
	$nawl_id = $nawl_product->save();

	$nawl_tmp = wp_tempnam( $nawl_photo );
	copy( "{$nawl_repo}/design/photos/{$nawl_photo}", $nawl_tmp );
	$nawl_image = media_handle_sideload(
		array(
			'name'     => $nawl_photo,
			'tmp_name' => $nawl_tmp,
		),
		$nawl_id,
		$nawl_name
	);
	if ( is_wp_error( $nawl_image ) ) {
		WP_CLI::warning( $nawl_image->get_error_message() );
	} else {
		update_post_meta( $nawl_image, '_wp_attachment_image_alt', $nawl_name );
		$nawl_product->set_image_id( $nawl_image );
		$nawl_product->save();
	}
	WP_CLI::log( "created: {$nawl_sku} {$nawl_name}" );
}
// WooCommerce made its pages before the site language was Arabic; give them Arabic titles.
$nawl_page_titles = array(
	'shop'      => 'المتجر',
	'cart'      => 'السلة',
	'checkout'  => 'إتمام الطلب',
	'myaccount' => 'حسابي',
);
foreach ( $nawl_page_titles as $nawl_page => $nawl_title ) {
	$nawl_page_id = wc_get_page_id( $nawl_page );
	if ( $nawl_page_id > 0 ) {
		wp_update_post(
			array(
				'ID'         => $nawl_page_id,
				'post_title' => $nawl_title,
			)
		);
	}
}

// The family application page.
if ( ! get_page_by_path( 'join' ) ) {
	wp_insert_post(
		array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_name'    => 'join',
			'post_title'   => 'انضمي لنَوْل',
			'post_content' => '<!-- wp:nawl/vendor-apply /-->',
		)
	);
	WP_CLI::log( 'created: /join/' );
}
update_option( 'users_can_register', 1 );
update_option( 'default_role', 'customer' );
update_option( 'timezone_string', 'Asia/Riyadh' );

// Two local test accounts. Passwords are random and written only to a git-ignored file on this machine.
if ( '' !== $nawl_accounts ) {
	$nawl_lines = array();
	foreach ( array(
		'family'    => array( 'family@nawl.test', 'customer', 'أم فهد (تجربة)' ),
		'moderator' => array( 'moderator@nawl.test', 'nawl_moderator', 'مشرف (تجربة)' ),
	) as $nawl_login => $nawl_account ) {
		if ( username_exists( $nawl_login ) ) {
			continue;
		}
		$nawl_password = wp_generate_password( 20, false );
		wp_insert_user(
			array(
				'user_login'   => $nawl_login,
				'user_email'   => $nawl_account[0],
				'user_pass'    => $nawl_password,
				'role'         => $nawl_account[1],
				'display_name' => $nawl_account[2],
			)
		);
		$nawl_lines[] = "{$nawl_login} {$nawl_password}";
	}
	if ( $nawl_lines ) {
		file_put_contents( $nawl_accounts, implode( "\n", $nawl_lines ) . "\n", FILE_APPEND ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents -- Local dev file.
		chmod( $nawl_accounts, 0600 ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_chmod -- Local dev file.
		WP_CLI::log( 'test accounts written to ' . $nawl_accounts );
	}
}

WP_CLI::success( 'Demo content ready.' );
