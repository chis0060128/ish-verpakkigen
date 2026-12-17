<?php
/**
 * "Shop by business": a product taxonomy for business types
 * (café, pizzeria, butcher…). Each sector gets its own SEO page at
 * /sector/<slug>/ with the same filters as a category page.
 *
 * @package ISH
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	function () {
		register_taxonomy(
			'ish_sector',
			array( 'product' ),
			array(
				'labels'            => array(
					'name'          => __( 'Business types', 'ish' ),
					'singular_name' => __( 'Business type', 'ish' ),
					'menu_name'     => __( 'Business types', 'ish' ),
					'all_items'     => __( 'All business types', 'ish' ),
					'edit_item'     => __( 'Edit business type', 'ish' ),
					'add_new_item'  => __( 'Add business type', 'ish' ),
					'search_items'  => __( 'Search business types', 'ish' ),
					'not_found'     => __( 'No business types found', 'ish' ),
				),
				'description'       => __( 'Shop by business: which kinds of horeca businesses use this product.', 'ish' ),
				'public'            => true,
				'hierarchical'      => true,
				'show_admin_column' => true,
				'show_in_rest'      => true,
				'show_in_nav_menus' => true,
				'query_var'         => true,
				'rewrite'           => array(
					'slug'         => 'sector', // Fixed: translated slugs break rewrite rules with Polylang free.
					'with_front'   => false,
					'hierarchical' => false,
				),
				'capabilities'      => array(
					'manage_terms' => 'manage_product_terms',
					'edit_terms'   => 'edit_product_terms',
					'delete_terms' => 'delete_product_terms',
					'assign_terms' => 'assign_product_terms',
				),
			)
		);
	},
	5
);

/**
 * Default sectors created by Appearance > ISH setup (Dutch, the main shop
 * language; translate them with Polylang/WPML).
 *
 * @return array<string,array{0:string,1:string,2:string,3:string}> slug => [name, description, icon, colour]
 */
function ish_default_sectors() {
	return array(
		'restaurant' => array( 'Restaurant & afhaal', 'Alles om je gerechten mee te geven: stevige maaltijdbakken, soep- en saladebakken en draagtassen die je bestelling netjes tot bij de klant brengen.', 'cloche', '#e8f3ec' ),
		'koffiebar' => array( 'Koffiebar & lunchroom', 'Koffiebekers van espresso tot grote latte, koude bekers voor ijskoffie en smoothies, en dessertbekers voor de toonbank.', 'coffee', '#f6ede3' ),
		'frituur' => array( 'Frituur & snackbar', 'Bakjes voor snacks en schotels, vetvrij papier, bekers voor frisdrank en stevige draagtassen voor grote afhaalbestellingen.', 'fries', '#fdf3e2' ),
		'pizzeria' => array( 'Pizzeria', 'Pizzadozen in dubbel kraft van 22 tot 45 cm, draagtassen, aluminiumfolie en bakjes voor salades en desserts.', 'pizza', '#fbe9e4' ),
		'bakkerij' => array( 'Bakkerij & patisserie', 'Taartdozen, papieren zakken met handvat, vetvrij papier, dessertbekers en koffiebekers voor je koffiehoek.', 'cake', '#f3eefb' ),
		'traiteur' => array( 'Traiteur & catering', 'Cateringschalen met deksel, aluminium schalen en folie, cateringboxen en borden voor buffetten en recepties.', 'chef', '#e6f0f7' ),
		'beenhouwerij' => array( 'Beenhouwerij & slagerij', 'Beenhouwersbakken in PP, saladebakken voor bereidingen, huishoudfolie en draagtassen voor de toonbank.', 'cleaver', '#f9e7e7' ),
		'foodtruck' => array( 'Foodtruck & events', 'Lichte, stapelbare verpakking voor op de baan: ronde bakken, microboxen, bekers, soepbekers en borden.', 'truck', '#eef5e6' ),
	);
}

/**
 * Sectors that have products, for the homepage and mega menu.
 *
 * @param bool $hide_empty Hide empty sectors.
 * @return WP_Term[]
 */
function ish_get_sectors( $hide_empty = false ) {
	$terms = get_terms(
		array(
			'taxonomy'   => 'ish_sector',
			'hide_empty' => $hide_empty,
			'parent'     => 0,
			'orderby'    => 'name',
		)
	);
	if ( is_wp_error( $terms ) ) {
		return array();
	}
	// Default sectors keep the order of ish_default_sectors(); others follow by name.
	$order = array_flip( array_keys( ish_default_sectors() ) );
	usort(
		$terms,
		function ( $a, $b ) use ( $order ) {
			$x = $order[ $a->slug ] ?? 99;
			$y = $order[ $b->slug ] ?? 99;
			return $x === $y ? strcasecmp( $a->name, $b->name ) : $x <=> $y;
		}
	);
	return $terms;
}

/**
 * Built-in product photos per default sector, used until the sector has
 * products with photos (or its own image).
 *
 * @param string $slug Sector slug.
 * @return string[] File names in assets/img/defaults/.
 */
function ish_sector_default_imgs( $slug, $fallback = true ) {
	$map = array(
		'restaurant'   => array( '7808', '7741', '7756' ),
		'koffiebar'    => array( '7709', '7830', '8334' ),
		'frituur'      => array( '7741', '7808', '7601' ),
		'pizzeria'     => array( '7611', '7756', '8334' ),
		'bakkerij'     => array( '8329', '8334', '8345' ),
		'traiteur'     => array( '7684', '7677', '7692' ),
		'beenhouwerij' => array( '7717', '7756', '8345' ),
		'foodtruck'    => array( '7741', '7830', '7562' ),
	);
	$base = preg_replace( '/-\d+$/', '', $slug ); // Translated copies (restaurant-2, …).
	if ( isset( $map[ $base ] ) ) {
		return $map[ $base ];
	}
	return $fallback ? array( '7684', '7830', '7756' ) : array();
}

/**
 * Data for a sector tile: up to 3 product image ids and the main categories
 * of its products (cached until products or terms change).
 *
 * @param WP_Term $term Sector.
 * @return array{imgs:int[],cats:string[]}
 */
function ish_sector_tile_data( $term ) {
	$key  = 'ish_st_' . (int) get_option( 'ish_cache_v', 1 ) . '_' . $term->term_id . '_' . ish_lang();
	$data = get_transient( $key );
	if ( false !== $data ) {
		return $data;
	}
	$data = array(
		'imgs' => array(),
		'cats' => array(),
	);
	$ids  = get_posts(
		array(
			'post_type'      => 'product',
			'post_status'    => 'publish',
			'fields'         => 'ids',
			'posts_per_page' => 12,
			'no_found_rows'  => true,
			'orderby'        => 'menu_order date',
			'order'          => 'ASC',
			'tax_query'      => array( // phpcs:ignore WordPress.DB.SlowDBQuery
				array(
					'taxonomy' => 'ish_sector',
					'field'    => 'term_id',
					'terms'    => array( $term->term_id ),
				),
			),
		)
	);
	$count = array();
	foreach ( $ids as $pid ) {
		$img = (int) get_post_thumbnail_id( $pid );
		if ( $img && count( $data['imgs'] ) < 3 ) {
			$data['imgs'][] = $img;
		}
		foreach ( wp_get_post_terms( $pid, 'product_cat', array( 'parent' => 0 ) ) as $c ) {
			$n           = ish_short_name( $c->name );
			$count[ $n ] = ( $count[ $n ] ?? 0 ) + 1;
		}
	}
	// Most used categories first, short names ("Foodboxen", "Soep").
	$names = array_keys( $count );
	usort(
		$names,
		function ( $a, $b ) use ( $count, $names ) {
			return $count[ $b ] <=> $count[ $a ] ?: array_search( $a, $names, true ) <=> array_search( $b, $names, true );
		}
	);
	$data['cats'] = array_slice( $names, 0, 3 );
	set_transient( $key, $data, DAY_IN_SECONDS );
	return $data;
}

/**
 * Sector tile markup (homepage, overview page, mega menu).
 *
 * @param WP_Term $s   Sector.
 * @param bool    $big Big tile with description.
 * @return string
 */
function ish_sector_tile( $s, $big = true ) {
	$d     = ish_sector_tile_data( $s );
	$own   = (int) get_term_meta( $s->term_id, 'ish_sector_image', true );
	$thumb = '';
	if ( $own ) {
		$thumb = wp_get_attachment_image( $own, 'woocommerce_thumbnail', false, array( 'alt' => '', 'loading' => 'lazy' ) );
	} elseif ( ish_sector_default_imgs( $s->slug, false ) ) {
		// Cut-out photos (no background) look best on the coloured tiles.
		foreach ( ish_sector_default_imgs( $s->slug ) as $f ) {
			$thumb .= '<img src="' . esc_url( ish_default_img( $f . '.webp' ) ) . '" alt="" loading="lazy" width="120" height="120">';
		}
	} else {
		foreach ( $d['imgs'] as $img ) {
			$thumb .= wp_get_attachment_image( $img, 'woocommerce_thumbnail', false, array( 'alt' => '', 'loading' => 'lazy' ) );
		}
		if ( '' === $thumb ) {
			foreach ( ish_sector_default_imgs( $s->slug ) as $f ) {
				$thumb .= '<img src="' . esc_url( ish_default_img( $f . '.webp' ) ) . '" alt="" loading="lazy" width="120" height="120">';
			}
		}
	}
	if ( ! $big ) {
		return '<a class="stile" href="' . esc_url( get_term_link( $s ) ) . '" style="--sc:' . esc_attr( ish_term_color( $s ) ) . '"><span class="si">' . ish_icon( ish_term_icon( $s ), 26 ) . '</span><b>' . esc_html( $s->name ) . '</b><span class="sth">' . $thumb . '</span></a>';
	}
	$pills = '';
	foreach ( $d['cats'] as $c ) {
		$pills .= '<span>' . esc_html( $c ) . '</span>';
	}
	return '<a class="sec-t" href="' . esc_url( get_term_link( $s ) ) . '" style="--sc:' . esc_attr( ish_term_color( $s ) ) . '"><span class="si">' . ish_icon( ish_term_icon( $s ), 30 ) . '</span><b>' . esc_html( $s->name ) . '</b>' . ( $pills ? '<span class="pills">' . $pills . '</span>' : '' ) . '<span class="sth">' . $thumb . '</span><span class="go">' . esc_html__( 'View', 'ish' ) . ' ' . ish_icon( 'chev', 14 ) . '</span></a>';
}

/* [ish_sectors] shortcode: grid of all business types. */
add_shortcode(
	'ish_sectors',
	function () {
		$out = '';
		foreach ( ish_get_sectors( false ) as $s ) {
			$out .= ish_sector_tile( $s );
		}
		return '<div class="secgrid">' . $out . '</div>';
	}
);
