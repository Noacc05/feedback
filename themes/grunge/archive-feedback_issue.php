<?php
/** Downloadable issue archive. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
?>
<main id="primary" class="site-main site-main--archive">
	<?php if ( function_exists( 'elementor_theme_do_location' ) && elementor_theme_do_location( 'archive' ) ) : ?>
	<?php else : ?>
		<header class="page-heading">
			<p class="eyebrow">Every issue / one noisy archive</p>
			<h1 class="section-title"><?php esc_html_e( 'Issue Archive', 'grunge' ); ?></h1>
			<p><?php esc_html_e( 'Read the stories, revisit the scenes, download the print-ready issue.', 'grunge' ); ?></p>
		</header>
		<?php if ( have_posts() ) : ?>
		<div class="issue-grid">
			<?php while ( have_posts() ) : the_post(); get_template_part( 'template-parts/issue-card' ); endwhile; ?>
		</div>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<p class="quiet-note"><?php esc_html_e( 'No issues are online yet.', 'grunge' ); ?></p>
		<?php endif; ?>
	<?php endif; ?>
</main>
<?php get_footer();
