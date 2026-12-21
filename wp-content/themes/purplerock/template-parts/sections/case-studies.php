<?php
/**
 * Section: case studies. The three visible images swap places on click.
 *
 * @package PurpleRock
 */

defined( 'ABSPATH' ) || exit;

$purplerock_cases = purplerock_items( 'pr_case_study' );
// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helpers.
?>
<section class="cases" id="projects" data-cases>
	<div class="cases__intro" data-reveal>
		<?php purplerock_label( $args['label'] ?? '' ); ?>
		<h2 class="heading"><?php echo purplerock_heading( $args['heading'] ?? '' ); ?></h2>
		<div class="cases__row">
			<p class="indent"><?php echo esc_html( $args['text'] ?? '' ); ?></p>
			<?php purplerock_component( 'button', array( 'link' => $args['link'] ?? null ) ); ?>
		</div>
	</div>
	<?php if ( $purplerock_cases ) : ?>
		<div class="cases__counter"><?php purplerock_component( 'slider-counter', array( 'total' => count( $purplerock_cases ) ) ); ?></div>
		<?php foreach ( $purplerock_cases as $purplerock_index => $purplerock_case ) : ?>
			<?php
			$purplerock_link  = purplerock_link( purplerock_field( 'case_link', $purplerock_case->ID ) );
			$purplerock_title = get_the_title( $purplerock_case );
			?>
			<article class="case" data-case data-slot="<?php echo $purplerock_index < 3 ? (int) $purplerock_index : 'hidden'; ?>">
				<?php purplerock_image( get_post_thumbnail_id( $purplerock_case ), 'purplerock-large', array( 'alt' => $purplerock_title, 'sizes' => '(max-width: 1023px) 100vw, 48vw' ) ); ?>
				<h3 class="case__title"><?php echo esc_html( $purplerock_title ); ?></h3>
				<?php /* translators: %s: case study title. */ ?>
				<button class="case__select" type="button" data-case-select aria-label="<?php echo esc_attr( sprintf( __( 'Show case study: %s', 'purplerock' ), $purplerock_title ) ); ?>"></button>
				<?php if ( $purplerock_link ) : ?>
					<a class="case__link" <?php echo purplerock_link_attributes( $purplerock_link ); ?> aria-label="<?php echo esc_attr( $purplerock_link['title'] . ': ' . $purplerock_title ); ?>"><?php echo purplerock_icon( 'arrow-outward', true ); ?></a>
				<?php endif; ?>
			</article>
		<?php endforeach; ?>
	<?php endif; ?>
</section>
