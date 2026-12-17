<?php
/**
 * Shop, category, business type and product search pages:
 * heading + intro (sector pages get a coloured hero), sub-category cards,
 * filters left, products right, SEO text and FAQ below.
 *
 * @package ISH
 * @version 8.6.0
 */

defined( 'ABSPATH' ) || exit;

get_header( 'shop' );
do_action( 'woocommerce_before_main_content' );

$term = get_queried_object();
$term = $term instanceof WP_Term ? $term : null;
if ( is_search() ) {
	/* translators: %s: search term */
	$h1 = sprintf( __( 'Search results for “%s”', 'ish' ), get_search_query() );
} elseif ( $term ) {
	$h1 = ish_term_h1( $term );
} else {
	$h1 = woocommerce_page_title( false );
}

if ( $term && 'ish_sector' === $term->taxonomy ) :
	$d = function_exists( 'ish_sector_tile_data' ) ? ish_sector_tile_data( $term ) : array( 'imgs' => array() );
	?>
	<header class="shero" style="--sc:<?php echo esc_attr( ish_term_color( $term ) ); ?>">
		<span class="si"><?php echo ish_icon( ish_term_icon( $term ), 46 ); // phpcs:ignore ?></span>
		<div class="tx">
			<h1><?php echo esc_html( $h1 ); ?></h1>
			<?php if ( $term->description && ! is_paged() ) : ?>
				<?php echo wp_kses_post( wpautop( $term->description ) ); ?>
			<?php endif; ?>
		</div>
		<?php if ( $d['imgs'] ) : ?>
			<span class="sv" aria-hidden="true">
				<?php
				foreach ( $d['imgs'] as $k => $img ) {
					echo wp_get_attachment_image( $img, 'woocommerce_thumbnail', false, array( 'class' => 'v' . $k, 'alt' => '', 'loading' => 'lazy' ) );
				}
				?>
			</span>
		<?php endif; ?>
	</header>
<?php else : ?>
	<header class="arch-hd">
		<h1 class="ch1"><?php echo esc_html( $h1 ); ?></h1>
		<?php
		if ( $term && $term->description && ! is_paged() ) {
			echo '<div class="lead">' . wp_kses_post( wpautop( $term->description ) ) . '</div>';
		} elseif ( ! $term && ! is_search() ) {
			do_action( 'woocommerce_archive_description' );
		}
		?>
	</header>
<?php endif; ?>

<?php
// Sub-category cards with round photos.
if ( $term && 'product_cat' === $term->taxonomy ) {
	$kids = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'parent'     => $term->term_id,
			'hide_empty' => true,
		)
	);
	if ( $kids && ! is_wp_error( $kids ) ) {
		echo '<nav class="subs" aria-label="' . esc_attr__( 'Sub-categories', 'ish' ) . '">';
		foreach ( $kids as $k ) {
			$img = ish_term_image_id( $k );
			printf(
				'<a class="sub" href="%s"><span class="th">%s</span><b>%s</b><small>%s</small></a>',
				esc_url( get_term_link( $k ) ),
				$img ? wp_get_attachment_image( $img, 'thumbnail', false, array( 'alt' => '', 'loading' => 'lazy' ) ) : ish_icon( ish_term_icon( $k ), 34 ), // phpcs:ignore
				esc_html( $k->name ),
				/* translators: %d: products */
				esc_html( sprintf( _n( '%d product', '%d products', $k->count, 'ish' ), $k->count ) )
			);
		}
		echo '</nav>';
	}
}
?>

<div class="lay">
	<?php ish_filters_sidebar(); ?>
	<div class="main">
		<?php if ( woocommerce_product_loop() ) : ?>
			<div class="bar">
				<button type="button" class="btn o fbtn" data-flt-open aria-controls="filters"><?php echo ish_icon( 'filter', 18 ); // phpcs:ignore ?><?php esc_html_e( 'Filter', 'ish' ); ?></button>
				<?php do_action( 'woocommerce_before_shop_loop' ); ?>
			</div>
			<?php ish_active_filters(); ?>
			<?php
			woocommerce_product_loop_start();
			if ( wc_get_loop_prop( 'total' ) ) {
				while ( have_posts() ) {
					the_post();
					do_action( 'woocommerce_shop_loop' );
					wc_get_template_part( 'content', 'product' );
				}
			}
			woocommerce_product_loop_end();
			do_action( 'woocommerce_after_shop_loop' );
			?>
		<?php else : ?>
			<?php ish_active_filters(); ?>
			<div class="empty"><?php do_action( 'woocommerce_no_products_found' ); ?></div>
		<?php endif; ?>
	</div>
</div>

<?php
if ( $term && ! is_paged() ) {
	$bottom = (string) get_term_meta( $term->term_id, 'ish_bottom_content', true );
	if ( $bottom ) {
		echo '<section class="guide">' . wp_kses_post( wpautop( $bottom ) ) . '</section>';
	}
	/* translators: %s: category name */
	ish_render_faq( ish_parse_faq( get_term_meta( $term->term_id, 'ish_faq', true ) ), sprintf( __( 'Questions about %s', 'ish' ), $term->name ) );
}

do_action( 'woocommerce_after_main_content' );
get_footer( 'shop' );
