<?php
/**
 * Section: our story.
 *
 * @package PurpleRock
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="story" id="story">
	<div class="grid">
		<div class="story__title" data-reveal>
			<?php purplerock_label( $args['label'] ?? '' ); ?>
			<h2 class="heading"><?php echo purplerock_heading( $args['heading'] ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper. ?></h2>
		</div>
		<div class="story__text rich-text rich-text--indent"><?php echo wp_kses_post( $args['text'] ?? '' ); ?></div>
		<div class="story__links"><?php purplerock_component( 'link-rows', array( 'links' => array( $args['link_1'] ?? null, $args['link_2'] ?? null ) ) ); ?></div>
		<div class="story__media" data-reveal="image">
			<?php purplerock_image( $args['image'] ?? 0, 'purplerock-large', array( 'alt' => $args['image_alt'] ?? '', 'sizes' => '(max-width: 1023px) 100vw, 48vw' ) ); ?>
		</div>
	</div>
</section>
