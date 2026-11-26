<?php
/**
 * Single Issue view.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$pdf_url   = get_post_meta( get_the_ID(), '_feedback_issue_pdf_url', true );
$issue_num = get_post_meta( get_the_ID(), '_feedback_issue_number', true );
if ( ! $issue_num ) {
	$issue_num = get_the_title();
}
$issue_dt = get_post_meta( get_the_ID(), '_feedback_issue_date', true );
if ( ! $issue_dt ) {
	$issue_dt = get_the_date( 'F j, Y' );
}
$thumb = get_the_post_thumbnail_url( get_the_ID(), 'large' );
if ( ! $thumb ) {
	$thumb = get_template_directory_uri() . '/assets/images/issue-cover-fb1.jpg';
}
?>

<main id="primary" class="site-main site-main--single-issue">
	<div class="single-issue-container">
		<header class="single-issue-header">
			<a href="<?php echo esc_url( home_url( '/issues/' ) ); ?>" class="zine-back-link">&larr; <?php esc_html_e( 'Back to Issue Archive', 'grunge' ); ?></a>
			<h1 class="single-issue-title zine-headline zine-headline--large">
				<?php esc_html_e( 'Issue:', 'grunge' ); ?> <?php echo esc_html( $issue_num ); ?>
			</h1>
			<p class="single-issue-date zine-typewriter-text"><?php echo esc_html( $issue_dt ); ?></p>
		</header>

		<div class="single-issue-body">
			<div class="single-issue-cover-wrapper">
				<img src="<?php echo esc_url( $thumb ); ?>" alt="<?php the_title_attribute(); ?>" class="single-issue-cover" />
				<?php if ( $pdf_url ) : ?>
					<div class="single-issue-actions">
						<a href="<?php echo esc_url( $pdf_url ); ?>" class="button button--paper" target="_blank" rel="noopener noreferrer">
							<?php esc_html_e( 'Download Issue PDF &darr;', 'grunge' ); ?>
						</a>
					</div>
				<?php endif; ?>
			</div>

			<div class="single-issue-description zine-typewriter-text">
				<?php while ( have_posts() ) : the_post(); the_content(); endwhile; ?>
			</div>
		</div>
	</div>
</main>

<?php get_footer();
