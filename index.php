<?php
/**
 * Fallback template (blog, archives).
 *
 * @package ISH
 */

defined( 'ABSPATH' ) || exit;
get_header();
?>
<main id="main" class="w page-main">
	<header class="page-hd">
		<h1><?php echo is_home() ? esc_html( get_the_title( (int) get_option( 'page_for_posts' ) ) ? get_the_title( (int) get_option( 'page_for_posts' ) ) : __( 'News', 'ish' ) ) : wp_kses_post( get_the_archive_title() ); ?></h1>
	</header>
	<?php if ( have_posts() ) : ?>
		<div class="posts">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article <?php post_class( 'post-card' ); ?>>
					<?php if ( has_post_thumbnail() ) : ?>
						<a href="<?php the_permalink(); ?>" class="post-i" tabindex="-1"><?php the_post_thumbnail( 'medium_large', array( 'loading' => 'lazy' ) ); ?></a>
					<?php endif; ?>
					<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
					<p class="meta"><?php echo esc_html( get_the_date() ); ?></p>
					<?php the_excerpt(); ?>
				</article>
			<?php endwhile; ?>
		</div>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<p><?php esc_html_e( 'Nothing found.', 'ish' ); ?></p>
	<?php endif; ?>
</main>
<?php
get_footer();
