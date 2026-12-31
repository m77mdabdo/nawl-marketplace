<?php
/**
 * Title: Home hero with video
 * Slug: nawl-theme/home-hero
 * Categories: nawl, banner
 * Inserter: yes
 *
 * The video is a loop made from licensed sample photos (design/photo-credits.md);
 * replace assets/video/hero-crafts.mp4 with real footage of families when it exists.
 * It starts only from assets/js/hero-video.js, never with reduced motion or Save-Data,
 * so the poster is what loads first.
 *
 * @package Nawl\Theme
 */

$nawl_video  = get_theme_file_uri( 'assets/video/hero-crafts.mp4' );
$nawl_poster = get_theme_file_uri( 'assets/images/hero-crafts-poster.webp' );
?>
<!-- wp:cover {"url":"<?php echo esc_url( $nawl_video ); ?>","dimRatio":0,"backgroundType":"video","minHeight":600,"isDark":true,"align":"full","className":"nawl-hero","layout":{"type":"default"}} -->
<div class="wp-block-cover alignfull is-dark nawl-hero" style="min-height:600px"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><video class="wp-block-cover__video-background intrinsic-ignore nawl-hero__video" muted loop playsinline preload="none" aria-hidden="true" poster="<?php echo esc_url( $nawl_poster ); ?>" src="<?php echo esc_url( $nawl_video ); ?>" data-object-fit="cover"></video><div class="wp-block-cover__inner-container">
	<!-- wp:group {"className":"nawl-hero__content","style":{"spacing":{"blockGap":"var:preset|spacing|5"}},"layout":{"type":"flex","orientation":"vertical"}} -->
	<div class="wp-block-group nawl-hero__content">
		<!-- wp:paragraph {"className":"nawl-eyebrow nawl-eyebrow--light"} -->
		<p class="nawl-eyebrow nawl-eyebrow--light"><?php esc_html_e( 'Arab homemade craft', 'nawl-theme' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:heading {"level":1,"fontFamily":"display","fontSize":"display-xl","style":{"typography":{"lineHeight":"1.25"}}} -->
		<h1 class="wp-block-heading has-display-font-family has-display-xl-font-size" style="line-height:1.25"><?php esc_html_e( 'From a home that knows the craft, to yours', 'nawl-theme' ); ?></h1>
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
		<!-- wp:paragraph {"className":"nawl-hero__proof","fontSize":"small"} -->
		<p class="nawl-hero__proof has-small-font-size"><?php esc_html_e( 'Verified families · Payment held until you receive · Delivery or pickup', 'nawl-theme' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
	<!-- wp:html -->
	<button type="button" class="nawl-hero__toggle" hidden data-label-pause="<?php esc_attr_e( 'Pause the video', 'nawl-theme' ); ?>" data-label-play="<?php esc_attr_e( 'Play the video', 'nawl-theme' ); ?>" aria-label="<?php esc_attr_e( 'Pause the video', 'nawl-theme' ); ?>"><span class="nawl-hero__toggle-icon" aria-hidden="true"></span></button>
	<!-- /wp:html -->
</div></div>
<!-- /wp:cover -->
