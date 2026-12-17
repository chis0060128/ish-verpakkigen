<?php
/**
 * Translation support for Polylang and WPML.
 *
 * Theme strings use the "ish" text domain (languages/*.mo ships NL and FR).
 * Text the owner types in the Customizer is registered as translatable
 * strings: Polylang > Translations, or WPML > String Translation
 * (context "ISH theme").
 *
 * @package ISH
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'admin_init',
	function () {
		foreach ( ish_translatable_mods() as $key ) {
			$val = get_theme_mod( 'ish_' . $key, null );
			if ( null === $val || '' === $val ) {
				continue;
			}
			$multi = strlen( (string) $val ) > 80;
			if ( function_exists( 'pll_register_string' ) ) {
				pll_register_string( $key, (string) $val, 'ISH theme', $multi );
			} else {
				do_action( 'wpml_register_single_string', 'ISH theme', $key, (string) $val );
			}
		}
	}
);

/**
 * Term meta added by the theme should be copied/translated with the term.
 */
add_filter(
	'pll_copy_term_metas',
	function ( $keys, $sync ) {
		return array_merge( (array) $keys, array( 'ish_promo_image', 'ish_sector_image', 'ish_icon_image' ) );
	},
	10,
	2
);
