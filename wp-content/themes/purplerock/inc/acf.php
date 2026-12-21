<?php
/**
 * Advanced Custom Fields integration.
 *
 * Field groups are stored as JSON in acf-json/, which ACF loads and saves by
 * default, so they are versioned with the theme.
 *
 * @package PurpleRock
 */

defined( 'ABSPATH' ) || exit;

/**
 * Returns the ID of the homepage in the current language.
 */
function purplerock_home_id(): int {
	$home_id = (int) get_option( 'page_on_front' );

	if ( function_exists( 'pll_get_post' ) ) {
		$home_id = (int) ( pll_get_post( $home_id ) ?: $home_id );
	}

	return $home_id;
}

/**
 * Returns one homepage section as an array. Works on every page, because the
 * header and footer also use homepage fields.
 *
 * @param string $name Name of the ACF group field, e.g. "hero".
 * @return array<string, mixed>
 */
function purplerock_section( string $name ): array {
	if ( ! function_exists( 'get_field' ) ) {
		return array();
	}

	$fields = get_field( $name, is_page_template( 'page-templates/home.php' ) ? get_queried_object_id() : purplerock_home_id() );

	return is_array( $fields ) ? $fields : array();
}

/**
 * Returns a field of a single post, or an empty string without ACF.
 *
 * @param string $name    Field name.
 * @param int    $post_id Post ID.
 * @return mixed
 */
function purplerock_field( string $name, int $post_id ) {
	return function_exists( 'get_field' ) ? get_field( $name, $post_id ) : '';
}

/**
 * Tells administrators when a required plugin is missing.
 */
function purplerock_required_plugins_notice(): void {
	if ( ! current_user_can( 'activate_plugins' ) ) {
		return;
	}

	$missing = array_keys(
		array_filter(
			array(
				'Advanced Custom Fields' => ! function_exists( 'get_field' ),
				'Purple Rock Core'       => ! defined( 'PURPLEROCK_CORE_VERSION' ),
				'Polylang'               => ! function_exists( 'pll_the_languages' ),
			)
		)
	);

	if ( $missing ) {
		printf(
			'<div class="notice notice-warning"><p>%s</p></div>',
			/* translators: %s: comma-separated plugin names. */
			esc_html( sprintf( __( 'The Purple Rock theme needs these plugins to be active: %s.', 'purplerock' ), implode( ', ', $missing ) ) )
		);
	}
}
add_action( 'admin_notices', 'purplerock_required_plugins_notice' );
