<?php
/**
 * Product page: photo left; sizes, price, volume discount table and
 * add-to-cart right; description + specifications, "often ordered together",
 * FAQ and reviews below.
 *
 * @package ISH
 * @version 3.6.0
 */

defined( 'ABSPATH' ) || exit;

global $product;

do_action( 'woocommerce_before_single_product' );
if ( post_password_required() ) {
	echo get_the_password_form(); // phpcs:ignore WordPress.Security.EscapeOutput
	return;
}

list( $badge, $mod ) = ish_product_badge( $product );

// Sizes (variations), cheapest first.
$sizes = array();
if ( $product->is_type( 'variable' ) ) {
	foreach ( $product->get_children() as $vid ) {
		$v = wc_get_product( $vid );
		if ( ! $v || ! $v->exists() || 'publish' !== $v->get_status() || '' === $v->get_price() ) {
			continue;
		}
		$sizes[] = $v;
	}
	usort(
		$sizes,
		function ( $a, $b ) {
			return (float) $a->get_price() <=> (float) $b->get_price();
		}
	);
}
$first  = $sizes ? $sizes[0] : $product;
$tiers  = function_exists( 'ish_get_tiers' ) ? ish_get_tiers( $product ) : array();
$rows   = array_merge( array( array( 1, 0 ) ), $tiers );
$units  = ish_units( $first ) ? ish_units( $first ) : ish_units( $product );
$cats   = wc_get_product_terms( $product->get_id(), 'product_cat', array( 'orderby' => 'parent', 'order' => 'DESC' ) );
$subcat = $cats ? $cats[0] : null;
$top    = null;
foreach ( $cats as $c ) {
	if ( 0 === (int) $c->parent ) {
		$top = $c;
	}
}
$secs = taxonomy_exists( 'ish_sector' ) ? wc_get_product_terms( $product->get_id(), 'ish_sector' ) : array();

// Lead text: own short description, otherwise a standard sentence.
$lead = trim( wp_strip_all_tags( (string) apply_filters( 'woocommerce_short_description', $product->get_short_description() ) ) );
if ( '' === $lead ) {
	$lead = $units
		/* translators: 1: product name, 2: pieces per box, 3: boxes for the first discount */
		? sprintf( __( '%1$s from ISH Verpakkingen, delivered by the box (%2$s pcs). Choose the size and number of boxes: from %3$d boxes you automatically get a volume discount.', 'ish' ), $product->get_name(), number_format_i18n( $units ), $tiers ? (int) $tiers[0][0] : 5 )
		/* translators: 1: product name, 2: boxes for the first discount */
		: sprintf( __( '%1$s from ISH Verpakkingen, delivered by the box. Choose the size and number of boxes: from %2$d boxes you automatically get a volume discount.', 'ish' ), $product->get_name(), $tiers ? (int) $tiers[0][0] : 5 );
}

$size_attr = '';
if ( $sizes ) {
	foreach ( array_keys( $first->get_variation_attributes() ) as $k ) {
		$size_attr = $k;
		break;
	}
}
$size_label = $size_attr ? wc_attribute_label( str_replace( 'attribute_', '', $size_attr ), $product ) : '';

/**
 * Size label of a variation ("200 cc", or "Bruin · 22X22X4 cm").
 *
 * @param WC_Product_Variation $v Variation.
 * @return string
 */
$vlabel = function ( $v ) {
	return wp_strip_all_tags( wc_get_formatted_variation( $v, true, false, false ) );
};
?>
<div id="product-<?php the_ID(); ?>" <?php wc_product_class( '', $product ); ?>>
	<div class="pp">
		<div class="gal">
			<div class="big">
				<?php if ( $badge ) : ?>
					<span class="badge <?php echo esc_attr( $mod ); ?>"><?php echo esc_html( $badge ); ?></span>
				<?php endif; ?>
				<?php
				$img = $product->get_image_id();
				echo $img ? wp_get_attachment_image( $img, 'woocommerce_single', false, array( 'alt' => $product->get_name(), 'fetchpriority' => 'high', 'loading' => 'eager', 'id' => 'pimg' ) ) : wc_placeholder_img( 'woocommerce_single' ); // phpcs:ignore WordPress.Security.EscapeOutput
				?>
			</div>
			<?php
			$gallery = $product->get_gallery_image_ids();
			if ( $gallery ) {
				echo '<div class="thumbs">';
				foreach ( array_merge( array( $img ), $gallery ) as $g ) {
					if ( $g ) {
						printf( '<button type="button" data-full="%s">%s</button>', esc_url( (string) wp_get_attachment_image_url( $g, 'woocommerce_single' ) ), wp_get_attachment_image( $g, 'thumbnail', false, array( 'alt' => '' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput
					}
				}
				echo '</div>';
			}
			?>
			<div class="gbar"><?php echo ish_pay_badges( true ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
		</div>

		<div class="info" data-ish-pp data-tiers="<?php echo esc_attr( wp_json_encode( $rows ) ); ?>">
			<div class="note">
				<?php if ( $product->get_sku() ) : ?>
					<?php esc_html_e( 'Item no.', 'ish' ); ?> <?php echo esc_html( $product->get_sku() ); ?> ·
				<?php endif; ?>
				<?php if ( $subcat ) : ?>
					<a href="<?php echo esc_url( get_term_link( $subcat ) ); ?>"><?php echo esc_html( $subcat->name ); ?></a>
				<?php endif; ?>
			</div>
			<h1 class="product_title"><?php echo esc_html( $product->get_name() ); ?></h1>
			<p class="lead"><?php echo esc_html( $lead ); ?></p>

			<?php if ( count( $sizes ) > 1 ) : ?>
				<div>
					<div class="lbl"><?php echo esc_html( sprintf( /* translators: %s: attribute name, e.g. size */ __( 'Choose your %s:', 'ish' ), function_exists( 'mb_strtolower' ) ? mb_strtolower( $size_label ) : strtolower( $size_label ) ) ); ?> <span id="psize"><?php echo esc_html( $vlabel( $first ) ); ?></span></div>
					<div class="sz" role="group" aria-label="<?php echo esc_attr( $size_label ); ?>">
						<?php
						foreach ( $sizes as $i => $v ) {
							$attrs = array();
							foreach ( $v->get_variation_attributes() as $k => $val ) {
								$attrs[ $k ] = $val;
							}
							printf(
								'<button type="button" data-vid="%1$d" data-ex="%2$s" data-in="%3$s" data-units="%4$d" data-ok="%5$d" data-sku="%6$s" data-l="%7$s" data-attrs="%8$s" data-img="%9$s"%10$s aria-pressed="%11$s">%7$s<small>%12$s</small></button>',
								(int) $v->get_id(),
								esc_attr( wc_format_decimal( wc_get_price_excluding_tax( $v ), 4 ) ),
								esc_attr( wc_format_decimal( wc_get_price_including_tax( $v ), 4 ) ),
								(int) ish_units( $v ),
								$v->is_in_stock() && $v->is_purchasable() ? 1 : 0,
								esc_attr( $v->get_sku() ),
								esc_html( $vlabel( $v ) ),
								esc_attr( wp_json_encode( $attrs ) ),
								esc_url( $v->get_image_id() && $v->get_image_id() !== $img ? (string) wp_get_attachment_image_url( $v->get_image_id(), 'woocommerce_single' ) : '' ),
								0 === $i ? ' class="on"' : '',
								0 === $i ? 'true' : 'false',
								ish_dual_price_html( wc_get_price_excluding_tax( $v ), wc_get_price_including_tax( $v ), '', 2 ) // phpcs:ignore WordPress.Security.EscapeOutput
							);
						}
						?>
					</div>
				</div>
			<?php endif; ?>

			<?php
			$ex = wc_get_price_excluding_tax( $first );
			$in = wc_get_price_including_tax( $first );
			?>
			<div class="pricebox" data-ex="<?php echo esc_attr( wc_format_decimal( $ex, 4 ) ); ?>" data-in="<?php echo esc_attr( wc_format_decimal( $in, 4 ) ); ?>">
				<div class="pbig"><b id="pp"><?php echo ish_dual_price_html( $ex, $in, '', 2 ); // phpcs:ignore ?></b><small id="ppv"><span class="v-ex"><?php esc_html_e( 'per box excl. VAT', 'ish' ); ?></span><span class="v-in"><?php esc_html_e( 'per box incl. VAT', 'ish' ); ?></span></small></div>
				<div class="note" id="pp2"><span class="v-ex"><?php echo wp_kses_post( wc_price( $in ) ); ?> <?php esc_html_e( 'incl. 21% VAT', 'ish' ); ?></span><span class="v-in"><?php echo wp_kses_post( wc_price( $ex ) ); ?> <?php esc_html_e( 'excl. VAT', 'ish' ); ?></span></div>
			</div>

			<?php if ( $tiers && $product->is_purchasable() ) : ?>
				<div class="tier">
					<div class="hd"><?php echo ish_icon( 'percent', 16 ); // phpcs:ignore ?><span><?php esc_html_e( 'Volume discount per box', 'ish' ); ?></span></div>
					<table>
						<thead><tr><th scope="col"><?php esc_html_e( 'Number of boxes', 'ish' ); ?></th><th scope="col"><?php esc_html_e( 'Per box', 'ish' ); ?></th><th scope="col"><?php esc_html_e( 'Discount', 'ish' ); ?></th></tr></thead>
						<tbody id="tier">
							<?php
							foreach ( $rows as $i => $r ) {
								$to = isset( $rows[ $i + 1 ] ) ? $rows[ $i + 1 ][0] - 1 : 0;
								$f  = 1 - $r[1] / 100;
								printf(
									'<tr%1$s><td>%2$s</td><td>%3$s</td><td>%4$s</td></tr>',
									0 === $i ? ' class="on"' : '',
									esc_html( $to ? ( $to > $r[0] ? $r[0] . '–' . $to : (string) $r[0] ) : $r[0] . '+' ),
									ish_dual_price_html( $ex * $f, $in * $f, '', 2 ), // phpcs:ignore WordPress.Security.EscapeOutput
									$r[1] ? '−' . esc_html( wc_format_localized_decimal( $r[1] ) ) . '%' : '–'
								);
							}
							?>
						</tbody>
					</table>
				</div>
			<?php endif; ?>

			<?php if ( $product->is_purchasable() && $first->is_in_stock() ) : ?>
				<form class="cart addrow" action="<?php echo esc_url( $product->get_permalink() ); ?>" method="post" enctype="multipart/form-data">
					<div class="qty">
						<button type="button" data-step="-1" aria-label="<?php esc_attr_e( 'Fewer', 'ish' ); ?>">−</button>
						<input type="number" name="quantity" value="1" min="1" step="1" inputmode="numeric" aria-label="<?php esc_attr_e( 'Number of boxes', 'ish' ); ?>">
						<button type="button" data-step="1" aria-label="<?php esc_attr_e( 'More', 'ish' ); ?>">+</button>
					</div>
					<input type="hidden" name="add-to-cart" value="<?php echo (int) $product->get_id(); ?>">
					<?php if ( $sizes ) : ?>
						<input type="hidden" name="product_id" value="<?php echo (int) $product->get_id(); ?>">
						<input type="hidden" name="variation_id" value="<?php echo (int) $first->get_id(); ?>">
						<?php foreach ( $first->get_variation_attributes() as $k => $val ) : ?>
							<input type="hidden" name="<?php echo esc_attr( $k ); ?>" value="<?php echo esc_attr( $val ); ?>" data-attr>
						<?php endforeach; ?>
					<?php endif; ?>
					<button type="submit" id="addb" class="btn go single_add_to_cart_button ajax_add_to_cart add_to_cart_button" data-product_id="<?php echo (int) $first->get_id(); ?>" data-product_sku="<?php echo esc_attr( $first->get_sku() ); ?>" data-quantity="1"><?php echo ish_icon( 'cart', 20 ); // phpcs:ignore ?><span><?php esc_html_e( 'Add to cart', 'ish' ); ?> · <?php echo ish_dual_price_html( $ex, $in, 'id="addp"', 2 ); // phpcs:ignore ?></span></button>
				</form>
				<?php if ( $tiers ) : ?>
					<div class="nudge" id="nudge">
						<?php
						/* translators: 1: extra boxes, 2: discount percent */
						echo esc_html( sprintf( __( 'Order %1$d more boxes and pay %2$s%% less per box.', 'ish' ), (int) $tiers[0][0] - 1, wc_format_localized_decimal( $tiers[0][1] ) ) );
						?>
					</div>
				<?php endif; ?>
			<?php elseif ( ! $first->is_in_stock() ) : ?>
				<p class="stock out-of-stock"><?php esc_html_e( 'Out of stock', 'ish' ); ?></p>
			<?php endif; ?>

			<ul class="ul">
				<li><?php echo ish_icon( 'check', 18 ); // phpcs:ignore ?><span><span class="st"><?php echo $first->is_in_stock() ? esc_html__( 'In stock', 'ish' ) : esc_html__( 'Out of stock', 'ish' ); ?></span><?php echo ish_t( 'delivery_promise' ) ? ' · ' . esc_html( function_exists( 'mb_strtolower' ) ? mb_strtolower( mb_substr( ish_t( 'delivery_promise' ), 0, 1 ) ) . mb_substr( ish_t( 'delivery_promise' ), 1 ) : ish_t( 'delivery_promise' ) ) : ''; ?></span></li>
				<li><?php echo ish_icon( 'tag', 18 ); // phpcs:ignore ?><a href="<?php echo esc_url( ish_page_url( 'prijsgarantie', ish_shop_url() ) ); ?>"><?php echo esc_html( ish_t( 'usp_1' ) ); ?></a></li>
				<?php if ( (float) ish_mod( 'free_shipping_min' ) > 0 ) : ?>
					<li><?php echo ish_icon( 'truck', 18 ); // phpcs:ignore ?><span><?php echo esc_html( sprintf( /* translators: %s: amount */ __( 'Free delivery from %s excl. VAT', 'ish' ), ish_eur( (float) ish_mod( 'free_shipping_min' ), 0 ) ) ); ?></span></li>
				<?php endif; ?>
				<li><?php echo ish_icon( 'box', 18 ); // phpcs:ignore ?><span><?php esc_html_e( 'Large quantity or a pallet?', 'ish' ); ?> <a href="<?php echo esc_url( ish_page_url( 'contact', ish_shop_url() ) ); ?>"><?php esc_html_e( 'Ask for a pallet price', 'ish' ); ?></a></span></li>
			</ul>

			<?php if ( $secs && ! is_wp_error( $secs ) ) : ?>
				<div class="secs"><span class="note"><?php esc_html_e( 'Popular with:', 'ish' ); ?></span>
					<?php
					foreach ( $secs as $s ) {
						printf( '<a class="chip sm" href="%s">%s%s</a>', esc_url( get_term_link( $s ) ), ish_icon( ish_term_icon( $s ), 14 ), esc_html( $s->name ) ); // phpcs:ignore
					}
					?>
				</div>
			<?php endif; ?>
		</div>
	</div>

	<?php
	// Description + specifications.
	$content = trim( (string) apply_filters( 'the_content', get_the_content() ) );
	if ( '' === trim( wp_strip_all_tags( $content ) ) && $top ) {
		$guide = (string) get_term_meta( $top->term_id, 'ish_bottom_content', true );
		if ( preg_match( '#<p>(.*?)</p>#s', $guide, $m ) ) {
			$content = '<p class="lead">' . wp_kses_post( $m[1] ) . '</p>';
		}
	}
	$spec = array();
	if ( $size_label ) {
		$spec[] = array( $size_label, '<span id="pspec-size">' . esc_html( $vlabel( $first ) ) . '</span>' );
	}
	foreach ( $product->get_attributes() as $a ) {
		if ( $a->get_variation() || ! $a->get_visible() ) {
			continue;
		}
		$vals = $a->is_taxonomy() ? wc_get_product_terms( $product->get_id(), $a->get_name(), array( 'fields' => 'names' ) ) : $a->get_options();
		if ( $vals ) {
			$spec[] = array( wc_attribute_label( $a->get_name(), $product ), esc_html( implode( ', ', $vals ) ) );
		}
	}
	foreach ( preg_split( '/\r\n|\r|\n/', (string) ish_product_specs( $product ) ) as $line ) {
		$p = array_map( 'trim', explode( '|', $line, 2 ) );
		if ( 2 === count( $p ) && '' !== $p[0] && '' !== $p[1] ) {
			$spec[] = array( $p[0], esc_html( $p[1] ) );
		}
	}
	if ( $units && ! preg_match( '/' . preg_quote( __( 'Total per box', 'ish' ), '/' ) . '/i', implode( ' ', wp_list_pluck( $spec, 0 ) ) ) ) {
		/* translators: %s: pieces */
		$spec[] = array( __( 'Total per box', 'ish' ), esc_html( sprintf( __( '%s pcs', 'ish' ), number_format_i18n( $units ) ) ) );
	}
	if ( $top ) {
		$spec[] = array( __( 'Category', 'ish' ), '<a href="' . esc_url( get_term_link( $top ) ) . '">' . esc_html( $top->name ) . '</a>' );
	}
	?>
	<div class="two">
		<div>
			<h2 class="h2s"><?php esc_html_e( 'Product description', 'ish' ); ?></h2>
			<p class="lead"><?php echo esc_html( $lead ); ?></p>
			<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput ?>
		</div>
		<div>
			<h2 class="h2s"><?php esc_html_e( 'Specifications', 'ish' ); ?></h2>
			<table class="spec"><tbody>
				<?php foreach ( $spec as $row ) : ?>
					<tr><th scope="row"><?php echo esc_html( $row[0] ); ?></th><td><?php echo wp_kses_post( $row[1] ); ?></td></tr>
				<?php endforeach; ?>
			</tbody></table>
		</div>
	</div>

	<?php
	// Often ordered together: upsells / cross-sells, then the same category.
	$ids = array_merge( $product->get_upsell_ids(), $product->get_cross_sell_ids() );
	if ( count( $ids ) < 4 ) {
		$ids = array_merge( $ids, wc_get_related_products( $product->get_id(), 8, $ids ) );
	}
	$ids = array_slice( array_unique( array_map( 'intval', $ids ) ), 0, 4 );
	if ( $ids ) :
		?>
		<section class="sec">
			<div class="sh"><h2><?php esc_html_e( 'Often ordered together', 'ish' ); ?></h2></div>
			<ul class="products grid">
				<?php
				foreach ( $ids as $rid ) {
					$post_object = get_post( $rid );
					setup_postdata( $GLOBALS['post'] = $post_object ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride
					wc_get_template_part( 'content', 'product' );
				}
				wp_reset_postdata();
				?>
			</ul>
		</section>
	<?php endif; ?>

	<div class="two" id="reviews">
		<div>
			<h2 class="h2s"><?php esc_html_e( 'Frequently asked questions', 'ish' ); ?></h2>
			<?php
			$faq = ish_parse_faq( $product->get_meta( '_ish_faq' ) );
			if ( ! $faq ) {
				$faq = array(
					array(
						'q' => __( 'Can I order a smaller quantity?', 'ish' ),
						'a' => __( 'We sell by the box. That keeps the price per piece as low as possible.', 'ish' ),
					),
					array(
						'q' => __( 'When will my order be delivered?', 'ish' ),
						'a' => __( 'In stock and ordered before 2 pm? Then we deliver the next working day in Belgium.', 'ish' ),
					),
					array(
						'q' => __( 'Can I have this packaging printed?', 'ish' ),
						'a' => __( 'For many products, yes. Ask for a free quote via Print your logo.', 'ish' ),
					),
					array(
						'q' => __( 'Do the prices include VAT?', 'ish' ),
						'a' => __( 'We show prices excl. VAT, with the price incl. 21% VAT below. The switch at the top changes the display.', 'ish' ),
					),
				);
			}
			foreach ( $faq as $item ) {
				echo '<details><summary>' . esc_html( $item['q'] ) . '</summary><p>' . esc_html( $item['a'] ) . '</p></details>';
			}
			?>
		</div>
		<div>
			<h2 class="h2s"><?php esc_html_e( 'Reviews', 'ish' ); ?></h2>
			<?php if ( $product->get_review_count() ) : ?>
				<?php comments_template(); ?>
			<?php else : ?>
				<div class="box">
					<p style="margin:0 0 12px"><?php esc_html_e( 'No reviews for this product yet. After every delivery we ask customers for a review.', 'ish' ); ?></p>
					<?php if ( comments_open() ) : ?>
						<details class="rvw"><summary class="btn o"><?php esc_html_e( 'Write a review', 'ish' ); ?></summary><?php comments_template(); ?></details>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</div>
<?php
do_action( 'woocommerce_after_single_product' );
