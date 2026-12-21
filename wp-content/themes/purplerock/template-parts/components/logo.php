<?php
/**
 * Component: site logo. Uses the logo set in the Customizer, or the bundled one.
 *
 * @package PurpleRock
 */

defined( 'ABSPATH' ) || exit;
?>
<a class="logo" href="<?php echo esc_url( function_exists( 'pll_home_url' ) ? pll_home_url() : home_url( '/' ) ); ?>" rel="home">
	<?php if ( has_custom_logo() ) : ?>
		<?php purplerock_image( get_theme_mod( 'custom_logo' ), 'full', array( 'class' => 'logo__image', 'loading' => 'eager', 'alt' => get_bloginfo( 'name' ) ) ); ?>
	<?php else : ?>
		<img class="logo__image" src="<?php echo esc_url( PURPLEROCK_URI . '/assets/images/logo.svg' ); ?>" width="283" height="49" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
	<?php endif; ?>
</a>
