<?php
/**
 * Title: Header
 * Slug: nawl-theme/header
 * Categories: header
 * Block Types: core/template-part/header
 * Inserter: no
 *
 * @package Nawl\Theme
 */

?>
<!-- wp:group {"tagName":"header","className":"nawl-header","backgroundColor":"surface","layout":{"type":"constrained","contentSize":"1216px"}} -->
<header class="wp-block-group nawl-header has-surface-background-color has-background">
	<!-- wp:group {"className":"nawl-header__row","style":{"spacing":{"blockGap":"var:preset|spacing|5","padding":{"top":"var:preset|spacing|3","bottom":"var:preset|spacing|3"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
	<div class="wp-block-group nawl-header__row" style="padding-top:var(--wp--preset--spacing--3);padding-bottom:var(--wp--preset--spacing--3)">
		<!-- wp:html -->
		<a class="nawl-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/nawl-mark.svg' ) ); ?>" width="40" height="40" alt="<?php esc_attr_e( 'Nawl, home page', 'nawl-theme' ); ?>"></a>
		<!-- /wp:html -->

		<!-- wp:navigation {"overlayMenu":"mobile","ariaLabel":"<?php echo esc_attr__( 'Categories', 'nawl-theme' ); ?>","layout":{"type":"flex","flexWrap":"nowrap"},"style":{"spacing":{"blockGap":"var:preset|spacing|5"}}} -->
			<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Food and sweets', 'nawl-theme' ); ?>","url":"<?php echo esc_url( home_url( '/product-category/food/' ) ); ?>","kind":"custom"} /-->
			<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Embroidery', 'nawl-theme' ); ?>","url":"<?php echo esc_url( home_url( '/product-category/embroidery/' ) ); ?>","kind":"custom"} /-->
			<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Perfume and incense', 'nawl-theme' ); ?>","url":"<?php echo esc_url( home_url( '/product-category/perfume-incense/' ) ); ?>","kind":"custom"} /-->
			<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Abayas', 'nawl-theme' ); ?>","url":"<?php echo esc_url( home_url( '/product-category/abayas/' ) ); ?>","kind":"custom"} /-->
		<!-- /wp:navigation -->

		<!-- wp:search {"label":"<?php echo esc_attr__( 'Search', 'nawl-theme' ); ?>","showLabel":false,"placeholder":"<?php echo esc_attr__( 'Search for maamoul, embroidery, incense…', 'nawl-theme' ); ?>","buttonText":"<?php echo esc_attr__( 'Search', 'nawl-theme' ); ?>","buttonPosition":"button-inside","buttonUseIcon":true,"query":{"post_type":"product"}} /-->

		<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|3"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
		<div class="wp-block-group">
			<!-- wp:woocommerce/customer-account {"displayStyle":"icon_only","iconStyle":"line","iconClass":"wc-block-customer-account__account-icon"} /-->
			<!-- wp:woocommerce/mini-cart /-->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</header>
<!-- /wp:group -->
