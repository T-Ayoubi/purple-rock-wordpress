<?php
/**
 * Section: testimonials.
 *
 * @package PurpleRock
 */

defined( 'ABSPATH' ) || exit;

$purplerock_testimonials = purplerock_items( 'pr_testimonial' );

if ( ! $purplerock_testimonials ) {
	return;
}
// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG icons.
?>
<section class="testimonials" id="testimonials" data-slider="fade">
	<div class="testimonials__side">
		<h2 class="label"><?php echo esc_html( $args['label'] ?? '' ); ?></h2>
		<div class="testimonials__buttons">
			<button class="testimonials__button" type="button" data-slider-prev aria-label="<?php esc_attr_e( 'Previous testimonial', 'purplerock' ); ?>"><?php echo purplerock_icon( 'arrow-inward', true ); ?></button>
			<button class="testimonials__button" type="button" data-slider-next aria-label="<?php esc_attr_e( 'Next testimonial', 'purplerock' ); ?>"><?php echo purplerock_icon( 'arrow-outward', true ); ?></button>
		</div>
	</div>
	<div class="testimonials__slides" aria-live="polite">
		<?php foreach ( $purplerock_testimonials as $purplerock_index => $purplerock_item ) : ?>
			<figure class="testimonial<?php echo 0 === $purplerock_index ? ' is-active' : ''; ?>" data-slide>
				<div class="testimonial__body">
					<blockquote class="testimonial__quote"><p><?php echo esc_html( (string) purplerock_field( 'testimonial_quote', $purplerock_item->ID ) ); ?></p></blockquote>
					<figcaption class="testimonial__author">
						<?php purplerock_image( purplerock_field( 'testimonial_logo', $purplerock_item->ID ), 'medium', array( 'class' => 'testimonial__logo', 'alt' => '' ) ); ?>
						<span>
							<strong><?php echo esc_html( get_the_title( $purplerock_item ) ); ?></strong>
							<?php echo esc_html( (string) purplerock_field( 'testimonial_person', $purplerock_item->ID ) ); ?>
						</span>
					</figcaption>
				</div>
				<div class="testimonial__media">
					<?php purplerock_image( get_post_thumbnail_id( $purplerock_item ), 'purplerock-card', array( 'sizes' => '(max-width: 767px) 100vw, 26vw' ) ); ?>
				</div>
			</figure>
		<?php endforeach; ?>
	</div>
</section>
