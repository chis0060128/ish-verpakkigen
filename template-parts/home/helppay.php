<?php
/**
 * Help box + payment methods.
 *
 * @package ISH
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="sec hp2">
	<?php get_template_part( 'template-parts/help' ); ?>
	<div class="paybox">
		<b><?php echo esc_html( ish_t( 'pay_title' ) ); ?></b>
		<span><?php echo esc_html( ish_t( 'pay_text' ) ); ?></span>
		<?php echo ish_pay_badges(); // phpcs:ignore ?>
		<small><?php echo ish_icon( 'shield', 14 ); // phpcs:ignore ?><?php esc_html_e( 'Payments processed by Mollie', 'ish' ); ?></small>
	</div>
</section>
