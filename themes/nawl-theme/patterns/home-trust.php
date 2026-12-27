<?php
/**
 * Title: Why buy on Nawl
 * Slug: nawl-theme/home-trust
 * Categories: nawl
 * Inserter: yes
 *
 * @package Nawl\Theme
 */

$nawl_points = array(
	array( __( 'Verified families', 'nawl-theme' ), __( 'We check every family before they can sell.', 'nawl-theme' ) ),
	array( __( 'Your payment is protected', 'nawl-theme' ), __( 'The family is paid only after you receive your order.', 'nawl-theme' ) ),
	array( __( 'Ask the family directly', 'nawl-theme' ), __( 'Chat inside Nawl before and after you buy.', 'nawl-theme' ) ),
);
?>
<!-- wp:columns {"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|7"},"blockGap":{"left":"var:preset|spacing|5"}}}} -->
<div class="wp-block-columns alignwide" style="margin-top:var(--wp--preset--spacing--7)">
	<?php foreach ( $nawl_points as $nawl_point ) : ?>
	<!-- wp:column {"className":"nawl-card","backgroundColor":"surface","style":{"spacing":{"padding":{"top":"var:preset|spacing|5","bottom":"var:preset|spacing|5","left":"var:preset|spacing|5","right":"var:preset|spacing|5"}}}} -->
	<div class="wp-block-column nawl-card has-surface-background-color has-background" style="padding-top:var(--wp--preset--spacing--5);padding-right:var(--wp--preset--spacing--5);padding-bottom:var(--wp--preset--spacing--5);padding-left:var(--wp--preset--spacing--5)">
		<!-- wp:heading {"level":3,"fontSize":"body"} -->
		<h3 class="wp-block-heading has-body-font-size"><?php echo esc_html( $nawl_point[0] ); ?></h3>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"textColor":"ink-muted","fontSize":"small"} -->
		<p class="has-ink-muted-color has-text-color has-small-font-size"><?php echo esc_html( $nawl_point[1] ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:column -->
	<?php endforeach; ?>
</div>
<!-- /wp:columns -->
