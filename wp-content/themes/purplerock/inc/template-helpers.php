<?php
/**
 * Small output helpers used by the templates. All of them escape their output.
 *
 * @package PurpleRock
 */

defined( 'ABSPATH' ) || exit;

/**
 * Formats a heading. Words between asterisks get the brand colour, so an
 * editor can write: Since 2012, *Purple Rock* has served clients.
 *
 * @param string $text Raw field value.
 */
function purplerock_heading( string $text ): string {
	$html = nl2br( esc_html( trim( $text ) ), false );

	return (string) preg_replace( '/\*(.+?)\*/su', '<span class="accent">$1</span>', $html );
}

/**
 * Formats a hero title line. A letter in braces, like SEC{U}RITY, is covered
 * by a gradient pill; empty braces {} place a pill between words. The letter
 * stays in the markup, so the heading reads correctly for screen readers and
 * search engines.
 *
 * @param string $text  Raw field value.
 * @param string $pill  Ready-made pill markup.
 */
function purplerock_hero_line( string $text, string $pill ): string {
	$parts = preg_split( '/\{(.?)\}/u', $text, 2, PREG_SPLIT_DELIM_CAPTURE );

	if ( ! is_array( $parts ) || 3 !== count( $parts ) ) {
		return esc_html( $text );
	}

	return sprintf(
		'%1$s<span class="hero__slot%2$s">%3$s%4$s</span>%5$s',
		esc_html( $parts[0] ),
		'' === $parts[1] ? ' hero__slot--empty' : '',
		esc_html( $parts[1] ),
		$pill,
		esc_html( $parts[2] )
	);
}

/**
 * Prints an image from the media library with srcset, or nothing when empty.
 *
 * @param mixed                 $image Attachment ID (ACF return format "id").
 * @param string                $size  Image size.
 * @param array<string, string> $attr  Extra attributes.
 */
function purplerock_image( $image, string $size = 'purplerock-card', array $attr = array() ): void {
	$image_id = is_array( $image ) ? (int) ( $image['ID'] ?? 0 ) : (int) $image;

	if ( $image_id ) {
		echo wp_get_attachment_image( $image_id, $size, false, $attr ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by core.
	}
}

/**
 * Checks and normalises an ACF link value.
 *
 * @param mixed $link ACF link array.
 * @return array{url: string, title: string, target: string}|null
 */
function purplerock_link( $link ): ?array {
	if ( ! is_array( $link ) || empty( $link['url'] ) || empty( $link['title'] ) ) {
		return null;
	}

	return array(
		'url'    => (string) $link['url'],
		'title'  => (string) $link['title'],
		'target' => empty( $link['target'] ) ? '' : '_blank',
	);
}

/**
 * Returns the href, target and rel attributes of a link.
 *
 * @param array{url: string, title: string, target: string} $link Normalised link.
 */
function purplerock_link_attributes( array $link ): string {
	return sprintf( 'href="%s"', esc_url( $link['url'] ) ) . ( $link['target'] ? ' target="_blank" rel="noopener"' : '' );
}

/**
 * Prints a component from template-parts/components.
 *
 * @param string               $name Component name.
 * @param array<string, mixed> $args Component arguments.
 */
function purplerock_component( string $name, array $args = array() ): void {
	get_template_part( 'template-parts/components/' . $name, null, $args );
}

/**
 * Prints the small uppercase section label.
 *
 * @param mixed  $text  Label text.
 * @param string $class Extra class.
 */
function purplerock_label( $text, string $class = '' ): void {
	if ( $text ) {
		printf( '<p class="label %s">%s</p>', esc_attr( $class ), esc_html( (string) $text ) );
	}
}

/**
 * Returns the published items of a content type, in the editor's order.
 * Polylang limits the query to the current language.
 *
 * @param string $post_type Post type.
 * @param int    $limit     Maximum number of items.
 * @return WP_Post[]
 */
function purplerock_items( string $post_type, int $limit = 20 ): array {
	$is_post = 'post' === $post_type;

	$query = new WP_Query(
		array(
			'post_type'           => $post_type,
			'post_status'         => 'publish',
			'posts_per_page'      => $limit,
			'orderby'             => $is_post ? array( 'date' => 'DESC' ) : array( 'menu_order' => 'ASC', 'date' => 'ASC' ),
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		)
	);

	return $query->posts;
}
