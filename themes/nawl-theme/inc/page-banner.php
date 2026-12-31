<?php
/**
 * Page banner block (nawl-theme/page-banner): a photo header for the shop and
 * category archives. Category photo: the image set on the category in WooCommerce,
 * else the theme's photo for that slug, else the shop photo.
 *
 * @package Nawl\Theme
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registers the server-rendered block.
 */
function nawl_theme_register_page_banner(): void {
	register_block_type(
		'nawl-theme/page-banner',
		array(
			'api_version'     => 3,
			'title'           => __( 'Page banner', 'nawl-theme' ),
			'category'        => 'theme',
			'render_callback' => 'nawl_theme_render_page_banner',
		)
	);
}
add_action( 'init', 'nawl_theme_register_page_banner' );

/**
 * Banner markup for the current archive.
 *
 * @return string
 */
function nawl_theme_render_page_banner(): string {
	$title       = __( 'All products', 'nawl-theme' );
	$description = __( 'Made by families at home, sold by them.', 'nawl-theme' );
	$image_url   = get_theme_file_uri( 'assets/images/banner-shop.webp' );
	$count       = (int) wp_count_posts( 'product' )->publish;

	$term = get_queried_object();
	if ( $term instanceof WP_Term && 'product_cat' === $term->taxonomy ) {
		$title       = $term->name;
		$description = '' !== trim( $term->description ) ? wp_strip_all_tags( $term->description ) : '';
		$count       = (int) $term->count;
		$thumb_id    = (int) get_term_meta( $term->term_id, 'thumbnail_id', true );
		$own         = $thumb_id ? wp_get_attachment_image_url( $thumb_id, 'full' ) : false;
		$theme_file  = "assets/images/category-{$term->slug}.webp";
		if ( $own ) {
			$image_url = $own;
		} elseif ( file_exists( get_theme_file_path( $theme_file ) ) ) {
			$image_url = get_theme_file_uri( $theme_file );
		}
	}

	ob_start();
	?>
	<header class="nawl-page-banner alignwide">
		<img class="nawl-page-banner__image" src="<?php echo esc_url( $image_url ); ?>" alt="" width="1600" height="500" fetchpriority="high" decoding="async">
		<div class="nawl-page-banner__content">
			<h1 class="nawl-page-banner__title"><?php echo esc_html( $title ); ?></h1>
			<?php if ( '' !== $description ) : ?>
				<p class="nawl-page-banner__text"><?php echo esc_html( $description ); ?></p>
			<?php endif; ?>
			<p class="nawl-page-banner__count">
				<?php
				/* translators: %s: number of products. */
				echo esc_html( sprintf( _n( '%s product', '%s products', $count, 'nawl-theme' ), number_format_i18n( $count ) ) );
				?>
			</p>
		</div>
	</header>
	<?php
	return (string) ob_get_clean();
}
