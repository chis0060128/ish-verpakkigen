<?php
/**
 * Volume discount (staffelkorting) per box.
 *
 * Tiers come from the Customizer ("5:4, 10:8, 25:12") or a product override.
 * The discount is applied to the cart price, so it works with WooCommerce
 * taxes, coupons, Mollie and order emails without extra plugins.
 *
 * @package ISH
 */

defined( 'ABSPATH' ) || exit;

/**
 * Tiers for a product (variations use their parent's settings).
 *
 * @param WC_Product $product Product or variation.
 * @return array<int,array{0:int,1:float}>
 */
function ish_get_tiers( $product ) {
	$base = $product->get_parent_id() ? wc_get_product( $product->get_parent_id() ) : $product;
	if ( ! $base ) {
		return array();
	}
	if ( 'yes' === $base->get_meta( '_ish_no_tiers' ) ) {
		return array();
	}
	$own   = trim( (string) $base->get_meta( '_ish_tiers' ) );
	$tiers = ish_parse_tiers( '' !== $own ? $own : (string) ish_mod( 'tiers' ) );
	return apply_filters( 'ish_tiers', $tiers, $product );
}

/**
 * Discount percentage for a quantity.
 *
 * @param array $tiers Tiers.
 * @param int   $qty   Quantity.
 * @return float
 */
function ish_tier_pct( $tiers, $qty ) {
	$pct = 0.0;
	foreach ( $tiers as $t ) {
		if ( $qty >= $t[0] ) {
			$pct = (float) $t[1];
		}
	}
	return $pct;
}

/**
 * Apply tier prices to cart items.
 */
add_action(
	'woocommerce_before_calculate_totals',
	function ( $cart ) {
		if ( is_admin() && ! wp_doing_ajax() ) {
			return;
		}
		static $base = array();

		// Count boxes per product (all sizes together) or per line.
		$by_product = 'line' !== ish_mod( 'tier_basis' );
		$counts     = array();
		foreach ( $cart->get_cart() as $key => $item ) {
			$group            = $by_product ? $item['product_id'] : $key;
			$counts[ $group ] = ( $counts[ $group ] ?? 0 ) + (int) $item['quantity'];
		}

		foreach ( $cart->get_cart() as $key => $item ) {
			$p = $item['data'];
			if ( ! $p instanceof WC_Product ) {
				continue;
			}
			$oid = spl_object_id( $p );
			if ( ! isset( $base[ $oid ] ) ) {
				$base[ $oid ] = (float) $p->get_price( 'edit' );
			}
			$tiers = ish_get_tiers( $p );
			$pct   = $tiers ? ish_tier_pct( $tiers, $counts[ $by_product ? $item['product_id'] : $key ] ) : 0;
			$cart->cart_contents[ $key ]['ish_tier_pct']  = $pct;
			$cart->cart_contents[ $key ]['ish_base_price'] = $base[ $oid ];
			$p->set_price( $pct > 0 ? round( $base[ $oid ] * ( 1 - $pct / 100 ), wc_get_price_decimals() + 2 ) : $base[ $oid ] );
		}
	},
	20
);

/* Show the original price struck through and the discount in the cart. */
add_filter(
	'woocommerce_cart_item_price',
	function ( $html, $item ) {
		if ( empty( $item['ish_tier_pct'] ) || empty( $item['ish_base_price'] ) ) {
			return $html;
		}
		$p    = $item['data'];
		$args = array( 'price' => $item['ish_base_price'] );
		$orig = 'incl' === WC()->cart->get_tax_price_display_mode() ? wc_get_price_including_tax( $p, $args ) : wc_get_price_excluding_tax( $p, $args );
		return '<del>' . wc_price( $orig ) . '</del> <ins>' . $html . '</ins>';
	},
	10,
	2
);

add_filter(
	'woocommerce_get_item_data',
	function ( $data, $item ) {
		if ( ! empty( $item['ish_tier_pct'] ) ) {
			$data[] = array(
				'key'   => __( 'Volume discount', 'ish' ),
				'value' => '−' . wc_format_localized_decimal( $item['ish_tier_pct'] ) . '%',
			);
		}
		return $data;
	},
	10,
	2
);

/* Store the discount on the order line for the invoice. */
add_action(
	'woocommerce_checkout_create_order_line_item',
	function ( $line, $key, $values ) {
		if ( ! empty( $values['ish_tier_pct'] ) ) {
			$line->add_meta_data( __( 'Volume discount', 'ish' ), '−' . wc_format_localized_decimal( $values['ish_tier_pct'] ) . '%', true );
		}
	},
	10,
	3
);

/**
 * Lowest tier price per box excl. VAT (for "from €x" on cards).
 *
 * @param WC_Product $product Product.
 * @return array{0:float,1:float,2:int}|null [price excl., price incl., from quantity]
 */
function ish_lowest_tier( $product ) {
	$tiers = ish_get_tiers( $product );
	if ( ! $tiers ) {
		return null;
	}
	$last = end( $tiers );
	$min  = $product->is_type( 'variable' ) ? (float) $product->get_variation_price( 'min' ) : (float) $product->get_price();
	if ( $min <= 0 ) {
		return null;
	}
	$f = 1 - $last[1] / 100;
	return array(
		wc_get_price_excluding_tax( $product, array( 'price' => $min ) ) * $f,
		wc_get_price_including_tax( $product, array( 'price' => $min ) ) * $f,
		(int) $last[0],
	);
}

/**
 * Tier table on the product page, updated live by main.js when the size or
 * quantity changes.
 */
function ish_tier_table() {
	global $product;
	if ( ! $product || ! $product->is_purchasable() ) {
		return;
	}
	$tiers = ish_get_tiers( $product );
	if ( ! $tiers ) {
		return;
	}
	if ( $product->is_type( 'variable' ) ) {
		$min = (float) $product->get_variation_price( 'min' );
	} else {
		$min = (float) $product->get_price();
	}
	$ex    = wc_get_price_excluding_tax( $product, array( 'price' => $min ) );
	$in    = wc_get_price_including_tax( $product, array( 'price' => $min ) );
	$units = ish_units( $product );
	$rows  = array_merge( array( array( 1, 0 ) ), $tiers );
	$pp    = $units > 0;
	if ( ! $pp && $product->is_type( 'variable' ) ) {
		foreach ( $product->get_children() as $vid ) {
			if ( (int) get_post_meta( $vid, '_ish_units', true ) > 0 ) {
				$pp = true;
				break;
			}
		}
	}

	printf(
		'<div class="tier" data-tier data-ex="%s" data-in="%s" data-units="%d" data-tiers="%s">',
		esc_attr( $ex ),
		esc_attr( $in ),
		(int) $units,
		esc_attr( wp_json_encode( $tiers ) )
	);
	echo '<div class="tier-hd"><span>' . ish_icon( 'percent', 16 ) . esc_html__( 'Volume discount', 'ish' ) . '</span><small>' . esc_html__( 'automatic in your cart', 'ish' ) . '</small></div>'; // phpcs:ignore WordPress.Security.EscapeOutput
	echo '<table><thead><tr><th scope="col">' . esc_html__( 'Boxes', 'ish' ) . '</th><th scope="col">' . esc_html__( 'Discount', 'ish' ) . '</th><th scope="col">' . esc_html__( 'Price per box', 'ish' ) . '</th>' . ( $pp ? '<th scope="col" class="pp">' . esc_html__( 'Per piece', 'ish' ) . '</th>' : '' ) . '</tr></thead><tbody>';
	foreach ( $rows as $i => $r ) {
		$to    = isset( $rows[ $i + 1 ] ) ? $rows[ $i + 1 ][0] - 1 : 0;
		$range = $to ? ( $to > $r[0] ? $r[0] . '–' . $to : (string) $r[0] ) : $r[0] . '+';
		$f     = 1 - $r[1] / 100;
		printf(
			'<tr data-min="%1$d"%2$s><td>%3$s</td><td>%4$s</td><td>%5$s</td>%6$s</tr>',
			(int) $r[0],
			0 === $i ? ' class="on"' : '',
			esc_html( $range ),
			$r[1] ? '−' . esc_html( wc_format_localized_decimal( $r[1] ) ) . '%' : '—',
			ish_dual_price_html( $ex * $f, $in * $f, 'data-cell="box"' ), // phpcs:ignore WordPress.Security.EscapeOutput
			$pp ? '<td class="pp">' . ( $units ? ish_dual_price_html( $ex * $f / $units, $in * $f / $units, 'data-cell="pc"', 4 ) : '<span data-cell="pc">—</span>' ) . '</td>' : '' // phpcs:ignore WordPress.Security.EscapeOutput
		);
	}
	echo '</tbody></table>';
	echo '<p class="tier-total" data-total aria-live="polite"></p>';
	echo '</div>';
}
add_action( 'woocommerce_single_product_summary', 'ish_tier_table', 25 );

/* Variation data for the live table: prices excl./incl. VAT and pieces per box. */
add_filter(
	'woocommerce_available_variation',
	function ( $data, $product, $variation ) {
		$data['ish_ex']    = (float) wc_get_price_excluding_tax( $variation );
		$data['ish_in']    = (float) wc_get_price_including_tax( $variation );
		$data['ish_units'] = ish_units( $variation );
		return $data;
	},
	10,
	3
);
