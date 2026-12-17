<?php
/**
 * ISH Verpakkingen theme bootstrap.
 *
 * @package ISH
 */

defined( 'ABSPATH' ) || exit;

define( 'ISH_VERSION', '1.0.0' );
define( 'ISH_DIR', get_template_directory() );
define( 'ISH_URI', get_template_directory_uri() );

require ISH_DIR . '/inc/helpers.php';
require ISH_DIR . '/inc/lang.php';
require ISH_DIR . '/inc/setup.php';
require ISH_DIR . '/inc/customizer.php';
require ISH_DIR . '/inc/i18n.php';
require ISH_DIR . '/inc/assets.php';
require ISH_DIR . '/inc/term-meta.php';
require ISH_DIR . '/inc/seo.php';
require ISH_DIR . '/inc/schema.php';

if ( class_exists( 'WooCommerce' ) ) {
	require ISH_DIR . '/inc/sectors.php';
	require ISH_DIR . '/inc/woocommerce.php';
	require ISH_DIR . '/inc/product-fields.php';
	require ISH_DIR . '/inc/tiered-pricing.php';
	require ISH_DIR . '/inc/vat-display.php';
	require ISH_DIR . '/inc/b2b-checkout.php';
	require ISH_DIR . '/inc/filters.php';
	require ISH_DIR . '/inc/shipping.php';
	require ISH_DIR . '/inc/mega-menu.php';
}

if ( is_admin() ) {
	require ISH_DIR . '/inc/admin-setup.php';
}
