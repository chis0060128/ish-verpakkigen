<?php
/**
 * Popular products with category tabs.
 * Featured products first (star in the product list), then best sellers;
 * plus a few products per main category so each tab has content.
 *
 * @package ISH
 */

defined( 'ABSPATH' ) || exit;
if ( ! function_exists( 'wc_get_products' ) ) {
	return;
}
$vis = array(
	array(
		'taxonomy' => 'product_visibility',
		'field'    => 'name',
		'terms'    => array( 'exclude-from-catalog' ),
		'operator' => 'NOT IN',
	),
);
$ids = wc_get_products(
	array(
		'status'     => 'publish',
		'limit'      => 8,
		'featured'   => true,
		'visibility' => 'catalog',
		'return'     => 'ids',
	)
);
if ( count( $ids ) < 8 ) {
	$q   = new WP_Query(
		array(
			'post_type'      => 'product',
			'post_status'    => 'publish',
			'posts_per_page' => 8,
			'meta_key'       => 'total_sales', // phpcs:ignore WordPress.DB.SlowDBQuery
			'orderby'        => 'meta_value_num',
			'order'          => 'DESC',
			'fields'         => 'ids',
			'no_found_rows'  => true,
			'tax_query'      => $vis, // phpcs:ignore WordPress.DB.SlowDBQuery
		)
	);
	$ids = array_slice( array_unique( array_merge( $ids, $q->posts ) ), 0, 8 );
}
$tabs = function_exists( 'ish_top_categories' ) ? array_slice( ish_top_categories(), 0, 5 ) : array();
$all  = $ids;
foreach ( $tabs as $c ) {
	$extra = get_posts(
		array(
			'post_type'      => 'product',
			'post_status'    => 'publish',
			'fields'         => 'ids',
			'posts_per_page' => 4,
			'no_found_rows'  => true,
			'tax_query'      => array_merge( $vis, array( array( 'taxonomy' => 'product_cat', 'field' => 'term_id', 'terms' => array( $c->term_id ) ) ) ), // phpcs:ignore WordPress.DB.SlowDBQuery
		)
	);
	$all = array_merge( $all, $extra );
}
$all = array_unique( $all );
if ( ! $all ) {
	return;
}
?>
<section class="sec" data-pop>
	<div class="sh"><div><span class="kick"><?php esc_html_e( 'Popular', 'ish' ); ?></span><h2><?php echo esc_html( ish_t( 'popular_title' ) ); ?></h2></div>
		<?php if ( $tabs ) : ?>
			<div class="ptabs" role="group" aria-label="<?php esc_attr_e( 'Filter by category', 'ish' ); ?>">
				<button type="button" class="on" data-tab="" aria-pressed="true"><?php esc_html_e( 'All', 'ish' ); ?></button>
				<?php foreach ( $tabs as $c ) : ?>
					<button type="button" data-tab="<?php echo esc_attr( $c->slug ); ?>" aria-pressed="false"><?php echo esc_html( preg_replace( '/\s*&.*$/', '', $c->name ) ); ?></button>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
	<ul class="products">
		<?php
		foreach ( $all as $pid ) {
			$GLOBALS['product'] = wc_get_product( $pid ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride
			$GLOBALS['post']    = get_post( $pid ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride
			setup_postdata( $GLOBALS['post'] );
			ob_start();
			wc_get_template_part( 'content', 'product' );
			$card = ob_get_clean();
			if ( ! in_array( $pid, $ids, true ) ) {
				$card = preg_replace( '/^(\s*<li )/', '$1data-extra hidden ', $card, 1 );
			}
			echo $card; // phpcs:ignore WordPress.Security.EscapeOutput
		}
		wp_reset_postdata();
		?>
	</ul>
</section>
