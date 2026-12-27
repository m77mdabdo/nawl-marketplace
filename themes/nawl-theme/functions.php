<?php
/**
 * Nawl theme setup.
 *
 * @package Nawl\Theme
 */

defined( 'ABSPATH' ) || exit;

define( 'NAWL_THEME_VERSION', '0.1.0' );

/**
 * Loads translations and the editor stylesheet.
 */
function nawl_theme_setup(): void {
	load_theme_textdomain( 'nawl-theme', get_template_directory() . '/languages' );
	add_editor_style( 'style.css' );
}
add_action( 'after_setup_theme', 'nawl_theme_setup' );

/**
 * Registers the pattern category used by the theme's patterns.
 */
function nawl_theme_pattern_category(): void {
	register_block_pattern_category( 'nawl', array( 'label' => __( 'Nawl', 'nawl-theme' ) ) );
}
add_action( 'init', 'nawl_theme_pattern_category' );

/**
 * Front-end stylesheet: only the few rules theme.json cannot express.
 */
function nawl_theme_styles(): void {
	wp_enqueue_style( 'nawl-theme', get_stylesheet_uri(), array(), NAWL_THEME_VERSION );
}
add_action( 'wp_enqueue_scripts', 'nawl_theme_styles' );

/**
 * Preloads the regular body font, so text renders in the brand font without a swap flash.
 */
function nawl_theme_preload_font(): void {
	printf(
		'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
		esc_url( get_theme_file_uri( 'assets/fonts/ibm-plex-sans-arabic-400.woff2' ) )
	);
}
add_action( 'wp_head', 'nawl_theme_preload_font', 1 );

/**
 * The header pattern already places the account link and mini cart, so WooCommerce
 * must not insert a second copy of them next to the navigation.
 *
 * @param array<int, string> $hooked_blocks Block types WordPress is about to insert.
 * @return array<int, string>
 */
function nawl_theme_no_duplicate_header_blocks( array $hooked_blocks ): array {
	return array_values( array_diff( $hooked_blocks, array( 'woocommerce/customer-account', 'woocommerce/mini-cart' ) ) );
}
add_filter( 'hooked_block_types', 'nawl_theme_no_duplicate_header_blocks', 20 );
