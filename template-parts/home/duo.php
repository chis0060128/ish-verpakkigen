<?php
/**
 * Two promos: logo print and business account.
 *
 * @package ISH
 */

defined( 'ABSPATH' ) || exit;
$biz_fb = get_page_by_path( 'zakelijk' ) ? ish_page_url( 'zakelijk' ) : ( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : home_url( '/' ) );
?>
<section class="sec duo">
	<a class="promo-print" href="<?php echo esc_url( ish_link( 'print_link', ish_page_url( 'bedrukken-met-logo' ) ) ); ?>">
		<span class="tx">
			<span class="ey"><?php echo esc_html( ish_t( 'print_eyebrow' ) ); ?></span>
			<span class="tt"><?php echo esc_html( ish_t( 'print_title' ) ); ?></span>
			<span class="hp"><?php echo esc_html( ish_t( 'print_text' ) ); ?></span>
			<span class="btn dark"><?php echo esc_html( ish_t( 'print_button' ) ); ?></span>
		</span>
		<span class="pv"><?php echo ish_img_tag( (int) ish_mod( 'print_image' ), '7709.webp', '' ); // phpcs:ignore ?><span class="logo-badge"><img src="<?php echo esc_url( ISH_URI . '/assets/img/logo.png' ); ?>" alt="" width="62" height="58" loading="lazy"></span></span>
	</a>
	<a class="promo-biz" href="<?php echo esc_url( ish_link( 'b2b_link', $biz_fb ) ); ?>">
		<span class="tx">
			<span class="ey"><?php echo esc_html( ish_t( 'b2b_eyebrow' ) ); ?></span>
			<span class="tt"><?php echo esc_html( ish_t( 'b2b_title' ) ); ?></span>
			<ul>
				<?php for ( $i = 1; $i <= 3; $i++ ) : ?>
					<?php if ( ish_t( "b2b_point_{$i}" ) ) : ?>
						<li><?php echo ish_icon( 'check', 16 ); // phpcs:ignore ?><?php echo esc_html( ish_t( "b2b_point_{$i}" ) ); ?></li>
					<?php endif; ?>
				<?php endfor; ?>
			</ul>
			<span class="btn a"><?php echo esc_html( ish_t( 'b2b_button' ) ); ?></span>
		</span>
	</a>
</section>
