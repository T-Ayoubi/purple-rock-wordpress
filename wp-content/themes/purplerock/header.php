<?php
/**
 * Site header.
 *
 * @package PurpleRock
 */

defined( 'ABSPATH' ) || exit;

$purplerock_header = purplerock_section( 'header' );
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main"><?php esc_html_e( 'Skip to content', 'purplerock' ); ?></a>

<header class="site-header" data-header>
	<div class="site-header__inner">
		<?php purplerock_component( 'logo' ); ?>

		<button class="menu-toggle" type="button" aria-expanded="false" aria-controls="site-menu" data-menu-toggle>
			<span class="screen-reader-text"><?php esc_html_e( 'Menu', 'purplerock' ); ?></span>
			<span class="menu-toggle__bars" aria-hidden="true"></span>
		</button>

		<div class="site-menu" id="site-menu" data-menu>
			<nav class="site-menu__nav" aria-label="<?php esc_attr_e( 'Main', 'purplerock' ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'site-menu__list',
						'depth'          => 1,
						'fallback_cb'    => false,
					)
				);
				?>
			</nav>
			<div class="site-menu__actions">
				<?php
				purplerock_language_switcher();
				purplerock_component( 'button', array( 'link' => $purplerock_header['link'] ?? null, 'variant' => 'dark' ) );
				?>
			</div>
		</div>
	</div>
</header>

<main id="main" class="site-main">
