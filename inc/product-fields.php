<?php
/**
 * Extra product fields: pieces per box, badge, volume discount override, FAQ.
 * Products > Edit > Product data > General (and per variation: pieces per box).
 *
 * @package ISH
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'woocommerce_product_options_general_product_data',
	function () {
		echo '<div class="options_group ish-fields">';
		woocommerce_wp_text_input(
			array(
				'id'                => '_ish_units',
				'label'             => __( 'Pieces per box', 'ish' ),
				'type'              => 'number',
				'custom_attributes' => array( 'min' => 0, 'step' => 1 ),
				'desc_tip'          => true,
				'description'       => __( 'Shown on cards and the product page, and used for the price per piece. Variations can set their own.', 'ish' ),
			)
		);
		woocommerce_wp_text_input(
			array(
				'id'          => '_ish_badge',
				'label'       => __( 'Badge', 'ish' ),
				'placeholder' => __( 'e.g. Bestseller, New, Deal', 'ish' ),
				'desc_tip'    => true,
				'description' => __( 'Small label on the product photo. Empty shows a sale badge when the product is on sale.', 'ish' ),
			)
		);
		woocommerce_wp_text_input(
			array(
				'id'          => '_ish_tiers',
				'label'       => __( 'Volume discount (override)', 'ish' ),
				'placeholder' => (string) ish_mod( 'tiers' ),
				'desc_tip'    => true,
				'description' => __( 'Boxes:percent, e.g. 5:4, 10:8, 25:12. Empty uses the shop default from the Customizer.', 'ish' ),
			)
		);
		woocommerce_wp_checkbox(
			array(
				'id'          => '_ish_no_tiers',
				'label'       => __( 'No volume discount', 'ish' ),
				'description' => __( 'Switch volume discounts off for this product.', 'ish' ),
			)
		);
		woocommerce_wp_textarea_input(
			array(
				'id'          => '_ish_faq',
				'label'       => __( 'FAQ', 'ish' ),
				'rows'        => 5,
				'desc_tip'    => true,
				'description' => __( 'One per line: Question | Answer. Shown as a tab with FAQ schema.', 'ish' ),
			)
		);
		woocommerce_wp_textarea_input(
			array(
				'id'          => '_ish_specs',
				'label'       => __( 'Specifications', 'ish' ),
				'rows'        => 5,
				'placeholder' => __( "Packaging | Box of 20 × 50 pcs\nSuitable for | Coffee bar, takeaway", 'ish' ),
				'desc_tip'    => true,
				'description' => __( 'One per line: Name | Value. Shown in the specifications table. French and English versions go in the Translations box.', 'ish' ),
			)
		);
		echo '</div>';
	}
);

add_action(
	'woocommerce_admin_process_product_object',
	function ( $product ) {
		// phpcs:disable WordPress.Security.NonceVerification.Missing -- WooCommerce verifies the product save nonce.
		$product->update_meta_data( '_ish_units', isset( $_POST['_ish_units'] ) ? absint( $_POST['_ish_units'] ) : '' );
		$product->update_meta_data( '_ish_badge', isset( $_POST['_ish_badge'] ) ? sanitize_text_field( wp_unslash( $_POST['_ish_badge'] ) ) : '' );
		$tiers = isset( $_POST['_ish_tiers'] ) ? sanitize_text_field( wp_unslash( $_POST['_ish_tiers'] ) ) : '';
		$product->update_meta_data( '_ish_tiers', $tiers );
		$product->update_meta_data( '_ish_no_tiers', isset( $_POST['_ish_no_tiers'] ) ? 'yes' : 'no' );
		$product->update_meta_data( '_ish_faq', isset( $_POST['_ish_faq'] ) ? sanitize_textarea_field( wp_unslash( $_POST['_ish_faq'] ) ) : '' );
		$product->update_meta_data( '_ish_specs', isset( $_POST['_ish_specs'] ) ? sanitize_textarea_field( wp_unslash( $_POST['_ish_specs'] ) ) : '' );
		// phpcs:enable
	}
);

add_action(
	'woocommerce_variation_options_pricing',
	function ( $loop, $variation_data, $variation ) {
		woocommerce_wp_text_input(
			array(
				'id'                => "_ish_units_{$loop}",
				'name'              => "_ish_units[{$loop}]",
				'value'             => get_post_meta( $variation->ID, '_ish_units', true ),
				'label'             => __( 'Pieces per box', 'ish' ),
				'type'              => 'number',
				'custom_attributes' => array( 'min' => 0, 'step' => 1 ),
				'wrapper_class'     => 'form-row form-row-first',
			)
		);
	},
	10,
	3
);

add_action(
	'woocommerce_save_product_variation',
	function ( $variation_id, $i ) {
		// phpcs:disable WordPress.Security.NonceVerification.Missing -- WooCommerce verifies the variation save nonce.
		if ( isset( $_POST['_ish_units'][ $i ] ) ) {
			$v = wc_get_product( $variation_id );
			if ( $v ) {
				$v->update_meta_data( '_ish_units', absint( $_POST['_ish_units'][ $i ] ) );
				$v->save();
			}
		}
		// phpcs:enable
	},
	10,
	2
);

/**
 * Specification lines ("Name | Value") in the visitor's language.
 *
 * @param WC_Product $product Product.
 * @return string
 */
function ish_product_specs( $product ) {
	$lang = function_exists( 'ish_tr_lang' ) ? ish_tr_lang() : '';
	if ( $lang ) {
		$t = (string) get_post_meta( $product->get_id(), '_ish_specs_' . $lang, true );
		if ( '' !== $t ) {
			return $t;
		}
	}
	return (string) $product->get_meta( '_ish_specs' );
}

