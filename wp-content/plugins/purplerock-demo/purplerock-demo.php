<?php
/**
 * Plugin Name:       Purple Rock Demo Content
 * Description:       Imports the homepage content, images and menus in English and Arabic. Run it once from Tools > Purple Rock demo, then delete the plugin.
 * Version:           1.0.0
 * Requires at least: 6.4
 * Requires PHP:      8.0
 * Requires Plugins:  advanced-custom-fields, polylang, purplerock-core
 * License:           GPL-2.0-or-later
 * Text Domain:       purplerock-demo
 *
 * @package PurpleRockDemo
 */

defined( 'ABSPATH' ) || exit;

if ( ! is_admin() ) {
	return;
}

require_once __DIR__ . '/includes/class-purplerock-demo-importer.php';
require_once __DIR__ . '/includes/admin-page.php';
