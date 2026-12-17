<?php
/**
 * Not found.
 *
 * @package ISH
 */

defined( 'ABSPATH' ) || exit;
get_header();
?>
<main id="main" class="w page-main nf">
	<h1><?php esc_html_e( 'This page does not exist (anymore)', 'ish' ); ?></h1>
	<p><?php esc_html_e( 'Search for a product or pick a category below.', 'ish' ); ?></p>
	<?php get_search_form(); ?>
	<?php
	if ( function_exists( 'ish_top_categories' ) ) {
		echo '<div class="chips">';
		foreach ( ish_top_categories() as $c ) {
			printf( '<a href="%s">%s ›</a>', esc_url( get_term_link( $c ) ), esc_html( $c->name ) );
		}
		echo '</div>';
	}
	?>
</main>
<?php
get_footer();
