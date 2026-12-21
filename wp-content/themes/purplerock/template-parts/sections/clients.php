<?php
/**
 * Section: clients.
 *
 * @package PurpleRock
 */

defined( 'ABSPATH' ) || exit;

$purplerock_clients = purplerock_items( 'pr_client' );
// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helpers.
?>
<section class="clients" id="clients">
	<div class="grid clients__top">
		<div class="clients__title" data-reveal>
			<?php purplerock_label( $args['label'] ?? '' ); ?>
			<h2 class="heading"><?php echo purplerock_heading( $args['heading'] ?? '' ); ?></h2>
		</div>
		<div class="clients__bars" data-reveal="bars">
			<?php foreach ( array( 1, 2, 3, 4 ) as $purplerock_i ) : ?>
				<div class="clients__bar clients__bar--<?php echo (int) $purplerock_i; ?>">
					<?php purplerock_image( $args[ 'face_' . $purplerock_i ] ?? 0, 'medium', array( 'alt' => '' ) ); ?>
				</div>
			<?php endforeach; ?>
		</div>
		<div class="clients__text" data-reveal>
			<?php echo purplerock_icon( 'asterisk' ); ?>
			<p><?php echo esc_html( $args['text'] ?? '' ); ?></p>
			<?php purplerock_component( 'button', array( 'link' => $args['link'] ?? null ) ); ?>
		</div>
	</div>
	<?php if ( $purplerock_clients ) : ?>
		<ul class="clients__logos">
			<?php foreach ( $purplerock_clients as $purplerock_client ) : ?>
				<li><?php purplerock_image( get_post_thumbnail_id( $purplerock_client ), 'medium', array( 'alt' => get_the_title( $purplerock_client ) ) ); ?></li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>
</section>
