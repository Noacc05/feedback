<?php
/** Main template fallback. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
?>
<main id="primary" class="site-main">
	<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'post' ); ?>>
			<h2 class="post-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
			<p class="post-meta"><?php echo esc_html( get_the_date() ); ?></p>
			<div class="entry-content"><?php the_excerpt(); ?></div>
		</article>
	<?php endwhile; the_posts_pagination(); else : ?>
		<p><?php esc_html_e( 'Nothing found. Add a post in the WordPress dashboard to get started.', 'grunge' ); ?></p>
	<?php endif; ?>
</main>
<?php get_footer();
