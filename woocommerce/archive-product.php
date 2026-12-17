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
} elseif ( $term && 'product_cat' === $term->taxonomy ) {
	$h1 = $term->name; // The SEO phrase goes in the page title instead.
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
<?php endif; ?>

<div class="lay">
	<?php ish_filters_sidebar(); ?>
	<section class="main">
		<?php if ( ! ( $term && 'ish_sector' === $term->taxonomy ) ) : ?>
			<h1 class="ch1"><?php echo esc_html( $h1 ); ?></h1>
			<?php
			if ( $term && $term->description && ! is_paged() ) {
				echo '<div class="lead">' . wp_kses_post( wpautop( $term->description ) ) . '</div>';
			} elseif ( ! $term && ! is_search() ) {
				do_action( 'woocommerce_archive_description' );
			}
			?>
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
						'<a class="sub" href="%s"><span class="th">%s</span><b>%s</b><small>%d</small></a>',
						esc_url( get_term_link( $k ) ),
						$img ? wp_get_attachment_image( $img, 'thumbnail', false, array( 'alt' => '', 'loading' => 'lazy' ) ) : ish_icon( ish_term_icon( $k ), 34 ), // phpcs:ignore
						esc_html( $k->name ),
						(int) $k->count
					);
				}
				echo '</nav>';
			}
		}
		?>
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
		<?php get_template_part( 'template-parts/home/usps' ); ?>
	</section>
</div>

<?php
if ( $term && ! is_paged() ) {
	ish_render_guide( (string) get_term_meta( $term->term_id, 'ish_bottom_content', true ) );

	$faq     = ish_parse_faq( get_term_meta( $term->term_id, 'ish_faq', true ) );
	$related = array();
	if ( 'product_cat' === $term->taxonomy && taxonomy_exists( 'ish_sector' ) ) {
		$pids = get_posts(
			array(
				'post_type'      => 'product',
				'post_status'    => 'publish',
				'posts_per_page' => 60,
				'fields'         => 'ids',
				'no_found_rows'  => true,
				'tax_query'      => array( // phpcs:ignore WordPress.DB.SlowDBQuery
					array(
						'taxonomy' => 'product_cat',
						'field'    => 'term_id',
						'terms'    => array( $term->term_id ),
					),
				),
			)
		);
		$related = $pids ? wp_get_object_terms( $pids, 'ish_sector' ) : array();
		$related = is_wp_error( $related ) ? array() : $related;
	}
	$others = 'product_cat' === $term->taxonomy && function_exists( 'ish_top_categories' ) ? array_filter(
		ish_top_categories(),
		function ( $c ) use ( $term ) {
			return $c->term_id !== $term->term_id && $c->term_id !== $term->parent;
		}
	) : array();

	if ( $faq || $related || $others ) {
		echo '<section class="two"><div>';
		if ( $faq ) {
			echo '<h2 class="h2s">' . esc_html__( 'Frequently asked questions', 'ish' ) . '</h2>';
			foreach ( $faq as $item ) {
				echo '<details><summary>' . esc_html( $item['q'] ) . '</summary><p>' . esc_html( $item['a'] ) . '</p></details>';
			}
		}
		echo '</div><div>';
		if ( $related ) {
			echo '<h2 class="h2s">' . esc_html__( 'Popular in these sectors', 'ish' ) . '</h2><div class="chips">';
			foreach ( $related as $r ) {
				printf( '<a class="chip" href="%s">%s%s</a>', esc_url( get_term_link( $r ) ), ish_icon( ish_term_icon( $r ), 16 ), esc_html( $r->name ) ); // phpcs:ignore
			}
			echo '</div>';
		}
		if ( $others ) {
			echo '<h2 class="h2s"' . ( $related ? ' style="margin-top:24px"' : '' ) . '>' . esc_html__( 'Other categories', 'ish' ) . '</h2><div class="chips">';
			foreach ( $others as $c ) {
				printf( '<a class="chip" href="%s">%s%s</a>', esc_url( get_term_link( $c ) ), ish_icon( ish_term_icon( $c ), 16 ), esc_html( $c->name ) ); // phpcs:ignore
			}
			echo '</div>';
		}
		echo '</div></section>';
	}
}

do_action( 'woocommerce_after_main_content' );
get_footer( 'shop' );
