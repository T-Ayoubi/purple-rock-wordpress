<?php
/**
 * Section: team slider. Loops, with the active person enlarged.
 *
 * @package PurpleRock
 */

defined( 'ABSPATH' ) || exit;

$purplerock_team = purplerock_items( 'pr_team' );
// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helpers.
?>
<section class="team" id="team">
	<div class="grid team__head" data-reveal>
		<?php purplerock_label( $args['label'] ?? '' ); ?>
		<h2 class="heading team__title"><?php echo purplerock_heading( $args['heading'] ?? '' ); ?></h2>
		<?php purplerock_component( 'button', array( 'link' => $args['link'] ?? null ) ); ?>
	</div>
	<?php if ( $purplerock_team ) : ?>
		<div class="team__slider" data-slider="loop">
			<ul class="team__track">
				<?php foreach ( $purplerock_team as $purplerock_index => $purplerock_person ) : ?>
					<li class="team-card<?php echo 0 === $purplerock_index ? ' is-active' : ''; ?>" data-slide>
						<div class="team-card__photo">
							<?php purplerock_image( get_post_thumbnail_id( $purplerock_person ), 'purplerock-card', array( 'alt' => get_the_title( $purplerock_person ), 'sizes' => '(max-width: 767px) 80vw, 28vw' ) ); ?>
						</div>
						<div class="team-card__caption">
							<h3 class="team-card__name"><?php echo esc_html( get_the_title( $purplerock_person ) ); ?></h3>
							<p class="team-card__role"><?php echo esc_html( (string) purplerock_field( 'team_role', $purplerock_person->ID ) ); ?></p>
						</div>
					</li>
				<?php endforeach; ?>
			</ul>
			<button class="team__button team__button--prev" type="button" data-slider-prev aria-label="<?php esc_attr_e( 'Previous person', 'purplerock' ); ?>"><?php echo purplerock_icon( 'arrow-inward', true ); ?></button>
			<button class="team__button team__button--next" type="button" data-slider-next aria-label="<?php esc_attr_e( 'Next person', 'purplerock' ); ?>"><?php echo purplerock_icon( 'arrow-outward', true ); ?></button>
		</div>
	<?php endif; ?>
</section>
