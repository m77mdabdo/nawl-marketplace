<?php
/**
 * Nawl theme setup.
 *
 * @package Nawl\Theme
 */

defined( 'ABSPATH' ) || exit;

define( 'NAWL_THEME_VERSION', '0.2.0' );

require_once __DIR__ . '/inc/page-banner.php';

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
 * Version string for a theme file: the theme version plus the file's change time,
 * so browsers fetch a file again as soon as it changes.
 *
 * @param string $file Path relative to the theme folder.
 */
function nawl_theme_asset_version( string $file ): string {
	$path = get_theme_file_path( $file );
	return NAWL_THEME_VERSION . ( file_exists( $path ) ? '.' . filemtime( $path ) : '' );
}

/**
 * Front-end stylesheet: only the few rules theme.json cannot express.
 */
function nawl_theme_styles(): void {
	wp_enqueue_style( 'nawl-theme', get_stylesheet_uri(), array(), nawl_theme_asset_version( 'style.css' ) );
	if ( is_front_page() ) {
		wp_enqueue_script(
			'nawl-hero-video',
			get_theme_file_uri( 'assets/js/hero-video.js' ),
			array(),
			nawl_theme_asset_version( 'assets/js/hero-video.js' ),
			array(
				'strategy'  => 'defer',
				'in_footer' => true,
			)
		);
		wp_enqueue_script(
			'nawl-story',
			get_theme_file_uri( 'assets/js/story.js' ),
			array(),
			nawl_theme_asset_version( 'assets/js/story.js' ),
			array(
				'strategy'  => 'defer',
				'in_footer' => true,
			)
		);
	}
}
add_action( 'wp_enqueue_scripts', 'nawl_theme_styles' );

/**
 * Preloads the regular body font, and the hero poster on the home page.
 */
function nawl_theme_preload_font(): void {
	if ( is_front_page() ) {
		// The hero poster is the largest thing on the first screen.
		printf(
			'<link rel="preload" href="%s" as="image" type="image/webp" fetchpriority="high">' . "\n",
			esc_url( get_theme_file_uri( 'assets/images/hero-crafts-poster.webp' ) )
		);
	}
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
