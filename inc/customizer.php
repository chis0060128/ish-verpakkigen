<?php
/**
 * Customizer: every shop number and homepage text the owner may want to change.
 * Appearance > Customize > ISH Verpakkingen.
 *
 * @package ISH
 */

defined( 'ABSPATH' ) || exit;

/**
 * Setting specification: section => [ key => [type, label, description?, choices?] ].
 *
 * @return array
 */
function ish_customizer_spec() {
	$themes = array(
		'red'   => __( 'Red (holidays, deals)', 'ish' ),
		'green' => __( 'Green (ISH)', 'ish' ),
		'cream' => __( 'Cream (light)', 'ish' ),
	);
	$cats   = array( '' => __( '— none —', 'ish' ) );
	$terms  = taxonomy_exists( 'product_cat' ) ? get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => false, 'parent' => 0 ) ) : array();
	foreach ( is_wp_error( $terms ) ? array() : $terms as $t ) {
		$cats[ $t->slug ] = $t->name;
	}
	foreach ( array( 'promo_1_cat', 'promo_2_cat' ) as $k ) {
		$cur = (string) ish_mod( $k );
		if ( $cur && ! isset( $cats[ $cur ] ) ) {
			$cats[ $cur ] = $cur;
		}
	}
	$spec = array(
		'ish_shop'     => array(
			'title'  => __( 'Prices, delivery & discounts', 'ish' ),
			'fields' => array(
				'free_shipping_min' => array( 'number', __( 'Free delivery from (€ excl. VAT)', 'ish' ), __( 'Used by the “ISH delivery” shipping method, the top bar and the cart progress bar.', 'ish' ) ),
				'shipping_cost'     => array( 'number', __( 'Delivery cost below that amount (€ excl. VAT)', 'ish' ) ),
				'delivery_promise'  => array( 'text', __( 'Delivery promise', 'ish' ) ),
				'tiers'             => array( 'text', __( 'Volume discount tiers', 'ish' ), __( 'Boxes:percent, comma separated. Example: 5:4, 10:8, 25:12 means 4% off from 5 boxes, 8% from 10, 12% from 25. A product can override this on its edit screen. Leave empty to switch volume discounts off.', 'ish' ) ),
				'tier_basis'        => array( 'select', __( 'Count boxes for the discount', 'ish' ), '', array(
					'product' => __( 'Per product, all sizes together', 'ish' ),
					'line'    => __( 'Per size (each cart line on its own)', 'ish' ),
				) ),
				'vat_default'       => array( 'select', __( 'Show prices by default', 'ish' ), __( 'Visitors can switch with the btw toggle in the header.', 'ish' ), array(
					'excl' => __( 'Excl. VAT (business)', 'ish' ),
					'incl' => __( 'Incl. VAT (consumer)', 'ish' ),
				) ),
				'b2b_default'       => array( 'select', __( 'Checkout: customer type selected by default', 'ish' ), '', array(
					'business' => __( 'Business', 'ish' ),
					'private'  => __( 'Private person', 'ish' ),
				) ),
				'vies_check'        => array( 'checkbox', __( 'Check VAT numbers with the EU VIES service', 'ish' ), __( 'If VIES is down the order still goes through and a note is added to the order.', 'ish' ) ),
				'reverse_charge'    => array( 'checkbox', __( 'Reverse-charge VAT for valid EU VAT numbers outside Belgium', 'ish' ), __( 'Only switch this on after checking with your accountant.', 'ish' ) ),
			),
		),
		'ish_contact'  => array(
			'title'  => __( 'Company & contact details', 'ish' ),
			'fields' => array(
				'brand_name'    => array( 'text', __( 'Company name (schema, footer)', 'ish' ) ),
				'phone'         => array( 'text', __( 'Phone', 'ish' ) ),
				'whatsapp'      => array( 'text', __( 'WhatsApp number (optional, digits only, e.g. 32471893898)', 'ish' ) ),
				'email'         => array( 'text', __( 'Email', 'ish' ) ),
				'address'       => array( 'textarea', __( 'Address (one line per row)', 'ish' ) ),
				'vat_number'    => array( 'text', __( 'Your VAT number', 'ish' ) ),
				'opening_hours' => array( 'text', __( 'Opening hours', 'ish' ) ),
				'facebook'      => array( 'url', 'Facebook URL' ),
				'instagram'     => array( 'url', 'Instagram URL' ),
				'linkedin'      => array( 'url', 'LinkedIn URL' ),
			),
		),
		'ish_topbar'   => array(
			'title'       => __( 'Top bar', 'ish' ),
			'description' => __( 'Short selling points above the header. {free} is replaced by your free-delivery amount. Leave a field empty to hide it.', 'ish' ),
			'fields'      => array(
				'usp_1' => array( 'text', __( 'Selling point 1', 'ish' ) ),
				'usp_2' => array( 'text', __( 'Selling point 2', 'ish' ) ),
				'usp_3' => array( 'text', __( 'Selling point 3', 'ish' ) ),
				'usp_4' => array( 'text', __( 'Selling point 4', 'ish' ) ),
			),
		),
		'ish_mega'     => array(
			'title'       => __( 'Mega menu (seasonal promo)', 'ish' ),
			'description' => __( 'Shown in the “All categories” menu when a category has no promo of its own. Change it per sales season. Each product category can have its own promo image: Products > Categories > edit.', 'ish' ),
			'fields'      => array(
				'mega_promo_theme'   => array( 'select', __( 'Colour', 'ish' ), '', $themes ),
				'mega_promo_image'   => array( 'image', __( 'Product photo 1 (cut-out works best)', 'ish' ) ),
				'mega_promo_image2'  => array( 'image', __( 'Product photo 2', 'ish' ) ),
				'mega_promo_eyebrow' => array( 'text', __( 'Small label', 'ish' ) ),
				'mega_promo_title'   => array( 'text', __( 'Promo title', 'ish' ) ),
				'mega_promo_badge'   => array( 'text', __( 'Round badge (two parts split by |, e.g. up to|−12%)', 'ish' ) ),
				'mega_promo_button'  => array( 'text', __( 'Button text', 'ish' ) ),
				'mega_promo_link'    => array( 'url', __( 'Promo link', 'ish' ) ),
			),
		),
		'ish_home'     => array(
			'title'       => __( 'Homepage: sections', 'ish' ),
			'description' => __( 'Switch homepage blocks on or off and set their titles.', 'ish' ),
			'fields'      => array(
				'home_hero'        => array( 'checkbox', __( 'Banner slider + promo tiles', 'ish' ) ),
				'home_usps'        => array( 'checkbox', __( 'Selling points strip', 'ish' ) ),
				'home_sectors'     => array( 'checkbox', __( 'Shop by business', 'ish' ) ),
				'sectors_title'    => array( 'text', __( 'Shop by business: small label', 'ish' ) ),
				'sectors_text'     => array( 'text', __( 'Shop by business: title', 'ish' ) ),
				'home_popular'     => array( 'checkbox', __( 'Popular products', 'ish' ) ),
				'popular_title'    => array( 'text', __( 'Popular products title', 'ish' ), __( 'Shows products marked as featured (star in the product list), otherwise best sellers.', 'ish' ) ),
				'home_duo'         => array( 'checkbox', __( 'Logo print + business account promos', 'ish' ) ),
				'home_why'         => array( 'checkbox', __( 'Best price guarantee + reasons', 'ish' ) ),
				'home_categories'  => array( 'checkbox', __( 'Category tiles', 'ish' ) ),
				'categories_title' => array( 'text', __( 'Category tiles title', 'ish' ) ),
				'home_collections' => array( 'checkbox', __( 'Category cards with sub-category links', 'ish' ) ),
				'home_helppay'     => array( 'checkbox', __( 'Help + payment methods', 'ish' ) ),
				'home_seo'         => array( 'checkbox', __( 'SEO text at the bottom', 'ish' ) ),
			),
		),
	);

	for ( $i = 1; $i <= 3; $i++ ) {
		$spec[ 'ish_hero_' . $i ] = array(
			/* translators: %d: slide number */
			'title'       => sprintf( __( 'Homepage: banner %d', 'ish' ), $i ),
			'description' => 1 === $i ? __( 'Banners rotate when more than one has a title. Badge: three parts split by |, e.g. up to|12%|off. Use a wide photo (1400 × 700).', 'ish' ) : __( 'Leave the title empty to hide this banner.', 'ish' ),
			'fields'      => array(
				"hero_{$i}_theme"   => array( 'select', __( 'Colour', 'ish' ), '', $themes ),
				"hero_{$i}_prod_1"  => array( 'image', __( 'Product photo 1 (big, cut-out works best)', 'ish' ) ),
				"hero_{$i}_prod_2"  => array( 'image', __( 'Product photo 2', 'ish' ) ),
				"hero_{$i}_prod_3"  => array( 'image', __( 'Product photo 3', 'ish' ) ),
				"hero_{$i}_image"   => array( 'image', __( 'Or: full background photo (replaces colour and product photos)', 'ish' ) ),
				"hero_{$i}_eyebrow" => array( 'text', __( 'Small label', 'ish' ) ),
				"hero_{$i}_title"   => array( 'text', __( 'Title', 'ish' ) ),
				"hero_{$i}_text"    => array( 'textarea', __( 'Text', 'ish' ) ),
				"hero_{$i}_button"  => array( 'text', __( 'Button text', 'ish' ) ),
				"hero_{$i}_link"    => array( 'url', __( 'Button link', 'ish' ) ),
				"hero_{$i}_badge"   => array( 'text', __( 'Round badge', 'ish' ) ),
			),
		);
	}
	$spec['ish_promos'] = array(
		'title'  => __( 'Homepage: promo tiles', 'ish' ),
		'description' => __( 'Each tile shows the lowest price of the chosen category, excl. or incl. VAT.', 'ish' ),
		'fields'      => array(
			'promo_1_cat'     => array( 'select', __( 'Tile 1 category', 'ish' ), '', $cats ),
			'promo_1_image'   => array( 'image', __( 'Tile 1 product photo 1', 'ish' ) ),
			'promo_1_image2'  => array( 'image', __( 'Tile 1 product photo 2', 'ish' ) ),
			'promo_1_eyebrow' => array( 'text', __( 'Tile 1 label', 'ish' ) ),
			'promo_1_title'   => array( 'text', __( 'Tile 1 title', 'ish' ) ),
			'promo_1_badge'   => array( 'text', __( 'Tile 1 corner badge (e.g. New)', 'ish' ) ),
			'promo_1_link'    => array( 'url', __( 'Tile 1 link (empty: the category)', 'ish' ) ),
			'promo_2_cat'     => array( 'select', __( 'Tile 2 category', 'ish' ), '', $cats ),
			'promo_2_image'   => array( 'image', __( 'Tile 2 product photo 1', 'ish' ) ),
			'promo_2_image2'  => array( 'image', __( 'Tile 2 product photo 2', 'ish' ) ),
			'promo_2_eyebrow' => array( 'text', __( 'Tile 2 label', 'ish' ) ),
			'promo_2_title'   => array( 'text', __( 'Tile 2 title', 'ish' ) ),
			'promo_2_badge'   => array( 'text', __( 'Tile 2 corner badge (e.g. New)', 'ish' ) ),
			'promo_2_link'    => array( 'url', __( 'Tile 2 link (empty: the category)', 'ish' ) ),
		),
	);
	$spec['ish_why'] = array(
		'title'  => __( 'Homepage: price guarantee & reasons', 'ish' ),
		'fields' => array(
			'why_title'   => array( 'text', __( 'Title', 'ish' ) ),
			'why_text'    => array( 'textarea', __( 'Text', 'ish' ) ),
			'why_button'  => array( 'text', __( 'Button text', 'ish' ) ),
			'why_link'    => array( 'url', __( 'Button link (empty: price guarantee page)', 'ish' ) ),
			'why_1_title' => array( 'text', __( 'Point 1 title', 'ish' ) ),
			'why_1_text'  => array( 'textarea', __( 'Point 1 text', 'ish' ) ),
			'why_2_title' => array( 'text', __( 'Point 2 title', 'ish' ) ),
			'why_2_text'  => array( 'textarea', __( 'Point 2 text', 'ish' ) ),
			'why_3_title' => array( 'text', __( 'Point 3 title', 'ish' ) ),
			'why_3_text'  => array( 'textarea', __( 'Point 3 text', 'ish' ) ),
			'why_4_title' => array( 'text', __( 'Point 4 title', 'ish' ) ),
			'why_4_text'  => array( 'textarea', __( 'Point 4 text', 'ish' ) ),
		),
	);
	$spec['ish_b2b_seo'] = array(
		'title'  => __( 'Homepage: promos, help & SEO text', 'ish' ),
		'fields' => array(
			'print_eyebrow' => array( 'text', __( 'Logo print: label', 'ish' ) ),
			'print_title'   => array( 'text', __( 'Logo print: title', 'ish' ) ),
			'print_text'    => array( 'textarea', __( 'Logo print: text', 'ish' ) ),
			'print_button'  => array( 'text', __( 'Logo print: button', 'ish' ) ),
			'print_link'    => array( 'url', __( 'Logo print: link (empty: logo print page)', 'ish' ) ),
			'print_image'   => array( 'image', __( 'Logo print: product photo', 'ish' ) ),
			'b2b_eyebrow'   => array( 'text', __( 'Business account: label', 'ish' ) ),
			'b2b_title'     => array( 'text', __( 'Business account: title', 'ish' ) ),
			'b2b_point_1'   => array( 'text', __( 'Business account: point 1', 'ish' ) ),
			'b2b_point_2'   => array( 'text', __( 'Business account: point 2', 'ish' ) ),
			'b2b_point_3'   => array( 'text', __( 'Business account: point 3', 'ish' ) ),
			'b2b_button'    => array( 'text', __( 'Business account: button', 'ish' ) ),
			'b2b_link'      => array( 'url', __( 'Business account: link (empty: business page)', 'ish' ) ),
			'help_title'    => array( 'text', __( 'Help box: title', 'ish' ) ),
			'help_text'     => array( 'textarea', __( 'Help box: text', 'ish' ) ),
			'pay_title'     => array( 'text', __( 'Payment box: title', 'ish' ) ),
			'pay_text'      => array( 'textarea', __( 'Payment box: text', 'ish' ) ),
			'seo_title'     => array( 'text', __( 'SEO text 1: title (H2)', 'ish' ) ),
			'seo_text'      => array( 'textarea', __( 'SEO text 1 (basic HTML allowed)', 'ish' ) ),
			'seo2_title'    => array( 'text', __( 'SEO text 2: title (H2)', 'ish' ) ),
			'seo2_text'     => array( 'textarea', __( 'SEO text 2', 'ish' ) ),
		),
	);
	$spec['ish_footer'] = array(
		'title'  => __( 'Footer', 'ish' ),
		'fields' => array(
			'newsletter_title'     => array( 'text', __( 'Newsletter title', 'ish' ) ),
			'newsletter_text'      => array( 'text', __( 'Newsletter text', 'ish' ) ),
			'newsletter_shortcode' => array( 'text', __( 'Newsletter form shortcode (MailPoet, Mailchimp…). Empty hides the form.', 'ish' ) ),
			'payment_methods'      => array( 'text', __( 'Payment methods shown (comma separated)', 'ish' ) ),
		),
	);
	return $spec;
}

add_action(
	'customize_register',
	function ( WP_Customize_Manager $wp ) {
		$d = ish_defaults();
		$wp->add_panel(
			'ish',
			array(
				'title'    => __( 'ISH Verpakkingen', 'ish' ),
				'priority' => 25,
			)
		);
		$prio = 10;
		foreach ( ish_customizer_spec() as $section => $s ) {
			$wp->add_section(
				$section,
				array(
					'title'       => $s['title'],
					'description' => $s['description'] ?? '',
					'panel'       => 'ish',
					'priority'    => $prio++,
				)
			);
			foreach ( $s['fields'] as $key => $f ) {
				$type     = $f[0];
				$sanitize = array(
					'number'   => 'ish_sanitize_number',
					'checkbox' => 'ish_sanitize_checkbox',
					'image'    => 'absint',
					'url'      => 'esc_url_raw',
					'textarea' => 'wp_kses_post',
					'select'   => 'sanitize_key',
					'text'     => 'sanitize_text_field',
				)[ $type ];
				$wp->add_setting(
					'ish_' . $key,
					array(
						'default'           => $d[ $key ] ?? '',
						'sanitize_callback' => $sanitize,
						'transport'         => 'refresh',
					)
				);
				$args = array(
					'label'       => $f[1],
					'description' => $f[2] ?? '',
					'section'     => $section,
				);
				if ( 'image' === $type ) {
					$args['mime_type'] = 'image';
					$wp->add_control( new WP_Customize_Media_Control( $wp, 'ish_' . $key, $args ) );
					continue;
				}
				$args['type'] = $type;
				if ( 'select' === $type ) {
					$args['choices'] = $f[3];
				}
				if ( 'number' === $type ) {
					$args['input_attrs'] = array(
						'min'  => 0,
						'step' => '0.01',
					);
				}
				$wp->add_control( 'ish_' . $key, $args );
			}
		}
	}
);

/**
 * @param mixed $v Value.
 * @return float
 */
function ish_sanitize_number( $v ) {
	return max( 0, (float) str_replace( ',', '.', (string) $v ) );
}

/**
 * @param mixed $v Value.
 * @return bool
 */
function ish_sanitize_checkbox( $v ) {
	return (bool) $v;
}

/**
 * Settings that change the mega menu or cached fragments clear the cache.
 */
add_action(
	'customize_save_after',
	function () {
		if ( function_exists( 'ish_flush_menu_cache' ) ) {
			ish_flush_menu_cache();
		}
	}
);
