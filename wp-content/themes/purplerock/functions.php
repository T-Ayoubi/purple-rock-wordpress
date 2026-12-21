<?php
/**
 * Theme bootstrap. Each file in inc/ covers one concern.
 *
 * @package PurpleRock
 */

defined( 'ABSPATH' ) || exit;

define( 'PURPLEROCK_PATH', get_template_directory() );
define( 'PURPLEROCK_URI', get_template_directory_uri() );

require_once PURPLEROCK_PATH . '/inc/setup.php';
require_once PURPLEROCK_PATH . '/inc/assets.php';
require_once PURPLEROCK_PATH . '/inc/acf.php';
require_once PURPLEROCK_PATH . '/inc/icons.php';
require_once PURPLEROCK_PATH . '/inc/template-helpers.php';
require_once PURPLEROCK_PATH . '/inc/language.php';
require_once PURPLEROCK_PATH . '/inc/navigation.php';
