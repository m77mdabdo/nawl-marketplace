<?php
/**
 * Title: How Nawl works
 * Slug: nawl-theme/home-steps
 * Categories: nawl
 * Inserter: yes
 *
 * @package Nawl\Theme
 */

$nawl_steps = array(
	array( __( 'Pick from families near you', 'nawl-theme' ), __( 'Every store shows the family’s city, how long it takes and the delivery fee.', 'nawl-theme' ) ),
	array( __( 'Pay safely', 'nawl-theme' ), __( 'The family is paid only after you receive your order.', 'nawl-theme' ) ),
	array( __( 'Receive it at your door', 'nawl-theme' ), __( 'Or pick it up from the family, and ask them anything in the chat.', 'nawl-theme' ) ),
);
?>
<!-- wp:group {"align":"full","className":"nawl-band nawl-band--nila","backgroundColor":"nila","textColor":"surface","layout":{"type":"constrained","contentSize":"1216px"}} -->
<div class="wp-block-group alignfull nawl-band nawl-band--nila has-surface-color has-nila-background-color has-text-color has-background">
	<!-- wp:paragraph {"className":"nawl-eyebrow nawl-eyebrow--light"} -->
	<p class="nawl-eyebrow nawl-eyebrow--light"><?php esc_html_e( 'Three steps', 'nawl-theme' ); ?></p>
	<!-- /wp:paragraph -->
	<!-- wp:heading {"textColor":"surface","fontSize":"heading-2"} -->
	<h2 class="wp-block-heading has-surface-color has-text-color has-heading-2-font-size"><?php esc_html_e( 'How Nawl works', 'nawl-theme' ); ?></h2>
	<!-- /wp:heading -->
	<!-- wp:html -->
	<ol class="nawl-steps">
		<?php foreach ( $nawl_steps as $nawl_step ) : ?>
		<li class="nawl-steps__item">
			<h3><?php echo esc_html( $nawl_step[0] ); ?></h3>
			<p><?php echo esc_html( $nawl_step[1] ); ?></p>
		</li>
		<?php endforeach; ?>
	</ol>
	<!-- /wp:html -->
</div>
<!-- /wp:group -->
