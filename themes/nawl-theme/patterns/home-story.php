<?php
/**
 * Title: How Nawl works (scroll story)
 * Slug: nawl-theme/home-story
 * Categories: nawl
 * Inserter: yes
 * Description: Five chapters from the family's kitchen to the buyer's door. With JavaScript and motion allowed, one continuous film (a frame sequence) plays as the page scrolls, with the chapter captions on top; otherwise the chapters show as a plain list of stills from the film.
 *
 * @package Nawl\Theme
 */

$nawl_chapters = array(
	array( 'story-1', __( 'Dates from the market, ghee from home', 'nawl-theme' ), __( 'Every family picks its own ingredients and lists them on each product.', 'nawl-theme' ) ),
	array( 'story-2', __( 'Shaped by hand, one by one', 'nawl-theme' ), __( 'Every product on Nawl is made by a family in its own home.', 'nawl-theme' ) ),
	array( 'story-3', __( 'Packed with care', 'nawl-theme' ), __( 'Every store shows how long it takes, so you know when your order will be ready.', 'nawl-theme' ) ),
	array( 'story-4', __( 'On its way to you', 'nawl-theme' ), __( 'Ask the family anything in the chat before you order.', 'nawl-theme' ) ),
	array( 'story-5', __( 'At your door', 'nawl-theme' ), __( 'Pay safely: the family is paid only after you receive. Or pick it up from the family.', 'nawl-theme' ) ),
);
$nawl_film     = array(
	'base'  => get_theme_file_uri( 'assets/film/wide/' ),
	'small' => get_theme_file_uri( 'assets/film/tall/' ),
	'count' => 181,
	'ext'   => 'webp',
);
$nawl_images   = get_theme_file_uri( 'assets/images/' );
?>
<!-- wp:html -->
<section class="nawl-story alignfull" aria-labelledby="nawl-story-title" style="--nawl-story-count:<?php echo (int) count( $nawl_chapters ); ?>" data-film="<?php echo esc_attr( wp_json_encode( $nawl_film ) ); ?>">
	<div class="nawl-story__track">
		<div class="nawl-story__stage">
			<header class="nawl-story__intro">
				<p class="nawl-eyebrow nawl-eyebrow--light"><?php esc_html_e( 'From the family’s kitchen to your door', 'nawl-theme' ); ?></p>
				<h2 id="nawl-story-title" class="nawl-story__title"><?php esc_html_e( 'How Nawl works', 'nawl-theme' ); ?></h2>
			</header>
			<ol class="nawl-story__chapters">
				<?php foreach ( $nawl_chapters as $nawl_chapter ) : ?>
				<li class="nawl-story__chapter">
					<picture class="nawl-story__media">
						<source media="(max-width: 781px)" srcset="<?php echo esc_url( $nawl_images . $nawl_chapter[0] . '-portrait.webp' ); ?>" width="800" height="1100">
						<img src="<?php echo esc_url( $nawl_images . $nawl_chapter[0] . '.webp' ); ?>" width="1600" height="1000" alt="" loading="lazy" decoding="async">
					</picture>
					<div class="nawl-story__text">
						<h3 class="nawl-story__heading"><?php echo esc_html( $nawl_chapter[1] ); ?></h3>
						<p><?php echo esc_html( $nawl_chapter[2] ); ?></p>
					</div>
				</li>
				<?php endforeach; ?>
			</ol>
			<div class="nawl-story__progress" aria-hidden="true"><span></span></div>
		</div>
	</div>
	<p class="nawl-story__cta"><a class="wp-element-button" href="<?php echo esc_url( home_url( '/shop/' ) ); ?>"><?php esc_html_e( 'Browse products', 'nawl-theme' ); ?></a></p>
</section>
<!-- /wp:html -->
