<?php
/**
 * WooCommerce layout and shop helpers.
 *
 * @package ISH
 */

defined( 'ABSPATH' ) || exit;

/* ---------------------------------------------------------------------------
 * Layout wrappers
 * ------------------------------------------------------------------------ */
remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );

add_action(
	'woocommerce_before_main_content',
	function () {
		echo '<main id="main" class="w shop-main">';
	},
	5
);
add_action(
	'woocommerce_after_main_content',
	function () {
		echo '</main>';
	},
	50
);

add_filter(
	'woocommerce_breadcrumb_defaults',
	function ( $d ) {
		$d['delimiter']   = '<span class="sep" aria-hidden="true">›</span>';
		$d['wrap_before'] = '<nav class="crumb" aria-label="' . esc_attr__( 'Breadcrumb', 'ish' ) . '">';
		$d['wrap_after']  = '</nav>';
		$d['home']        = __( 'Home', 'ish' );
		return $d;
	}
);

add_filter(
	'loop_shop_per_page',
	function () {
		return 24;
	}
);
add_filter(
	'loop_shop_columns',
	function () {
		return 4;
	}
);
add_filter(
	'woocommerce_output_related_products_args',
	function ( $a ) {
		$a['posts_per_page'] = 4;
		$a['columns']        = 4;
		return $a;
	}
);

/* Shop page / archive heading is printed by our archive template. */
add_filter( 'woocommerce_show_page_title', '__return_false' );
remove_action( 'woocommerce_archive_description', 'woocommerce_taxonomy_archive_description', 10 );
remove_action( 'woocommerce_archive_description', 'woocommerce_product_archive_description', 10 );

/* ---------------------------------------------------------------------------
 * Product facts: units per box, badge, lowest tier price
 * ------------------------------------------------------------------------ */

/**
 * Units (pieces) per box for a product or variation.
 *
 * @param WC_Product $product Product.
 * @return int
 */
function ish_units( $product ) {
	$u = (int) $product->get_meta( '_ish_units' );
	if ( ! $u && $product->get_parent_id() ) {
		$parent = wc_get_product( $product->get_parent_id() );
		$u      = $parent ? (int) $parent->get_meta( '_ish_units' ) : 0;
	}
	return $u;
}

/**
 * Badge text: owner-set badge, otherwise a sale badge.
 *
 * @param WC_Product $product Product.
 * @return array{0:string,1:string} [text, css modifier]
 */
function ish_product_badge( $product ) {
	$b = trim( (string) $product->get_meta( '_ish_badge' ) );
	if ( $b ) {
		$mod = sanitize_html_class( strtolower( remove_accents( $b ) ) );
		// Standard badges in the visitor's language.
		$std = array(
			'bestseller' => __( 'Bestseller', 'ish' ),
			'nieuw'      => __( 'New', 'ish' ),
			'new'        => __( 'New', 'ish' ),
			'actie'      => __( 'Deal', 'ish' ),
			'deal'       => __( 'Deal', 'ish' ),
		);
		return array( $std[ $mod ] ?? $b, $mod );
	}
	if ( $product->is_on_sale() ) {
		if ( $product->is_type( 'simple' ) && $product->get_regular_price() > 0 ) {
			$pct = round( 100 - ( (float) $product->get_sale_price() / (float) $product->get_regular_price() ) * 100 );
			/* translators: %d: discount percentage */
			return array( sprintf( __( '−%d%%', 'ish' ), $pct ), 'sale' );
		}
		return array( __( 'Sale', 'ish' ), 'sale' );
	}
	return array( '', '' );
}

/**
 * Stock + units per box list used on cards and product pages.
 *
 * @param WC_Product $product Product.
 */
function ish_product_facts( $product ) {
	echo '<ul class="cm">';
	if ( $product->is_in_stock() ) {
		$st = $product->is_on_backorder() ? __( 'Available on backorder', 'ish' ) : __( 'In stock', 'ish' );
		echo '<li class="ok">' . esc_html( $st ) . '</li>';
	} else {
		echo '<li class="no">' . esc_html__( 'Out of stock', 'ish' ) . '</li>';
	}
	$u = ish_units( $product );
	if ( $u ) {
		/* translators: %s: number of pieces */
		echo '<li>' . esc_html( sprintf( __( 'Per box: %s pcs', 'ish' ), number_format_i18n( $u ) ) ) . '</li>';
	}
	echo '</ul>';
}

/* ---------------------------------------------------------------------------
 * Product cards (archive template part is woocommerce/content-product.php)
 * ------------------------------------------------------------------------ */

/**
 * Card bottom: size chips (variable products), yellow price box with cart
 * button (AJAX add to cart) and the price in the other VAT mode.
 *
 * @param WC_Product $product Product.
 */
function ish_card_buy( $product ) {
	$vars = array();
	$link = false;
	if ( $product->is_type( 'variable' ) ) {
		foreach ( $product->get_children() as $vid ) {
			$v = wc_get_product( $vid );
			if ( ! $v || ! $v->variation_is_visible() || '' === $v->get_price() ) {
				continue;
			}
			if ( in_array( '', array_map( 'strval', $v->get_variation_attributes() ), true ) ) {
				$link = true; // "Any size" variations need the product page.
			}
			$vars[] = $v;
		}
		usort(
			$vars,
			function ( $a, $b ) {
				return (float) $a->get_price() <=> (float) $b->get_price();
			}
		);
	}
	$first = $vars ? $vars[0] : $product;
	$ex    = wc_get_price_excluding_tax( $first );
	$in    = wc_get_price_including_tax( $first );
	$range = count( $vars ) > 1 && (float) end( $vars )->get_price() !== (float) $vars[0]->get_price();

	if ( count( $vars ) > 1 ) {
		echo '<div class="szc" role="group" aria-label="' . esc_attr__( 'Size', 'ish' ) . '">';
		foreach ( array_slice( $vars, 0, 4 ) as $k => $v ) {
			printf(
				'<button type="button" data-vid="%1$d" data-ex="%2$s" data-in="%3$s" data-sku="%4$s" data-ok="%5$d" aria-pressed="false">%6$s</button>',
				(int) $v->get_id(),
				esc_attr( wc_format_decimal( wc_get_price_excluding_tax( $v ), 4 ) ),
				esc_attr( wc_format_decimal( wc_get_price_including_tax( $v ), 4 ) ),
				esc_attr( $v->get_sku() ),
				$v->is_in_stock() && $v->is_purchasable() ? 1 : 0,
				esc_html( wc_get_formatted_variation( $v, true, false, false ) )
			);
		}
		if ( count( $vars ) > 4 ) {
			echo '<a href="' . esc_url( $product->get_permalink() ) . '">+' . ( count( $vars ) - 4 ) . '</a>';
		}
		echo '</div>';
	}

	echo '<div class="buyrow"><div class="pbox">';
	echo '<small class="fr">' . ( $range ? esc_html__( 'from', 'ish' ) : '' ) . '</small>';
	echo '<b>' . ish_dual_price_html( $ex, $in ) . '</b>' . ish_vat_suffix(); // phpcs:ignore WordPress.Security.EscapeOutput
	echo '</div>';

	$buyable = $first->is_purchasable() && $first->is_in_stock() && ! $link;
	if ( $buyable ) {
		printf(
			'<button type="button" class="cb add_to_cart_button ajax_add_to_cart" data-product_id="%1$d" data-product_sku="%2$s" data-quantity="1" aria-label="%3$s">%4$s</button>',
			(int) $first->get_id(),
			esc_attr( $first->get_sku() ),
			/* translators: %s: product name */
			esc_attr( sprintf( __( 'Add “%s” to your cart', 'ish' ), $product->get_name() ) ),
			ish_icon( 'cart', 22 ) // phpcs:ignore WordPress.Security.EscapeOutput
		);
	} else {
		printf( '<a class="cb" href="%s" aria-label="%s">%s</a>', esc_url( $product->get_permalink() ), esc_attr__( 'View product', 'ish' ), ish_icon( 'chev', 22 ) ); // phpcs:ignore WordPress.Security.EscapeOutput
	}
	echo '</div>';
	echo '<div class="alt"><span class="v-ex">' . wc_price( $in ) . ' ' . esc_html__( 'incl. VAT', 'ish' ) . '</span><span class="v-in">' . wc_price( $ex ) . ' ' . esc_html__( 'excl. VAT', 'ish' ) . '</span></div>'; // phpcs:ignore WordPress.Security.EscapeOutput
}

/* ---------------------------------------------------------------------------
 * Single product layout
 * ------------------------------------------------------------------------ */
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40 );
add_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_meta', 60 );

add_action(
	'woocommerce_single_product_summary',
	function () {
		global $product;
		ish_product_facts( $product );
	},
	11
);

add_action(
	'woocommerce_single_product_summary',
	function () {
		$items = array(
			array( 'truck', ish_t( 'delivery_promise' ) ),
			/* translators: %s: amount */
			array( 'tag', sprintf( __( 'Free delivery from %s excl. VAT', 'ish' ), ish_eur( (float) ish_mod( 'free_shipping_min' ), 0 ) ) ),
			array( 'shield', __( 'Pay safely with Bancontact, card or bank transfer', 'ish' ) ),
			array( 'invoice', __( 'Invoice with your VAT number', 'ish' ) ),
		);
		echo '<ul class="ul trust">';
		foreach ( $items as $it ) {
			if ( $it[1] ) {
				echo '<li>' . ish_icon( $it[0], 18 ) . esc_html( $it[1] ) . '</li>'; // phpcs:ignore WordPress.Security.EscapeOutput
			}
		}
		echo '</ul>';
	},
	35
);

/* FAQ tab from the product field. */
add_filter(
	'woocommerce_product_tabs',
	function ( $tabs ) {
		global $product;
		if ( $product && ish_parse_faq( $product->get_meta( '_ish_faq' ) ) ) {
			$tabs['ish_faq'] = array(
				'title'    => __( 'FAQ', 'ish' ),
				'priority' => 25,
				'callback' => function () use ( $product ) {
					ish_render_faq( ish_parse_faq( $product->get_meta( '_ish_faq' ) ) );
				},
			);
		}
		if ( isset( $tabs['additional_information'] ) ) {
			$tabs['additional_information']['title'] = __( 'Specifications', 'ish' );
		}
		return $tabs;
	}
);

/* ---------------------------------------------------------------------------
 * Header cart + free delivery progress
 * ------------------------------------------------------------------------ */

/**
 * Header cart link (also sent as an AJAX fragment).
 *
 * @return string
 */
function ish_header_cart() {
	$count = WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
	$sub   = WC()->cart ? WC()->cart->get_cart_subtotal() : wc_price( 0 );
	return '<a class="hcart" href="' . esc_url( wc_get_cart_url() ) . '"><span class="cw">' . ish_icon( 'cart', 26 ) . '<span class="bd">' . (int) $count . '</span></span><span class="ct"><small>' . esc_html__( 'Cart', 'ish' ) . '</small><b>' . wp_kses_post( $sub ) . '</b></span></a>';
}

/**
 * Cart value that counts toward free delivery (excl. VAT, after coupons).
 *
 * @return float
 */
function ish_cart_value_ex() {
	if ( ! WC()->cart ) {
		return 0.0;
	}
	return (float) WC()->cart->get_cart_contents_total();
}

/**
 * Free delivery progress bar.
 *
 * @return string
 */
function ish_free_shipping_bar() {
	$min = (float) ish_mod( 'free_shipping_min' );
	if ( $min <= 0 || ! WC()->cart || WC()->cart->is_empty() ) {
		return '<div class="fsb" hidden></div>';
	}
	$val = ish_cart_value_ex();
	$pct = min( 100, round( $val / $min * 100 ) );
	if ( $val >= $min ) {
		$msg = '<b>' . esc_html__( 'You get free delivery!', 'ish' ) . '</b>';
	} else {
		/* translators: %s: remaining amount */
		$msg = sprintf( esc_html__( 'Add %s more (excl. VAT) for free delivery.', 'ish' ), '<b>' . ish_eur( $min - $val ) . '</b>' );
	}
	return '<div class="fsb"><p>' . ish_icon( 'truck', 18 ) . $msg . '</p><div class="fsb-bar"><span style="width:' . (int) $pct . '%"></span></div></div>';
}

add_filter(
	'woocommerce_add_to_cart_fragments',
	function ( $f ) {
		$f['a.hcart'] = ish_header_cart();
		$f['div.fsb'] = ish_free_shipping_bar();
		return $f;
	}
);

add_action(
	'woocommerce_before_cart_table',
	function () {
		echo ish_free_shipping_bar(); // phpcs:ignore WordPress.Security.EscapeOutput
	}
);
add_action(
	'woocommerce_checkout_before_order_review_heading',
	function () {
		echo ish_free_shipping_bar(); // phpcs:ignore WordPress.Security.EscapeOutput
	}
);

/* Units per box under the product name in the cart. */
add_filter(
	'woocommerce_get_item_data',
	function ( $data, $item ) {
		$u = ! empty( $item['data'] ) ? ish_units( $item['data'] ) : 0;
		if ( $u ) {
			$data[] = array(
				'key'   => __( 'Per box', 'ish' ),
				/* translators: %s: pieces */
				'value' => sprintf( __( '%s pcs', 'ish' ), number_format_i18n( $u ) ),
			);
		}
		return $data;
	},
	20,
	2
);

/* Quantity +/- buttons around WooCommerce quantity fields. */
add_action(
	'woocommerce_before_quantity_input_field',
	function () {
		echo '<button type="button" class="qb" data-step="-1" aria-label="' . esc_attr__( 'Fewer', 'ish' ) . '">−</button>';
	}
);
add_action(
	'woocommerce_after_quantity_input_field',
	function () {
		echo '<button type="button" class="qb" data-step="1" aria-label="' . esc_attr__( 'More', 'ish' ) . '">+</button>';
	}
);

/* Add-to-cart button wording. */
add_filter(
	'woocommerce_product_single_add_to_cart_text',
	function () {
		return __( 'Add to cart', 'ish' );
	}
);

/* Product search only searches products. */
add_action(
	'pre_get_posts',
	function ( $q ) {
		if ( ! is_admin() && $q->is_main_query() && $q->is_search() && empty( $q->get( 'post_type' ) ) ) {
			$q->set( 'post_type', 'product' );
		}
	}
);

/**
 * Lowest box price in a category, excl. and incl. VAT (cached).
 *
 * @param string $slug Category slug.
 * @return array{0:float,1:float}|null
 */
function ish_cat_min_price( $slug ) {
	if ( ! $slug ) {
		return null;
	}
	$key = 'ish_minp_' . (int) get_option( 'ish_cache_v', 1 ) . '_' . md5( $slug );
	$val = get_transient( $key );
	if ( false === $val ) {
		$val = array();
		$min = null;
		foreach ( wc_get_products( array( 'status' => 'publish', 'limit' => 100, 'category' => array( $slug ), 'visibility' => 'catalog' ) ) as $p ) {
			$price = $p->is_type( 'variable' ) ? (float) $p->get_variation_price( 'min' ) : (float) $p->get_price();
			if ( $price > 0 && ( null === $min || $price < $min[0] ) ) {
				$min = array( $price, $p );
			}
		}
		if ( $min ) {
			$val = array(
				wc_get_price_excluding_tax( $min[1], array( 'price' => $min[0] ) ),
				wc_get_price_including_tax( $min[1], array( 'price' => $min[0] ) ),
			);
		}
		set_transient( $key, $val, DAY_IN_SECONDS );
	}
	return $val ? $val : null;
}
