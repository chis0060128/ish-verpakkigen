<?php
/**
 * Built-in languages: Dutch (default), French and English, no plugin needed.
 *
 * - Dutch lives at /, French at /fr/ and English at /en/.
 * - Theme strings come from languages/*.mo, WordPress and WooCommerce strings
 *   from their own language packs (Settings > General installs them).
 * - Product, page, category and sector texts in French and English are kept
 *   in custom fields: a "Vertalingen" box on the edit screens. An empty field
 *   falls back to the Dutch text.
 * - hreflang alternates for nl-BE, fr-BE, en and x-default.
 *
 * Switched off automatically when Polylang or WPML is active.
 *
 * @package ISH
 */

defined( 'ABSPATH' ) || exit;

/**
 * Is the built-in language system in use?
 *
 * @return bool
 */
function ish_builtin_lang() {
	static $on = null;
	if ( null === $on ) {
		$on = ! function_exists( 'pll_current_language' ) && ! defined( 'ICL_SITEPRESS_VERSION' ) && apply_filters( 'ish_builtin_languages', true );
	}
	return $on;
}

/**
 * The languages: code => locale, hreflang, label.
 *
 * @return array<string,array{locale:string,hreflang:string,name:string}>
 */
function ish_lang_defs() {
	return array(
		'nl' => array(
			'locale'   => 'nl_BE',
			'hreflang' => 'nl-BE',
			'name'     => 'Nederlands',
		),
		'fr' => array(
			'locale'   => 'fr_BE',
			'hreflang' => 'fr-BE',
			'name'     => 'Français',
		),
		'en' => array(
			'locale'   => 'en_US',
			'hreflang' => 'en',
			'name'     => 'English',
		),
	);
}

/**
 * Language codes that have a URL prefix (all but Dutch).
 *
 * @return string[]
 */
function ish_lang_extra() {
	return array( 'fr', 'en' );
}

/**
 * Current built-in language, and the request path without language prefix.
 *
 * @param string|null $set Set the language (internal).
 * @return string
 */
function ish_builtin_current( $set = null ) {
	static $lang = 'nl';
	if ( null !== $set ) {
		$lang = $set;
	}
	return $lang;
}

/**
 * Request path (with query string) as it was before the prefix was removed.
 *
 * @param string|null $set Set (internal).
 * @return string
 */
function ish_lang_request_path( $set = null ) {
	static $path = '/';
	if ( null !== $set ) {
		$path = $set;
	}
	return $path;
}

/**
 * Path of the home URL ('' for a site in the domain root).
 *
 * @return string
 */
function ish_home_path() {
	$p = wp_parse_url( get_option( 'home' ), PHP_URL_PATH );
	return $p ? untrailingslashit( $p ) : '';
}

/**
 * Detect the language from the URL and strip the prefix so WordPress
 * resolves /fr/... exactly like /... .
 */
function ish_lang_boot() {
	if ( ! ish_builtin_lang() || ( defined( 'WP_CLI' ) && WP_CLI ) || wp_doing_cron() ) {
		return;
	}
	$uri  = isset( $_SERVER['REQUEST_URI'] ) ? (string) wp_unslash( $_SERVER['REQUEST_URI'] ) : '/'; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
	$home = ish_home_path();
	$lang = 'nl';

	if ( wp_doing_ajax() ) {
		// admin-ajax from the shop front: follow the visitor's language.
		$ref = (string) wp_get_raw_referer();
		if ( false === strpos( $ref, '/wp-admin/' ) && isset( $_COOKIE['ish_lang'] ) && in_array( $_COOKIE['ish_lang'], ish_lang_extra(), true ) ) {
			$lang = sanitize_key( $_COOKIE['ish_lang'] );
		}
		ish_builtin_current( $lang );
		return;
	}
	if ( is_admin() ) {
		return;
	}

	$rel = $home && 0 === strpos( $uri, $home ) ? substr( $uri, strlen( $home ) ) : $uri;

	// REST (search suggestions, Store API): ?ish_lang=fr translates names.
	if ( 0 === strpos( $rel, '/wp-json' ) || isset( $_GET['rest_route'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		$q = isset( $_GET['ish_lang'] ) ? sanitize_key( $_GET['ish_lang'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		if ( in_array( $q, ish_lang_extra(), true ) ) {
			ish_builtin_current( $q );
		}
		return;
	}

	if ( preg_match( '#^/(' . implode( '|', ish_lang_extra() ) . ')(/|\?|$)#', $rel, $m ) ) {
		$lang = $m[1];
		$rest = substr( $rel, strlen( $lang ) + 1 );
		if ( '' === $rest || '?' === $rest[0] ) {
			$rest = '/' . $rest;
		}
		$_SERVER['REQUEST_URI'] = $home . $rest;
		$rel                    = $rest;
		// Some servers also pass the path as PATH_INFO / PHP_SELF.
		foreach ( array( 'PATH_INFO', 'PHP_SELF' ) as $k ) {
			if ( ! empty( $_SERVER[ $k ] ) ) {
				$_SERVER[ $k ] = preg_replace( '#(^|/)' . $lang . '(/|$)#', '$1', (string) $_SERVER[ $k ], 1 );
			}
		}
	}
	ish_lang_request_path( $rel );
	ish_builtin_current( $lang );

	if ( ! headers_sent() && ( $_COOKIE['ish_lang'] ?? 'nl' ) !== $lang ) {
		setcookie( 'ish_lang', $lang, time() + YEAR_IN_SECONDS, COOKIEPATH ? COOKIEPATH : '/', COOKIE_DOMAIN, is_ssl(), true );
	}
}

/**
 * Switch WordPress, WooCommerce and the theme to the visitor's language.
 */
function ish_lang_switch_locale() {
	$lang = ish_builtin_current();
	if ( 'nl' === $lang ) {
		return;
	}
	$defs   = ish_lang_defs();
	$want   = $defs[ $lang ]['locale'];
	$avail  = array_merge( array( 'en_US' ), get_available_languages() );
	$locale = $want;
	if ( 'fr' === $lang && ! in_array( $want, $avail, true ) && in_array( 'fr_FR', $avail, true ) ) {
		$locale = 'fr_FR';
	}
	$GLOBALS['ish_lang_locale'] = $locale;
	if ( in_array( $locale, $avail, true ) ) {
		switch_to_locale( $locale );
	}
	// Even without a WordPress language pack the theme's own .mo is used.
	$f = function () {
		return $GLOBALS['ish_lang_locale'];
	};
	add_filter( 'locale', $f, 99 );
	add_filter( 'determine_locale', $f, 99 );
	add_filter( 'theme_locale', $f, 99 );
}

if ( ish_builtin_lang() ) {
	ish_lang_boot();
	ish_lang_switch_locale();
}

/**
 * Translations are only applied when showing the shop, never in wp-admin.
 *
 * @return string '' for Dutch / admin, else fr or en.
 */
function ish_tr_lang() {
	if ( ! ish_builtin_lang() ) {
		return '';
	}
	$l = ish_builtin_current();
	return 'nl' === $l ? '' : $l;
}

/**
 * URL of the current page in another language.
 *
 * @param string $lang Language code.
 * @return string
 */
function ish_lang_url( $lang ) {
	$root = untrailingslashit( get_option( 'home' ) );
	$path = ish_lang_request_path();
	if ( is_404() ) {
		$path = '/';
	}
	// Keep the path; of the query only the search survives.
	$q    = wp_parse_url( $path, PHP_URL_QUERY );
	$path = (string) wp_parse_url( $path, PHP_URL_PATH );
	$keep = array();
	if ( $q ) {
		parse_str( $q, $args );
		foreach ( array( 's', 'post_type' ) as $k ) {
			if ( isset( $args[ $k ] ) ) {
				$keep[ $k ] = $args[ $k ];
			}
		}
	}
	$url = $root . ( 'nl' === $lang ? '' : '/' . $lang ) . ( '' === $path ? '/' : $path );
	return $keep ? add_query_arg( array_map( 'rawurlencode', $keep ), $url ) : $url;
}

if ( ish_builtin_lang() ) {

	/* WordPress reads the home path while it parses the request: keep it unprefixed then. */
	add_filter(
		'do_parse_request',
		function ( $do ) {
			$GLOBALS['ish_lang_parsing'] = true;
			return $do;
		},
		1
	);
	foreach ( array( 'parse_request', 'wp' ) as $hook ) {
		add_action(
			$hook,
			function () {
				$GLOBALS['ish_lang_parsing'] = false;
			},
			1
		);
	}

	/* Links on French / English pages keep the language prefix. */
	add_filter(
		'home_url',
		function ( $url, $path ) {
			$lang = ish_tr_lang();
			if ( ! $lang || is_admin() || ! empty( $GLOBALS['ish_lang_parsing'] ) ) {
				return $url;
			}
			$scheme = wp_parse_url( $url, PHP_URL_SCHEME );
			$home   = untrailingslashit( set_url_scheme( get_option( 'home' ), $scheme ? $scheme : null ) );
			if ( 0 !== strpos( $url, $home ) ) {
				return $url;
			}
			$rest = substr( $url, strlen( $home ) );
			if ( preg_match( '#^/(wp-json|wp-content|wp-admin|wp-includes|wp-login|wp-cron|xmlrpc|robots\.txt)#', $rest ) || false !== strpos( $rest, 'rest_route=' ) || preg_match( '#^/(' . implode( '|', ish_lang_extra() ) . ')(/|$)#', $rest ) ) {
				return $url;
			}
			if ( '' === $rest || '?' === $rest[0] ) {
				$rest = '/' . $rest;
			}
			return $home . '/' . $lang . $rest;
		},
		10,
		2
	);

	/* WordPress would "correct" /fr/... back to the unprefixed URL. */
	add_filter(
		'redirect_canonical',
		function ( $redirect ) {
			return ish_tr_lang() ? false : $redirect;
		}
	);

	/* Tagline. */
	add_filter(
		'option_blogdescription',
		function ( $v ) {
			$lang = ish_tr_lang();
			if ( ! $lang ) {
				return $v;
			}
			$own = (string) get_option( 'ish_blogdescription_' . $lang, '' );
			if ( $own ) {
				return $own;
			}
			$map = array(
				'Alle horecaverpakkingen' => array(
					'fr' => 'Tous les emballages horeca',
					'en' => 'All catering packaging',
				),
			);
			return $map[ $v ][ $lang ] ?? $v;
		}
	);

	/* Sitemaps: /fr/wp-sitemap.xml and /en/wp-sitemap.xml list the French and English pages. */
	add_filter(
		'robots_txt',
		function ( $out, $public ) {
			if ( $public ) {
				$root = untrailingslashit( get_option( 'home' ) );
				foreach ( ish_lang_extra() as $l ) {
					$out .= "Sitemap: {$root}/{$l}/wp-sitemap.xml\n";
				}
			}
			return $out;
		},
		20,
		2
	);
	/* No author sitemap (it shows user names). */
	add_filter(
		'wp_sitemaps_add_provider',
		function ( $provider, $name ) {
			return 'users' === $name ? false : $provider;
		},
		10,
		2
	);

	/* hreflang alternates. */
	add_action(
		'wp_head',
		function () {
			if ( is_404() || is_search() || ( function_exists( 'ish_is_filtered' ) && ish_is_filtered() ) ) {
				return;
			}
			foreach ( ish_lang_defs() as $code => $d ) {
				echo '<link rel="alternate" hreflang="' . esc_attr( $d['hreflang'] ) . '" href="' . esc_url( ish_lang_url( $code ) ) . '">' . "\n";
			}
			echo '<link rel="alternate" hreflang="x-default" href="' . esc_url( ish_lang_url( 'nl' ) ) . '">' . "\n";
		},
		2
	);
}

/* ------------------------------------------------------------------ Content */

/**
 * Translated post field.
 *
 * @param int    $id    Post id.
 * @param string $field title|excerpt|content.
 * @return string '' when there is none.
 */
function ish_post_tr( $id, $field ) {
	$lang = ish_tr_lang();
	if ( ! $lang || ! $id ) {
		return '';
	}
	return (string) get_post_meta( $id, '_ish_' . $field . '_' . $lang, true );
}

/**
 * Post types with a translation box.
 *
 * @return string[]
 */
function ish_tr_post_types() {
	return array( 'product', 'page', 'post' );
}

/**
 * Taxonomies with translation fields.
 *
 * @return string[]
 */
function ish_tr_taxonomies() {
	$t = array( 'product_cat', 'product_tag', 'ish_sector', 'category' );
	if ( function_exists( 'wc_get_attribute_taxonomy_names' ) ) {
		$t = array_merge( $t, wc_get_attribute_taxonomy_names() );
	}
	return $t;
}

if ( ish_builtin_lang() ) {

	add_filter(
		'the_title',
		function ( $title, $id = 0 ) {
			$t = ish_post_tr( (int) $id, 'title' );
			return '' !== $t ? $t : $title;
		},
		5,
		2
	);

	add_filter(
		'single_post_title',
		function ( $title, $post = null ) {
			$t = $post ? ish_post_tr( (int) $post->ID, 'title' ) : '';
			return '' !== $t ? $t : $title;
		},
		5,
		2
	);

	add_filter(
		'woocommerce_product_get_name',
		function ( $name, $product ) {
			$t = ish_post_tr( $product->get_id(), 'title' );
			return '' !== $t ? $t : $name;
		},
		5,
		2
	);

	add_filter(
		'woocommerce_product_variation_get_name',
		function ( $name, $product ) {
			$pid = $product->get_parent_id();
			$t   = ish_post_tr( $pid, 'title' );
			if ( '' === $t ) {
				return $name;
			}
			$nl = (string) get_post_field( 'post_title', $pid, 'raw' );
			return ( '' !== $nl && 0 === strpos( $name, $nl ) ) ? $t . substr( $name, strlen( $nl ) ) : $t;
		},
		5,
		2
	);

	add_filter(
		'the_content',
		function ( $content ) {
			$id = (int) get_the_ID();
			$t  = $id && in_the_loop() ? ish_post_tr( $id, 'content' ) : '';
			if ( '' === $t && $id && is_singular() && get_queried_object_id() === $id ) {
				$t = ish_post_tr( $id, 'content' );
			}
			return '' !== $t ? $t : $content;
		},
		1
	);

	add_filter(
		'get_the_excerpt',
		function ( $excerpt, $post = null ) {
			$t = $post ? ish_post_tr( (int) $post->ID, 'excerpt' ) : '';
			return '' !== $t ? $t : $excerpt;
		},
		5,
		2
	);

	add_filter(
		'woocommerce_short_description',
		function ( $excerpt ) {
			$t = ish_post_tr( (int) get_the_ID(), 'excerpt' );
			return '' !== $t ? wpautop( wp_kses_post( $t ) ) : $excerpt;
		},
		5
	);

	/* Term name and description. */
	add_filter(
		'get_term',
		function ( $term ) {
			$lang = ish_tr_lang();
			if ( ! $lang || ! $term instanceof WP_Term ) {
				return $term;
			}
			$n = (string) get_term_meta( $term->term_id, 'ish_name_' . $lang, true );
			if ( '' !== $n ) {
				$term->name = $n;
			}
			$d = (string) get_term_meta( $term->term_id, 'ish_desc_' . $lang, true );
			if ( '' !== $d ) {
				$term->description = $d;
			}
			return $term;
		},
		5
	);

	/* SEO heading, buying guide, FAQ and promo title per language. */
	add_filter(
		'get_term_metadata',
		function ( $value, $object_id, $meta_key, $single ) {
			$lang = ish_tr_lang();
			if ( ! $lang || null !== $value || ! in_array( $meta_key, array( 'ish_h1', 'ish_bottom_content', 'ish_faq', 'ish_promo_title' ), true ) ) {
				return $value;
			}
			$t = get_metadata_raw( 'term', $object_id, $meta_key . '_' . $lang, true );
			if ( is_string( $t ) && '' !== $t ) {
				return array( $t );
			}
			return $value;
		},
		10,
		4
	);

	/* Attribute names (Maat, Materiaal, Kleur...). */
	add_filter(
		'woocommerce_attribute_label',
		function ( $label ) {
			$lang = ish_tr_lang();
			if ( ! $lang ) {
				return $label;
			}
			$own = get_option( 'ish_attr_labels', array() );
			if ( ! empty( $own[ $label ][ $lang ] ) ) {
				return $own[ $label ][ $lang ];
			}
			$map = array(
				'Maat'       => array( 'Taille', 'Size' ),
				'Materiaal'  => array( 'Matériau', 'Material' ),
				'Kleur'      => array( 'Couleur', 'Colour' ),
				'Inhoud'     => array( 'Contenance', 'Capacity' ),
				'Diameter'   => array( 'Diamètre', 'Diameter' ),
				'Vorm'       => array( 'Forme', 'Shape' ),
				'Verpakking' => array( 'Conditionnement', 'Packaging' ),
				'Type'       => array( 'Type', 'Type' ),
				'Vakken'     => array( 'Compartiments', 'Compartments' ),
			);
			return isset( $map[ $label ] ) ? $map[ $label ][ 'fr' === $lang ? 0 : 1 ] : $label;
		},
		5
	);

	/* Menu items that point to a page or term follow its translation. */
	add_filter(
		'wp_nav_menu_objects',
		function ( $items ) {
			if ( ! ish_tr_lang() ) {
				return $items;
			}
			foreach ( $items as $item ) {
				if ( 'post_type' === $item->type ) {
					$t = ish_post_tr( (int) $item->object_id, 'title' );
					if ( '' !== $t && $item->post_title === '' ) {
						$item->title = $t;
					} elseif ( '' !== $t && get_post_field( 'post_title', (int) $item->object_id, 'raw' ) === $item->post_title ) {
						$item->title = $t;
					}
				} elseif ( 'taxonomy' === $item->type ) {
					$n = (string) get_term_meta( (int) $item->object_id, 'ish_name_' . ish_tr_lang(), true );
					if ( '' !== $n && '' === $item->post_title ) {
						$item->title = $n;
					}
				}
			}
			return $items;
		}
	);
}

/* ------------------------------------------------------------------ Admin */

if ( ish_builtin_lang() ) {

	add_action(
		'init',
		function () {
			$auth = function () {
				return current_user_can( 'edit_posts' );
			};
			foreach ( ish_tr_post_types() as $pt ) {
				foreach ( ish_lang_extra() as $l ) {
					foreach ( array( 'title', 'excerpt', 'content', 'specs' ) as $f ) {
						register_post_meta(
							$pt,
							'_ish_' . $f . '_' . $l,
							array(
								'type'          => 'string',
								'single'        => true,
								'show_in_rest'  => true,
								'auth_callback' => $auth,
							)
						);
					}
				}
			}
			foreach ( ish_lang_extra() as $l ) {
				foreach ( array( 'ish_name_', 'ish_desc_', 'ish_h1_', 'ish_bottom_content_', 'ish_faq_', 'ish_promo_title_' ) as $k ) {
					register_term_meta(
						'',
						$k . $l,
						array(
							'type'          => 'string',
							'single'        => true,
							'show_in_rest'  => true,
							'auth_callback' => function () {
								return current_user_can( 'manage_categories' ) || current_user_can( 'manage_product_terms' );
							},
						)
					);
				}
			}
		},
		20
	);

	add_action(
		'add_meta_boxes',
		function () {
			foreach ( ish_tr_post_types() as $pt ) {
				add_meta_box( 'ish-tr', __( 'Translations (FR / EN)', 'ish' ), 'ish_tr_meta_box', $pt, 'normal', 'default' );
			}
		}
	);

	add_action( 'save_post', 'ish_tr_save_post', 10, 2 );

	add_action(
		'admin_init',
		function () {
			foreach ( ish_tr_taxonomies() as $tax ) {
				add_action( "{$tax}_edit_form_fields", 'ish_tr_term_fields', 20, 2 );
				add_action( "edited_{$tax}", 'ish_tr_save_term', 10, 1 );
			}
		}
	);
}

/**
 * Labels for the language tabs in the admin.
 *
 * @return array<string,string>
 */
function ish_tr_admin_langs() {
	return array(
		'fr' => __( 'French', 'ish' ),
		'en' => __( 'English', 'ish' ),
	);
}

/**
 * Translations box on product / page / post edit screens.
 *
 * @param WP_Post $post Post.
 */
function ish_tr_meta_box( $post ) {
	wp_nonce_field( 'ish_tr', 'ish_tr_nonce' );
	echo '<p class="description">' . esc_html__( 'Shown on the French (/fr/) and English (/en/) site. Leave a field empty to show the Dutch text.', 'ish' ) . '</p>';
	foreach ( ish_tr_admin_langs() as $l => $label ) {
		echo '<h3 style="margin:18px 0 8px">' . esc_html( $label ) . ' <code>/' . esc_html( $l ) . '/</code></h3>';
		printf(
			'<p><label><strong>%s</strong><br><input type="text" class="widefat" name="ish_tr[title_%s]" value="%s"></label></p>',
			esc_html__( 'Title', 'ish' ),
			esc_attr( $l ),
			esc_attr( (string) get_post_meta( $post->ID, '_ish_title_' . $l, true ) )
		);
		if ( 'product' === $post->post_type ) {
			printf(
				'<p><label><strong>%s</strong><br><textarea class="widefat" rows="3" name="ish_tr[excerpt_%s]">%s</textarea></label></p>',
				esc_html__( 'Short description', 'ish' ),
				esc_attr( $l ),
				esc_textarea( (string) get_post_meta( $post->ID, '_ish_excerpt_' . $l, true ) )
			);
		}
		if ( 'product' === $post->post_type ) {
			printf(
				'<p><label><strong>%s</strong><br><textarea class="widefat" rows="4" name="ish_tr[specs_%s]">%s</textarea></label></p>',
				esc_html__( 'Specifications', 'ish' ),
				esc_attr( $l ),
				esc_textarea( (string) get_post_meta( $post->ID, '_ish_specs_' . $l, true ) )
			);
		}
		echo '<p><strong>' . esc_html( 'product' === $post->post_type ? __( 'Description', 'ish' ) : __( 'Content', 'ish' ) ) . '</strong></p>';
		wp_editor(
			(string) get_post_meta( $post->ID, '_ish_content_' . $l, true ),
			'ish_tr_content_' . $l,
			array(
				'textarea_name' => 'ish_tr[content_' . $l . ']',
				'textarea_rows' => 8,
				'media_buttons' => false,
				'teeny'         => true,
			)
		);
	}
}

/**
 * Save the translations box.
 *
 * @param int     $post_id Post id.
 * @param WP_Post $post    Post.
 */
function ish_tr_save_post( $post_id, $post ) {
	if ( ! isset( $_POST['ish_tr_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['ish_tr_nonce'] ), 'ish_tr' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) || ! in_array( $post->post_type, ish_tr_post_types(), true ) ) {
		return;
	}
	$in = isset( $_POST['ish_tr'] ) && is_array( $_POST['ish_tr'] ) ? wp_unslash( $_POST['ish_tr'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
	foreach ( ish_lang_extra() as $l ) {
		foreach ( array( 'title', 'excerpt', 'content', 'specs' ) as $f ) {
			if ( ! isset( $in[ $f . '_' . $l ] ) ) {
				continue;
			}
			$v = 'title' === $f ? sanitize_text_field( $in[ $f . '_' . $l ] ) : ( 'specs' === $f ? sanitize_textarea_field( $in[ $f . '_' . $l ] ) : wp_kses_post( $in[ $f . '_' . $l ] ) );
			if ( '' === trim( $v ) ) {
				delete_post_meta( $post_id, '_ish_' . $f . '_' . $l );
			} else {
				update_post_meta( $post_id, '_ish_' . $f . '_' . $l, $v );
			}
		}
	}
	if ( function_exists( 'ish_flush_menu_cache' ) ) {
		ish_flush_menu_cache();
	}
}

/**
 * Translation fields for a taxonomy.
 *
 * @param string $tax Taxonomy.
 * @return array<string,array{0:string,1:string}> base key => [type, label]
 */
function ish_tr_term_field_defs( $tax ) {
	$f = array(
		'ish_name_' => array( 'text', __( 'Name', 'ish' ) ),
		'ish_desc_' => array( 'textarea', __( 'Description', 'ish' ) ),
	);
	if ( in_array( $tax, array( 'product_cat', 'ish_sector' ), true ) ) {
		$f['ish_h1_']             = array( 'text', __( 'Page heading (H1)', 'ish' ) );
		$f['ish_bottom_content_'] = array( 'textarea', __( 'SEO text below the products', 'ish' ) );
		$f['ish_faq_']            = array( 'textarea', __( 'Frequently asked questions', 'ish' ) );
		$f['ish_promo_title_']    = array( 'text', __( 'Mega menu promo title', 'ish' ) );
	}
	return $f;
}

/**
 * Term edit screen: translation fields.
 *
 * @param WP_Term $term     Term.
 * @param string  $taxonomy Taxonomy.
 */
function ish_tr_term_fields( $term, $taxonomy ) {
	wp_nonce_field( 'ish_tr_term', 'ish_tr_term_nonce' );
	echo '<tr><th colspan="2"><h2 style="margin:12px 0 0">' . esc_html__( 'Translations (FR / EN)', 'ish' ) . '</h2><p class="description" style="font-weight:400">' . esc_html__( 'Leave a field empty to show the Dutch text.', 'ish' ) . '</p></th></tr>';
	foreach ( ish_tr_admin_langs() as $l => $label ) {
		foreach ( ish_tr_term_field_defs( $taxonomy ) as $base => $d ) {
			$key = $base . $l;
			$val = (string) get_metadata_raw( 'term', $term->term_id, $key, true );
			echo '<tr class="form-field"><th scope="row"><label for="' . esc_attr( $key ) . '">' . esc_html( $d[1] ) . ' (' . esc_html( strtoupper( $l ) ) . ')</label></th><td>';
			if ( 'textarea' === $d[0] ) {
				echo '<textarea id="' . esc_attr( $key ) . '" name="ish_trt[' . esc_attr( $key ) . ']" rows="4">' . esc_textarea( $val ) . '</textarea>';
			} else {
				echo '<input type="text" id="' . esc_attr( $key ) . '" name="ish_trt[' . esc_attr( $key ) . ']" value="' . esc_attr( $val ) . '">';
			}
			echo '</td></tr>';
		}
	}
}

/**
 * Save term translation fields.
 *
 * @param int $term_id Term id.
 */
function ish_tr_save_term( $term_id ) {
	if ( ! isset( $_POST['ish_tr_term_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['ish_tr_term_nonce'] ), 'ish_tr_term' ) ) {
		return;
	}
	if ( ! current_user_can( 'manage_product_terms' ) && ! current_user_can( 'manage_categories' ) ) {
		return;
	}
	$term = get_term( $term_id );
	if ( ! $term || is_wp_error( $term ) ) {
		return;
	}
	$in = isset( $_POST['ish_trt'] ) && is_array( $_POST['ish_trt'] ) ? wp_unslash( $_POST['ish_trt'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
	foreach ( ish_lang_extra() as $l ) {
		foreach ( ish_tr_term_field_defs( $term->taxonomy ) as $base => $d ) {
			$key = $base . $l;
			if ( ! isset( $in[ $key ] ) ) {
				continue;
			}
			$v = 'ish_bottom_content_' === $base ? wp_kses_post( $in[ $key ] ) : ( 'textarea' === $d[0] ? sanitize_textarea_field( $in[ $key ] ) : sanitize_text_field( $in[ $key ] ) );
			if ( '' === trim( $v ) ) {
				delete_term_meta( $term_id, $key );
			} else {
				update_term_meta( $term_id, $key, $v );
			}
		}
	}
	if ( function_exists( 'ish_flush_menu_cache' ) ) {
		ish_flush_menu_cache();
	}
}

/* ------------------------------------------------------------------ Import */

/**
 * Fill empty FR/EN fields from languages/content-i18n.json (shipped with the theme).
 *
 * @param bool $overwrite Replace existing translations too.
 * @return int Number of fields written.
 */
function ish_tr_import( $overwrite = false ) {
	$file = ISH_DIR . '/languages/content-i18n.json';
	if ( ! is_readable( $file ) ) {
		return 0;
	}
	$data = json_decode( (string) file_get_contents( $file ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	if ( ! is_array( $data ) ) {
		return 0;
	}
	$n = 0;

	$post_set = function ( $id, $key, $val ) use ( $overwrite, &$n ) {
		if ( '' === (string) $val || ( ! $overwrite && '' !== (string) get_post_meta( $id, $key, true ) ) ) {
			return;
		}
		update_post_meta( $id, $key, wp_slash( $val ) );
		++$n;
	};
	$term_set = function ( $id, $key, $val ) use ( $overwrite, &$n ) {
		if ( '' === (string) $val || ( ! $overwrite && '' !== (string) get_metadata_raw( 'term', $id, $key, true ) ) ) {
			return;
		}
		update_term_meta( $id, $key, wp_slash( $val ) );
		++$n;
	};

	foreach ( array( 'product', 'page' ) as $pt ) {
		foreach ( (array) ( $data[ $pt ] ?? array() ) as $slug => $tr ) {
			$post = get_page_by_path( $slug, OBJECT, $pt );
			if ( ! $post ) {
				continue;
			}
			foreach ( (array) $tr as $l => $fields ) {
				foreach ( (array) $fields as $f => $val ) {
					// "nl" fills Dutch product specifications (empty fields only).
					$post_set( $post->ID, 'nl' === $l ? '_ish_' . $f : '_ish_' . $f . '_' . $l, $val );
				}
			}
		}
	}

	foreach ( (array) ( $data['terms'] ?? array() ) as $tax => $list ) {
		if ( ! taxonomy_exists( $tax ) ) {
			continue;
		}
		foreach ( (array) $list as $ref => $tr ) {
			$t = get_term_by( 'slug', $ref, $tax );
			if ( ! $t ) {
				$t = get_term_by( 'name', $ref, $tax );
			}
			if ( ! $t ) {
				// Sectors may carry a -2 suffix.
				$found = get_terms(
					array(
						'taxonomy'   => $tax,
						'hide_empty' => false,
						'search'     => $ref,
					)
				);
				foreach ( is_wp_error( $found ) ? array() : $found as $c ) {
					if ( preg_replace( '/-\d+$/', '', $c->slug ) === $ref ) {
						$t = $c;
						break;
					}
				}
			}
			if ( ! $t ) {
				continue;
			}
			foreach ( (array) $tr as $l => $fields ) {
				foreach ( (array) $fields as $f => $val ) {
					// "nl" fills the Dutch SEO text and FAQ (empty fields only).
					if ( 'nl' === $l ) {
						if ( in_array( $f, array( 'faq', 'bottom_content', 'h1' ), true ) ) {
							$term_set( $t->term_id, 'ish_' . $f, $val );
						}
						continue;
					}
					$term_set( $t->term_id, 'ish_' . $f . '_' . $l, $val );
				}
			}
		}
	}

	foreach ( (array) ( $data['mods'] ?? array() ) as $key => $tr ) {
		foreach ( (array) $tr as $l => $val ) {
			if ( '' !== (string) $val && ( $overwrite || '' === (string) get_theme_mod( 'ish_' . $key . '_' . $l, '' ) ) ) {
				set_theme_mod( 'ish_' . $key . '_' . $l, $val );
				++$n;
			}
		}
	}

	if ( function_exists( 'ish_flush_menu_cache' ) ) {
		ish_flush_menu_cache();
	}
	return $n;
}

/* ------------------------------------------------------------------ Customizer */

if ( ish_builtin_lang() ) {
	add_action(
		'customize_register',
		function ( WP_Customize_Manager $wp ) {
			if ( ! function_exists( 'ish_customizer_spec' ) ) {
				return;
			}
			$wp->add_section(
				'ish_translations',
				array(
					'title'       => __( 'Translations (FR / EN)', 'ish' ),
					'description' => __( 'Your own texts in French and English. Empty uses the standard translation.', 'ish' ),
					'panel'       => 'ish',
					'priority'    => 99,
				)
			);
			$keys = ish_translatable_mods();
			foreach ( ish_customizer_spec() as $s ) {
				foreach ( $s['fields'] as $key => $f ) {
					if ( ! in_array( $key, $keys, true ) || ! in_array( $f[0], array( 'text', 'textarea' ), true ) ) {
						continue;
					}
					foreach ( ish_tr_admin_langs() as $l => $label ) {
						$wp->add_setting(
							'ish_' . $key . '_' . $l,
							array(
								'default'           => '',
								'sanitize_callback' => 'textarea' === $f[0] ? 'wp_kses_post' : 'sanitize_text_field',
								'transport'         => 'refresh',
							)
						);
						$wp->add_control(
							'ish_' . $key . '_' . $l,
							array(
								'label'   => $f[1] . ' (' . strtoupper( $l ) . ')',
								'section' => 'ish_translations',
								'type'    => $f[0],
							)
						);
					}
				}
			}
		},
		30
	);
}
