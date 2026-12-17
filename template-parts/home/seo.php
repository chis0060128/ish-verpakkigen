<?php
/**
 * SEO texts + popular searches (sub-categories).
 *
 * @package ISH
 */

defined( 'ABSPATH' ) || exit;
$links = taxonomy_exists( 'product_cat' ) ? get_terms(
	array(
		'taxonomy'   => 'product_cat',
		'hide_empty' => true,
		'number'     => 14,
		'orderby'    => 'count',
		'order'      => 'DESC',
		'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
	)
) : array();
?>
<section class="guide">
	<?php if ( ish_t( 'seo_text' ) ) : ?>
		<div><h2><?php echo esc_html( ish_t( 'seo_title' ) ); ?></h2><?php echo wpautop( wp_kses_post( ish_t( 'seo_text' ) ) ); // phpcs:ignore ?></div>
	<?php endif; ?>
	<?php if ( ish_t( 'seo2_text' ) ) : ?>
		<div><h2><?php echo esc_html( ish_t( 'seo2_title' ) ); ?></h2><?php echo wpautop( wp_kses_post( ish_t( 'seo2_text' ) ) ); // phpcs:ignore ?></div>
	<?php endif; ?>
	<?php if ( $links && ! is_wp_error( $links ) ) : ?>
		<div><h2><?php esc_html_e( 'Popular searches', 'ish' ); ?></h2><p class="links">
			<?php foreach ( $links as $l ) : ?>
				<a href="<?php echo esc_url( get_term_link( $l ) ); ?>"><?php echo esc_html( $l->name ); ?></a>
			<?php endforeach; ?>
		</p></div>
	<?php endif; ?>
</section>
