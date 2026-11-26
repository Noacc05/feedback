<?php
/** Individual issue detail and PDF download. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
?>
<main id="primary" class="site-main site-main--issue-single">
	<?php while ( have_posts() ) : the_post(); ?>
		<?php if ( ! function_exists( 'elementor_theme_do_location' ) || ! elementor_theme_do_location( 'single' ) ) : ?>
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'issue-detail' ); ?>>
				<div class="issue-detail__cover">
					<?php if ( has_post_thumbnail() ) : the_post_thumbnail( 'large' ); else : ?><span class="issue-card__placeholder"><b>FEEDBACK</b><small><?php the_title(); ?></small></span><?php endif; ?>
				</div>
				<div class="issue-detail__copy">
					<p class="eyebrow"><?php echo esc_html( get_the_date( 'F Y' ) ); ?></p>
					<h1 class="section-title"><?php the_title(); ?></h1>
					<div class="entry-content"><?php the_content(); ?></div>
					<?php $feedback_pdf_url = get_post_meta( get_the_ID(), '_feedback_issue_pdf_url', true ); if ( $feedback_pdf_url ) : ?>
						<a class="button button--paper" href="<?php echo esc_url( $feedback_pdf_url ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Download issue PDF ↓', 'grunge' ); ?></a>
					<?php endif; ?>
				</div>
			</article>
		<?php endif; ?>
	<?php endwhile; ?>
</main>
<?php get_footer();
