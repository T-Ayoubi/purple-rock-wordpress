<?php
/**
 * Template Name: Homepage
 *
 * Each section is one file in template-parts/sections and one ACF group.
 *
 * @package PurpleRock
 */

defined( 'ABSPATH' ) || exit;

get_header();

$purplerock_sections = array(
	'hero',
	'intro',
	'services',
	'about',
	'team',
	'case-studies',
	'testimonials',
	'clients',
	'stats',
	'story',
	'certification',
	'news',
	'contact',
);

foreach ( $purplerock_sections as $purplerock_name ) {
	get_template_part(
		'template-parts/sections/' . $purplerock_name,
		null,
		purplerock_section( str_replace( '-', '_', $purplerock_name ) )
	);
}

get_footer();
