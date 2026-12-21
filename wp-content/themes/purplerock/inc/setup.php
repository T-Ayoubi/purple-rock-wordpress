<?php
/**
 * Theme supports, menus and image sizes.
 *
 * @package PurpleRock
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registers theme features.
 */
function purplerock_setup(): void {
	load_theme_textdomain( 'purplerock', PURPLEROCK_PATH . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'custom-logo', array( 'flex-width' => true, 'flex-height' => true ) );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );

	register_nav_menus(
		array(
			'primary' => __( 'Header menu', 'purplerock' ),
			'footer'  => __( 'Footer columns (top level = column title)', 'purplerock' ),
			'legal'   => __( 'Footer legal links', 'purplerock' ),
		)
	);

	add_image_size( 'purplerock-card', 900, 0, false );
	add_image_size( 'purplerock-large', 1800, 0, false );
}
add_action( 'after_setup_theme', 'purplerock_setup' );

/**
 * Uses the simple editor for the homepage: all of its content is in ACF fields.
 *
 * @param bool    $use_block_editor Whether to use the block editor.
 * @param WP_Post $post             Post being edited.
 */
function purplerock_disable_block_editor( bool $use_block_editor, WP_Post $post ): bool {
	return 'page-templates/home.php' === get_page_template_slug( $post ) ? false : $use_block_editor;
}
add_filter( 'use_block_editor_for_post', 'purplerock_disable_block_editor', 10, 2 );
