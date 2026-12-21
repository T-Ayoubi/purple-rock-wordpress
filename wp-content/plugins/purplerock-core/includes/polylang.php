<?php
/**
 * Polylang integration: makes the content types translatable without
 * asking the site owner to tick boxes in the Polylang settings.
 *
 * @package PurpleRockCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Forces translation on for the content types.
 *
 * @param string[] $post_types  Post types managed by Polylang.
 * @param bool     $is_settings True when Polylang builds its settings screen.
 * @return string[]
 */
function purplerock_core_translate_post_types( array $post_types, bool $is_settings ): array {
	foreach ( array_keys( purplerock_core_post_types() ) as $slug ) {
		if ( $is_settings ) {
			unset( $post_types[ $slug ] );
		} else {
			$post_types[ $slug ] = $slug;
		}
	}

	return $post_types;
}
add_filter( 'pll_get_post_types', 'purplerock_core_translate_post_types', 10, 2 );
