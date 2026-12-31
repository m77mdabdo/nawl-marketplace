<?php
/**
 * Craft story block (nawl-theme/craft-story): five chapters from the family's home to the
 * buyer's door, told over one continuous film that plays as the page scrolls.
 * Each craft has its own film. Without JavaScript, or with reduced motion, the chapters
 * show as a plain list of stills from the film (see assets/js/story.js).
 *
 * The block takes a "story" attribute (food, sewing). On a product category page with
 * no attribute it picks the film that matches the category, and renders nothing when
 * there is none.
 *
 * @package Nawl\Theme
 */

defined( 'ABSPATH' ) || exit;

/**
 * Which story each product category shows.
 */
const NAWL_THEME_STORY_FOR_CATEGORY = array(
	'food'       => 'food',
	'embroidery' => 'sewing',
	'abayas'     => 'sewing',
);

/**
 * The stories: chapter captions, the film's frame count, and an optional tone
 * (bright: a lighter shade behind the captions, for a sunny, colourful film).
 *
 * @return array<string, array{tone?: string, eyebrow: string, frames: int, chapters: list<array{0: string, 1: string}>}>
 */
function nawl_theme_stories(): array {
	$made_at_home = __( 'Every product on Nawl is made by a family in its own home.', 'nawl-theme' );
	$timing       = __( 'Every store shows how long it takes, so you know when your order will be ready.', 'nawl-theme' );
	$pay          = __( 'Pay safely: the family is paid only after you receive. Or pick it up from the family.', 'nawl-theme' );

	return array(
		'food'   => array(
			'eyebrow'  => __( 'From the family’s kitchen to your door', 'nawl-theme' ),
			'frames'   => 181,
			'chapters' => array(
				array( __( 'Dates from the market, ghee from home', 'nawl-theme' ), __( 'Every family picks its own ingredients and lists them on each product.', 'nawl-theme' ) ),
				array( __( 'Shaped by hand, one by one', 'nawl-theme' ), $made_at_home ),
				array( __( 'Packed with care', 'nawl-theme' ), $timing ),
				array( __( 'On its way to you', 'nawl-theme' ), __( 'Ask the family anything in the chat before you order.', 'nawl-theme' ) ),
				array( __( 'At your door', 'nawl-theme' ), $pay ),
			),
		),
		'sewing' => array(
			'tone'     => 'bright',
			'eyebrow'  => __( 'From the family’s sewing room to your hands', 'nawl-theme' ),
			'frames'   => 181,
			'chapters' => array(
				array( __( 'Cut to measure', 'nawl-theme' ), __( 'Every family lists the fabric and thread it uses on each piece.', 'nawl-theme' ) ),
				array( __( 'Sewn with care', 'nawl-theme' ), $made_at_home ),
				array( __( 'Embroidered by hand', 'nawl-theme' ), __( 'Ask the family about sizes and changes in the chat before you order.', 'nawl-theme' ) ),
				array( __( 'Wrapped like a gift', 'nawl-theme' ), $timing ),
				array( __( 'Into your hands', 'nawl-theme' ), $pay ),
			),
		),
	);
}

/**
 * Registers the server-rendered block.
 */
function nawl_theme_register_story(): void {
	register_block_type(
		'nawl-theme/craft-story',
		array(
			'api_version'     => 3,
			'title'           => __( 'Craft story', 'nawl-theme' ),
			'category'        => 'theme',
			'attributes'      => array(
				'story' => array(
					'type'    => 'string',
					'default' => '',
				),
			),
			'render_callback' => 'nawl_theme_render_story',
		)
	);
}
add_action( 'init', 'nawl_theme_register_story' );

/**
 * Loads the story script on any page that shows a story.
 */
function nawl_theme_story_script(): void {
	wp_enqueue_script(
		'nawl-story',
		get_theme_file_uri( 'assets/js/story.js' ),
		array(),
		nawl_theme_asset_version( 'assets/js/story.js' ),
		array(
			'strategy'  => 'defer',
			'in_footer' => true,
		)
	);
}

/**
 * Story markup.
 *
 * @param array<string, mixed> $attributes Block attributes.
 * @return string
 */
function nawl_theme_render_story( array $attributes = array() ): string {
	$key = isset( $attributes['story'] ) ? (string) $attributes['story'] : '';
	// On a category page the products are right above, so no "browse products" link.
	$show_cta = '' !== $key;
	if ( '' === $key ) {
		$term = get_queried_object();
		if ( $term instanceof WP_Term && 'product_cat' === $term->taxonomy ) {
			$key = NAWL_THEME_STORY_FOR_CATEGORY[ $term->slug ] ?? '';
		}
	}
	$stories = nawl_theme_stories();
	if ( ! isset( $stories[ $key ] ) ) {
		return '';
	}
	$story = $stories[ $key ];
	nawl_theme_story_script();

	$images = get_theme_file_uri( 'assets/images/' );
	$film   = array(
		'base'  => get_theme_file_uri( "assets/film/{$key}/wide/" ),
		'small' => get_theme_file_uri( "assets/film/{$key}/tall/" ),
		'count' => $story['frames'],
		'ext'   => 'webp',
	);
	$title  = 'nawl-story-title-' . $key;

	ob_start();
	?>
	<section class="<?php echo esc_attr( 'nawl-story alignfull' . ( isset( $story['tone'] ) ? ' nawl-story--' . $story['tone'] : '' ) ); ?>" aria-labelledby="<?php echo esc_attr( $title ); ?>" style="--nawl-story-count:<?php echo (int) count( $story['chapters'] ); ?>" data-film="<?php echo esc_attr( (string) wp_json_encode( $film ) ); ?>">
		<div class="nawl-story__track">
			<div class="nawl-story__stage">
				<header class="nawl-story__intro">
					<p class="nawl-eyebrow nawl-eyebrow--light"><?php echo esc_html( $story['eyebrow'] ); ?></p>
					<h2 id="<?php echo esc_attr( $title ); ?>" class="nawl-story__title"><?php esc_html_e( 'How Nawl works', 'nawl-theme' ); ?></h2>
				</header>
				<ol class="nawl-story__chapters">
					<?php foreach ( $story['chapters'] as $i => $chapter ) : ?>
						<?php $still = $images . 'story-' . $key . '-' . ( $i + 1 ); ?>
					<li class="nawl-story__chapter">
						<picture class="nawl-story__media">
							<source media="(max-width: 781px)" srcset="<?php echo esc_url( $still . '-portrait.webp' ); ?>" width="800" height="1100">
							<img src="<?php echo esc_url( $still . '.webp' ); ?>" width="1600" height="1000" alt="" loading="lazy" decoding="async">
						</picture>
						<div class="nawl-story__text">
							<h3 class="nawl-story__heading"><?php echo esc_html( $chapter[0] ); ?></h3>
							<p><?php echo esc_html( $chapter[1] ); ?></p>
						</div>
					</li>
					<?php endforeach; ?>
				</ol>
				<div class="nawl-story__progress" aria-hidden="true"><span></span></div>
			</div>
		</div>
		<?php if ( $show_cta ) : ?>
		<p class="nawl-story__cta"><a class="wp-element-button" href="<?php echo esc_url( home_url( '/shop/' ) ); ?>"><?php esc_html_e( 'Browse products', 'nawl-theme' ); ?></a></p>
		<?php endif; ?>
	</section>
	<?php
	return (string) ob_get_clean();
}
