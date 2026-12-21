<?php
/**
 * Component: slider counter, e.g. "01 / 07". Arguments: total (int).
 *
 * @package PurpleRock
 */

defined( 'ABSPATH' ) || exit;
?>
<p class="slider-counter" aria-live="polite" aria-atomic="true" dir="ltr">
	<span data-slider-current>01</span> / <?php echo esc_html( sprintf( '%02d', (int) ( $args['total'] ?? 0 ) ) ); ?>
</p>
