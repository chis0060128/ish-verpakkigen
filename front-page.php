<?php
/**
 * Homepage. Each block can be switched on/off and edited in
 * Appearance > Customize > ISH Verpakkingen. Content of the page set as
 * homepage (Settings > Reading) is shown below the blocks.
 *
 * @package ISH
 */

defined( 'ABSPATH' ) || exit;
get_header();
?>
<main id="main" class="w home">
	<?php if ( ! ish_mod( 'home_hero' ) || ! ish_t( 'hero_1_title' ) ) : ?>
		<h1 class="sr"><?php echo esc_html( get_bloginfo( 'name' ) . ' – ' . get_bloginfo( 'description' ) ); ?></h1>
	<?php endif; ?>
	<?php
	$parts = array( 'hero', 'usps', 'sectors', 'popular', 'duo', 'why', 'categories', 'collections', 'helppay', 'seo' );
	foreach ( $parts as $part ) {
		if ( ish_mod( 'home_' . $part ) ) {
			get_template_part( 'template-parts/home/' . $part );
		}
	}
	if ( is_page() ) {
		while ( have_posts() ) {
			the_post();
			if ( trim( get_the_content() ) ) {
				echo '<section class="sec prose">';
				the_content();
				echo '</section>';
			}
		}
	}
	?>
</main>
<?php
get_footer();
