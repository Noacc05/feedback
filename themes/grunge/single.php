<?php
/**
 * Single post template.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main id="primary" class="site-main site-main--single">
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'single-article-post' ); ?>>
		<header class="single-article-header">
			<a href="<?php echo esc_url( home_url( '/articles/' ) ); ?>" class="zine-back-link">&larr; <?php esc_html_e( 'Back to Articles', 'grunge' ); ?></a>
			<h1 class="single-article-title zine-headline zine-headline--large"><?php the_title(); ?></h1>
			<p class="single-article-meta zine-typewriter-text">
				<span class="post-date"><?php echo esc_html( get_the_date() ); ?></span>
				<?php if ( get_the_author() ) : ?>
					&bull; <span class="post-author"><?php the_author(); ?></span>
				<?php endif; ?>
			</p>
		</header>

		<?php if ( has_post_thumbnail() ) : ?>
			<div class="single-article-featured">
				<?php the_post_thumbnail( 'large' ); ?>
			</div>
		<?php endif; ?>

		<div class="single-article-body zine-typewriter-text">
			<?php the_content(); ?>
		</div>

		<footer class="single-article-footer">
			<?php the_tags( '<div class="post-tags zine-typewriter-text"><span>Tags:</span> ', ', ', '</div>' ); ?>
		</footer>
	</article>
</main>
<?php get_footer();
