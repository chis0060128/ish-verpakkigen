<?php
/**
 * Excl./incl. btw switch.
 *
 * Product prices are printed twice (excl. and incl. VAT) and CSS shows one,
 * based on a class that a tiny inline script sets from the "ish_vat" cookie.
 * That keeps pages cacheable (LiteSpeed/Hostinger cache) and the switch instant.
 * Cart and checkout are never cached, so there WooCommerce's own tax display
 * follows the cookie.
 *
 * Set WooCommerce > Settings > Tax: "Prices entered exclusive of tax".
 *
 * @package ISH
 */

defined( 'ABSPATH' ) || exit;

/**
 * Visitor's choice: 'incl' or 'excl'.
 *
 * @return string
 */
function ish_vat_mode() {
	$c = isset( $_COOKIE['ish_vat'] ) ? sanitize_key( wp_unslash( $_COOKIE['ish_vat'] ) ) : '';
	if ( 'incl' === $c || 'excl' === $c ) {
		return $c;
	}
	return 'incl' === ish_mod( 'vat_default' ) ? 'incl' : 'excl';
}

/**
 * Two price spans; CSS shows the one matching the visitor's choice.
 *
 * @param float  $ex       Price excl. VAT.
 * @param float  $in       Price incl. VAT.
 * @param string $attr     Extra attributes for the wrapper.
 * @param int    $decimals Decimals (more for per-piece prices).
 * @return string
 */
function ish_dual_price_html( $ex, $in, $attr = '', $decimals = 0 ) {
	$args = $decimals ? array( 'decimals' => $decimals ) : array();
	return sprintf(
		'<span class="dp" %1$s><span class="v-ex">%2$s</span><span class="v-in">%3$s</span></span>',
		$attr,
		wc_price( $ex, $args ),
		wc_price( $in, $args )
	);
}

/**
 * Suffix label "excl. btw" / "incl. btw".
 *
 * @return string
 */
function ish_vat_suffix() {
	return '<small class="vs"><span class="v-ex">' . esc_html__( 'excl. VAT', 'ish' ) . '</span><span class="v-in">' . esc_html__( 'incl. VAT', 'ish' ) . '</span></small>';
}

/**
 * Replace WooCommerce price HTML with excl./incl. pairs on shop pages.
 */
add_filter(
	'woocommerce_get_price_html',
	function ( $html, $product ) {
		if ( is_admin() && ! wp_doing_ajax() ) {
			return $html;
		}
		if ( '' === $product->get_price() && ! $product->is_type( 'variable' ) ) {
			return $html;
		}

		if ( $product->is_type( 'variable' ) ) {
			$prices = $product->get_variation_prices( false );
			if ( empty( $prices['price'] ) ) {
				return $html;
			}
			$min     = (float) current( $prices['price'] );
			$max     = (float) end( $prices['price'] );
			$from    = $min !== $max ? '<span class="from">' . esc_html__( 'from', 'ish' ) . '</span> ' : '';
			$current = ish_dual_price_html(
				wc_get_price_excluding_tax( $product, array( 'price' => $min ) ),
				wc_get_price_including_tax( $product, array( 'price' => $min ) )
			);
			$out     = $from . '<span class="now">' . $current . '</span>';
			$base    = $min;
		} else {
			$now = ish_dual_price_html( wc_get_price_excluding_tax( $product ), wc_get_price_including_tax( $product ) );
			$out = '';
			if ( $product->is_on_sale() && $product->get_regular_price() ) {
				$reg  = (float) $product->get_regular_price();
				$out .= '<del aria-hidden="true">' . ish_dual_price_html(
					wc_get_price_excluding_tax( $product, array( 'price' => $reg ) ),
					wc_get_price_including_tax( $product, array( 'price' => $reg ) )
				) . '</del> ';
			}
			$out .= '<span class="now">' . $now . '</span>';
			$base = (float) $product->get_price();
		}
		$out .= ' ' . ish_vat_suffix();

		// Second line with the other VAT mode, like on most B2B shops.
		$out      .= '<span class="alt"><span class="v-ex">' . wc_price( wc_get_price_including_tax( $product, array( 'price' => $base ) ) ) . ' ' . esc_html__( 'incl. VAT', 'ish' ) . '</span><span class="v-in">' . wc_price( wc_get_price_excluding_tax( $product, array( 'price' => $base ) ) ) . ' ' . esc_html__( 'excl. VAT', 'ish' ) . '</span></span>';

		return $out;
	},
	20,
	2
);

/* The suffix setting would duplicate our label. */
add_filter( 'woocommerce_get_price_suffix', '__return_empty_string', 20 );

/* Cart and checkout follow the visitor's choice. */
add_filter(
	'option_woocommerce_tax_display_cart',
	function ( $v ) {
		if ( is_admin() && ! wp_doing_ajax() ) {
			return $v;
		}
		return ish_vat_mode();
	}
);

/**
 * The header toggle button.
 */
function ish_vat_toggle() {
	echo '<button type="button" class="vat" data-vat aria-pressed="false" title="' . esc_attr__( 'Show prices excl. or incl. VAT', 'ish' ) . '">';
	echo '<span class="v-ex">' . esc_html__( 'Excl. VAT', 'ish' ) . '</span><span class="v-in">' . esc_html__( 'Incl. VAT', 'ish' ) . '</span><i aria-hidden="true"></i></button>';
}
