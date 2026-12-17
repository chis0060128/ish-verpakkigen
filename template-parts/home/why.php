<?php
/**
 * Best price guarantee + reasons.
 *
 * @package ISH
 */

defined( 'ABSPATH' ) || exit;
$icons = array( 1 => 'tag', 2 => 'box2', 3 => 'headset', 4 => 'brief' );
?>
<section class="sec why">
	<div class="pg">
		<div class="sealw"><?php echo ish_seal( 150 ); // phpcs:ignore ?></div>
		<div>
			<span class="kick"><?php esc_html_e( 'Why ISH?', 'ish' ); ?></span>
			<h2><?php echo esc_html( ish_t( 'why_title' ) ); ?></h2>
			<p><?php echo esc_html( ish_t( 'why_text' ) ); ?></p>
			<?php if ( ish_t( 'why_button' ) ) : ?>
				<a class="btn a" href="<?php echo esc_url( ish_link( 'why_link', ish_page_url( 'prijsgarantie' ) ) ); ?>"><?php echo esc_html( ish_t( 'why_button' ) ); ?></a>
			<?php endif; ?>
		</div>
	</div>
	<div class="rs">
		<?php for ( $i = 1; $i <= 4; $i++ ) : ?>
			<?php if ( ish_t( "why_{$i}_title" ) ) : ?>
				<div><span class="ci"><?php echo ish_icon( $icons[ $i ], 24 ); // phpcs:ignore ?></span><b><?php echo esc_html( ish_t( "why_{$i}_title" ) ); ?></b><span><?php echo esc_html( ish_t( "why_{$i}_text" ) ); ?></span></div>
			<?php endif; ?>
		<?php endfor; ?>
	</div>
</section>
