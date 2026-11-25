<?php
/** Standard page template; Elementor content is rendered by the_content(). */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
?>
<main id="primary" class="site-main">
	<?php while ( have_posts() ) : the_post(); ?>
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'post' ); ?>>
			<?php if ( ! function_exists( 'elementor_theme_do_location' ) || ! elementor_theme_do_location( 'single' ) ) : ?>
				<h1 class="post-title"><?php the_title(); ?></h1>
				<div class="entry-content"><?php the_content(); ?></div>
			<?php endif; ?>
		</article>
	<?php endwhile; ?>
</main>
<?php get_footer();
