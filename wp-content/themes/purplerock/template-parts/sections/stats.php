<?php
/**
 * Section: statistics.
 *
 * @package PurpleRock
 */

defined( 'ABSPATH' ) || exit;

$purplerock_stats = array_filter(
	array( $args['stat_1'] ?? null, $args['stat_2'] ?? null, $args['stat_3'] ?? null, $args['stat_4'] ?? null ),
	static fn( $stat ): bool => is_array( $stat ) && ! empty( $stat['number'] )
);

if ( ! $purplerock_stats ) {
	return;
}
?>
<section class="stats" aria-labelledby="stats-title">
	<h2 class="screen-reader-text" id="stats-title"><?php echo esc_html( $args['heading'] ?? __( 'Purple Rock in numbers', 'purplerock' ) ); ?></h2>
	<ul class="stats__list" data-reveal="stats">
		<?php foreach ( array_values( $purplerock_stats ) as $purplerock_index => $purplerock_stat ) : ?>
			<li class="stat stat--<?php echo (int) $purplerock_index + 1; ?>">
				<div class="stat__media"><?php purplerock_image( $purplerock_stat['image'] ?? 0, 'purplerock-card', array( 'alt' => '', 'sizes' => '(max-width: 767px) 50vw, 25vw' ) ); ?></div>
				<p class="stat__text">
					<span class="stat__number" dir="ltr"><span data-count="<?php echo (int) $purplerock_stat['number']; ?>"><?php echo (int) $purplerock_stat['number']; ?></span><?php echo esc_html( $purplerock_stat['suffix'] ?? '' ); ?></span>
					<span class="stat__label"><?php echo esc_html( $purplerock_stat['label'] ?? '' ); ?></span>
				</p>
			</li>
		<?php endforeach; ?>
	</ul>
</section>
