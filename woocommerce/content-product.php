<?php
/**
 * Product card: badge, photo, name, stock, pieces per box, size chips,
 * yellow price box (excl./incl. btw) with AJAX cart button.
 *
 * @package ISH
 * @version 9.4.0
 */

defined( 'ABSPATH' ) || exit;

global $product;

if ( ! is_a( $product, WC_Product::class ) || ! $product->is_visible() ) {
	return;
}
list( $badge, $mod ) = ish_product_badge( $product );
$cats                = array();
foreach ( (array) get_the_terms( $product->get_id(), 'product_cat' ) as $t ) {
	if ( $t instanceof WP_Term ) {
		$anc    = get_ancestors( $t->term_id, 'product_cat' );
		$top    = $anc ? get_term( (int) end( $anc ), 'product_cat' ) : $t;
		$cats[] = $top instanceof WP_Term ? $top->slug : $t->slug;
	}
}
?>
<li <?php wc_product_class( 'card', $product ); ?> data-cats="<?php echo esc_attr( implode( ' ', array_unique( $cats ) ) ); ?>">
	<a class="im" href="<?php echo esc_url( $product->get_permalink() ); ?>" tabindex="-1" aria-hidden="true">
		<?php if ( $badge ) : ?>
			<span class="badge <?php echo esc_attr( $mod ); ?>"><?php echo esc_html( $badge ); ?></span>
		<?php endif; ?>
		<?php echo $product->get_image( 'woocommerce_thumbnail', array( 'loading' => 'lazy', 'alt' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
	</a>
	<div class="bd">
		<h2 class="woocommerce-loop-product__title"><a href="<?php echo esc_url( $product->get_permalink() ); ?>"><?php echo esc_html( $product->get_name() ); ?></a></h2>
		<?php ish_product_facts( $product ); ?>
		<?php ish_card_buy( $product ); ?>
	</div>
</li>
