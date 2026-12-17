<?php
/**
 * SEO basics that work with or without an SEO plugin.
 *
 * - Filtered / sorted shop URLs get noindex,follow (no thin duplicates).
 * - hreflang: Polylang and WPML print the language alternates; the theme
 *   adds x-default (pointing to Dutch) to their output.
 * - Meta description and Open Graph fallback when no SEO plugin is active
 *   (Rank Math or Yoast recommended; they take over automatically).
 *
 * @package ISH
 */

defined( 'ABSPATH' ) || exit;

/**
 * Is a dedicated SEO plugin active?
 *
 * @return bool
 */
function ish_seo_plugin_active() {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) || defined( 'SEOPRESS_VERSION' );
}

/**
 * Does the current URL carry filter or sort parameters?
 *
 * @return bool
 */
function ish_is_filtered() {
	foreach ( array_keys( $_GET ) as $k ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( 0 === strpos( $k, 'filter_' ) || 0 === strpos( $k, 'query_type_' ) || in_array( $k, array( 'min_price', 'max_price', 'orderby', 'in_stock', 'sector_filter', 'rating_filter' ), true ) ) {
			return true;
		}
	}
	return false;
}

add_filter(
	'wp_robots',
	function ( $robots ) {
		if ( ish_is_filtered() || ( function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() ) ) ) {
			$robots['noindex'] = true;
			$robots['follow']  = true;
			unset( $robots['max-image-preview'] );
		}
		return $robots;
	}
);

/* Rank Math / Yoast also respect our noindex on filtered URLs. */
add_filter(
	'rank_math/frontend/robots',
	function ( $r ) {
		if ( ish_is_filtered() ) {
			$r['index'] = 'noindex';
		}
		return $r;
	}
);
add_filter(
	'wpseo_robots',
	function ( $r ) {
		return ish_is_filtered() ? 'noindex, follow' : $r;
	}
);

/**
 * Default-language code for x-default (Dutch, the main shop language).
 *
 * @return string
 */
function ish_default_lang() {
	if ( function_exists( 'pll_default_language' ) ) {
		return (string) pll_default_language( 'slug' );
	}
	$d = apply_filters( 'wpml_default_language', null );
	return $d ? (string) $d : 'nl';
}

/* Polylang: add x-default. */
add_filter(
	'pll_rel_hreflang_attributes',
	function ( $hreflangs ) {
		if ( is_array( $hreflangs ) && ! isset( $hreflangs['x-default'] ) ) {
			$def = ish_default_lang();
			foreach ( $hreflangs as $code => $url ) {
				if ( 0 === strpos( strtolower( (string) $code ), $def ) ) {
					$hreflangs['x-default'] = $url;
					break;
				}
			}
		}
		return $hreflangs;
	}
);

/* WPML: add x-default when missing. */
add_filter(
	'wpml_hreflangs',
	function ( $hreflangs ) {
		if ( is_array( $hreflangs ) && ! isset( $hreflangs['x-default'] ) ) {
			$def = ish_default_lang();
			foreach ( $hreflangs as $code => $url ) {
				if ( 0 === strpos( strtolower( (string) $code ), $def ) ) {
					$hreflangs['x-default'] = $url;
					break;
				}
			}
		}
		return $hreflangs;
	}
);

/**
 * Description for the current page (fallback only).
 *
 * @return string
 */
function ish_meta_description() {
	$d = '';
	if ( is_front_page() ) {
		$d = get_bloginfo( 'description' );
		if ( ! $d ) {
			$d = wp_strip_all_tags( ish_t( 'seo_text' ) );
		}
	} elseif ( is_tax() || is_category() || is_tag() ) {
		$d = term_description();
	} elseif ( function_exists( 'is_product' ) && is_product() ) {
		$p = wc_get_product( get_queried_object_id() );
		$d = $p ? ( $p->get_short_description() ? $p->get_short_description() : $p->get_description() ) : '';
	} elseif ( is_singular() ) {
		$d = has_excerpt() ? get_the_excerpt() : get_post_field( 'post_content', get_queried_object_id() );
	}
	$d = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( strip_shortcodes( (string) $d ) ) ) );
	return mb_strlen( $d ) > 158 ? rtrim( mb_substr( $d, 0, 155 ) ) . '…' : $d;
}

add_action(
	'wp_head',
	function () {
		if ( ish_seo_plugin_active() ) {
			return;
		}
		$desc = ish_meta_description();
		if ( $desc ) {
			echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
		}
		$title = wp_get_document_title();
		$img   = '';
		if ( is_singular() && has_post_thumbnail() ) {
			$img = get_the_post_thumbnail_url( null, 'large' );
		} elseif ( is_tax() ) {
			$obj = get_queried_object();
			$iid = $obj instanceof WP_Term && function_exists( 'ish_term_image_id' ) ? ish_term_image_id( $obj ) : 0;
			$img = $iid ? wp_get_attachment_image_url( $iid, 'large' ) : '';
		}
		echo '<meta property="og:type" content="' . ( function_exists( 'is_product' ) && is_product() ? 'product' : 'website' ) . '">' . "\n";
		echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n";
		if ( $desc ) {
			echo '<meta property="og:description" content="' . esc_attr( $desc ) . '">' . "\n";
		}
		echo '<meta property="og:site_name" content="' . esc_attr( get_bloginfo( 'name' ) ) . '">' . "\n";
		echo '<meta property="og:locale" content="' . esc_attr( determine_locale() ) . '">' . "\n";
		if ( $img ) {
			echo '<meta property="og:image" content="' . esc_url( $img ) . '">' . "\n";
		}
		if ( is_tax() && ! ish_is_filtered() ) {
			$link = get_term_link( get_queried_object() );
			$page = (int) get_query_var( 'paged' );
			if ( ! is_wp_error( $link ) ) {
				echo '<link rel="canonical" href="' . esc_url( $page > 1 ? trailingslashit( $link ) . 'page/' . $page . '/' : $link ) . '">' . "\n";
			}
		}
	},
	3
);

/**
 * Term heading: the SEO H1 if set, otherwise the term name.
 *
 * @param WP_Term $term Term.
 * @return string
 */
function ish_term_h1( $term ) {
	$h = trim( (string) get_term_meta( $term->term_id, 'ish_h1', true ) );
	return $h ? $h : $term->name;
}

/* Category pages: the SEO phrase ("Koffiebekers & wegwerpbekers kopen") becomes the page title. */
add_filter(
	'document_title_parts',
	function ( $parts ) {
		if ( ish_seo_plugin_active() || ! is_tax( 'product_cat' ) ) {
			return $parts;
		}
		$t   = get_queried_object();
		$seo = $t instanceof WP_Term ? (string) get_term_meta( $t->term_id, 'ish_h1', true ) : '';
		if ( '' !== $seo ) {
			$parts['title'] = $seo;
		}
		return $parts;
	}
);

/* Keep cart, checkout and account pages out of the sitemap (they are noindex anyway). */
add_filter(
	'wp_sitemaps_posts_query_args',
	function ( $args, $post_type ) {
		if ( 'page' === $post_type && function_exists( 'wc_get_page_id' ) ) {
			$skip = array_filter( array_map( 'wc_get_page_id', array( 'cart', 'checkout', 'myaccount' ) ), function ( $id ) {
				return $id > 0;
			} );
			$args['post__not_in'] = array_merge( (array) ( $args['post__not_in'] ?? array() ), $skip );
		}
		return $args;
	},
	10,
	2
);

