<?php
/**
 * "ISH delivery" shipping method: fixed cost, free above the minimum.
 * Both amounts come from the Customizer, so the top bar, the cart progress
 * bar and the real shipping cost always match.
 *
 * Add it once: WooCommerce > Settings > Shipping > Belgium zone > Add method.
 *
 * @package ISH
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'woocommerce_shipping_init',
	function () {
		if ( class_exists( 'ISH_Shipping_Method' ) ) {
			return;
		}

		/**
		 * Shipping method.
		 */
		class ISH_Shipping_Method extends WC_Shipping_Method {

			/**
			 * Constructor.
			 *
			 * @param int $instance_id Instance id.
			 */
			public function __construct( $instance_id = 0 ) {
				parent::__construct( $instance_id );
				$this->id                 = 'ish_delivery';
				$this->method_title       = __( 'ISH delivery', 'ish' );
				$this->method_description = __( 'Fixed delivery cost, free from the minimum order amount. Both amounts are set in Appearance > Customize > ISH Verpakkingen > Prices, delivery & discounts.', 'ish' );
				$this->supports           = array( 'shipping-zones', 'instance-settings' );
				$this->init();
			}

			/**
			 * Settings.
			 */
			public function init() {
				$this->instance_form_fields = array(
					'title'      => array(
						'title'   => __( 'Name at checkout', 'ish' ),
						'type'    => 'text',
						'default' => __( 'Delivery', 'ish' ),
					),
					'tax_status' => array(
						'title'   => __( 'Tax status', 'ish' ),
						'type'    => 'select',
						'default' => 'taxable',
						'options' => array(
							'taxable' => __( 'Taxable', 'ish' ),
							'none'    => _x( 'None', 'Tax status', 'ish' ),
						),
					),
				);
				$this->title      = $this->get_option( 'title', __( 'Delivery', 'ish' ) );
				$this->tax_status = $this->get_option( 'tax_status', 'taxable' );
			}

			/**
			 * Calculate.
			 *
			 * @param array $package Package.
			 */
			public function calculate_shipping( $package = array() ) {
				$min   = (float) ish_mod( 'free_shipping_min' );
				$cost  = (float) ish_mod( 'shipping_cost' );
				$value = (float) ( $package['contents_cost'] ?? 0 );
				$free  = $min > 0 && $value >= $min;
				$this->add_rate(
					array(
						'id'    => $this->get_rate_id(),
						'label' => $free ? __( 'Free delivery', 'ish' ) : $this->title,
						'cost'  => $free ? 0 : $cost,
						'taxes' => 'none' === $this->tax_status ? false : '',
					)
				);
			}
		}
	}
);

add_filter(
	'woocommerce_shipping_methods',
	function ( $methods ) {
		$methods['ish_delivery'] = 'ISH_Shipping_Method';
		return $methods;
	}
);
