<?php
/**
 * Title: Shop by craft
 * Slug: nawl-theme/home-categories
 * Categories: nawl
 * Inserter: yes
 *
 * @package Nawl\Theme
 */

$nawl_tiles = array(
	'food'            => __( 'Food and sweets', 'nawl-theme' ),
	'embroidery'      => __( 'Embroidery', 'nawl-theme' ),
	'perfume-incense' => __( 'Perfume and incense', 'nawl-theme' ),
	'abayas'          => __( 'Abayas', 'nawl-theme' ),
);
?>
<!-- wp:group {"align":"wide","className":"nawl-section","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide nawl-section">
	<!-- wp:paragraph {"className":"nawl-eyebrow"} -->
	<p class="nawl-eyebrow"><?php esc_html_e( 'Made at home', 'nawl-theme' ); ?></p>
	<!-- /wp:paragraph -->
	<!-- wp:heading {"fontSize":"heading-2"} -->
	<h2 class="wp-block-heading has-heading-2-font-size"><?php esc_html_e( 'Shop by craft', 'nawl-theme' ); ?></h2>
	<!-- /wp:heading -->
	<!-- wp:html -->
	<ul class="nawl-tiles">
		<?php foreach ( $nawl_tiles as $nawl_slug => $nawl_label ) : ?>
		<li class="nawl-tile">
			<a href="<?php echo esc_url( home_url( "/product-category/{$nawl_slug}/" ) ); ?>">
				<img src="<?php echo esc_url( get_theme_file_uri( "assets/images/tile-{$nawl_slug}.webp" ) ); ?>" width="600" height="750" alt="" loading="lazy" decoding="async">
				<span class="nawl-tile__label"><?php echo esc_html( $nawl_label ); ?></span>
			</a>
		</li>
		<?php endforeach; ?>
	</ul>
	<!-- /wp:html -->
</div>
<!-- /wp:group -->
