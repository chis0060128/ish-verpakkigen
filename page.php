<?php
/**
 * Pages (info, legal, cart, checkout, account).
 *
 * @package ISH
 */

defined( 'ABSPATH' ) || exit;
get_header();
$wc_page = function_exists( 'is_woocommerce' ) && ( is_cart() || is_checkout() || is_account_page() );
?>
<main id="main" class="w page-main<?php echo $wc_page ? ' wc-page' : ''; ?>">
	<?php
	while ( have_posts() ) :
		the_post();
		if ( ! $wc_page && function_exists( 'woocommerce_breadcrumb' ) ) {
			woocommerce_breadcrumb();
		}
		?>
		<article <?php post_class( $wc_page ? '' : 'prose' ); ?>>
			<h1><?php the_title(); ?></h1>
			<?php the_content(); ?>
		</article>
	<?php endwhile; ?>
</main>
<?php
get_footer();
