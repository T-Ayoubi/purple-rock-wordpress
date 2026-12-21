<?php
/**
 * Plugin Name:       Purple Rock Core
 * Description:       Registers the content types used by the Purple Rock website. Kept outside the theme so content survives a theme change.
 * Version:           1.0.0
 * Requires at least: 6.5
 * Requires PHP:      8.0
 * Author:            Taha Ayoubi
 * License:           GPL-2.0-or-later
 * Text Domain:       purplerock-core
 *
 * @package PurpleRockCore
 */

defined( 'ABSPATH' ) || exit;

define( 'PURPLEROCK_CORE_VERSION', '1.0.0' );
define( 'PURPLEROCK_CORE_PATH', plugin_dir_path( __FILE__ ) );

require_once PURPLEROCK_CORE_PATH . 'includes/post-types.php';
require_once PURPLEROCK_CORE_PATH . 'includes/polylang.php';
