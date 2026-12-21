<?php
/**
 * Site footer.
 *
 * @package PurpleRock
 */

defined( 'ABSPATH' ) || exit;

$purplerock_footer = purplerock_section( 'footer' );
?>
</main>

<footer class="site-footer">
	<div class="site-footer__main">
		<div class="site-footer__brand">
			<?php purplerock_component( 'logo' ); ?>
			<?php foreach ( array( 'address_1', 'address_2' ) as $purplerock_key ) : ?>
				<?php if ( ! empty( $purplerock_footer[ $purplerock_key ]['text'] ) ) : ?>
					<address class="site-footer__address">
						<strong><?php echo esc_html( $purplerock_footer[ $purplerock_key ]['title'] ); ?></strong>
						<?php echo nl2br( esc_html( $purplerock_footer[ $purplerock_key ]['text'] ) ); ?>
					</address>
				<?php endif; ?>
			<?php endforeach; ?>
		</div>

		<nav class="site-footer__nav" aria-label="<?php esc_attr_e( 'Footer', 'purplerock' ); ?>">
			<?php foreach ( purplerock_footer_columns() as $purplerock_column ) : ?>
				<div class="footer-column<?php echo $purplerock_column['children'] ? '' : ' footer-column--short'; ?>">
					<a class="footer-column__title" href="<?php echo esc_url( $purplerock_column['item']->url ); ?>"><?php echo esc_html( $purplerock_column['item']->title ); ?></a>
					<?php if ( $purplerock_column['children'] ) : ?>
						<ul class="footer-column__list">
							<?php foreach ( $purplerock_column['children'] as $purplerock_child ) : ?>
								<li><a href="<?php echo esc_url( $purplerock_child->url ); ?>"><?php echo esc_html( $purplerock_child->title ); ?></a></li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>

			<?php if ( ! empty( $purplerock_footer['contact_text'] ) ) : ?>
				<div class="footer-column footer-column--contact">
					<p class="footer-column__title"><?php echo esc_html( $purplerock_footer['contact_title'] ?? '' ); ?></p>
					<div class="footer-column__text"><?php echo wp_kses_post( $purplerock_footer['contact_text'] ); ?></div>
				</div>
			<?php endif; ?>
		</nav>
	</div>

	<div class="site-footer__bottom">
		<p class="site-footer__copyright"><?php echo esc_html( $purplerock_footer['copyright'] ?? '' ); ?></p>
		<?php
		wp_nav_menu(
			array(
				'theme_location' => 'legal',
				'container'      => false,
				'menu_class'     => 'site-footer__legal',
				'depth'          => 1,
				'fallback_cb'    => false,
			)
		);
		?>
		<a class="site-footer__top" href="#main">
			<span class="screen-reader-text"><?php esc_html_e( 'Back to top', 'purplerock' ); ?></span>
			<?php echo purplerock_icon( 'arrow-up' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG. ?>
		</a>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
