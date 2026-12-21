<?php
/**
 * Language switcher (Polylang).
 *
 * @package PurpleRock
 */

defined( 'ABSPATH' ) || exit;

/**
 * Prints links to the other languages. With two languages this is one link
 * that names the language it leads to, in that language.
 */
function purplerock_language_switcher(): void {
	if ( ! function_exists( 'pll_the_languages' ) ) {
		return;
	}

	$languages = pll_the_languages( array( 'raw' => 1, 'hide_if_empty' => 0 ) );

	foreach ( is_array( $languages ) ? $languages : array() as $language ) {
		if ( $language['current_lang'] ) {
			continue;
		}

		printf(
			'<a class="lang-switch" href="%1$s" lang="%2$s" hreflang="%2$s">%3$s</a>',
			esc_url( $language['url'] ),
			esc_attr( $language['locale'] ),
			esc_html( $language['name'] )
		);
	}
}

/**
 * Tells search engines which version to show when no language matches.
 *
 * @param array<string, string> $hreflangs Page addresses, keyed by language.
 * @return array<string, string>
 */
function purplerock_hreflang_default( array $hreflangs ): array {
	$default = pll_default_language();

	if ( isset( $hreflangs[ $default ] ) ) {
		$hreflangs['x-default'] = $hreflangs[ $default ];
	}

	return $hreflangs;
}
add_filter( 'pll_rel_hreflang_attributes', 'purplerock_hreflang_default' );
