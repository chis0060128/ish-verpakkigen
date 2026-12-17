<?php
/**
 * Round category tiles.
 *
 * @package ISH
 */

defined( 'ABSPATH' ) || exit;
if ( ! function_exists( 'ish_top_categories' ) ) {
	return;
}
$cats = ish_top_categories();
if ( ! $cats ) {
	return;
}
?>
<section class="sec">
	<div class="sh"><div><span class="kick"><?php esc_html_e( 'Range', 'ish' ); ?></span><h2><?php echo esc_html( ish_t( 'categories_title' ) ); ?></h2></div><a class="more" href="<?php echo esc_url( ish_shop_url() ); ?>"><?php esc_html_e( 'All products', 'ish' ); ?> ›</a></div>
	<div class="ctiles">
		<?php foreach ( $cats as $c ) : ?>
			<?php $img = ish_term_image_id( $c ); ?>
			<a class="ctile" href="<?php echo esc_url( get_term_link( $c ) ); ?>">
				<span class="cimg"><?php echo $img ? wp_get_attachment_image( $img, 'ish-tile', false, array( 'alt' => '', 'loading' => 'lazy' ) ) : ish_icon( ish_term_icon( $c ), 48 ); // phpcs:ignore ?></span>
				<b><?php echo esc_html( $c->name ); ?></b>
				<?php /* translators: %d: products */ ?>
				<small><?php echo esc_html( sprintf( _n( '%d product', '%d products', $c->count, 'ish' ), $c->count ) ); ?></small>
			</a>
		<?php endforeach; ?>
	</div>
</section>
