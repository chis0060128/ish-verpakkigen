<?php
/**
 * Left-hand filters on category, sector and shop pages.
 *
 * Filters are built from the product attributes actually used in the current
 * category, so cups get "Volume" and "Material", pizza boxes get "Size", etc.
 * Create attributes once under Products > Attributes (e.g. Volume, Size,
 * Material, Colour, Diameter) and pick them on each product.
 *
 * Uses WooCommerce's own filter URLs (?filter_volume=8-oz,12-oz), so no
 * extra query code is needed for attributes. Filter links are plain links:
 * they work without JavaScript and are marked noindex in seo.php.
 *
 * @package ISH
 */

defined( 'ABSPATH' ) || exit;

/**
 * Visible product ids for the current archive (cached).
 *
 * @return int[]
 */
function ish_archive_product_ids() {
	$obj = get_queried_object();
	$key = 'ish_ids_' . (int) get_option( 'ish_cache_v', 1 ) . '_' . ( $obj instanceof WP_Term ? $obj->taxonomy . '_' . $obj->term_id : 'shop' ) . '_' . ish_lang();
	$ids = get_transient( $key );
	if ( false !== $ids ) {
		return $ids;
	}
	$tax_query = array(
		array(
			'taxonomy' => 'product_visibility',
			'field'    => 'name',
			'terms'    => array( 'exclude-from-catalog' ),
			'operator' => 'NOT IN',
		),
	);
	if ( $obj instanceof WP_Term ) {
		$tax_query[] = array(
			'taxonomy'         => $obj->taxonomy,
			'field'            => 'term_id',
			'terms'            => array( $obj->term_id ),
			'include_children' => true,
		);
	}
	$ids = get_posts(
		array(
			'post_type'        => 'product',
			'post_status'      => 'publish',
			'fields'           => 'ids',
			'posts_per_page'   => 2000,
			'no_found_rows'    => true,
			'tax_query'        => $tax_query, // phpcs:ignore WordPress.DB.SlowDBQuery
			'suppress_filters' => false,
		)
	);
	set_transient( $key, $ids, 12 * HOUR_IN_SECONDS );
	return $ids;
}

/**
 * Filter groups for the current archive: attribute taxonomy => terms with counts.
 *
 * @return array<string,array{label:string,param:string,terms:array}>
 */
function ish_filter_groups() {
	$ids = ish_archive_product_ids();
	if ( ! $ids ) {
		return array();
	}
	$groups = array();
	foreach ( wc_get_attribute_taxonomies() as $attr ) {
		$tax = wc_attribute_taxonomy_name( $attr->attribute_name );
		if ( ! taxonomy_exists( $tax ) ) {
			continue;
		}
		$rows = wp_get_object_terms( $ids, $tax, array( 'fields' => 'all_with_object_id' ) );
		if ( is_wp_error( $rows ) || ! $rows ) {
			continue;
		}
		$terms = array();
		foreach ( $rows as $t ) {
			if ( ! isset( $terms[ $t->slug ] ) ) {
				$terms[ $t->slug ] = array(
					'name'  => $t->name,
					'slug'  => $t->slug,
					'count' => 0,
				);
			}
			++$terms[ $t->slug ]['count'];
		}
		if ( count( $terms ) < 1 ) {
			continue;
		}
		uasort(
			$terms,
			function ( $a, $b ) {
				return strnatcasecmp( $a['name'], $b['name'] );
			}
		);
		$groups[ $tax ] = array(
			'label' => wc_attribute_label( $tax ),
			'param' => 'filter_' . $attr->attribute_name,
			'terms' => $terms,
		);
	}
	// Size first, then material and colour (like the shop preview).
	$rank = array( 'pa_maat' => 1, 'pa_inhoud' => 2, 'pa_materiaal' => 3, 'pa_kleur' => 4 );
	uksort(
		$groups,
		function ( $a, $b ) use ( $rank ) {
			return ( $rank[ $a ] ?? 9 ) <=> ( $rank[ $b ] ?? 9 ) ?: strcmp( $a, $b );
		}
	);
	// Business types as a filter on category pages.
	$obj = get_queried_object();
	if ( taxonomy_exists( 'ish_sector' ) && ! ( $obj instanceof WP_Term && 'ish_sector' === $obj->taxonomy ) ) {
		$rows = wp_get_object_terms( $ids, 'ish_sector', array( 'fields' => 'all_with_object_id' ) );
		if ( ! is_wp_error( $rows ) && $rows ) {
			$terms = array();
			foreach ( $rows as $t ) {
				$terms[ $t->slug ] = $terms[ $t->slug ] ?? array(
					'name'  => $t->name,
					'slug'  => $t->slug,
					'count' => 0,
				);
				++$terms[ $t->slug ]['count'];
			}
			$groups['ish_sector'] = array(
				'label' => __( 'Business type', 'ish' ),
				'param' => 'sector_filter',
				'terms' => $terms,
			);
		}
	}
	return $groups;
}

/**
 * Currently chosen values for a filter parameter.
 *
 * @param string $param Query parameter.
 * @return string[]
 */
function ish_chosen( $param ) {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$raw = isset( $_GET[ $param ] ) ? sanitize_text_field( wp_unslash( $_GET[ $param ] ) ) : '';
	return array_values( array_filter( array_map( 'sanitize_title', explode( ',', $raw ) ) ) );
}

/**
 * Current archive URL with one filter value toggled.
 *
 * @param string $param Parameter.
 * @param string $slug  Value.
 * @return string
 */
function ish_toggle_url( $param, $slug ) {
	$chosen = ish_chosen( $param );
	$chosen = in_array( $slug, $chosen, true ) ? array_diff( $chosen, array( $slug ) ) : array_merge( $chosen, array( $slug ) );
	$url    = remove_query_arg( array( $param, 'paged', 'product-page' ) );
	$url    = preg_replace( '#/page/\d+/?#', '/', $url );
	if ( $chosen ) {
		$url = add_query_arg( $param, implode( ',', $chosen ), $url );
		if ( 0 === strpos( $param, 'filter_' ) ) {
			$url = add_query_arg( 'query_type_' . substr( $param, 7 ), 'or', $url );
		}
	} elseif ( 0 === strpos( $param, 'filter_' ) ) {
		$url = remove_query_arg( 'query_type_' . substr( $param, 7 ), $url );
	}
	return $url;
}

/**
 * Sidebar markup.
 */
function ish_filters_sidebar() {
	$groups = ish_filter_groups();
	$active = array();
	$any = ish_is_filtered();
	echo '<aside class="flt" id="filters" tabindex="-1" aria-label="' . esc_attr__( 'Filters', 'ish' ) . '">';
	echo '<div class="fhd"><b>' . ish_icon( 'filter', 18 ) . esc_html__( 'Filter', 'ish' ) . '</b>'; // phpcs:ignore WordPress.Security.EscapeOutput
	if ( $any ) {
		$clean = strtok( (string) ( $_SERVER['REQUEST_URI'] ?? '' ), '?' ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
		echo '<a class="clr" rel="nofollow" href="' . esc_url( preg_replace( '#/page/\d+/?$#', '/', (string) $clean ) ) . '">' . esc_html__( 'Clear all', 'ish' ) . '</a>';
	}
	echo '<button type="button" class="btn o fclose" data-flt-close>' . esc_html__( 'Show products', 'ish' ) . '</button></div>';

	// Sub-categories (sector pages: the categories of its products are not listed here).
	$obj = get_queried_object();
	if ( ! $obj instanceof WP_Term && taxonomy_exists( 'product_cat' ) ) {
		$tops = get_terms( array( 'taxonomy' => 'product_cat', 'parent' => 0, 'hide_empty' => true, 'exclude' => array( (int) get_option( 'default_product_cat' ) ) ) );
		if ( $tops && ! is_wp_error( $tops ) ) {
			echo '<details class="fg" open><summary>' . esc_html__( 'Category', 'ish' ) . '</summary>';
			foreach ( $tops as $k ) {
				printf( '<a class="fl" href="%s">%s <small>%d</small></a>', esc_url( get_term_link( $k ) ), esc_html( $k->name ), (int) $k->count );
			}
			echo '</details>';
		}
	}

	if ( $obj instanceof WP_Term && 'product_cat' === $obj->taxonomy ) {
		$kids = get_terms( array( 'taxonomy' => 'product_cat', 'parent' => $obj->parent ? $obj->parent : $obj->term_id, 'hide_empty' => true ) );
		if ( $kids && ! is_wp_error( $kids ) ) {
			echo '<details class="fg" open><summary>' . esc_html__( 'Type', 'ish' ) . '</summary><div class="fo">';
			foreach ( $kids as $k ) {
				$on = $k->term_id === $obj->term_id;
				printf( '<a class="fl%s" href="%s"%s><i aria-hidden="true"></i><span>%s</span> <small>%d</small></a>', $on ? ' on' : '', esc_url( $on ? get_term_link( (int) $obj->parent ) : get_term_link( $k ) ), $on ? ' aria-current="true"' : '', esc_html( $k->name ), (int) $k->count );
			}
			echo '</div></details>';
		}
	}

	foreach ( $groups as $tax => $g ) {
		$chosen = ish_chosen( $g['param'] );
		$many   = count( $g['terms'] ) > 8;
		echo '<details class="fg' . ( $many ? ' long' : '' ) . '" open><summary>' . esc_html( $g['label'] ) . '</summary><div class="fo">';
		foreach ( $g['terms'] as $t ) {
			$on = in_array( $t['slug'], $chosen, true );
			if ( $on ) {
				$active[] = array( $g['param'], $t['slug'], $g['label'] . ': ' . $t['name'] );
			}
			printf(
				'<a class="fl%1$s" href="%2$s" rel="nofollow" aria-current="%3$s"><i aria-hidden="true"></i><span>%4$s</span> <small>%5$d</small></a>',
				$on ? ' on' : '',
				esc_url( ish_toggle_url( $g['param'], $t['slug'] ) ),
				$on ? 'true' : 'false',
				esc_html( $t['name'] ),
				(int) $t['count']
			);
		}
		echo '</div>';
		if ( $many ) {
			echo '<button type="button" class="linkb" data-more>' . esc_html__( 'Show more', 'ish' ) . '</button>';
		}
		echo '</details>';
	}

	// Stock filter.
	$in = ! empty( $_GET['in_stock'] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$su = $in ? remove_query_arg( array( 'in_stock', 'paged' ) ) : add_query_arg( 'in_stock', 1, remove_query_arg( 'paged' ) );
	echo '<details class="fg" open><summary>' . esc_html__( 'Availability', 'ish' ) . '</summary><a class="fl' . ( $in ? ' on' : '' ) . '" rel="nofollow" href="' . esc_url( $su ) . '"><i aria-hidden="true"></i><span>' . esc_html__( 'In stock only', 'ish' ) . '</span></a></details>';
	if ( $in ) {
		$active[] = array( 'in_stock', '1', __( 'In stock only', 'ish' ) );
	}

	// Price filter (WooCommerce supports min_price / max_price natively).
	// phpcs:disable WordPress.Security.NonceVerification.Recommended
	$min = isset( $_GET['min_price'] ) ? (float) $_GET['min_price'] : '';
	$max = isset( $_GET['max_price'] ) ? (float) $_GET['max_price'] : '';
	// phpcs:enable
	echo '<details class="fg" open><summary>' . esc_html__( 'Price per box (€)', 'ish' ) . '</summary><form class="fprice" method="get"><div>';
	echo '<label><span class="sr">' . esc_html__( 'Minimum', 'ish' ) . '</span><input type="number" name="min_price" min="0" step="1" value="' . esc_attr( (string) $min ) . '" placeholder="' . esc_attr__( 'min', 'ish' ) . '"></label>';
	echo '<label><span class="sr">' . esc_html__( 'Maximum', 'ish' ) . '</span><input type="number" name="max_price" min="0" step="1" value="' . esc_attr( (string) $max ) . '" placeholder="' . esc_attr__( 'max', 'ish' ) . '"></label>';
	echo '<button class="btn o" type="submit">' . esc_html__( 'OK', 'ish' ) . '</button></div>';
	foreach ( $_GET as $k => $v ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( in_array( $k, array( 'min_price', 'max_price', 'paged' ), true ) || is_array( $v ) ) {
			continue;
		}
		echo '<input type="hidden" name="' . esc_attr( sanitize_key( $k ) ) . '" value="' . esc_attr( sanitize_text_field( wp_unslash( $v ) ) ) . '">';
	}
	echo '</form></details>';
	if ( '' !== $min || '' !== $max ) {
		$active[] = array( 'price', '', sprintf( '€%s – €%s', '' === $min ? '0' : $min, '' === $max ? '∞' : $max ) );
	}
	get_template_part( 'template-parts/help' );
	echo '<a class="pgcard" href="' . esc_url( ish_page_url( 'prijsgarantie', ish_shop_url() ) ) . '">' . ish_seal( 70 ) . '<span><b>' . esc_html__( 'Best price guarantee', 'ish' ) . '</b><small>' . esc_html__( 'Cheaper elsewhere in BE or NL? We beat it.', 'ish' ) . '</small></span></a>'; // phpcs:ignore WordPress.Security.EscapeOutput
	echo ish_pay_badges( true ); // phpcs:ignore WordPress.Security.EscapeOutput
	echo '</aside>';

	$GLOBALS['ish_active_filters'] = $active;
}

/**
 * Chips for active filters above the grid.
 */
function ish_active_filters() {
	$active = $GLOBALS['ish_active_filters'] ?? array();
	if ( ! $active ) {
		return;
	}
	echo '<div class="active-f">';
	foreach ( $active as $a ) {
		if ( 'price' === $a[0] ) {
			$url = remove_query_arg( array( 'min_price', 'max_price', 'paged' ) );
		} elseif ( 'in_stock' === $a[0] ) {
			$url = remove_query_arg( array( 'in_stock', 'paged' ) );
		} else {
			$url = ish_toggle_url( $a[0], $a[1] );
		}
		printf( '<a href="%s" rel="nofollow">%s %s</a>', esc_url( $url ), esc_html( $a[2] ), ish_icon( 'close', 14 ) ); // phpcs:ignore WordPress.Security.EscapeOutput
	}
	$clean = strtok( (string) ( $_SERVER['REQUEST_URI'] ?? '' ), '?' ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
	echo '<a class="clear" href="' . esc_url( preg_replace( '#/page/\d+/?$#', '/', (string) $clean ) ) . '" rel="nofollow">' . esc_html__( 'Clear all filters', 'ish' ) . '</a>';
	echo '</div>';
}

/* Stock and business type filters in the main product query. */
add_action(
	'woocommerce_product_query',
	function ( $q ) {
		// phpcs:disable WordPress.Security.NonceVerification.Recommended
		if ( ! empty( $_GET['in_stock'] ) ) {
			$meta   = (array) $q->get( 'meta_query' );
			$meta[] = array(
				'key'     => '_stock_status',
				'value'   => array( 'instock', 'onbackorder' ),
				'compare' => 'IN',
			);
			$q->set( 'meta_query', $meta );
		}
		// phpcs:enable
		$sectors = ish_chosen( 'sector_filter' );
		if ( $sectors && taxonomy_exists( 'ish_sector' ) ) {
			$tq   = (array) $q->get( 'tax_query' );
			$tq[] = array(
				'taxonomy' => 'ish_sector',
				'field'    => 'slug',
				'terms'    => $sectors,
			);
			$q->set( 'tax_query', $tq );
		}
	}
);

/* Clear cached id lists when products or terms change (bump a version). */
function ish_flush_filter_cache() {
	update_option( 'ish_cache_v', (int) get_option( 'ish_cache_v', 1 ) + 1, true );
}
add_action( 'save_post_product', 'ish_flush_filter_cache' );
add_action( 'woocommerce_update_product', 'ish_flush_filter_cache' );
add_action( 'edited_term', 'ish_flush_filter_cache' );
add_action( 'delete_term', 'ish_flush_filter_cache' );
add_action( 'set_object_terms', 'ish_flush_filter_cache' );
