<?php
/**
 * Standard Page template.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="primary" class="site-main site-main--page">
	<div class="page-container">
		<?php while ( have_posts() ) : the_post(); ?>
			<article id="page-<?php the_ID(); ?>" <?php post_class( 'standard-page-article' ); ?>>
				<header class="page-header">
					<h1 class="zine-headline zine-headline--large"><?php the_title(); ?></h1>
				</header>
				<div class="page-content zine-typewriter-text">
					<?php the_content(); ?>
				</div>
			</article>
		<?php endwhile; ?>
	</div>
</main>

<?php get_footer();
