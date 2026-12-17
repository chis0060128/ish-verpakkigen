<?php
/**
 * Small helpers used across the theme.
 *
 * @package ISH
 */

defined( 'ABSPATH' ) || exit;

/**
 * Default values for every Customizer setting.
 *
 * Text defaults are wrapped in __() so they show in the visitor's language
 * until the shop owner types their own text in the Customizer.
 *
 * @return array<string,mixed>
 */
function ish_defaults() {
	static $d = null;
	if ( null !== $d ) {
		return $d;
	}
	$d = array(
		// Shop and prices.
		'free_shipping_min'   => 150,
		'shipping_cost'       => 12.50,
		'tiers'               => '5:4, 10:8, 25:12',
		'tier_basis'          => 'product',
		'vat_default'         => 'excl',
		'reverse_charge'      => false,
		'vies_check'          => true,
		'b2b_default'         => 'business',
		'delivery_promise'    => __( 'Ordered before 2 pm, delivered tomorrow', 'ish' ),
		'brand_name'          => 'ISH Verpakkingen',

		// Contact.
		'phone'               => '+32 471 89 38 98',
		'email'               => '',
		'address'             => '',
		'vat_number'          => '',
		'opening_hours'       => __( 'Mon–Fri 8:00–17:00', 'ish' ),
		'whatsapp'            => '',
		'facebook'            => '',
		'instagram'           => '',
		'linkedin'            => '',

		// Top bar.
		'usp_1'               => __( 'Best price guarantee in Belgium & the Netherlands', 'ish' ),
		'usp_2'               => __( 'Free delivery from {free} excl. VAT', 'ish' ),
		'usp_3'               => __( 'Ordered before 2 pm, delivered tomorrow', 'ish' ),
		'usp_4'               => '',

		// Mega menu seasonal promo.
		'mega_promo_theme'    => 'red',
		'mega_promo_image'    => 0,
		'mega_promo_image2'   => 0,
		'mega_promo_eyebrow'  => __( 'Holiday season', 'ish' ),
		'mega_promo_title'    => __( 'Ready for your Christmas and New Year catering', 'ish' ),
		'mega_promo_badge'     => __( 'up to|−12%', 'ish' ),
		'mega_promo_button'   => __( 'Shop holiday catering', 'ish' ),
		'mega_promo_link'     => '',

		// Homepage sections on/off.
		'home_hero'           => true,
		'home_usps'           => true,
		'home_sectors'        => true,
		'home_popular'        => true,
		'home_duo'            => true,
		'home_why'            => true,
		'home_categories'     => true,
		'home_collections'    => false,
		'home_helppay'        => true,
		'home_seo'            => true,

		// Hero slides.
		'hero_1_theme'        => 'red',
		'hero_1_image'        => 0,
		'hero_1_prod_1'       => 0,
		'hero_1_prod_2'       => 0,
		'hero_1_prod_3'       => 0,
		'hero_1_eyebrow'      => __( 'Holiday season', 'ish' ),
		'hero_1_title'        => __( 'Ready for your Christmas and New Year catering', 'ish' ),
		'hero_1_text'         => __( 'Catering platters, aluminium and lids in stock. The more boxes, the bigger your discount.', 'ish' ),
		'hero_1_button'       => __( 'Shop holiday catering', 'ish' ),
		'hero_1_link'         => '',
		'hero_1_badge'        => __( 'up to|−12%|volume', 'ish' ),
		'hero_2_theme'        => 'green',
		'hero_2_image'        => 0,
		'hero_2_prod_1'       => 0,
		'hero_2_prod_2'       => 0,
		'hero_2_prod_3'       => 0,
		'hero_2_eyebrow'      => '',
		'hero_2_title'        => '',
		'hero_2_text'         => '',
		'hero_2_button'       => '',
		'hero_2_link'         => '',
		'hero_2_badge'        => '',
		'hero_3_theme'        => 'green',
		'hero_3_image'        => 0,
		'hero_3_prod_1'       => 0,
		'hero_3_prod_2'       => 0,
		'hero_3_prod_3'       => 0,
		'hero_3_eyebrow'      => '',
		'hero_3_title'        => '',
		'hero_3_text'         => '',
		'hero_3_button'       => '',
		'hero_3_link'         => '',
		'hero_3_badge'        => '',

		// Side promo tiles.
		'promo_1_image'       => 0,
		'promo_1_image2'      => 0,
		'promo_1_eyebrow'     => __( 'Coffee to go', 'ish' ),
		'promo_1_title'       => __( 'Coffee cups from 4 to 16 oz', 'ish' ),
		'promo_1_cat'         => 'bekers-deksels',
		'promo_1_badge'       => '',
		'promo_1_link'        => '',
		'promo_2_image'       => 0,
		'promo_2_image2'      => 0,
		'promo_2_eyebrow'     => __( 'Soup & salad', 'ish' ),
		'promo_2_title'       => __( 'Hot or cold, to go', 'ish' ),
		'promo_2_cat'         => 'soep-salade',
		'promo_2_badge'       => __( 'New', 'ish' ),
		'promo_2_link'        => '',

		// Section titles.
		'popular_title'       => __( 'Most ordered by horeca businesses', 'ish' ),
		'categories_title'    => __( 'Shop by category', 'ish' ),
		'sectors_title'       => __( 'Shop by business', 'ish' ),
		'sectors_text'        => __( 'What kind of business do you run?', 'ish' ),

		// Why us.
		'why_title'           => __( 'The best price in Belgium and the Netherlands. Guaranteed.', 'ish' ),
		'why_text'            => __( 'Found the same packaging cheaper at another webshop in Belgium or the Netherlands? Send us the link. We will beat it.', 'ish' ),
		'why_button'          => __( 'How the guarantee works', 'ish' ),
		'why_link'            => '',
		'why_1_title'         => __( 'Wholesale prices per box', 'ish' ),
		'why_1_text'          => __( 'You buy straight from the wholesaler, no middleman.', 'ish' ),
		'why_2_title'         => __( 'From our own stock', 'ish' ),
		'why_2_text'          => __( 'Order before 2 pm, delivered the next working day in Belgium.', 'ish' ),
		'why_3_title'         => __( 'Personal advice', 'ish' ),
		'why_3_text'          => __( 'Not sure about a size? Call us and talk to a real person.', 'ish' ),
		'why_4_title'         => __( 'Easy for business', 'ish' ),
		'why_4_text'          => __( 'Prices excl. VAT, VAT invoice, pay with Bancontact or on invoice.', 'ish' ),

		// Duo promos.
		'print_eyebrow'       => __( 'Custom print', 'ish' ),
		'print_title'         => __( 'Your logo on cups, bags and pizza boxes', 'ish' ),
		'print_text'          => __( 'Free design proposal and quote within 2 working days.', 'ish' ),
		'print_button'        => __( 'Request a quote', 'ish' ),
		'print_link'          => '',
		'print_image'         => 0,
		'b2b_eyebrow'         => __( 'Business account', 'ish' ),
		'b2b_point_1'         => __( 'Always prices excl. VAT', 'ish' ),
		'b2b_point_2'         => __( 'VAT number checked automatically', 'ish' ),
		'b2b_point_3'         => __( 'Reorder in 1 click', 'ish' ),

		// Help + payment.
		'help_title'          => __( 'Need help choosing?', 'ish' ),
		'help_text'           => __( 'Call or email us, we are happy to advise on sizes and quantities.', 'ish' ),
		'pay_title'           => __( 'Easy, secure payment', 'ish' ),
		'pay_text'            => __( 'Pay with the Belgian or Dutch payment method you know. Business customers can pay by bank transfer.', 'ish' ),

		// B2B band.
		'b2b_title'           => __( 'Order faster with your VAT number', 'ish' ),
		'b2b_text'            => '',
		'b2b_button'          => __( 'Create account', 'ish' ),
		'b2b_link'            => '',

		// SEO text.
		'seo_title'           => __( 'Disposable packaging for horeca in Belgium', 'ish' ),
		'seo2_title'          => __( 'Fast delivery in Belgium and the Netherlands', 'ish' ),
		'seo2_text'           => __( 'Order online and pay with Bancontact, card or bank transfer. Free delivery from {free} excl. VAT. Questions about a product or a large order? Give us a call.', 'ish' ),
		'seo_text'            => __( 'ISH Verpakkingen supplies restaurants, cafés, bakeries, butchers and caterers with disposable packaging at wholesale prices. From kraft coffee cups and soup cups to pizza boxes, aluminium trays and paper bags: you order by the box and we deliver across Belgium.', 'ish' ),

		// Footer.
		'newsletter_title'    => __( 'Deals in your inbox first', 'ish' ),
		'newsletter_text'     => __( 'At most twice a month, unsubscribe any time.', 'ish' ),
		'newsletter_shortcode'=> '',
		'payment_methods'     => 'Bancontact, Visa, Mastercard, KBC/CBC, Belfius, iDEAL, Apple Pay, Overschrijving',
	);
	return $d;
}

/**
 * Settings that hold visitor-facing text and therefore need translating.
 *
 * @return string[]
 */
function ish_translatable_mods() {
	$keys = array();
	foreach ( ish_defaults() as $k => $v ) {
		if ( is_string( $v ) && ! in_array( $k, array( 'tiers', 'tier_basis', 'vat_default', 'b2b_default', 'hero_1_theme', 'hero_2_theme', 'hero_3_theme', 'mega_promo_theme', 'promo_1_cat', 'promo_2_cat', 'phone', 'email', 'vat_number', 'whatsapp', 'facebook', 'instagram', 'linkedin', 'brand_name', 'newsletter_shortcode', 'payment_methods' ), true ) && ! str_ends_with( $k, '_link' ) ) {
			$keys[] = $k;
		}
	}
	return $keys;
}

/**
 * Raw theme setting with default.
 *
 * @param string $key Setting key without prefix.
 * @return mixed
 */
function ish_mod( $key ) {
	$d = ish_defaults();
	return get_theme_mod( 'ish_' . $key, $d[ $key ] ?? '' );
}

/**
 * Visitor-facing text setting: translated through Polylang or WPML when the
 * owner has typed their own text, otherwise the gettext default.
 * Replaces {free} with the formatted free-delivery minimum.
 *
 * @param string $key Setting key.
 * @return string
 */
function ish_t( $key ) {
	$raw  = get_theme_mod( 'ish_' . $key, null );
	$lang = function_exists( 'ish_tr_lang' ) ? ish_tr_lang() : '';
	$own  = $lang ? (string) get_theme_mod( 'ish_' . $key . '_' . $lang, '' ) : '';
	if ( '' !== $own ) {
		$val = $own;
	} elseif ( null === $raw || '' === $raw ) {
		$d   = ish_defaults();
		$val = (string) ( $d[ $key ] ?? '' );
	} else {
		$val = (string) $raw;
		if ( function_exists( 'pll__' ) ) {
			$val = pll__( $val );
		} else {
			$val = apply_filters( 'wpml_translate_single_string', $val, 'ISH theme', $key );
		}
	}
	if ( false !== strpos( $val, '{free}' ) ) {
		$val = str_replace( '{free}', ish_eur( (float) ish_mod( 'free_shipping_min' ), 0 ), $val );
	}
	return $val;
}

/**
 * Link setting, falling back to a sensible URL.
 *
 * @param string $key      Setting key.
 * @param string $fallback Fallback URL.
 * @return string
 */
function ish_link( $key, $fallback = '' ) {
	$url = trim( (string) ish_mod( $key ) );
	if ( '' === $url ) {
		$url = $fallback ? $fallback : ish_shop_url();
	}
	return $url;
}

/**
 * Shop page URL with a home fallback.
 *
 * @return string
 */
function ish_shop_url() {
	if ( function_exists( 'wc_get_page_permalink' ) ) {
		return wc_get_page_permalink( 'shop' );
	}
	return home_url( '/' );
}

/**
 * Format a euro amount the Belgian way without relying on WooCommerce.
 *
 * @param float $n        Amount.
 * @param int   $decimals Decimals.
 * @return string
 */
function ish_eur( $n, $decimals = 2 ) {
	if ( 0 === $decimals && floor( $n ) != $n ) { // phpcs:ignore Universal.Operators.StrictComparisons
		$decimals = 2;
	}
	return '€' . number_format( (float) $n, $decimals, ',', '.' );
}

/**
 * Image URL from an attachment id setting, or a theme fallback file.
 *
 * @param int|string $id       Attachment id.
 * @param string     $size     Image size.
 * @param string     $fallback File in assets/img.
 * @return string
 */
function ish_img_url( $id, $size = 'large', $fallback = '' ) {
	if ( $id ) {
		$src = wp_get_attachment_image_url( (int) $id, $size );
		if ( $src ) {
			return $src;
		}
	}
	return $fallback ? ISH_URI . '/assets/img/' . $fallback : '';
}

/**
 * Inline SVG icons (stroke icons, 24px grid).
 *
 * @param string $name Icon name.
 * @param int    $size Size in px.
 * @return string
 */
function ish_icon( $name, $size = 22 ) {
	$paths = array(
		'cup' => '<path d="M6 7h12M7 7l1.4 14h7.2L17 7M8.5 3.5h7L17 7H7z"/>',
		'box' => '<path d="M3 9h18l-2 11H5zM3 9l3-5h12l3 5M9 13h6"/>',
		'bowl' => '<path d="M3 11h18a9 9 0 0 1-18 0zM8 7c0-1.2 1-1.8 1-3M12 7c0-1.2 1-1.8 1-3M16 7c0-1.2 1-1.8 1-3"/>',
		'pizza' => '<path d="M3.5 6.5c5.5-3.3 11.5-3.3 17 0L12 21z"/><circle cx="10" cy="10" r="1"/><circle cx="14" cy="12.5" r="1"/><circle cx="11.5" cy="15" r="1"/>',
		'bag' => '<path d="M5 8h14l-1 13H6zM9 8V6a3 3 0 0 1 6 0v2"/>',
		'tray' => '<path d="M2.5 9h19l-2.5 9H5zM5 9l1-2.5h12L19 9M7 13h10"/>',
		'plate' => '<circle cx="12" cy="12" r="6.5"/><circle cx="12" cy="12" r="3.5"/><path d="M2.5 4v16M21.5 4v5c0 1.5-1 2-2 2M19.5 4v16"/>',
		'cloche' => '<path d="M3 18h18M5 18a7 7 0 0 1 14 0M12 9V7M10 7h4"/>',
		'coffee' => '<path d="M5 9h11v4a5 5 0 0 1-5 5h-1a5 5 0 0 1-5-5zM16 10.5h1.5a2 2 0 0 1 0 4H16M8 3.5v2.5M11 3.5v2.5M3 21h15"/>',
		'fries' => '<path d="M6 11h12l-2 10H8zM8 11 7 4M11 11V3M13.5 11 14 4M16 11l2-6M8 15h8"/>',
		'cake' => '<path d="M4 20h16v-7H4zM4 15.5c2 1.5 4 1.5 6 0s4-1.5 6 0 3 1.5 4 0M8 13v-3M12 13v-3M16 13v-3M8 7v.5M12 7v.5M16 7v.5"/>',
		'chef' => '<path d="M7 21h10M7 17h10v4M7 17c-2.5 0-4-1.8-4-4a4 4 0 0 1 5-3.9 4 4 0 0 1 8 0A4 4 0 0 1 21 13c0 2.2-1.5 4-4 4"/>',
		'cleaver' => '<path d="M3 5h11v9H3zM14 8.5h2.5l4.5 4.5-2 2-3.5-3.5M6.5 8.5h.01"/>',
		'truck' => '<path d="M2 6h12v10H2zM14 9h4l3.5 3.5V16H14"/><circle cx="6" cy="17.5" r="2"/><circle cx="17.5" cy="17.5" r="2"/>',
		'grid' => '<rect x="3.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="3.5" y="13.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="13.5" width="7" height="7" rx="1.5"/>',
		'store' => '<path d="M3 9.5 4.5 4h15L21 9.5M3 9.5h18v11H3zM3 9.5a3 3 0 0 0 6 0 3 3 0 0 0 6 0 3 3 0 0 0 6 0M9.5 20.5V15h5v5.5"/>',
		'tag' => '<path d="M20.5 12.5 12 21l-9-9V3.5h8.5z"/><circle cx="7.5" cy="7.5" r="1.5"/>',
		'print' => '<path d="M7 8V3h10v5M6 17H4v-7a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v7h-2M7 14h10v7H7z"/>',
		'truck2' => '<path d="M2 7h12v9H2zM14 10h4l3 3v3h-7"/><circle cx="6" cy="18" r="2"/><circle cx="17" cy="18" r="2"/>',
		'card' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 10h18M7 15h3"/>',
		'doc' => '<path d="M5 3h9l5 5v13H5zM14 3v5h5M8.5 13h7M8.5 17h5"/>',
		'phone' => '<path d="M5 3h4l2 5-2.5 1.5a11 11 0 0 0 6 6L16 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 5a2 2 0 0 1 2-2"/>',
		'shield' => '<path d="M12 3 4 6v6c0 4.5 3.4 8.3 8 9 4.6-.7 8-4.5 8-9V6z"/><path d="m8.5 12 2.5 2.5 4.5-5"/>',
		'leaf' => '<path d="M5 19c0-8 5-14 15-15-1 10-7 15-15 15zM5 19l8-8"/>',
		'box2' => '<path d="M3 7.5 12 3l9 4.5v9L12 21l-9-4.5zM3 7.5 12 12l9-4.5M12 12v9"/>',
		'user' => '<circle cx="12" cy="8" r="4"/><path d="M4 21c1.5-4 5-6 8-6s6.5 2 8 6"/>',
		'brief' => '<rect x="3" y="7" width="18" height="13" rx="2"/><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>',
		'cart' => '<path d="M3 4h2l2.5 11h11L21 7H6.5"/><circle cx="9" cy="19.5" r="1.5"/><circle cx="17" cy="19.5" r="1.5"/>',
		'search' => '<circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/>',
		'check' => '<path d="m5 12 5 5 9-10"/>',
		'chev' => '<path d="m9 6 6 6-6 6"/>',
		'menu' => '<path d="M4 6h16M4 12h16M4 18h16"/>',
		'headset' => '<path d="M4 14v-2a8 8 0 0 1 16 0v2M4 14h3v6H5a1 1 0 0 1-1-1zM20 14h-3v6h2a1 1 0 0 0 1-1zM17 20c0 1-2 1.5-4 1.5"/>',
		'globe' => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c3 3 3 15 0 18M12 3c-3 3-3 15 0 18"/>',
		'mail' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
		'close' => '<path d="M6 6l12 12M18 6 6 18"/>',
		'filter' => '<path d="M4 5h16l-6 8v6l-4-2v-4z"/>',
		'star' => '<path d="m12 3 2.7 5.6 6.1.9-4.4 4.3 1 6.1L12 17l-5.4 2.9 1-6.1-4.4-4.3 6.1-.9z"/>',
		'percent' => '<path d="M19 5 5 19"/><circle cx="7" cy="7" r="2.5"/><circle cx="17" cy="17" r="2.5"/>',
		'chevd' => '<path d="m6 9 6 6 6-6"/>',
		'briefcase' => '<rect x="3" y="7" width="18" height="13" rx="2"/><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>',
		'invoice' => '<path d="M5 3h9l5 5v13H5zM14 3v5h5M8.5 13h7M8.5 17h5"/>',
	);
	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}
	return sprintf(
		'<svg class="i ico-%1$s" width="%2$d" height="%2$d" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">%3$s</svg>',
		esc_attr( $name ),
		(int) $size,
		$paths[ $name ]
	);
}

/**
 * Parse a tier string like "5:4, 10:8, 25:12" into [[min_qty, percent], ...].
 *
 * @param string $str Tier definition.
 * @return array<int,array{0:int,1:float}>
 */
function ish_parse_tiers( $str ) {
	$out = array();
	foreach ( preg_split( '/[,;\n]+/', (string) $str ) as $part ) {
		if ( preg_match( '/^\s*(\d+)\s*[:=]\s*(\d+(?:[.,]\d+)?)\s*%?\s*$/', $part, $m ) ) {
			$q   = max( 1, (int) $m[1] );
			$pct = min( 90, max( 0, (float) str_replace( ',', '.', $m[2] ) ) );
			if ( $q > 1 && $pct > 0 ) {
				$out[ $q ] = array( $q, $pct );
			}
		}
	}
	ksort( $out );
	return array_values( $out );
}

/**
 * Active multilingual plugin languages as a uniform list.
 *
 * @return array<int,array{code:string,name:string,url:string,current:bool}>
 */
function ish_languages() {
	$langs = array();
	if ( function_exists( 'pll_the_languages' ) ) {
		$raw = pll_the_languages( array( 'raw' => 1, 'hide_if_empty' => 0 ) );
		foreach ( (array) $raw as $l ) {
			$langs[] = array(
				'code'    => strtoupper( substr( $l['slug'], 0, 2 ) ),
				'name'    => $l['name'],
				'url'     => $l['url'],
				'current' => ! empty( $l['current_lang'] ),
			);
		}
	} elseif ( has_filter( 'wpml_active_languages' ) ) {
		$raw = apply_filters( 'wpml_active_languages', null, array( 'skip_missing' => 0 ) );
		foreach ( (array) $raw as $l ) {
			$langs[] = array(
				'code'    => strtoupper( substr( $l['language_code'], 0, 2 ) ),
				'name'    => $l['native_name'],
				'url'     => $l['url'],
				'current' => ! empty( $l['active'] ),
			);
		}
	} elseif ( function_exists( 'ish_builtin_lang' ) && ish_builtin_lang() ) {
		foreach ( ish_lang_defs() as $code => $d ) {
			$langs[] = array(
				'code'    => strtoupper( $code ),
				'name'    => $d['name'],
				'url'     => ish_lang_url( $code ),
				'current' => ish_builtin_current() === $code,
			);
		}
	}
	return $langs;
}

/**
 * Current language code (two letters, lower case) for cache keys.
 *
 * @return string
 */
function ish_lang() {
	if ( function_exists( 'pll_current_language' ) ) {
		return (string) pll_current_language( 'slug' );
	}
	$wpml = apply_filters( 'wpml_current_language', null );
	if ( $wpml ) {
		return (string) $wpml;
	}
	if ( function_exists( 'ish_builtin_lang' ) && ish_builtin_lang() ) {
		return ish_builtin_current();
	}
	return substr( determine_locale(), 0, 2 );
}

/**
 * Default product photo bundled with the theme (used until the owner picks images).
 *
 * @param string $file File name in assets/img/defaults.
 * @return string
 */
function ish_default_img( $file ) {
	return ISH_URI . '/assets/img/defaults/' . $file;
}

/**
 * <img> for an attachment id setting, or a bundled default file.
 *
 * @param int    $id      Attachment id.
 * @param string $default Default file in assets/img/defaults ('' for none).
 * @param string $class   CSS class.
 * @param string $size    Image size.
 * @return string
 */
function ish_img_tag( $id, $default, $class = '', $size = 'medium_large' ) {
	if ( $id ) {
		$html = wp_get_attachment_image( (int) $id, $size, false, array( 'class' => $class, 'alt' => '', 'loading' => 'lazy' ) );
		if ( $html ) {
			return $html;
		}
	}
	if ( ! $default ) {
		return '';
	}
	return '<img class="' . esc_attr( $class ) . '" src="' . esc_url( ish_default_img( $default ) ) . '" alt="" loading="lazy">';
}

/**
 * Icon names offered for categories and business types.
 *
 * @return string[]
 */
function ish_icon_choices() {
	return array( 'cup', 'coffee', 'box', 'bowl', 'pizza', 'bag', 'tray', 'plate', 'cloche', 'fries', 'cake', 'chef', 'cleaver', 'truck', 'store', 'leaf', 'tag', 'print', 'box2' );
}

/**
 * Round "best price guarantee" seal (SVG).
 *
 * @param int $size Size in px.
 * @return string
 */
function ish_seal( $size = 120 ) {
	static $n = 0;
	++$n;
	$ring = __( 'BELGIUM · NETHERLANDS · BELGIUM · NETHERLANDS · ', 'ish' );
	$l1   = __( 'BEST', 'ish' );
	$l2   = __( 'PRICE', 'ish' );
	$l3   = __( 'GUARANTEE', 'ish' );
	return sprintf(
		'<svg class="seal" width="%1$d" height="%1$d" viewBox="0 0 120 120" role="img" aria-label="%2$s"><defs><path id="isr%3$d" d="M60 60m-45 0a45 45 0 1 1 90 0a45 45 0 1 1-90 0"/></defs>'
		. '<circle cx="60" cy="60" r="58" fill="#e8a33d"/><circle cx="60" cy="60" r="52" fill="none" stroke="#fff" stroke-width="1.2" stroke-dasharray="2 3"/>'
		. '<text font-size="8.6" font-weight="800" fill="#2b1a00" font-family="Poppins,Arial" letter-spacing="1.2"><textPath href="#isr%3$d">%4$s</textPath></text>'
		. '<polygon points="60,24 91,42 91,78 60,96 29,78 29,42" fill="#16683a"/><polygon points="60,29 86.5,44.5 86.5,75.5 60,91 33.5,75.5 33.5,44.5" fill="none" stroke="#7fd39f" stroke-width="1"/>'
		. '<text x="60" y="55" font-size="11" font-weight="800" fill="#fff" text-anchor="middle" font-family="Poppins,Arial">%5$s</text><text x="60" y="68" font-size="13" font-weight="800" fill="#ffd58a" text-anchor="middle" font-family="Poppins,Arial">%6$s</text>'
		. '<text x="60" y="79" font-size="7" font-weight="700" fill="#fff" text-anchor="middle" font-family="Poppins,Arial" letter-spacing=".6">%7$s</text></svg>',
		(int) $size,
		esc_attr( "$l1 $l2 $l3" ),
		$n,
		esc_html( $ring ),
		esc_html( $l1 ),
		esc_html( $l2 ),
		esc_html( $l3 )
	);
}

/**
 * Payment method badges (from the "payment methods" setting).
 *
 * @param bool $small Smaller badges.
 * @return string
 */
function ish_pay_badges( $small = false ) {
	$svg = array(
		'bancontact'   => '<path d="M9 23.5h17.5l5-8H14z" fill="#1e3764"/><path d="M27 23.5h18l5-8H32z" fill="#ffd800"/><text x="30" y="32" font-size="6.2" text-anchor="middle" fill="#1e3764" font-family="Arial" font-weight="700">Bancontact</text>',
		'visa'         => '<text x="30" y="25" font-size="15" font-weight="900" font-style="italic" fill="#1a1f71" text-anchor="middle" font-family="Arial">VISA</text>',
		'mastercard'   => '<circle cx="25" cy="19" r="9.5" fill="#eb001b"/><circle cx="35" cy="19" r="9.5" fill="#f79e1b" fill-opacity=".9"/>',
		'kbc/cbc'      => '<text x="30" y="23" font-size="11" font-weight="800" fill="#00a3e0" text-anchor="middle" font-family="Arial">KBC/CBC</text>',
		'belfius'      => '<text x="30" y="23.5" font-size="11.5" font-weight="800" fill="#c30045" text-anchor="middle" font-family="Arial">Belfius</text>',
		'apple pay'    => '<text x="30" y="23.5" font-size="10.5" font-weight="700" fill="#000" text-anchor="middle" font-family="Arial">Apple Pay</text>',
		'paypal'       => '<text x="30" y="24" font-size="12.5" font-weight="800" font-style="italic" text-anchor="middle" font-family="Arial"><tspan fill="#003087">Pay</tspan><tspan fill="#009cde">Pal</tspan></text>',
		'ideal'        => '<rect x="20" y="8" width="20" height="22" rx="4" fill="#cc0066"/><text x="30" y="22.5" font-size="5.6" font-weight="800" fill="#fff" text-anchor="middle" font-family="Arial">iDEAL</text>',
	);
	$out = '';
	foreach ( array_filter( array_map( 'trim', explode( ',', (string) ish_mod( 'payment_methods' ) ) ) ) as $name ) {
		$key  = strtolower( $name );
		$body = $svg[ $key ] ?? '<text x="30" y="23" font-size="8.5" font-weight="700" fill="#16683a" text-anchor="middle" font-family="Arial">' . esc_html( $name ) . '</text>';
		$out .= '<span title="' . esc_attr( $name ) . '"><svg viewBox="0 0 60 38" role="img" aria-label="' . esc_attr( $name ) . '">' . $body . '</svg></span>';
	}
	return '<div class="pays' . ( $small ? ' sm' : '' ) . '">' . $out . '</div>';
}

/**
 * URL of a starter page by slug, with a fallback.
 *
 * @param string $slug     Page slug.
 * @param string $fallback Fallback URL.
 * @return string
 */
function ish_page_url( $slug, $fallback = '' ) {
	$p = get_page_by_path( $slug );
	if ( $p ) {
		$id = (int) apply_filters( 'wpml_object_id', $p->ID, 'page', true );
		if ( function_exists( 'pll_get_post' ) ) {
			$id = (int) ( pll_get_post( $p->ID ) ? pll_get_post( $p->ID ) : $p->ID );
		}
		return get_permalink( $id );
	}
	return $fallback ? $fallback : home_url( '/' );
}

/**
 * Short label of a category name: "Soep & salade" -> "Soep".
 *
 * @param string $name Name.
 * @return string
 */
function ish_short_name( $name ) {
	$n = trim( (string) preg_replace( '/\s*(&|&amp;|\+|,).*$/u', '', html_entity_decode( (string) $name ) ) );
	return '' !== $n ? $n : (string) $name;
}

