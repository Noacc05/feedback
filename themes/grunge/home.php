<?php
/** Articles index, used for the page selected as the Posts page. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
?>
<main id="primary" class="site-main site-main--archive">
	<header class="page-heading">
		<p class="eyebrow">Interviews / reviews / local scenes</p>
		<h1 class="section-title"><?php esc_html_e( 'Read Articles', 'grunge' ); ?></h1>
	</header>
	<?php if ( have_posts() ) : ?>
		<div class="article-grid">
			<?php while ( have_posts() ) : the_post(); get_template_part( 'template-parts/article-card' ); endwhile; ?>
		</div>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<p class="quiet-note"><?php esc_html_e( 'Articles will appear here when you publish them.', 'grunge' ); ?></p>
	<?php endif; ?>
</main>
<?php get_footer();
