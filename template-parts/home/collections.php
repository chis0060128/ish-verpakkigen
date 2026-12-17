<?php
/**
 * Category cards with sub-category chips (first three categories that have sub-categories).
 *
 * @package ISH
 */

defined( 'ABSPATH' ) || exit;
if ( ! function_exists( 'ish_top_categories' ) ) {
	return;
}
$cards = array();
foreach ( ish_top_categories() as $c ) {
	$kids = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'parent'     => $c->term_id,
			'hide_empty' => true,
			'number'     => 5,
		)
	);
	if ( $kids && ! is_wp_error( $kids ) ) {
		$cards[] = array( $c, $kids );
	}
	if ( count( $cards ) === 3 ) {
		break;
	}
}
if ( ! $cards ) {
	return;
}
?>
<section class="sec cols3">
	<?php foreach ( $cards as $card ) : ?>
		<?php list( $c, $kids ) = $card; $img = ish_term_image_id( $c ); ?>
		<article class="coll">
			<a class="coll-i" href="<?php echo esc_url( get_term_link( $c ) ); ?>" tabindex="-1"><?php echo $img ? wp_get_attachment_image( $img, 'medium_large', false, array( 'alt' => '', 'loading' => 'lazy' ) ) : ''; // phpcs:ignore ?></a>
			<div class="coll-b">
				<h3><a href="<?php echo esc_url( get_term_link( $c ) ); ?>"><?php echo esc_html( $c->name ); ?></a></h3>
				<?php if ( $c->description ) : ?>
					<p><?php echo esc_html( wp_trim_words( wp_strip_all_tags( $c->description ), 18 ) ); ?></p>
				<?php endif; ?>
				<div class="chips">
					<?php foreach ( $kids as $k ) : ?>
						<a href="<?php echo esc_url( get_term_link( $k ) ); ?>"><?php echo esc_html( $k->name ); ?> ›</a>
					<?php endforeach; ?>
				</div>
			</div>
		</article>
	<?php endforeach; ?>
</section>
