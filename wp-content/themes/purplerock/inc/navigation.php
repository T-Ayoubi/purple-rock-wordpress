<?php
/**
 * Footer navigation output.
 *
 * @package PurpleRock
 */

defined( 'ABSPATH' ) || exit;

/**
 * Returns the footer menu as columns: each top-level item is a column title
 * and its children are the links below it.
 *
 * @return array<int, array{item: WP_Post, children: WP_Post[]}>
 */
function purplerock_footer_columns(): array {
	$locations = get_nav_menu_locations();
	$items     = empty( $locations['footer'] ) ? array() : wp_get_nav_menu_items( $locations['footer'] );
	$columns   = array();

	foreach ( $items ?: array() as $item ) {
		$parent = (int) $item->menu_item_parent;

		if ( 0 === $parent ) {
			$columns[ $item->ID ] = array( 'item' => $item, 'children' => array() );
		} elseif ( isset( $columns[ $parent ] ) ) {
			$columns[ $parent ]['children'][] = $item;
		}
	}

	return array_values( $columns );
}
