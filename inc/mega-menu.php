<?php
/**
 * Mega menu built from product categories: left a list of main categories,
 * right their sub-categories (or top products) with photos and a seasonal
 * promo banner. Output is cached per language and rebuilt automatically when
 * products, categories or Customizer settings change.
 *
 * @package ISH
 */

defined( 'ABSPATH' ) || exit;

/**
 * Bump the cache version (menu + filter caches).
 */
function ish_flush_menu_cache() {
	if ( function_exists( 'ish_flush_filter_cache' ) ) {
		ish_flush_filter_cache();
	} else {
		update_option( 'ish_cache_v', (int) get_option( 'ish_cache_v', 1 ) + 1, true );
	}
}
add_action( 'created_product_cat', 'ish_flush_menu_cache' );
add_action( 'created_ish_sector', 'ish_flush_menu_cache' );

/**
 * Main product categories (without "Uncategorized").
 *
 * @return WP_Term[]
 */
function ish_top_categories() {
	$terms = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'parent'     => 0,
			'hide_empty' => true,
			'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
		)
	);
	return is_wp_error( $terms ) ? array() : $terms;
}

/**
 * Seasonal promo card (mega menu right column).
 *
 * @param WP_Term|null $term Category with its own promo image, or null for the general promo.
 * @param string       $attr Extra attributes.
 * @return string
 */
function ish_mega_promo( $term = null, $attr = '' ) {
	$theme = (string) ish_mod( 'mega_promo_theme' );
	$img1  = (int) ish_mod( 'mega_promo_image' );
	$img2  = (int) ish_mod( 'mega_promo_image2' );
	$ey    = ish_t( 'mega_promo_eyebrow' );
	$title = ish_t( 'mega_promo_title' );
	$badge = array_pad( explode( '|', ish_t( 'mega_promo_badge' ) ), 2, '' );
	$cta   = ish_t( 'mega_promo_button' );
	$link  = ish_link( 'mega_promo_link' );
	$pics  = ish_img_tag( $img1, '7684.webp', 'p0' ) . ish_img_tag( $img2, '7692.webp', 'p1' );
	if ( $term ) {
		$own = (int) get_term_meta( $term->term_id, 'ish_promo_image', true );
		if ( $own ) {
			$pics  = ish_img_tag( $own, '', 'p0' );
			$t     = (string) get_term_meta( $term->term_id, 'ish_promo_title', true );
			$title = $t ? $t : $term->name;
			$l     = (string) get_term_meta( $term->term_id, 'ish_promo_link', true );
			$link  = $l ? $l : get_term_link( $term );
			$ey    = '';
			$badge = array( '', '' );
		}
	}
	return '<a class="mpromo th-' . esc_attr( $theme ? $theme : 'red' ) . '" href="' . esc_url( $link ) . '"' . $attr . '>'
		. ( $ey ? '<span class="ey">' . esc_html( $ey ) . '</span>' : '' )
		. '<b>' . esc_html( $title ) . '</b><span class="pl">' . $pics . '</span>'
		. ( trim( $badge[1] ) ? '<span class="dot"><small>' . esc_html( $badge[0] ) . '</small>' . esc_html( $badge[1] ) . '</span>' : '' )
		. ( $cta ? '<span class="go">' . esc_html( $cta ) . ' ›</span>' : '' ) . '</a>';
}

/**
 * "Shop by size" chips for a category: values of the attribute with the
 * most different values among its products.
 *
 * @param WP_Term $cat Category.
 * @return string
 */
function ish_mega_size_chips( $cat ) {
	$ids = get_posts(
		array(
			'post_type'      => 'product',
			'post_status'    => 'publish',
			'fields'         => 'ids',
			'posts_per_page' => 300,
			'no_found_rows'  => true,
			'tax_query'      => array( // phpcs:ignore WordPress.DB.SlowDBQuery
				array(
					'taxonomy' => 'product_cat',
					'field'    => 'term_id',
					'terms'    => array( $cat->term_id ),
				),
			),
		)
	);
	if ( ! $ids ) {
		return '';
	}
	$best = null;
	foreach ( wc_get_attribute_taxonomies() as $a ) {
		$tax = wc_attribute_taxonomy_name( $a->attribute_name );
		if ( ! taxonomy_exists( $tax ) ) {
			continue;
		}
		$terms = wp_get_object_terms( $ids, $tax );
		if ( is_wp_error( $terms ) || count( $terms ) < 2 ) {
			continue;
		}
		$score = count( $terms ) + ( preg_match( '/(inhoud|volume|maat|size|taille|oz|diam|cc|ml|cm)/i', $a->attribute_name . $a->attribute_label ) ? 50 : 0 );
		if ( ! $best || $score > $best[0] ) {
			$best = array( $score, $a, $terms );
		}
	}
	if ( ! $best ) {
		return '';
	}
	$terms = $best[2];
	usort(
		$terms,
		function ( $x, $y ) {
			return strnatcasecmp( $x->name, $y->name );
		}
	);
	$base  = get_term_link( $cat );
	$chips = '';
	foreach ( array_slice( $terms, 0, 6 ) as $t ) {
		$url    = add_query_arg(
			array(
				'filter_' . $best[1]->attribute_name     => $t->slug,
				'query_type_' . $best[1]->attribute_name => 'or',
			),
			$base
		);
		$chips .= '<a href="' . esc_url( $url ) . '" rel="nofollow">' . esc_html( $t->name ) . '</a>';
	}
	/* translators: %s: attribute name, e.g. Volume */
	return '<div class="msz"><span>' . esc_html( sprintf( __( 'Shop by %s', 'ish' ), strtolower( $best[1]->attribute_label ) ) ) . '</span>' . $chips . '</div>';
}

/**
 * Build both mega menu panels.
 *
 * @return string
 */
function ish_build_mega_menu() {
	$cats = ish_top_categories();
	$html = '';
	if ( $cats ) {
		$left   = '';
		$panes  = '';
		$promos = '';
		$own    = false;
		foreach ( $cats as $c ) {
			if ( get_term_meta( $c->term_id, 'ish_promo_image', true ) ) {
				$own = true;
			}
		}
		foreach ( $cats as $i => $c ) {
			$mc    = ' data-mc="' . (int) $c->term_id . '"';
			$left .= '<li><a href="' . esc_url( get_term_link( $c ) ) . '"' . $mc . ( 0 === $i ? ' class="on"' : '' ) . '>' . ish_icon( ish_term_icon( $c ), 22 ) . '<span>' . esc_html( $c->name ) . '</span>' . str_replace( 'class="i ', 'class="i ch ', ish_icon( 'chev', 14 ) ) . '</a></li>';

			$subs = '';
			$kids = get_terms(
				array(
					'taxonomy'   => 'product_cat',
					'parent'     => $c->term_id,
					'hide_empty' => true,
					'number'     => 10,
				)
			);
			if ( $kids && ! is_wp_error( $kids ) ) {
				foreach ( $kids as $k ) {
					$img = ish_term_image_id( $k );
					if ( ! $img ) {
						$first = get_posts( array( 'post_type' => 'product', 'posts_per_page' => 1, 'fields' => 'ids', 'tax_query' => array( array( 'taxonomy' => 'product_cat', 'terms' => $k->term_id ) ), 'meta_key' => '_thumbnail_id' ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
						$img   = $first ? (int) get_post_thumbnail_id( $first[0] ) : 0;
					}
					/* translators: %d: number of products */
					$subs .= '<a href="' . esc_url( get_term_link( $k ) ) . '"><span class="th">' . ( $img ? wp_get_attachment_image( $img, 'thumbnail', false, array( 'alt' => '', 'loading' => 'lazy' ) ) : '' ) . '</span><span><b>' . esc_html( $k->name ) . '</b><small>' . esc_html( sprintf( _n( '%d product', '%d products', $k->count, 'ish' ), $k->count ) ) . '</small></span></a>';
				}
			} else {
				foreach ( wc_get_products( array( 'status' => 'publish', 'limit' => 8, 'category' => array( $c->slug ), 'visibility' => 'catalog', 'orderby' => 'menu_order', 'order' => 'ASC' ) ) as $p ) {
					$subs .= '<a href="' . esc_url( $p->get_permalink() ) . '"><span class="th">' . $p->get_image( 'thumbnail', array( 'alt' => '', 'loading' => 'lazy' ) ) . '</span><span><b>' . esc_html( $p->get_name() ) . '</b>' . ( ish_units( $p ) ? '<small>' . esc_html( sprintf( /* translators: %s: pieces */ __( 'Per box: %s pcs', 'ish' ), number_format_i18n( ish_units( $p ) ) ) ) . '</small>' : '' ) . '</span></a>';
				}
			}
			/* translators: %d: number of products */
			$panes .= '<div class="mpane"' . $mc . ( 0 === $i ? '' : ' hidden' ) . '><div class="mh"><b>' . esc_html( $c->name ) . '</b><a href="' . esc_url( get_term_link( $c ) ) . '">' . esc_html( sprintf( __( 'View all %d', 'ish' ), $c->count ) ) . ' ›</a></div><div class="msubs">' . $subs . '</div>' . ish_mega_size_chips( $c ) . '</div>';
			if ( $own ) {
				$promos .= ish_mega_promo( $c, $mc . ( 0 === $i ? '' : ' hidden' ) );
			}
		}
		if ( ! $own ) {
			$promos = ish_mega_promo();
		}
		$html .= '<div class="mega" id="mega-cats" hidden><div class="w"><div class="mbox"><ul class="mcats">' . $left . '</ul><div class="mpanes">' . $panes . '</div><div class="mprom">' . $promos . '</div></div></div></div>';
	}

	$sectors = function_exists( 'ish_get_sectors' ) ? ish_get_sectors( false ) : array();
	if ( $sectors ) {
		$tiles = '';
		foreach ( $sectors as $s ) {
			$tiles .= ish_sector_tile( $s, false );
		}
		$all   = get_page_by_path( 'shop-per-sector' ) ? '<a href="' . esc_url( ish_page_url( 'shop-per-sector' ) ) . '">' . esc_html__( 'All sectors', 'ish' ) . ' ›</a>' : '';
		$html .= '<div class="mega" id="mega-sectors" hidden><div class="w"><div class="mbox ms"><div class="shd"><b>' . esc_html( ish_t( 'sectors_title' ) ) . '</b><span>' . esc_html__( 'Everything for your type of business on one page', 'ish' ) . '</span>' . $all . '</div><div class="stiles">' . $tiles . '</div></div></div></div>';
	}
	return $html;
}

/**
 * Print the (cached) mega menu.
 */
function ish_mega_menu() {
	$key  = 'ish_mega_' . (int) get_option( 'ish_cache_v', 1 ) . '_' . ish_lang();
	$html = is_customize_preview() ? false : get_transient( $key );
	if ( false === $html ) {
		$html = ish_build_mega_menu();
		if ( ! is_customize_preview() ) {
			set_transient( $key, $html, DAY_IN_SECONDS );
		}
	}
	echo $html; // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts above.
}

/**
 * Fallback for the main bar when no menu is assigned: the first categories.
 */
function ish_primary_fallback() {
	echo '<ul class="menu">';
	foreach ( array_slice( ish_top_categories(), 0, 6 ) as $c ) {
		$on = is_tax( 'product_cat', $c->term_id ) ? ' class="current-menu-item"' : '';
		printf( '<li%s><a href="%s">%s%s</a></li>', $on, esc_url( get_term_link( $c ) ), ish_icon( ish_term_icon( $c ), 18 ), esc_html( preg_replace( '/\s*&.*$/', '', $c->name ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput
	}
	echo '</ul>';
}

/**
 * Green menu bar: the main categories, each with a hover panel that previews
 * a few of its products. Clicking the name opens the category page.
 * The panels are cached; the active item is marked on each request.
 */
function ish_category_nav() {
	$cats = array_slice( ish_top_categories(), 0, 6 );
	if ( ! $cats ) {
		return false;
	}
	$key   = 'ish_nav_' . (int) get_option( 'ish_cache_v', 1 ) . '_' . ish_lang();
	$items = get_transient( $key );
	if ( ! is_array( $items ) || is_customize_preview() ) {
		$items = array();
		foreach ( $cats as $c ) {
			$items[ $c->term_id ] = ish_category_nav_item( $c );
		}
		set_transient( $key, $items, DAY_IN_SECONDS );
	}
	echo '<ul class="menu">';
	foreach ( $cats as $c ) {
		$on = is_tax( 'product_cat', $c->term_id ) || ( is_product() && has_term( $c->term_id, 'product_cat' ) );
		echo '<li class="has-dd' . ( $on ? ' current-menu-item' : '' ) . '">' . ( $items[ $c->term_id ] ?? '' ) . '</li>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
	echo '</ul>';
	return true;
}

/**
 * One menu item with its product preview panel.
 *
 * @param WP_Term $c Category.
 * @return string
 */
function ish_category_nav_item( $c ) {
	$url   = get_term_link( $c );
	$short = preg_replace( '/\s*&.*$/', '', $c->name );
	$html  = '<a href="' . esc_url( $url ) . '">' . ish_icon( ish_term_icon( $c ), 18 ) . esc_html( $short ) . '</a>';
	$ps    = wc_get_products(
		array(
			'status'   => 'publish',
			'limit'    => 6,
			'category' => array( $c->slug ),
			'orderby'  => 'popularity',
			'return'   => 'objects',
		)
	);
	if ( ! $ps ) {
		return $html;
	}
	$cards = '';
	foreach ( $ps as $p ) {
		$price = (float) $p->get_price();
		$cards .= '<a class="ndp" href="' . esc_url( $p->get_permalink() ) . '"><span class="th">' . ( $p->get_image_id() ? wp_get_attachment_image( $p->get_image_id(), 'woocommerce_gallery_thumbnail', false, array( 'alt' => '', 'loading' => 'lazy' ) ) : '' ) . '</span><span class="tx"><b>' . esc_html( $p->get_name() ) . '</b>';
		if ( $price > 0 ) {
			$cards .= '<small>' . ( $p->is_type( 'variable' ) ? esc_html__( 'from', 'ish' ) . ' ' : '' ) . ish_dual_price_html( wc_get_price_excluding_tax( $p, array( 'price' => $price ) ), wc_get_price_including_tax( $p, array( 'price' => $price ) ), '', 2 ) . '</small>';
		}
		$cards .= '</span></a>';
	}
	/* translators: %d: number of products */
	$all = sprintf( __( 'View all %d', 'ish' ), (int) $c->count );
	return $html . '<div class="ndd"><div class="ndd-h"><b>' . esc_html( $c->name ) . '</b><a href="' . esc_url( $url ) . '">' . esc_html( $all ) . ' ›</a></div><div class="ndd-p">' . $cards . '</div></div>';
}
