<?php
/**
 * Search results (non-product searches; product searches use the shop archive).
 *
 * @package ISH
 */

defined( 'ABSPATH' ) || exit;
get_header();
?>
<main id="main" class="w page-main">
	<?php /* translators: %s: search term */ ?>
	<h1><?php echo esc_html( sprintf( __( 'Search results for “%s”', 'ish' ), get_search_query() ) ); ?></h1>
	<?php if ( have_posts() ) : ?>
		<ul class="search-list">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<li><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></li>
			<?php endwhile; ?>
		</ul>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<p><?php esc_html_e( 'Nothing found. Try another word or browse the categories.', 'ish' ); ?></p>
	<?php endif; ?>
</main>
<?php
get_footer();
