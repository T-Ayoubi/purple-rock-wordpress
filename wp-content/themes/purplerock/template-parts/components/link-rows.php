<?php
/**
 * Component: list of large text links with an arrow. Arguments: links (array of ACF links).
 *
 * @package PurpleRock
 */

defined( 'ABSPATH' ) || exit;

$purplerock_links = array_filter( array_map( 'purplerock_link', $args['links'] ?? array() ) );

if ( ! $purplerock_links ) {
	return;
}
// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- Attributes are escaped in the helper; the icon is static SVG.
?>
<ul class="link-rows">
	<?php foreach ( $purplerock_links as $purplerock_link ) : ?>
		<li>
			<a class="link-row" <?php echo purplerock_link_attributes( $purplerock_link ); ?>>
				<span class="link-row__text"><?php echo esc_html( $purplerock_link['title'] ); ?></span>
				<?php echo purplerock_icon( 'arrow-outward', true ); ?>
			</a>
		</li>
	<?php endforeach; ?>
</ul>
