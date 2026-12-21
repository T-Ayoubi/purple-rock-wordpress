<?php
/**
 * Component: slider counter and arrows. Arguments: total (int).
 *
 * @package PurpleRock
 */

defined( 'ABSPATH' ) || exit;

$purplerock_total = (int) ( $args['total'] ?? 0 );
// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG icons.
?>
<div class="slider-bar">
	<?php purplerock_component( 'slider-counter', array( 'total' => $purplerock_total ) ); ?>
	<div class="slider-bar__lines" aria-hidden="true"></div>
	<div class="slider-bar__buttons">
		<button class="slider-button" type="button" data-slider-prev aria-label="<?php esc_attr_e( 'Previous', 'purplerock' ); ?>"><?php echo purplerock_icon( 'chevron-prev', true ); ?></button>
		<button class="slider-button" type="button" data-slider-next aria-label="<?php esc_attr_e( 'Next', 'purplerock' ); ?>"><?php echo purplerock_icon( 'chevron-next', true ); ?></button>
	</div>
</div>
