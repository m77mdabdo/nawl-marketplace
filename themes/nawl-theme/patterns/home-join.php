<?php
/**
 * Title: Join as a family
 * Slug: nawl-theme/home-join
 * Categories: nawl, call-to-action
 * Inserter: yes
 *
 * @package Nawl\Theme
 */

?>
<!-- wp:group {"align":"wide","backgroundColor":"sand","className":"nawl-card","style":{"spacing":{"margin":{"top":"var:preset|spacing|7"},"padding":{"top":"var:preset|spacing|6","bottom":"var:preset|spacing|6","left":"var:preset|spacing|5","right":"var:preset|spacing|5"}}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group alignwide nawl-card has-sand-background-color has-background" style="margin-top:var(--wp--preset--spacing--7);padding-top:var(--wp--preset--spacing--6);padding-right:var(--wp--preset--spacing--5);padding-bottom:var(--wp--preset--spacing--6);padding-left:var(--wp--preset--spacing--5)">
	<!-- wp:heading {"fontSize":"heading-2"} -->
	<h2 class="wp-block-heading has-heading-2-font-size"><?php esc_html_e( 'Do you make things at home?', 'nawl-theme' ); ?></h2>
	<!-- /wp:heading -->
	<!-- wp:paragraph -->
	<p><?php esc_html_e( 'Open your store on Nawl from your phone. We review your application within 48 hours.', 'nawl-theme' ); ?></p>
	<!-- /wp:paragraph -->
	<!-- wp:buttons -->
	<div class="wp-block-buttons">
		<!-- wp:button {"className":"is-style-outline"} -->
		<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/join/' ) ); ?>"><?php esc_html_e( 'Learn more', 'nawl-theme' ); ?></a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
