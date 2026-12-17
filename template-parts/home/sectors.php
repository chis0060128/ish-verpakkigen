<?php
/**
 * Shop by business.
 *
 * @package ISH
 */

defined( 'ABSPATH' ) || exit;
if ( ! function_exists( 'ish_get_sectors' ) ) {
	return;
}
$sectors = ish_get_sectors( false );
if ( ! $sectors ) {
	return;
}
?>
<section class="sec">
	<div class="sh"><div><span class="kick"><?php echo esc_html( ish_t( 'sectors_title' ) ); ?></span><h2><?php echo esc_html( ish_t( 'sectors_text' ) ); ?></h2></div>
		<?php if ( get_page_by_path( 'shop-per-sector' ) ) : ?>
			<a class="more" href="<?php echo esc_url( ish_page_url( 'shop-per-sector' ) ); ?>"><?php esc_html_e( 'All sectors', 'ish' ); ?> ›</a>
		<?php endif; ?>
	</div>
	<div class="secgrid">
		<?php
		foreach ( $sectors as $s ) {
			echo ish_sector_tile( $s ); // phpcs:ignore WordPress.Security.EscapeOutput
		}
		?>
	</div>
</section>
