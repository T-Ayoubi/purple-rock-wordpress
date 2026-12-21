<?php
/**
 * Section: services slider. The active card is twice as wide.
 *
 * @package PurpleRock
 */

defined( 'ABSPATH' ) || exit;

$purplerock_services = purplerock_items( 'pr_service' );

if ( ! $purplerock_services ) {
	return;
}
?>
<section class="services" id="services" aria-labelledby="services-title">
	<h2 class="screen-reader-text" id="services-title"><?php echo esc_html( $args['heading'] ?? __( 'Services', 'purplerock' ) ); ?></h2>
	<div class="slider slider--grow" data-slider="grow">
		<div class="slider__viewport">
			<ul class="slider__track">
				<?php foreach ( $purplerock_services as $purplerock_index => $purplerock_service ) : ?>
					<?php $purplerock_link = purplerock_link( purplerock_field( 'service_link', $purplerock_service->ID ) ); ?>
					<li class="service-card slider__slide<?php echo 0 === $purplerock_index ? ' is-active' : ''; ?>" data-slide>
						<div class="service-card__head">
							<span class="service-card__number" aria-hidden="true"><?php echo (int) $purplerock_index + 1; ?></span>
							<h3 class="service-card__title"><?php echo esc_html( get_the_title( $purplerock_service ) ); ?></h3>
							<p class="service-card__text"><?php echo esc_html( (string) purplerock_field( 'service_text', $purplerock_service->ID ) ); ?></p>
						</div>
						<div class="service-card__media">
							<?php purplerock_image( get_post_thumbnail_id( $purplerock_service ), 'purplerock-large', array( 'alt' => get_the_title( $purplerock_service ), 'sizes' => '(max-width: 767px) 85vw, 50vw' ) ); ?>
							<?php if ( $purplerock_link ) : ?>
								<a class="service-card__link" <?php echo purplerock_link_attributes( $purplerock_link ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper. ?> aria-label="<?php echo esc_attr( $purplerock_link['title'] . ': ' . get_the_title( $purplerock_service ) ); ?>">
									<?php echo purplerock_icon( 'arrow-outward', true ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG. ?>
								</a>
							<?php endif; ?>
						</div>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
		<?php purplerock_component( 'slider-bar', array( 'total' => count( $purplerock_services ) ) ); ?>
	</div>
</section>
