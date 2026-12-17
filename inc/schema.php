<?php
/**
 * Structured data (JSON-LD).
 *
 * - Organization + WebSite with search box on the homepage (skipped when an
 *   SEO plugin already prints them).
 * - FAQPage for category, sector and product FAQs.
 * - WooCommerce's Product markup gets brand, VAT info, shipping and returns.
 * - BreadcrumbList comes from WooCommerce's breadcrumb.
 *
 * @package ISH
 */

defined( 'ABSPATH' ) || exit;

/**
 * Print one JSON-LD block.
 *
 * @param array $data Schema.
 */
function ish_jsonld( $data ) {
	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
}

add_action(
	'wp_footer',
	function () {
		// Organization + WebSite.
		if ( is_front_page() && ! ish_seo_plugin_active() ) {
			$logo_id = get_theme_mod( 'custom_logo' );
			$org     = array(
				'@context' => 'https://schema.org',
				'@type'    => 'Organization',
				'@id'      => home_url( '/#organization' ),
				'name'     => (string) ish_mod( 'brand_name' ),
				'url'      => home_url( '/' ),
				'logo'     => $logo_id ? wp_get_attachment_image_url( $logo_id, 'full' ) : ISH_URI . '/assets/img/logo.png',
			);
			if ( ish_mod( 'phone' ) ) {
				$org['telephone']    = (string) ish_mod( 'phone' );
				$org['contactPoint'] = array(
					'@type'             => 'ContactPoint',
					'telephone'         => (string) ish_mod( 'phone' ),
					'contactType'       => 'customer service',
					'areaServed'        => array( 'BE', 'NL', 'FR' ),
					'availableLanguage' => array( 'nl', 'fr', 'en' ),
				);
			}
			if ( ish_mod( 'email' ) ) {
				$org['email'] = (string) ish_mod( 'email' );
			}
			if ( ish_mod( 'vat_number' ) ) {
				$org['vatID'] = (string) ish_mod( 'vat_number' );
			}
			if ( ish_mod( 'address' ) ) {
				$org['address'] = array(
					'@type'          => 'PostalAddress',
					'streetAddress'  => trim( str_replace( array( "\r\n", "\n" ), ', ', (string) ish_mod( 'address' ) ) ),
					'addressCountry' => 'BE',
				);
			}
			$same = array_values( array_filter( array( ish_mod( 'facebook' ), ish_mod( 'instagram' ), ish_mod( 'linkedin' ) ) ) );
			if ( $same ) {
				$org['sameAs'] = $same;
			}
			ish_jsonld( $org );
			ish_jsonld(
				array(
					'@context'        => 'https://schema.org',
					'@type'           => 'WebSite',
					'@id'             => home_url( '/#website' ),
					'url'             => home_url( '/' ),
					'name'            => get_bloginfo( 'name' ),
					'inLanguage'      => str_replace( '_', '-', determine_locale() ),
					'publisher'       => array( '@id' => home_url( '/#organization' ) ),
					'potentialAction' => array(
						'@type'       => 'SearchAction',
						'target'      => array(
							'@type'       => 'EntryPoint',
							'urlTemplate' => home_url( '/?s={search_term_string}&post_type=product' ),
						),
						'query-input' => 'required name=search_term_string',
					),
				)
			);
		}

		// FAQ.
		$faq = array();
		if ( is_tax( array( 'product_cat', 'ish_sector' ) ) ) {
			$faq = ish_parse_faq( get_term_meta( get_queried_object_id(), 'ish_faq', true ) );
		} elseif ( function_exists( 'is_product' ) && is_product() ) {
			$p   = wc_get_product( get_queried_object_id() );
			$faq = $p ? ish_parse_faq( $p->get_meta( '_ish_faq' ) ) : array();
		}
		if ( $faq ) {
			ish_jsonld(
				array(
					'@context'   => 'https://schema.org',
					'@type'      => 'FAQPage',
					'mainEntity' => array_map(
						function ( $f ) {
							return array(
								'@type'          => 'Question',
								'name'           => $f['q'],
								'acceptedAnswer' => array(
									'@type' => 'Answer',
									'text'  => $f['a'],
								),
							);
						},
						$faq
					),
				)
			);
		}
	}
);

/* Richer Product markup. */
add_filter(
	'woocommerce_structured_data_product',
	function ( $markup, $product ) {
		$markup['brand'] = array(
			'@type' => 'Brand',
			'name'  => (string) ish_mod( 'brand_name' ),
		);
		if ( empty( $markup['sku'] ) ) {
			$markup['sku'] = (string) $product->get_id();
		}
		$offers = isset( $markup['offers'] ) && is_array( $markup['offers'] ) ? $markup['offers'] : array();
		foreach ( $offers as $i => $offer ) {
			$offers[ $i ]['itemCondition']           = 'https://schema.org/NewCondition';
			$offers[ $i ]['shippingDetails']         = array(
				'@type'               => 'OfferShippingDetails',
				'shippingRate'        => array(
					'@type'    => 'MonetaryAmount',
					'value'    => (float) ish_mod( 'shipping_cost' ),
					'currency' => get_woocommerce_currency(),
				),
				'shippingDestination' => array(
					'@type'          => 'DefinedRegion',
					'addressCountry' => 'BE',
				),
				'deliveryTime'        => array(
					'@type'        => 'ShippingDeliveryTime',
					'handlingTime' => array(
						'@type'    => 'QuantitativeValue',
						'minValue' => 0,
						'maxValue' => 1,
						'unitCode' => 'DAY',
					),
					'transitTime'  => array(
						'@type'    => 'QuantitativeValue',
						'minValue' => 1,
						'maxValue' => 2,
						'unitCode' => 'DAY',
					),
				),
			);
			$offers[ $i ]['hasMerchantReturnPolicy'] = array(
				'@type'                => 'MerchantReturnPolicy',
				'applicableCountry'    => 'BE',
				'returnPolicyCategory' => 'https://schema.org/MerchantReturnFiniteReturnWindow',
				'merchantReturnDays'   => 14,
				'returnMethod'         => 'https://schema.org/ReturnByMail',
				'returnFees'           => 'https://schema.org/ReturnShippingFees',
			);
		}
		if ( $offers ) {
			$markup['offers'] = $offers;
		}
		return $markup;
	},
	10,
	2
);
