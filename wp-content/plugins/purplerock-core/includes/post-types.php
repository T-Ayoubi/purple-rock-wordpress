<?php
/**
 * Custom post types.
 *
 * None of them has a public single page: they only feed the homepage sections.
 *
 * @package PurpleRockCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Post type definitions, keyed by slug.
 *
 * @return array<string, array{singular: string, plural: string, icon: string, supports: string[]}>
 */
function purplerock_core_post_types(): array {
	return array(
		'pr_service'     => array(
			'singular' => __( 'Service', 'purplerock-core' ),
			'plural'   => __( 'Services', 'purplerock-core' ),
			'icon'     => 'dashicons-shield',
			'supports' => array( 'title', 'thumbnail', 'page-attributes' ),
		),
		'pr_team'        => array(
			'singular' => __( 'Team member', 'purplerock-core' ),
			'plural'   => __( 'Team', 'purplerock-core' ),
			'icon'     => 'dashicons-groups',
			'supports' => array( 'title', 'thumbnail', 'page-attributes' ),
		),
		'pr_case_study'  => array(
			'singular' => __( 'Case study', 'purplerock-core' ),
			'plural'   => __( 'Case studies', 'purplerock-core' ),
			'icon'     => 'dashicons-portfolio',
			'supports' => array( 'title', 'thumbnail', 'page-attributes' ),
		),
		'pr_testimonial' => array(
			'singular' => __( 'Testimonial', 'purplerock-core' ),
			'plural'   => __( 'Testimonials', 'purplerock-core' ),
			'icon'     => 'dashicons-format-quote',
			'supports' => array( 'title', 'thumbnail', 'page-attributes' ),
		),
		'pr_client'      => array(
			'singular' => __( 'Client', 'purplerock-core' ),
			'plural'   => __( 'Clients', 'purplerock-core' ),
			'icon'     => 'dashicons-businessperson',
			'supports' => array( 'title', 'thumbnail', 'page-attributes' ),
		),
	);
}

/**
 * Registers every post type.
 */
function purplerock_core_register_post_types(): void {
	$position = 21;

	foreach ( purplerock_core_post_types() as $slug => $type ) {
		register_post_type(
			$slug,
			array(
				'labels'              => array(
					'name'          => $type['plural'],
					'singular_name' => $type['singular'],
					/* translators: %s: content type name, e.g. "Service". */
					'add_new_item'  => sprintf( __( 'Add new: %s', 'purplerock-core' ), $type['singular'] ),
					/* translators: %s: content type name, e.g. "Service". */
					'edit_item'     => sprintf( __( 'Edit: %s', 'purplerock-core' ), $type['singular'] ),
					/* translators: %s: content type name in plural, e.g. "Services". */
					'all_items'     => sprintf( __( 'All: %s', 'purplerock-core' ), $type['plural'] ),
				),
				'public'              => false,
				'show_ui'             => true,
				'show_in_rest'        => false,
				'exclude_from_search' => true,
				'has_archive'         => false,
				'rewrite'             => false,
				'menu_icon'           => $type['icon'],
				'menu_position'       => $position++,
				'supports'            => $type['supports'],
			)
		);
	}
}
add_action( 'init', 'purplerock_core_register_post_types' );

/**
 * Lists the content types in the order set by the editor ("Order" field).
 *
 * @param WP_Query $query Current query.
 */
function purplerock_core_admin_order( WP_Query $query ): void {
	if ( ! is_admin() || ! $query->is_main_query() || $query->get( 'orderby' ) ) {
		return;
	}

	if ( array_key_exists( (string) $query->get( 'post_type' ), purplerock_core_post_types() ) ) {
		$query->set( 'orderby', array( 'menu_order' => 'ASC', 'date' => 'ASC' ) );
	}
}
add_action( 'pre_get_posts', 'purplerock_core_admin_order' );
