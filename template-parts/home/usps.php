<?php
/**
 * Selling points strip.
 *
 * @package ISH
 */

defined( 'ABSPATH' ) || exit;
$tiers = ish_parse_tiers( (string) ish_mod( 'tiers' ) );
$max   = $tiers ? end( $tiers ) : null;
$first = $tiers ? $tiers[0] : null;
$items = array(
	array( 'tag', __( 'Best price in BE & NL', 'ish' ), __( 'Cheaper elsewhere? We beat it', 'ish' ) ),
	/* translators: 1: max discount, 2: boxes */
	$max ? array( 'box2', sprintf( __( 'Volume discount up to −%s%%', 'ish' ), wc_format_localized_decimal( $max[1] ) ), sprintf( __( 'From %d boxes per product', 'ish' ), $first[0] ) ) : array( 'box2', __( 'Wholesale prices per box', 'ish' ), __( 'No middleman', 'ish' ) ),
	/* translators: %s: amount */
	array( 'truck2', ish_t( 'delivery_promise' ), sprintf( __( 'Free from %s excl. VAT', 'ish' ), ish_eur( (float) ish_mod( 'free_shipping_min' ), 0 ) ) ),
	array( 'card', __( 'Bancontact or bank transfer', 'ish' ), __( 'Secure payment via Mollie', 'ish' ) ),
);
?>
<section class="usps" aria-label="<?php esc_attr_e( 'Why order from us', 'ish' ); ?>">
	<?php foreach ( $items as $it ) : ?>
		<div><span class="ci"><?php echo ish_icon( $it[0], 22 ); // phpcs:ignore ?></span><span><b><?php echo esc_html( $it[1] ); ?></b><small><?php echo esc_html( $it[2] ); ?></small></span></div>
	<?php endforeach; ?>
</section>
