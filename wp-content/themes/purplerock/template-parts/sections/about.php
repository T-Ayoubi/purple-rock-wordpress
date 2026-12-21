<?php
/**
 * Section: who we are.
 *
 * @package PurpleRock
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="about" id="about">
	<div class="grid">
		<div class="about__media" data-reveal="image">
			<?php purplerock_image( $args['image'] ?? 0, 'purplerock-large', array( 'alt' => $args['image_alt'] ?? '', 'sizes' => '(max-width: 1023px) 100vw, 48vw' ) ); ?>
		</div>
		<div class="about__intro" data-reveal>
			<?php purplerock_label( $args['label'] ?? '' ); ?>
			<h2 class="heading"><?php echo purplerock_heading( $args['heading'] ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper. ?></h2>
			<?php purplerock_component( 'button', array( 'link' => $args['link'] ?? null ) ); ?>
		</div>
		<div class="about__text rich-text"><?php echo wp_kses_post( $args['text'] ?? '' ); ?></div>
		<div class="about__links">
			<div class="about__lines" aria-hidden="true"></div>
			<?php purplerock_component( 'link-rows', array( 'links' => array( $args['link_1'] ?? null, $args['link_2'] ?? null ) ) ); ?>
		</div>
	</div>
</section>
