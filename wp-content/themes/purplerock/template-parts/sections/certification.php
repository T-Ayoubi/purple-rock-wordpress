<?php
/**
 * Section: certifications.
 *
 * @package PurpleRock
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="certification" id="certification">
	<div class="certification__title" data-reveal>
		<?php purplerock_label( $args['label'] ?? '' ); ?>
		<h2 class="heading"><?php echo purplerock_heading( $args['heading'] ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper. ?></h2>
	</div>
	<?php foreach ( array( 'item_1', 'item_2' ) as $purplerock_key ) : ?>
		<?php if ( ! empty( $args[ $purplerock_key ]['caption'] ) ) : ?>
			<figure class="certification__item">
				<?php purplerock_image( $args[ $purplerock_key ]['logo'] ?? 0, 'medium_large', array( 'alt' => '' ) ); ?>
				<figcaption><?php echo esc_html( $args[ $purplerock_key ]['caption'] ); ?></figcaption>
			</figure>
		<?php endif; ?>
	<?php endforeach; ?>
</section>
