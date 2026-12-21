<?php
/**
 * Section: hero.
 *
 * @package PurpleRock
 */

defined( 'ABSPATH' ) || exit;

$purplerock_lines = array_filter( array( $args['line_1'] ?? '', $args['line_2'] ?? '', $args['line_3'] ?? '', $args['line_4'] ?? '' ) );
// The pill text repeats the summary below, so CSS prints it from an attribute.
// Inside the <h1>, search engines would read it in the middle of a word.
$purplerock_pills = array(
	sprintf(
		'<span class="hero-pill hero-pill--up" aria-hidden="true"><span class="hero-pill__text" data-text="%s"></span><span class="hero-pill__circle">%s</span></span>',
		esc_attr( $args['pill_text'] ?? '' ),
		purplerock_icon( 'edit' )
	),
	'<span class="hero-pill hero-pill--down" aria-hidden="true"><span class="hero-pill__circle">' . purplerock_icon( 'play', true ) . '</span></span>',
);
$purplerock_work  = purplerock_link( $args['work_link'] ?? null );
?>
<section class="hero">
	<div class="hero__stage">
		<img class="hero__network" src="<?php echo esc_url( PURPLEROCK_URI . '/assets/images/network.svg' ); ?>" width="1920" height="1138" alt="" fetchpriority="low">
		<div class="hero__badges" aria-hidden="true">
			<?php for ( $purplerock_i = 1; $purplerock_i <= 8; $purplerock_i++ ) : ?>
				<img class="hero__badge hero__badge--<?php echo (int) $purplerock_i; ?>" src="<?php echo esc_url( PURPLEROCK_URI . '/assets/images/badge-' . $purplerock_i . '.svg' ); ?>" width="120" height="120" alt="">
			<?php endfor; ?>
		</div>

		<h1 class="hero__title">
			<?php foreach ( array_values( $purplerock_lines ) as $purplerock_index => $purplerock_line ) : ?>
				<?php $purplerock_pill = preg_match( '/\{.?\}/u', $purplerock_line ) ? (string) array_shift( $purplerock_pills ) : ''; ?>
				<span class="hero__line hero__line--<?php echo (int) $purplerock_index + 1; ?>">
					<?php echo purplerock_hero_line( $purplerock_line, $purplerock_pill ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper. ?>
				</span>
			<?php endforeach; ?>
		</h1>
		<?php if ( ! empty( $args['pill_text'] ) ) : ?>
			<p class="hero__summary"><?php echo esc_html( $args['pill_text'] ); ?></p>
		<?php endif; ?>
	</div>

	<div class="hero__bar">
		<?php if ( $purplerock_work ) : ?>
			<a class="hero__work" <?php echo purplerock_link_attributes( $purplerock_work ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper. ?>>
				<?php echo purplerock_icon( 'asterisk' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG. ?>
				<?php echo esc_html( $purplerock_work['title'] ); ?>
			</a>
		<?php endif; ?>
		<?php if ( ! empty( $args['scroll_label'] ) ) : ?>
			<a class="hero__scroll" href="#intro">
				<?php echo purplerock_icon( 'mouse' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG. ?>
				<?php echo esc_html( $args['scroll_label'] ); ?>
			</a>
		<?php endif; ?>
		<div class="hero__certifications">
			<span><?php echo esc_html( $args['certifications_label'] ?? '' ); ?></span>
			<?php purplerock_image( $args['certification_logo_1'] ?? 0, 'medium' ); ?>
			<?php purplerock_image( $args['certification_logo_2'] ?? 0, 'medium' ); ?>
		</div>
	</div>
</section>
