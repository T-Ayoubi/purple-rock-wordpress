<?php
/**
 * Section: get in touch.
 *
 * @package PurpleRock
 */

defined( 'ABSPATH' ) || exit;

$purplerock_phone  = (string) ( $args['phone'] ?? '' );
$purplerock_email  = (string) ( $args['email'] ?? '' );
$purplerock_social = array_filter( array_map( 'purplerock_link', array( $args['social_1'] ?? null, $args['social_2'] ?? null ) ) );
?>
<section class="contact" id="contact">
	<div class="contact__title" data-reveal>
		<?php purplerock_label( $args['label'] ?? '' ); ?>
		<h2 class="heading"><?php echo purplerock_heading( $args['heading'] ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper. ?></h2>
		<?php purplerock_component( 'button', array( 'link' => $args['link'] ?? null ) ); ?>
	</div>
	<div class="contact__details">
		<div class="contact__block">
			<?php purplerock_label( $args['contact_label'] ?? '' ); ?>
			<?php if ( $purplerock_email ) : ?>
				<a class="contact__line" dir="ltr" href="<?php echo esc_url( 'mailto:' . antispambot( $purplerock_email ) ); ?>"><?php echo esc_html( antispambot( $purplerock_email ) ); ?></a>
			<?php endif; ?>
			<?php if ( $purplerock_phone ) : ?>
				<a class="contact__line" dir="ltr" href="<?php echo esc_url( 'tel:' . preg_replace( '/[^0-9+]/', '', $purplerock_phone ) ); ?>"><?php echo esc_html( $purplerock_phone ); ?></a>
			<?php endif; ?>
		</div>
		<?php if ( $purplerock_social ) : ?>
			<div class="contact__block">
				<?php purplerock_label( $args['social_label'] ?? '' ); ?>
				<ul class="contact__social">
					<?php foreach ( $purplerock_social as $purplerock_link ) : ?>
						<li><a <?php echo purplerock_link_attributes( $purplerock_link ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper. ?>><?php echo esc_html( $purplerock_link['title'] ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endif; ?>
	</div>
</section>
