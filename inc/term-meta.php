<?php
/**
 * Extra fields on product categories and business sectors:
 * SEO heading, bottom SEO text, FAQ, mega menu promo and (for sectors) an image.
 *
 * @package ISH
 */

defined( 'ABSPATH' ) || exit;

/**
 * Taxonomies that get the extra fields.
 *
 * @return string[]
 */
function ish_meta_taxonomies() {
	return array( 'product_cat', 'ish_sector' );
}

/**
 * Field list.
 *
 * @param string $taxonomy Taxonomy.
 * @return array<string,array{0:string,1:string,2?:string}>
 */
function ish_term_fields( $taxonomy ) {
	$f             = array();
	$f['ish_icon'] = array( 'select', __( 'Icon', 'ish' ), __( 'Shown in the mega menu and on tiles.', 'ish' ) );
	if ( 'ish_sector' === $taxonomy ) {
		$f['ish_color']        = array( 'color', __( 'Tile colour', 'ish' ), __( 'Light background colour of the sector tile, e.g. #e8f3ec.', 'ish' ) );
		$f['ish_sector_image'] = array( 'image', __( 'Image', 'ish' ), __( 'Optional. Without an image the tile shows photos of products in this sector.', 'ish' ) );
	}
	$f['ish_h1']             = array( 'text', __( 'Page heading (H1)', 'ish' ), __( 'Optional. Use the search phrase you want to rank for, e.g. “Coffee cups & disposable cups”. Empty uses the name.', 'ish' ) );
	$f['ish_bottom_content'] = array( 'editor', __( 'SEO text below the products', 'ish' ), __( 'Buying guide shown under the product grid. Use H2 headings.', 'ish' ) );
	$f['ish_faq']            = array( 'textarea', __( 'Frequently asked questions', 'ish' ), __( 'One question per line: Question | Answer. Shown as an accordion with FAQ schema for Google.', 'ish' ) );
	$f['ish_promo_image']    = array( 'image', __( 'Mega menu promo image', 'ish' ), __( 'Seasonal banner in the mega menu for this category. Empty uses the general promo from the Customizer.', 'ish' ) );
	$f['ish_promo_title']    = array( 'text', __( 'Mega menu promo title', 'ish' ) );
	$f['ish_promo_link']     = array( 'text', __( 'Mega menu promo link', 'ish' ) );
	return $f;
}

/**
 * Render one field.
 *
 * @param string $key   Meta key.
 * @param array  $f     Field.
 * @param mixed  $value Current value.
 */
function ish_term_field_input( $key, $f, $value ) {
	$id = esc_attr( $key );
	switch ( $f[0] ) {
		case 'image':
			$src = $value ? wp_get_attachment_image_url( (int) $value, 'thumbnail' ) : '';
			echo '<div class="ish-media" data-ish-media>';
			echo '<input type="hidden" name="' . $id . '" id="' . $id . '" value="' . esc_attr( (string) $value ) . '">';
			echo '<img src="' . esc_url( (string) $src ) . '" style="max-width:120px;display:' . ( $src ? 'block' : 'none' ) . ';margin-bottom:6px" alt="">';
			echo '<button type="button" class="button" data-ish-pick>' . esc_html__( 'Choose image', 'ish' ) . '</button> ';
			echo '<button type="button" class="button-link" data-ish-clear>' . esc_html__( 'Remove', 'ish' ) . '</button>';
			echo '</div>';
			break;
		case 'editor':
			wp_editor(
				(string) $value,
				$id,
				array(
					'textarea_name' => $key,
					'textarea_rows' => 10,
					'media_buttons' => false,
				)
			);
			break;
		case 'select':
			echo '<select name="' . $id . '" id="' . $id . '"><option value="">' . esc_html__( 'Automatic', 'ish' ) . '</option>';
			foreach ( ish_icon_choices() as $ic ) {
				echo '<option value="' . esc_attr( $ic ) . '"' . selected( $value, $ic, false ) . '>' . esc_html( $ic ) . '</option>';
			}
			echo '</select>';
			break;
		case 'color':
			echo '<input type="color" name="' . $id . '" id="' . $id . '" value="' . esc_attr( $value ? (string) $value : '#eaf4ee' ) . '">';
			break;
		case 'textarea':
			echo '<textarea name="' . $id . '" id="' . $id . '" rows="6" class="large-text">' . esc_textarea( (string) $value ) . '</textarea>';
			break;
		default:
			echo '<input type="text" class="regular-text" name="' . $id . '" id="' . $id . '" value="' . esc_attr( (string) $value ) . '">';
	}
	if ( ! empty( $f[2] ) ) {
		echo '<p class="description">' . esc_html( $f[2] ) . '</p>';
	}
}

add_action(
	'init',
	function () {
		foreach ( ish_meta_taxonomies() as $tax ) {
			add_action(
				"{$tax}_add_form_fields",
				function ( $taxonomy ) {
					wp_nonce_field( 'ish_term_meta', 'ish_term_nonce' );
					foreach ( ish_term_fields( $taxonomy ) as $key => $f ) {
						if ( 'editor' === $f[0] ) {
							continue; // Editor only on the edit screen.
						}
						echo '<div class="form-field"><label for="' . esc_attr( $key ) . '">' . esc_html( $f[1] ) . '</label>';
						ish_term_field_input( $key, $f, '' );
						echo '</div>';
					}
				}
			);
			add_action(
				"{$tax}_edit_form_fields",
				function ( $term, $taxonomy ) {
					wp_nonce_field( 'ish_term_meta', 'ish_term_nonce' );
					foreach ( ish_term_fields( $taxonomy ) as $key => $f ) {
						echo '<tr class="form-field"><th scope="row"><label for="' . esc_attr( $key ) . '">' . esc_html( $f[1] ) . '</label></th><td>';
						ish_term_field_input( $key, $f, get_term_meta( $term->term_id, $key, true ) );
						echo '</td></tr>';
					}
				},
				10,
				2
			);
			add_action( "created_{$tax}", 'ish_save_term_meta', 10, 1 );
			add_action( "edited_{$tax}", 'ish_save_term_meta', 10, 1 );
		}
	},
	20
);

/**
 * Save term fields.
 *
 * @param int $term_id Term id.
 */
function ish_save_term_meta( $term_id ) {
	if ( ! isset( $_POST['ish_term_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['ish_term_nonce'] ), 'ish_term_meta' ) ) {
		return;
	}
	if ( ! current_user_can( 'manage_product_terms' ) && ! current_user_can( 'manage_categories' ) ) {
		return;
	}
	$term = get_term( $term_id );
	if ( ! $term || is_wp_error( $term ) ) {
		return;
	}
	foreach ( ish_term_fields( $term->taxonomy ) as $key => $f ) {
		if ( ! isset( $_POST[ $key ] ) ) {
			continue;
		}
		$raw = wp_unslash( $_POST[ $key ] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
		switch ( $f[0] ) {
			case 'image':
				$val = absint( $raw );
				break;
			case 'editor':
				$val = wp_kses_post( $raw );
				break;
			case 'textarea':
				$val = sanitize_textarea_field( $raw );
				break;
			case 'select':
				$val = in_array( $raw, ish_icon_choices(), true ) ? $raw : '';
				break;
			case 'color':
				$val = (string) sanitize_hex_color( $raw );
				break;
			default:
				$val = sanitize_text_field( $raw );
		}
		if ( '' === $val || 0 === $val ) {
			delete_term_meta( $term_id, $key );
		} else {
			update_term_meta( $term_id, $key, $val );
		}
	}
	if ( function_exists( 'ish_flush_menu_cache' ) ) {
		ish_flush_menu_cache();
	}
}

/**
 * Image id for a category or sector.
 *
 * @param WP_Term $term Term.
 * @return int
 */
function ish_term_image_id( $term ) {
	if ( 'product_cat' === $term->taxonomy ) {
		$own = (int) get_term_meta( $term->term_id, 'thumbnail_id', true );
		return $own ? $own : ish_term_product_image( $term );
	}
	return (int) get_term_meta( $term->term_id, 'ish_sector_image', true );
}

/**
 * Parse "Question | Answer" lines.
 *
 * @param string $raw Raw text.
 * @return array<int,array{q:string,a:string}>
 */
function ish_parse_faq( $raw ) {
	$out = array();
	foreach ( preg_split( '/\r\n|\r|\n/', (string) $raw ) as $line ) {
		$parts = array_map( 'trim', explode( '|', $line, 2 ) );
		if ( count( $parts ) === 2 && '' !== $parts[0] && '' !== $parts[1] ) {
			$out[] = array(
				'q' => $parts[0],
				'a' => $parts[1],
			);
		}
	}
	return $out;
}

/**
 * FAQ accordion markup.
 *
 * @param array  $faq   Parsed FAQ.
 * @param string $title Heading.
 */
function ish_render_faq( $faq, $title = '' ) {
	if ( ! $faq ) {
		return;
	}
	echo '<section class="faq">';
	if ( $title ) {
		echo '<h2>' . esc_html( $title ) . '</h2>';
	}
	foreach ( $faq as $i => $item ) {
		echo '<details' . ( 0 === $i ? ' open' : '' ) . '><summary>' . esc_html( $item['q'] ) . '</summary><p>' . esc_html( $item['a'] ) . '</p></details>';
	}
	echo '</section>';
}

/**
 * Icon name for a category or sector (own choice or a guess from the slug).
 *
 * @param WP_Term $term Term.
 * @return string
 */
function ish_term_icon( $term ) {
	$own = (string) get_term_meta( $term->term_id, 'ish_icon', true );
	if ( $own ) {
		return $own;
	}
	$map = array(
		'beker' => 'cup', 'cup' => 'cup', 'gobelet' => 'cup', 'koffie' => 'coffee', 'coffee' => 'coffee', 'cafe' => 'coffee', 'koffiebar' => 'coffee',
		'food' => 'box', 'box' => 'box', 'maaltijd' => 'box', 'soep' => 'bowl', 'salade' => 'bowl', 'soup' => 'bowl', 'pizza' => 'pizza',
		'taart' => 'cake', 'bakker' => 'cake', 'zak' => 'bag', 'tas' => 'bag', 'folie' => 'bag', 'bag' => 'bag', 'catering' => 'tray',
		'alu' => 'tray', 'traiteur' => 'chef', 'servies' => 'plate', 'bord' => 'plate', 'restaurant' => 'cloche', 'frituur' => 'fries',
		'snack' => 'fries', 'beenhouwer' => 'cleaver', 'slager' => 'cleaver', 'foodtruck' => 'truck', 'event' => 'truck',
	);
	foreach ( $map as $needle => $icon ) {
		if ( false !== strpos( $term->slug, $needle ) ) {
			return $icon;
		}
	}
	return 'sector' === $term->taxonomy || 'ish_sector' === $term->taxonomy ? 'store' : 'box2';
}

/**
 * Light tile colour for a sector.
 *
 * @param WP_Term $term Term.
 * @return string
 */
function ish_term_color( $term ) {
	$c = (string) get_term_meta( $term->term_id, 'ish_color', true );
	if ( $c ) {
		return $c;
	}
	$palette = array( '#e8f3ec', '#f6ede3', '#fdf3e2', '#fbe9e4', '#f3eefb', '#e6f0f7', '#f9e7e7', '#eef5e6' );
	return $palette[ abs( crc32( $term->slug ) ) % count( $palette ) ];
}

/**
 * Photo of the best-selling product in a category (used when the category has no image).
 *
 * @param WP_Term $term Category.
 * @return int Attachment id or 0.
 */
function ish_term_product_image( $term ) {
	static $memo = array();
	if ( isset( $memo[ $term->term_id ] ) ) {
		return $memo[ $term->term_id ];
	}
	$key = 'ish_ti_' . (int) get_option( 'ish_cache_v', 1 ) . '_' . $term->term_id;
	$id  = get_transient( $key );
	if ( false === $id ) {
		$id  = 0;
		$ids = get_posts(
			array(
				'post_type'      => 'product',
				'post_status'    => 'publish',
				'posts_per_page' => 5,
				'fields'         => 'ids',
				'no_found_rows'  => true,
				'meta_key'       => '_thumbnail_id', // phpcs:ignore WordPress.DB.SlowDBQuery
				'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'ASC' ),
				'tax_query'      => array( // phpcs:ignore WordPress.DB.SlowDBQuery
					array(
						'taxonomy' => 'product_cat',
						'field'    => 'term_id',
						'terms'    => array( $term->term_id ),
					),
				),
			)
		);
		foreach ( $ids as $pid ) {
			$id = (int) get_post_thumbnail_id( $pid );
			if ( $id ) {
				break;
			}
		}
		set_transient( $key, $id, DAY_IN_SECONDS );
	}
	$memo[ $term->term_id ] = (int) $id;
	return (int) $id;
}

/**
 * Buying guide below the products: one column per H2 section.
 *
 * @param string $html Guide HTML.
 */
function ish_render_guide( $html ) {
	$html = trim( (string) $html );
	if ( '' === $html ) {
		return;
	}
	$parts = preg_split( '/(?=<h2[\s>])/i', $html, -1, PREG_SPLIT_NO_EMPTY );
	echo '<section class="guide">';
	foreach ( $parts as $part ) {
		if ( '' !== trim( wp_strip_all_tags( $part ) ) ) {
			echo '<div>' . wp_kses_post( wpautop( $part ) ) . '</div>';
		}
	}
	echo '</section>';
}

