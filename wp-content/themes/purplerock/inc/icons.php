<?php
/**
 * Inline SVG icons.
 *
 * @package PurpleRock
 */

defined( 'ABSPATH' ) || exit;

/**
 * Returns an inline SVG icon. Icons are decorative; the label belongs on the
 * parent link or button.
 *
 * @param string $name        Icon name.
 * @param bool   $directional Mirror the icon in right-to-left layouts.
 */
function purplerock_icon( string $name, bool $directional = false ): string {
	$icons = array(
		'arrow-outward' => '<path d="M6.4 18 5 16.6 14.6 7H6V5h12v12h-2V8.4L6.4 18Z" fill="currentColor"/>',
		'arrow-inward'  => '<path d="M17.6 6 19 7.4 9.4 17H18v2H6V7h2v8.6L17.6 6Z" fill="currentColor"/>',
		'arrow-up'      => '<path d="M11 20V7.8l-5.6 5.6L4 12l8-8 8 8-1.4 1.4L13 7.8V20h-2Z" fill="currentColor"/>',
		'chevron-next'  => '<path d="m9 4 8 8-8 8" fill="none" stroke="currentColor" stroke-width="2.6"/>',
		'chevron-prev'  => '<path d="m15 4-8 8 8 8" fill="none" stroke="currentColor" stroke-width="2.6"/>',
		'play'          => '<path d="M6 4.5v15L19.5 12 6 4.5Z" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>',
		'edit'          => '<path d="m4 16 11.6-11.6a2 2 0 0 1 2.8 0l1.2 1.2a2 2 0 0 1 0 2.8L8 20H4v-4ZM13.5 6.5l4 4" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>',
		'mouse'         => '<rect x="5" y="1" width="14" height="22" rx="7" fill="none" stroke="currentColor" stroke-width="1.5"/><circle class="icon__wheel" cx="12" cy="7" r="1.5" fill="currentColor"/>',
		'asterisk'      => '<path d="M12 1v22M1 12h22M4.2 4.2l15.6 15.6M19.8 4.2 4.2 19.8" fill="none" stroke="currentColor" stroke-width="2"/>',
	);

	if ( ! isset( $icons[ $name ] ) ) {
		return '';
	}

	return sprintf(
		'<svg class="icon icon--%1$s%2$s" viewBox="0 0 24 24" aria-hidden="true" focusable="false">%3$s</svg>',
		esc_attr( $name ),
		$directional ? ' icon--directional' : '',
		$icons[ $name ]
	);
}
