<?php
/**
 * Tools > Purple Rock demo: one button that runs the import.
 *
 * @package PurpleRockDemo
 */

defined( 'ABSPATH' ) || exit;

/**
 * Adds the page to the Tools menu.
 */
function purplerock_demo_menu(): void {
	add_management_page(
		__( 'Purple Rock demo', 'purplerock-demo' ),
		__( 'Purple Rock demo', 'purplerock-demo' ),
		'manage_options',
		'purplerock-demo',
		'purplerock_demo_page'
	);
}
add_action( 'admin_menu', 'purplerock_demo_menu' );

/**
 * Returns what still has to be set up before the import can run.
 *
 * @return string[]
 */
function purplerock_demo_missing(): array {
	$missing = array();

	if ( ! function_exists( 'update_field' ) ) {
		$missing[] = __( 'Activate Advanced Custom Fields.', 'purplerock-demo' );
	}

	if ( ! defined( 'PURPLEROCK_CORE_VERSION' ) ) {
		$missing[] = __( 'Activate Purple Rock Core.', 'purplerock-demo' );
	}

	if ( 'purplerock' !== get_stylesheet() ) {
		$missing[] = __( 'Activate the Purple Rock theme.', 'purplerock-demo' );
	}

	if ( ! function_exists( 'pll_languages_list' ) || array_diff( array( 'en', 'ar' ), pll_languages_list() ) ) {
		$missing[] = __( 'Activate Polylang and add English (en_US) and Arabic (ar) under Languages.', 'purplerock-demo' );
	}

	return $missing;
}

/**
 * Prints the page.
 */
function purplerock_demo_page(): void {
	$missing = purplerock_demo_missing();
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Purple Rock demo', 'purplerock-demo' ); ?></h1>
		<?php if ( isset( $_GET['imported'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Only shows a message. ?>
			<div class="notice notice-success"><p><?php esc_html_e( 'The demo content is ready.', 'purplerock-demo' ); ?></p></div>
		<?php endif; ?>
		<p><?php esc_html_e( 'Creates the homepage, services, team, case studies, testimonials, clients, posts and menus in English and Arabic. Running it again resets the imported content to its original text.', 'purplerock-demo' ); ?></p>
		<?php if ( $missing ) : ?>
			<ul class="ul-disc">
				<?php foreach ( $missing as $step ) : ?>
					<li><?php echo esc_html( $step ); ?></li>
				<?php endforeach; ?>
			</ul>
		<?php else : ?>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="purplerock_demo_import">
				<?php wp_nonce_field( 'purplerock_demo_import' ); ?>
				<?php submit_button( __( 'Import demo content', 'purplerock-demo' ) ); ?>
			</form>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * Handles the form.
 */
function purplerock_demo_handle_import(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You are not allowed to do this.', 'purplerock-demo' ), '', array( 'response' => 403 ) );
	}

	check_admin_referer( 'purplerock_demo_import' );

	if ( ! purplerock_demo_missing() ) {
		( new Purplerock_Demo_Importer() )->run();
	}

	wp_safe_redirect( admin_url( 'tools.php?page=purplerock-demo&imported=1' ) );
	exit;
}
add_action( 'admin_post_purplerock_demo_import', 'purplerock_demo_handle_import' );
