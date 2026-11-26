<?php
/**
 * Main fallback index template.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="primary" class="site-main site-main--index">
	<div class="articles-container">
		<?php if ( have_posts() ) : ?>
			<div class="index-posts-grid">
				<?php while ( have_posts() ) : the_post(); ?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'bento-card' ); ?>>
						<div class="bento-card__body">
							<h2 class="bento-card__title">
								<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
							</h2>
							<div class="bento-card__excerpt zine-typewriter-text">
								<?php the_excerpt(); ?>
							</div>
						</div>
						<?php if ( has_post_thumbnail() ) : ?>
							<div class="bento-card__media">
								<?php the_post_thumbnail( 'medium' ); ?>
							</div>
						<?php endif; ?>
					</article>
				<?php endwhile; ?>
			</div>
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<p class="zine-typewriter-text"><?php esc_html_e( 'No content found.', 'grunge' ); ?></p>
		<?php endif; ?>
	</div>
</main>

<?php get_footer();
