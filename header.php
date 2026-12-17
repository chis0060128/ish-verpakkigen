<?php
/**
 * Header: top bar, logo + search + price guarantee + btw switch + account + cart,
 * green bar with "All categories" and "Shop by business" mega menus.
 *
 * @package ISH
 */

defined( 'ABSPATH' ) || exit;
$woo = class_exists( 'WooCommerce' );
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip" href="#main"><?php esc_html_e( 'Skip to content', 'ish' ); ?></a>

<div class="top">
	<div class="w">
		<div class="usp">
			<?php
			for ( $i = 1; $i <= 4; $i++ ) {
				$u = ish_t( 'usp_' . $i );
				if ( $u ) {
					echo '<span>' . ish_icon( 'check', 14 ) . esc_html( $u ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput
				}
			}
			?>
		</div>
		<div class="tr">
			<?php if ( get_page_by_path( 'contact' ) ) : ?>
				<a href="<?php echo esc_url( ish_page_url( 'contact' ) ); ?>"><?php esc_html_e( 'Customer service', 'ish' ); ?></a>
			<?php endif; ?>
			<?php if ( ish_mod( 'phone' ) ) : ?>
				<a href="tel:<?php echo esc_attr( preg_replace( '/[^\d+]/', '', (string) ish_mod( 'phone' ) ) ); ?>"><?php echo ish_icon( 'phone', 14 ); // phpcs:ignore ?><?php echo esc_html( ish_mod( 'phone' ) ); ?></a>
			<?php endif; ?>
			<?php
			$langs = ish_languages();
			if ( $langs ) {
				echo '<span class="lang" role="navigation" aria-label="' . esc_attr__( 'Language', 'ish' ) . '">' . ish_icon( 'globe', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput
				foreach ( $langs as $l ) {
					printf( '<a href="%s" hreflang="%s" lang="%s"%s>%s</a>', esc_url( $l['url'] ), esc_attr( strtolower( $l['code'] ) ), esc_attr( strtolower( $l['code'] ) ), $l['current'] ? ' class="on" aria-current="true"' : '', esc_html( $l['code'] ) );
				}
				echo '</span>';
			}
			?>
		</div>
	</div>
</div>

<header class="h">
	<div class="w hm">
		<?php ish_logo(); ?>
		<?php get_search_form(); ?>
		<div class="hi">
			<a class="pgm" href="<?php echo esc_url( ish_page_url( 'prijsgarantie', ish_shop_url() ) ); ?>"><?php echo ish_seal( 46 ); // phpcs:ignore ?><span><b><?php esc_html_e( 'Best price', 'ish' ); ?></b><small><?php esc_html_e( 'guaranteed', 'ish' ); ?></small></span></a>
			<?php if ( $woo ) : ?>
				<?php ish_vat_toggle(); ?>
				<a class="ic" href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>"><?php echo ish_icon( 'user', 24 ); // phpcs:ignore ?><span><?php echo is_user_logged_in() ? esc_html__( 'My account', 'ish' ) : esc_html__( 'Log in', 'ish' ); ?></span></a>
				<?php echo ish_header_cart(); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<?php endif; ?>
		</div>
	</div>
	<nav class="mn" aria-label="<?php esc_attr_e( 'Main menu', 'ish' ); ?>">
		<div class="w">
			<?php if ( $woo ) : ?>
				<button type="button" class="mt all" data-mega="mega-cats" aria-expanded="false" aria-controls="mega-cats"><?php echo ish_icon( 'grid', 20 ); // phpcs:ignore ?><span><?php esc_html_e( 'All categories', 'ish' ); ?></span></button>
				<?php if ( function_exists( 'ish_get_sectors' ) && ish_get_sectors( false ) ) : ?>
					<button type="button" class="mt" data-mega="mega-sectors" aria-expanded="false" aria-controls="mega-sectors"><?php echo ish_icon( 'store', 20 ); // phpcs:ignore ?><span><?php esc_html_e( 'Shop by business', 'ish' ); ?></span></button>
				<?php endif; ?>
			<?php endif; ?>
			<div class="lks" id="nav-links">
				<?php
				if ( ! function_exists( 'ish_category_nav' ) || ! ish_category_nav() ) {
					wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'depth'          => 1,
						'fallback_cb'    => false,
					)
					);
				}
				?>
			</div>
			<?php if ( get_page_by_path( 'bedrukken-met-logo' ) ) : ?>
				<a class="pr" href="<?php echo esc_url( ish_page_url( 'bedrukken-met-logo' ) ); ?>"><?php echo ish_icon( 'print', 18 ); // phpcs:ignore ?><?php echo esc_html( get_the_title( get_page_by_path( 'bedrukken-met-logo' ) ) ); ?></a>
			<?php endif; ?>
			<button type="button" class="burger" aria-expanded="false" aria-controls="nav-links" aria-label="<?php esc_attr_e( 'Menu', 'ish' ); ?>"><?php echo ish_icon( 'menu', 24 ); // phpcs:ignore ?></button>
		</div>
		<?php
		if ( function_exists( 'ish_mega_menu' ) ) {
			ish_mega_menu();
		}
		?>
	</nav>
</header>
