<?php
/**
 * Title: Home hero
 * Slug: nawl-theme/home-hero
 * Categories: nawl, banner
 * Inserter: yes
 *
 * @package Nawl\Theme
 */

$nawl_hero = get_theme_file_uri( 'assets/images/hero-kneading-1600.webp' );
?>
<!-- wp:cover {"url":"<?php echo esc_url( $nawl_hero ); ?>","dimRatio":60,"overlayColor":"ink","isUserOverlayColor":true,"minHeight":520,"isDark":true,"align":"wide","className":"nawl-hero","style":{"spacing":{"padding":{"left":"var:preset|spacing|6","right":"var:preset|spacing|6"}}},"layout":{"type":"default"}} -->
<div class="wp-block-cover alignwide is-dark nawl-hero" style="padding-right:var(--wp--preset--spacing--6);padding-left:var(--wp--preset--spacing--6);min-height:520px"><span aria-hidden="true" class="wp-block-cover__background has-ink-background-color has-background-dim-60 has-background-dim"></span><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( $nawl_hero ); ?>" data-object-fit="cover" fetchpriority="high"/><div class="wp-block-cover__inner-container">
	<!-- wp:group {"className":"nawl-hero__content","style":{"spacing":{"blockGap":"var:preset|spacing|4"}},"layout":{"type":"flex","orientation":"vertical"}} -->
	<div class="wp-block-group nawl-hero__content">
		<!-- wp:paragraph {"fontSize":"small"} -->
		<p class="has-small-font-size"><?php esc_html_e( 'Arab homemade craft', 'nawl-theme' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:heading {"level":1,"fontFamily":"display","fontSize":"display-xl","style":{"typography":{"lineHeight":"1.3"}}} -->
		<h1 class="wp-block-heading has-display-font-family has-display-xl-font-size" style="line-height:1.3"><?php esc_html_e( 'From a home that knows the craft, to yours', 'nawl-theme' ); ?></h1>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"fontSize":"body-lg"} -->
		<p class="has-body-lg-font-size"><?php esc_html_e( 'Food and sweets, embroidery and pottery, perfume and incense. Every product carries the name of the family that made it.', 'nawl-theme' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:buttons -->
		<div class="wp-block-buttons">
			<!-- wp:button -->
			<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/shop/' ) ); ?>"><?php esc_html_e( 'Browse products', 'nawl-theme' ); ?></a></div>
			<!-- /wp:button -->
			<!-- wp:button {"className":"is-style-outline"} -->
			<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/join/' ) ); ?>"><?php esc_html_e( 'Open your store', 'nawl-theme' ); ?></a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->
</div></div>
<!-- /wp:cover -->
