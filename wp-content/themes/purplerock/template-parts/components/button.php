<?php
/**
 * Component: pill button. Arguments: link (ACF link), variant (""|"dark").
 *
 * @package PurpleRock
 */

defined( 'ABSPATH' ) || exit;

$purplerock_link = purplerock_link( $args['link'] ?? null );

if ( ! $purplerock_link ) {
	return;
}
// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- Attributes are escaped in the helper; the icon is static SVG.
?>
<a class="button<?php echo empty( $args['variant'] ) ? '' : ' button--' . esc_attr( $args['variant'] ); ?>" <?php echo purplerock_link_attributes( $purplerock_link ); ?>>
	<span class="button__icon"><?php echo purplerock_icon( 'arrow-outward', true ); ?></span>
	<span class="button__text"><?php echo esc_html( $purplerock_link['title'] ); ?></span>
</a>
