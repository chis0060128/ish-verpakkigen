<?php
/**
 * Homepage: seasonal banner(s) + two promo tiles with "from" prices.
 *
 * @package ISH
 */

defined( 'ABSPATH' ) || exit;

$slides = array();
for ( $i = 1; $i <= 3; $i++ ) {
	if ( ish_t( "hero_{$i}_title" ) ) {
		$slides[] = $i;
	}
}
$defaults = array( 1 => array( '7684.webp', '7692.webp', '7677.webp' ) );
$cat_link = function ( $slug ) {
	$t = $slug && taxonomy_exists( 'product_cat' ) ? get_term_by( 'slug', $slug, 'product_cat' ) : false;
	return $t ? get_term_link( $t ) : ish_shop_url();
};
$spark = '<svg class="spark" viewBox="0 0 400 300" preserveAspectRatio="none" aria-hidden="true"><g fill="#ffd58a"><path d="M14 16l3 8 8 3-8 3-3 8-3-8-8-3 8-3z"/><path d="M330 30l3 7 7 3-7 3-3 7-3-7-7-3 7-3z" opacity=".7"/><path d="M370 210l2.5 6 6 2.5-6 2.5-2.5 6-2.5-6-6-2.5 6-2.5z" opacity=".6"/><circle cx="120" cy="250" r="3" opacity=".6"/><circle cx="260" cy="20" r="2.5"/><circle cx="20" cy="180" r="2"/></g></svg>';
?>
<section class="hero">
	<div class="slider" data-slider>
		<?php foreach ( $slides as $n => $i ) : ?>
			<?php
			$bg    = (int) ish_mod( "hero_{$i}_image" );
			$theme = (string) ish_mod( "hero_{$i}_theme" );
			$badge = array_pad( explode( '|', ish_t( "hero_{$i}_badge" ) ), 3, '' );
			$def   = $defaults[ $i ] ?? array( '', '', '' );
			$pics  = '';
			for ( $k = 1; $k <= 3; $k++ ) {
				$pics .= ish_img_tag( (int) ish_mod( "hero_{$i}_prod_{$k}" ), $def[ $k - 1 ], 'h' . ( $k - 1 ), 'large' );
			}
			$tag = 0 === $n ? 'h1' : 'span';
			?>
			<a class="hb slide th-<?php echo esc_attr( $theme ? $theme : 'green' ); ?><?php echo 0 === $n ? ' on' : ''; ?><?php echo $bg ? ' has-img' : ''; ?>" href="<?php echo esc_url( ish_link( "hero_{$i}_link" ) ); ?>"<?php echo 0 === $n ? '' : ' aria-hidden="true" tabindex="-1"'; ?>>
				<?php
				if ( $bg ) {
					echo wp_get_attachment_image( $bg, 'ish-hero', false, array( 'class' => 'slide-bg', 'alt' => '', 'loading' => 0 === $n ? 'eager' : 'lazy', 'fetchpriority' => 0 === $n ? 'high' : 'auto' ) );
				} else {
					echo $spark; // phpcs:ignore WordPress.Security.EscapeOutput
				}
				?>
				<span class="htx">
					<?php if ( ish_t( "hero_{$i}_eyebrow" ) ) : ?>
						<span class="ey"><?php echo esc_html( ish_t( "hero_{$i}_eyebrow" ) ); ?></span>
					<?php endif; ?>
					<<?php echo $tag; // phpcs:ignore ?> class="h1"><?php echo esc_html( ish_t( "hero_{$i}_title" ) ); ?></<?php echo $tag; // phpcs:ignore ?>>
					<?php if ( ish_t( "hero_{$i}_text" ) ) : ?>
						<span class="hp"><?php echo esc_html( ish_t( "hero_{$i}_text" ) ); ?></span>
					<?php endif; ?>
					<?php if ( ish_t( "hero_{$i}_button" ) ) : ?>
						<span class="btn a"><?php echo esc_html( ish_t( "hero_{$i}_button" ) ); ?> <?php echo ish_icon( 'chev', 16 ); // phpcs:ignore ?></span>
					<?php endif; ?>
				</span>
				<?php if ( ! $bg && $pics ) : ?>
					<span class="hvis"><span class="plate"></span><?php echo $pics; // phpcs:ignore ?>
						<?php if ( trim( $badge[1] ) ) : ?>
							<span class="dot big"><small><?php echo esc_html( $badge[0] ); ?></small><?php echo esc_html( $badge[1] ); ?><small><?php echo esc_html( $badge[2] ); ?></small></span>
						<?php endif; ?>
					</span>
				<?php elseif ( trim( $badge[1] ) ) : ?>
					<span class="dot big fl"><small><?php echo esc_html( $badge[0] ); ?></small><?php echo esc_html( $badge[1] ); ?><small><?php echo esc_html( $badge[2] ); ?></small></span>
				<?php endif; ?>
			</a>
		<?php endforeach; ?>
		<?php if ( count( $slides ) > 1 ) : ?>
			<div class="dots">
				<?php foreach ( $slides as $n => $i ) : ?>
					<?php /* translators: %d: slide number */ ?>
					<button type="button" data-go="<?php echo (int) $n; ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Banner %d', 'ish' ), $n + 1 ) ); ?>"<?php echo 0 === $n ? ' class="on"' : ''; ?>></button>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
	<div class="side">
		<?php
		$side_def = array(
			1 => array( '7709.webp', '7830.webp' ),
			2 => array( '7562.webp', '7756.webp' ),
		);
		for ( $i = 1; $i <= 2; $i++ ) :
			$slug = (string) ish_mod( "promo_{$i}_cat" );
			$from = function_exists( 'ish_cat_min_price' ) ? ish_cat_min_price( $slug ) : null;
			$url  = ish_link( "promo_{$i}_link", $cat_link( $slug ) );
			?>
			<a class="sb s<?php echo (int) $i; ?>" href="<?php echo esc_url( $url ); ?>">
				<span class="tx">
					<span class="ey"><?php echo esc_html( ish_t( "promo_{$i}_eyebrow" ) ); ?></span>
					<span class="tt"><?php echo esc_html( ish_t( "promo_{$i}_title" ) ); ?></span>
					<?php if ( $from ) : ?>
						<span class="ptag"><small><?php esc_html_e( 'from', 'ish' ); ?></small><b><?php echo ish_dual_price_html( $from[0], $from[1] ); // phpcs:ignore ?></b><?php echo ish_vat_suffix(); // phpcs:ignore ?></span>
					<?php endif; ?>
				</span>
				<?php echo ish_img_tag( (int) ish_mod( "promo_{$i}_image" ), $side_def[ $i ][0], 'si1' ); // phpcs:ignore ?>
				<?php echo ish_img_tag( (int) ish_mod( "promo_{$i}_image2" ), $side_def[ $i ][1], 'si2' ); // phpcs:ignore ?>
				<?php if ( ish_t( "promo_{$i}_badge" ) ) : ?>
					<span class="nw"><?php echo esc_html( ish_t( "promo_{$i}_badge" ) ); ?></span>
				<?php endif; ?>
			</a>
		<?php endfor; ?>
	</div>
</section>
