<?php
/**
 * B2B checkout: private/business choice, company name and VAT number,
 * format check, optional EU VIES check and optional reverse charge.
 *
 * Works with the classic checkout ([woocommerce_checkout] shortcode).
 * Appearance > ISH setup can switch the checkout page to it.
 *
 * @package ISH
 */

defined( 'ABSPATH' ) || exit;

/**
 * EU member states (ISO codes; VAT prefix for Greece is EL).
 *
 * @return string[]
 */
function ish_eu_countries() {
	return array( 'AT', 'BE', 'BG', 'CY', 'CZ', 'DE', 'DK', 'EE', 'ES', 'FI', 'FR', 'GR', 'HR', 'HU', 'IE', 'IT', 'LT', 'LU', 'LV', 'MT', 'NL', 'PL', 'PT', 'RO', 'SE', 'SI', 'SK' );
}

/**
 * Normalise a VAT number: upper case, no spaces, dots or dashes. Adds the
 * country prefix when the customer typed only digits.
 *
 * @param string $vat     Raw input.
 * @param string $country Billing country.
 * @return string
 */
function ish_normalise_vat( $vat, $country = '' ) {
	$vat = strtoupper( preg_replace( '/[\s.\-\/]/', '', (string) $vat ) );
	if ( '' !== $vat && ctype_digit( substr( $vat, 0, 2 ) ) && $country ) {
		$vat = ( 'GR' === $country ? 'EL' : $country ) . $vat;
	}
	return $vat;
}

/**
 * Format check for the most common countries, generic check for the rest.
 *
 * @param string $vat Normalised VAT number.
 * @return bool
 */
function ish_vat_format_ok( $vat ) {
	$patterns = array(
		'BE' => '/^BE[01]\d{9}$/',
		'NL' => '/^NL\d{9}B\d{2}$/',
		'FR' => '/^FR[0-9A-HJ-NP-Z]{2}\d{9}$/',
		'DE' => '/^DE\d{9}$/',
		'LU' => '/^LU\d{8}$/',
	);
	$cc = substr( $vat, 0, 2 );
	if ( isset( $patterns[ $cc ] ) ) {
		return (bool) preg_match( $patterns[ $cc ], $vat );
	}
	return (bool) preg_match( '/^[A-Z]{2}[0-9A-Z]{2,13}$/', $vat );
}

/**
 * Ask the EU VIES service whether a VAT number is valid.
 *
 * @param string $vat Normalised VAT number.
 * @return bool|null true valid, false invalid, null when VIES did not answer.
 */
function ish_vies_check( $vat ) {
	$key    = 'ish_vies_' . md5( $vat );
	$cached = get_transient( $key );
	if ( false !== $cached ) {
		return 'y' === $cached;
	}
	$cc  = substr( $vat, 0, 2 );
	$num = substr( $vat, 2 );
	$res = wp_remote_get(
		'https://ec.europa.eu/taxation_customs/vies/rest-api/ms/' . rawurlencode( $cc ) . '/vat/' . rawurlencode( $num ),
		array( 'timeout' => 6 )
	);
	if ( is_wp_error( $res ) || 200 !== wp_remote_retrieve_response_code( $res ) ) {
		return null;
	}
	$body = json_decode( wp_remote_retrieve_body( $res ), true );
	if ( ! is_array( $body ) || ! isset( $body['isValid'] ) ) {
		return null;
	}
	$ok = (bool) $body['isValid'];
	set_transient( $key, $ok ? 'y' : 'n', DAY_IN_SECONDS );
	return $ok;
}

/* ---------------------------------------------------------------------------
 * Fields
 * ------------------------------------------------------------------------ */
add_filter(
	'woocommerce_billing_fields',
	function ( $fields ) {
		$fields['billing_customer_type'] = array(
			'type'     => 'radio',
			'label'    => __( 'I order as', 'ish' ),
			'options'  => array(
				'business' => __( 'Business', 'ish' ),
				'private'  => __( 'Private person', 'ish' ),
			),
			'default'  => 'private' === ish_mod( 'b2b_default' ) ? 'private' : 'business',
			'required' => false,
			'class'    => array( 'form-row-wide', 'ish-ctype' ),
			'priority' => 1,
		);
		if ( isset( $fields['billing_company'] ) ) {
			$fields['billing_company']['priority'] = 2;
			$fields['billing_company']['class']    = array( 'form-row-first', 'ish-b2b' );
			$fields['billing_company']['label']    = __( 'Company name', 'ish' );
		}
		$fields['billing_vat_number'] = array(
			'type'        => 'text',
			'label'       => __( 'VAT number', 'ish' ),
			'placeholder' => 'BE0123456789',
			'required'    => false,
			'class'       => array( 'form-row-last', 'ish-b2b' ),
			'priority'    => 3,
			'autocomplete' => 'off',
		);
		return $fields;
	}
);

/* Business fields are required when "Business" is chosen. */
add_action(
	'woocommerce_after_checkout_validation',
	function ( $data, $errors ) {
		if ( 'private' === ( $data['billing_customer_type'] ?? 'business' ) ) {
			return;
		}
		if ( empty( $data['billing_company'] ) ) {
			$errors->add( 'billing_company_required', __( 'Please enter your company name.', 'ish' ), array( 'id' => 'billing_company' ) );
		}
		$vat = ish_normalise_vat( $data['billing_vat_number'] ?? '', $data['billing_country'] ?? '' );
		if ( '' === $vat ) {
			$errors->add( 'billing_vat_required', __( 'Please enter your VAT number.', 'ish' ), array( 'id' => 'billing_vat_number' ) );
			return;
		}
		if ( ! ish_vat_format_ok( $vat ) ) {
			$errors->add( 'billing_vat_format', __( 'This VAT number does not look right. Example: BE0123456789.', 'ish' ), array( 'id' => 'billing_vat_number' ) );
			return;
		}
		if ( ish_mod( 'vies_check' ) && in_array( substr( $vat, 0, 2 ) === 'EL' ? 'GR' : substr( $vat, 0, 2 ), ish_eu_countries(), true ) ) {
			$ok = ish_vies_check( $vat );
			if ( false === $ok ) {
				$errors->add( 'billing_vat_invalid', __( 'The EU VIES service says this VAT number is not valid. Please check it.', 'ish' ), array( 'id' => 'billing_vat_number' ) );
			}
		}
	},
	10,
	2
);

/* Save the normalised number; clear business data for private customers. */
add_filter(
	'woocommerce_checkout_posted_data',
	function ( $data ) {
		if ( 'private' === ( $data['billing_customer_type'] ?? '' ) ) {
			$data['billing_vat_number'] = '';
		} elseif ( ! empty( $data['billing_vat_number'] ) ) {
			$data['billing_vat_number'] = ish_normalise_vat( $data['billing_vat_number'], $data['billing_country'] ?? '' );
		}
		return $data;
	}
);

/* ---------------------------------------------------------------------------
 * Reverse charge (optional, off by default)
 * ------------------------------------------------------------------------ */

/**
 * Should VAT be reverse charged for these posted values?
 *
 * @param array $d Posted checkout values.
 * @return bool
 */
function ish_reverse_charge_applies( $d ) {
	if ( ! ish_mod( 'reverse_charge' ) || 'private' === ( $d['billing_customer_type'] ?? '' ) ) {
		return false;
	}
	$country = $d['billing_country'] ?? '';
	$base    = WC()->countries->get_base_country();
	if ( ! $country || $country === $base || ! in_array( $country, ish_eu_countries(), true ) ) {
		return false;
	}
	$vat = ish_normalise_vat( $d['billing_vat_number'] ?? '', $country );
	return ish_vat_format_ok( $vat ) && true === ish_vies_check( $vat );
}

add_action(
	'woocommerce_checkout_update_order_review',
	function ( $post_data ) {
		parse_str( (string) $post_data, $d );
		WC()->customer->set_is_vat_exempt( ish_reverse_charge_applies( $d ) );
	}
);

add_action(
	'woocommerce_checkout_process',
	function () {
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- WooCommerce verified the checkout nonce.
		$d = wp_unslash( $_POST );
		WC()->customer->set_is_vat_exempt( ish_reverse_charge_applies( (array) $d ) );
	}
);

add_action(
	'woocommerce_checkout_order_processed',
	function ( $order_id, $posted, $order ) {
		if ( WC()->customer && WC()->customer->get_is_vat_exempt() ) {
			$order->update_meta_data( '_ish_reverse_charge', 'yes' );
			$order->add_order_note( __( 'VAT reverse charged (valid EU VAT number outside Belgium).', 'ish' ) );
			$order->save();
		}
		$vat = $order->get_meta( '_billing_vat_number' );
		if ( $vat && ish_mod( 'vies_check' ) && null === ish_vies_check( $vat ) ) {
			$order->add_order_note( __( 'VIES did not answer during checkout: check this VAT number manually.', 'ish' ) );
		}
	},
	10,
	3
);

add_action(
	'woocommerce_email_after_order_table',
	function ( $order ) {
		if ( 'yes' === $order->get_meta( '_ish_reverse_charge' ) ) {
			echo '<p><strong>' . esc_html__( 'VAT reverse charged – Article 196 of Directive 2006/112/EC.', 'ish' ) . '</strong></p>';
		}
	}
);

/* ---------------------------------------------------------------------------
 * Show the VAT number in addresses, admin and account
 * ------------------------------------------------------------------------ */
add_filter(
	'woocommerce_localisation_address_formats',
	function ( $formats ) {
		foreach ( $formats as $k => $f ) {
			$formats[ $k ] = $f . "\n{vat_number}";
		}
		return $formats;
	}
);

add_filter(
	'woocommerce_formatted_address_replacements',
	function ( $r, $args ) {
		$r['{vat_number}'] = ! empty( $args['vat_number'] ) ? __( 'VAT', 'ish' ) . ': ' . $args['vat_number'] : '';
		return $r;
	},
	10,
	2
);

add_filter(
	'woocommerce_order_formatted_billing_address',
	function ( $addr, $order ) {
		$addr['vat_number'] = $order->get_meta( '_billing_vat_number' );
		return $addr;
	},
	10,
	2
);

add_filter(
	'woocommerce_my_account_my_address_formatted_address',
	function ( $addr, $customer_id, $type ) {
		if ( 'billing' === $type ) {
			$addr['vat_number'] = get_user_meta( $customer_id, 'billing_vat_number', true );
		}
		return $addr;
	},
	10,
	3
);

add_filter(
	'woocommerce_admin_billing_fields',
	function ( $fields ) {
		$fields['vat_number']    = array(
			'label' => __( 'VAT number', 'ish' ),
			'show'  => false,
		);
		$fields['customer_type'] = array(
			'label'   => __( 'Customer type', 'ish' ),
			'show'    => true,
			'type'    => 'select',
			'options' => array(
				'business' => __( 'Business', 'ish' ),
				'private'  => __( 'Private person', 'ish' ),
			),
		);
		return $fields;
	}
);

add_filter(
	'woocommerce_customer_meta_fields',
	function ( $fields ) {
		$fields['billing']['fields']['billing_vat_number'] = array(
			'label'       => __( 'VAT number', 'ish' ),
			'description' => '',
		);
		return $fields;
	}
);
