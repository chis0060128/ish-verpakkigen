<?php
/**
 * "Need help choosing?" box (homepage and category sidebar).
 *
 * @package ISH
 */

defined( 'ABSPATH' ) || exit;
$tel = (string) ish_mod( 'phone' );
?>
<div class="help">
	<?php echo ish_icon( 'headset', 34 ); // phpcs:ignore ?>
	<b><?php echo esc_html( ish_t( 'help_title' ) ); ?></b>
	<span><?php echo esc_html( ish_t( 'help_text' ) ); ?></span>
	<?php if ( $tel ) : ?>
		<a class="tel" href="tel:<?php echo esc_attr( preg_replace( '/[^\d+]/', '', $tel ) ); ?>"><?php echo ish_icon( 'phone', 16 ); // phpcs:ignore ?> <?php echo esc_html( $tel ); ?></a>
	<?php endif; ?>
	<?php if ( get_page_by_path( 'veelgestelde-vragen' ) ) : ?>
		<a href="<?php echo esc_url( ish_page_url( 'veelgestelde-vragen' ) ); ?>"><?php esc_html_e( 'Frequently asked questions', 'ish' ); ?> ›</a>
	<?php endif; ?>
</div>
