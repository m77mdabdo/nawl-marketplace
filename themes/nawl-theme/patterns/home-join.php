<?php
/**
 * Title: Join as a family
 * Slug: nawl-theme/home-join
 * Categories: nawl, call-to-action
 * Inserter: yes
 *
 * @package Nawl\Theme
 */

$nawl_band = get_theme_file_uri( 'assets/images/join-band.webp' );
?>
<!-- wp:cover {"url":"<?php echo esc_url( $nawl_band ); ?>","dimRatio":0,"minHeight":420,"isDark":true,"align":"wide","className":"nawl-join","layout":{"type":"default"}} -->
<div class="wp-block-cover alignwide is-dark nawl-join" style="min-height:420px"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( $nawl_band ); ?>" data-object-fit="cover" loading="lazy" decoding="async"/><div class="wp-block-cover__inner-container">
	<!-- wp:group {"className":"nawl-join__content","style":{"spacing":{"blockGap":"var:preset|spacing|4"}},"layout":{"type":"flex","orientation":"vertical"}} -->
	<div class="wp-block-group nawl-join__content">
		<!-- wp:paragraph {"className":"nawl-eyebrow nawl-eyebrow--light"} -->
		<p class="nawl-eyebrow nawl-eyebrow--light"><?php esc_html_e( 'For families', 'nawl-theme' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:heading {"fontSize":"display-lg","fontFamily":"display"} -->
		<h2 class="wp-block-heading has-display-font-family has-display-lg-font-size"><?php esc_html_e( 'Do you make things at home?', 'nawl-theme' ); ?></h2>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"fontSize":"body-lg"} -->
		<p class="has-body-lg-font-size"><?php esc_html_e( 'Open your store on Nawl from your phone. We review your application within 48 hours.', 'nawl-theme' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:buttons -->
		<div class="wp-block-buttons">
			<!-- wp:button -->
			<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/join/' ) ); ?>"><?php esc_html_e( 'Open your store', 'nawl-theme' ); ?></a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->
</div></div>
<!-- /wp:cover -->
