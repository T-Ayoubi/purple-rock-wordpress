<?php
/**
 * Section: latest news. Shows normal WordPress posts.
 *
 * @package PurpleRock
 */

defined( 'ABSPATH' ) || exit;

$purplerock_news = purplerock_items( 'post', 5 );

if ( ! $purplerock_news ) {
	return;
}
?>
<section class="news" id="insights">
	<div class="news__title">
		<?php purplerock_label( $args['label'] ?? '' ); ?>
		<h2 class="heading"><?php echo purplerock_heading( $args['heading'] ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper. ?></h2>
	</div>
	<div class="news__slider slider" data-slider="track">
		<div class="slider__viewport">
			<ul class="slider__track">
				<?php foreach ( $purplerock_news as $purplerock_post ) : ?>
					<?php $purplerock_categories = get_the_category( $purplerock_post->ID ); ?>
					<li class="news-card slider__slide" data-slide>
						<h3 class="news-card__title"><a href="<?php echo esc_url( get_permalink( $purplerock_post ) ); ?>"><?php echo esc_html( get_the_title( $purplerock_post ) ); ?></a></h3>
						<?php echo purplerock_icon( 'arrow-outward', true ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG. ?>
						<p class="news-card__text"><?php echo esc_html( get_the_excerpt( $purplerock_post ) ); ?></p>
						<?php if ( $purplerock_categories ) : ?>
							<span class="news-card__tag"><?php echo esc_html( $purplerock_categories[0]->name ); ?></span>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
		<?php purplerock_component( 'slider-bar', array( 'total' => count( $purplerock_news ) ) ); ?>
	</div>
</section>
