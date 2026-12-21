<?php
/**
 * Section: intro band.
 *
 * @package PurpleRock
 */

defined( 'ABSPATH' ) || exit;

$purplerock_link = purplerock_link( $args['link'] ?? null );
// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helpers.
?>
<section class="intro" id="intro">
	<div class="grid">
		<?php purplerock_label( $args['label'] ?? '', 'intro__label' ); ?>
		<div class="intro__body" data-reveal>
			<h2 class="heading"><?php echo purplerock_heading( $args['heading'] ?? '' ); ?></h2>
			<p class="intro__text indent"><?php echo esc_html( $args['text'] ?? '' ); ?></p>
		</div>
		<?php if ( $purplerock_link ) : ?>
			<a class="circle-link" <?php echo purplerock_link_attributes( $purplerock_link ); ?>>
				<span><?php echo esc_html( $purplerock_link['title'] ); ?></span>
				<?php echo purplerock_icon( 'arrow-outward', true ); ?>
			</a>
		<?php endif; ?>
		<div class="intro__lines" aria-hidden="true"></div>
	</div>
</section>
