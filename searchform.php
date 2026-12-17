<?php
/**
 * Product search with live suggestions (main.js uses the WooCommerce Store API).
 *
 * @package ISH
 */

defined( 'ABSPATH' ) || exit;
$uid = wp_unique_id( 's-' );
?>
<form role="search" method="get" class="srch" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label for="<?php echo esc_attr( $uid ); ?>" class="sr"><?php esc_html_e( 'Search products', 'ish' ); ?></label>
	<input id="<?php echo esc_attr( $uid ); ?>" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search by product or size, e.g. coffee cup 8 oz', 'ish' ); ?>" autocomplete="off">
	<?php if ( class_exists( 'WooCommerce' ) ) : ?>
		<input type="hidden" name="post_type" value="product">
	<?php endif; ?>
	<button type="submit" aria-label="<?php esc_attr_e( 'Search', 'ish' ); ?>"><?php echo ish_icon( 'search', 20 ); // phpcs:ignore ?></button>
	<div class="sugg" role="listbox" hidden></div>
</form>
