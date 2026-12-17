<?php
/**
 * Footer: newsletter band, link columns, payment methods.
 *
 * @package ISH
 */

defined( 'ABSPATH' ) || exit;
$sc = trim( (string) ish_mod( 'newsletter_shortcode' ) );
?>
<footer class="ft">
	<?php if ( $sc ) : ?>
	<div class="nl">
		<div class="w">
			<div><b class="ps"><?php echo esc_html( ish_t( 'newsletter_title' ) ); ?></b><small><?php echo esc_html( ish_t( 'newsletter_text' ) ); ?></small></div>
			<div class="nl-f"><?php echo do_shortcode( $sc ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
		</div>
	</div>
	<?php endif; ?>
	<div class="w fc">
		<div class="ft-c">
			<a class="flogo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
				<?php
				$lid = get_theme_mod( 'custom_logo' );
				echo $lid ? wp_get_attachment_image( $lid, 'medium', false, array( 'alt' => get_bloginfo( 'name' ), 'loading' => 'lazy' ) ) : '<img src="' . esc_url( ISH_URI . '/assets/img/logo.png' ) . '" width="69" height="64" alt="' . esc_attr( get_bloginfo( 'name' ) ) . '" loading="lazy">'; // phpcs:ignore WordPress.Security.EscapeOutput
				?>
			</a>
			<span><?php echo esc_html( get_bloginfo( 'description' ) ); ?></span>
			<?php if ( ish_mod( 'address' ) ) : ?>
				<address><?php echo nl2br( esc_html( (string) ish_mod( 'address' ) ) ); // phpcs:ignore ?></address>
			<?php endif; ?>
			<?php if ( ish_mod( 'phone' ) ) : ?>
				<a href="tel:<?php echo esc_attr( preg_replace( '/[^\d+]/', '', (string) ish_mod( 'phone' ) ) ); ?>"><?php echo esc_html( ish_mod( 'phone' ) ); ?></a>
			<?php endif; ?>
			<?php if ( ish_mod( 'email' ) ) : ?>
				<a href="mailto:<?php echo esc_attr( antispambot( (string) ish_mod( 'email' ) ) ); ?>"><?php echo esc_html( antispambot( (string) ish_mod( 'email' ) ) ); ?></a>
			<?php endif; ?>
			<?php if ( ish_t( 'opening_hours' ) ) : ?>
				<span><?php echo esc_html( ish_t( 'opening_hours' ) ); ?></span>
			<?php endif; ?>
			<?php if ( ish_mod( 'vat_number' ) ) : ?>
				<span><?php esc_html_e( 'VAT', 'ish' ); ?> <?php echo esc_html( ish_mod( 'vat_number' ) ); ?></span>
			<?php endif; ?>
			<div class="soc">
				<?php
				foreach ( array( 'facebook' => 'Facebook', 'instagram' => 'Instagram', 'linkedin' => 'LinkedIn' ) as $k => $label ) {
					if ( ish_mod( $k ) ) {
						printf( '<a href="%s" rel="noopener" target="_blank">%s</a>', esc_url( ish_mod( $k ) ), esc_html( $label ) );
					}
				}
				if ( ish_mod( 'whatsapp' ) ) {
					printf( '<a href="%s" rel="noopener" target="_blank">WhatsApp</a>', esc_url( 'https://wa.me/' . preg_replace( '/\D/', '', (string) ish_mod( 'whatsapp' ) ) ) );
				}
				?>
			</div>
		</div>
		<?php if ( function_exists( 'ish_top_categories' ) ) : ?>
		<div class="ft-c">
			<b><?php esc_html_e( 'Products', 'ish' ); ?></b>
			<ul class="menu">
				<?php
				foreach ( ish_top_categories() as $c ) {
					printf( '<li><a href="%s">%s</a></li>', esc_url( get_term_link( $c ) ), esc_html( $c->name ) );
				}
				?>
			</ul>
		</div>
		<?php endif; ?>
		<?php
		$ft_secs = function_exists( 'ish_get_sectors' ) ? ish_get_sectors() : array();
		if ( $ft_secs && ! is_wp_error( $ft_secs ) ) :
			?>
		<div class="ft-c">
			<b><?php esc_html_e( 'By business', 'ish' ); ?></b>
			<ul class="menu">
				<?php
				foreach ( $ft_secs as $s ) {
					printf( '<li><a href="%s">%s</a></li>', esc_url( get_term_link( $s ) ), esc_html( $s->name ) );
				}
				?>
			</ul>
		</div>
		<?php endif; ?>
		<div class="ft-c">
			<b><?php esc_html_e( 'Customer service', 'ish' ); ?></b>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer_service',
					'container'      => false,
					'depth'          => 1,
					'fallback_cb'    => 'ish_menu_fallback',
				)
			);
			?>
		</div>
		<div class="ft-c">
			<b><?php esc_html_e( 'About ISH', 'ish' ); ?></b>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer_about',
					'container'      => false,
					'depth'          => 1,
					'fallback_cb'    => 'ish_menu_fallback',
				)
			);
			?>
			<a class="fseal" href="<?php echo esc_url( ish_page_url( 'prijsgarantie' ) ); ?>" aria-label="<?php esc_attr_e( 'Best price guarantee', 'ish' ); ?>"><?php echo ish_seal( 84 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
		</div>
	</div>
	<div class="w fb">
		<?php echo ish_pay_badges( true ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<small>© <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( (string) ish_mod( 'brand_name' ) ); ?>
			<?php
			foreach ( ish_languages() as $i => $l ) {
				echo 0 === $i ? ' · <span class="lang">' : '';
				printf( '<a href="%s" hreflang="%s"%s>%s</a>', esc_url( $l['url'] ), esc_attr( strtolower( $l['code'] ) ), $l['current'] ? ' class="on"' : '', esc_html( $l['code'] ) );
			}
			echo ish_languages() ? '</span>' : '';
			?>
		</small>
	</div>
</footer>
<div class="toast" role="status" aria-live="polite" hidden></div>
<?php wp_footer(); ?>
</body>
</html>
