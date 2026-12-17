<?php
/**
 * Single blog post.
 *
 * @package ISH
 */

defined( 'ABSPATH' ) || exit;
get_header();
?>
<main id="main" class="w page-main">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article <?php post_class( 'prose' ); ?>>
			<h1><?php the_title(); ?></h1>
			<p class="meta"><?php echo esc_html( get_the_date() ); ?></p>
			<?php
			if ( has_post_thumbnail() ) {
				the_post_thumbnail( 'large' );
			}
			the_content();
			?>
		</article>
		<?php
		if ( comments_open() || get_comments_number() ) {
			comments_template();
		}
	endwhile;
	?>
</main>
<?php
get_footer();
