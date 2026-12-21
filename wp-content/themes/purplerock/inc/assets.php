<?php
/**
 * Styles, scripts and front-end clean-up.
 *
 * @package PurpleRock
 */

defined( 'ABSPATH' ) || exit;

/**
 * Returns a cache-busting version based on the file's modification time.
 *
 * @param string $path Path relative to the theme folder.
 */
function purplerock_asset_version( string $path ): string {
	$file = PURPLEROCK_PATH . $path;

	return is_readable( $file ) ? (string) filemtime( $file ) : wp_get_theme()->get( 'Version' );
}

/**
 * Enqueues the compiled CSS and JavaScript.
 */
function purplerock_enqueue_assets(): void {
	$css = '/assets/css/main.min.css';
	$js  = '/assets/js/main.min.js';

	wp_enqueue_style( 'purplerock', PURPLEROCK_URI . $css, array(), purplerock_asset_version( $css ) );
	wp_enqueue_script(
		'purplerock',
		PURPLEROCK_URI . $js,
		array(),
		purplerock_asset_version( $js ),
		array( 'strategy' => 'defer', 'in_footer' => true )
	);

	// The homepage has no blocks, so the block styles would be dead weight.
	if ( is_page_template( 'page-templates/home.php' ) ) {
		wp_dequeue_style( 'wp-block-library' );
		wp_dequeue_style( 'classic-theme-styles' );
		wp_dequeue_style( 'global-styles' );
	}
}
add_action( 'wp_enqueue_scripts', 'purplerock_enqueue_assets', 20 );

/**
 * Preloads the font used by the first visible text.
 *
 * @param array<int, array<string, string>> $resources Preload resources.
 * @return array<int, array<string, string>>
 */
function purplerock_preload_fonts( array $resources ): array {
	$fonts = is_rtl() ? array( 'ibm-plex-sans-arabic-arabic-600' ) : array( 'outfit-latin-variable' );

	foreach ( $fonts as $font ) {
		$resources[] = array(
			'href'        => PURPLEROCK_URI . '/assets/fonts/' . $font . '.woff2',
			'as'          => 'font',
			'type'        => 'font/woff2',
			'crossorigin' => 'anonymous',
		);
	}

	return $resources;
}
add_filter( 'wp_preload_resources', 'purplerock_preload_fonts' );

/**
 * Marks the document as script-enabled before first paint, so reveal
 * animations never hide content for visitors without JavaScript. The timer
 * shows everything again if the main script fails to load.
 */
function purplerock_js_flag(): void {
	wp_print_inline_script_tag(
		"document.documentElement.classList.add('has-js');"
		. "setTimeout(function(){if(!window.purplerockReady){document.documentElement.classList.remove('has-js');}},5000);"
	);
}
add_action( 'wp_head', 'purplerock_js_flag', 1 );

/**
 * Prints the theme's icon until a site icon is chosen in the Customizer.
 */
function purplerock_favicon(): void {
	if ( ! has_site_icon() ) {
		printf( '<link rel="icon" href="%s" type="image/svg+xml">' . "\n", esc_url( PURPLEROCK_URI . '/assets/images/favicon.svg' ) );
	}
}
add_action( 'wp_head', 'purplerock_favicon' );

/**
 * Removes emoji scripts and the version tag, which this site does not need.
 */
function purplerock_clean_head(): void {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_enqueue_scripts', 'wp_enqueue_emoji_styles' );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'wp_head', 'wp_generator' );
}
add_action( 'init', 'purplerock_clean_head' );
