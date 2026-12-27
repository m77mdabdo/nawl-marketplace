<?php
/**
 * Title: Footer
 * Slug: nawl-theme/footer
 * Categories: footer
 * Block Types: core/template-part/footer
 * Inserter: no
 *
 * @package Nawl\Theme
 */

/**
 * Footer link lists: heading => list of [label, path].
 *
 * @var array<string, array<int, array{0: string, 1: string}>> $nawl_columns
 */
$nawl_columns = array(
	__( 'For buyers', 'nawl-theme' )   => array(
		array( __( 'Returns', 'nawl-theme' ), '/returns/' ),
		array( __( 'Shipping', 'nawl-theme' ), '/shipping/' ),
		array( __( 'Questions', 'nawl-theme' ), '/faq/' ),
	),
	__( 'For families', 'nawl-theme' ) => array(
		array( __( 'Join Nawl', 'nawl-theme' ), '/join/' ),
		array( __( 'Earnings calculator', 'nawl-theme' ), '/join/#earnings' ),
	),
	__( 'Nawl', 'nawl-theme' )         => array(
		array( __( 'Terms', 'nawl-theme' ), '/terms/' ),
		array( __( 'Privacy', 'nawl-theme' ), '/privacy/' ),
		array( __( 'Contact us', 'nawl-theme' ), '/contact/' ),
	),
);
?>
<!-- wp:group {"tagName":"footer","className":"nawl-footer","backgroundColor":"ink","textColor":"wool","style":{"spacing":{"padding":{"top":"var:preset|spacing|7","bottom":"var:preset|spacing|7"},"margin":{"top":"var:preset|spacing|8"}}},"layout":{"type":"constrained","contentSize":"1216px"}} -->
<footer class="wp-block-group nawl-footer has-wool-color has-ink-background-color has-text-color has-background" style="margin-top:var(--wp--preset--spacing--8);padding-top:var(--wp--preset--spacing--7);padding-bottom:var(--wp--preset--spacing--7)">
	<!-- wp:columns -->
	<div class="wp-block-columns">
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:html -->
			<img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/nawl-logo-white.svg' ) ); ?>" width="96" height="144" alt="<?php esc_attr_e( 'Nawl', 'nawl-theme' ); ?>" loading="lazy">
			<!-- /wp:html -->
			<!-- wp:paragraph {"fontSize":"small"} -->
			<p class="has-small-font-size"><?php esc_html_e( 'Arab homemade craft', 'nawl-theme' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
		<?php foreach ( $nawl_columns as $nawl_heading => $nawl_links ) : ?>
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:heading {"level":2,"fontSize":"body","textColor":"wool"} -->
			<h2 class="wp-block-heading has-wool-color has-text-color has-body-font-size"><?php echo esc_html( $nawl_heading ); ?></h2>
			<!-- /wp:heading -->
			<!-- wp:list {"fontSize":"small"} -->
			<ul class="wp-block-list has-small-font-size">
				<?php foreach ( $nawl_links as $nawl_link ) : ?>
				<!-- wp:list-item -->
				<li><a href="<?php echo esc_url( home_url( $nawl_link[1] ) ); ?>"><?php echo esc_html( $nawl_link[0] ); ?></a></li>
				<!-- /wp:list-item -->
				<?php endforeach; ?>
			</ul>
			<!-- /wp:list -->
		</div>
		<!-- /wp:column -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:columns -->
	<!-- wp:paragraph {"fontSize":"small"} -->
	<p class="has-small-font-size">
		<?php
		/* translators: %s: current year. */
		echo esc_html( sprintf( __( '© %s Nawl', 'nawl-theme' ), gmdate( 'Y' ) ) );
		?>
	</p>
	<!-- /wp:paragraph -->
</footer>
<!-- /wp:group -->
