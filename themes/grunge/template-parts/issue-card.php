<?php
/**
 * Template part for rendering an issue card.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$issue_id     = get_the_ID();
$issue_title  = get_the_title();
$issue_number = get_post_meta( $issue_id, '_feedback_issue_number', true );
if ( ! $issue_number ) {
	$issue_number = $issue_title ? $issue_title : 'FB#1';
}
$issue_date = get_post_meta( $issue_id, '_feedback_issue_date', true );
if ( ! $issue_date ) {
	$issue_date = get_the_date( 'm/d/y' );
}
$pdf_url = get_post_meta( $issue_id, '_feedback_issue_pdf_url', true );
$issue_link = $pdf_url ? $pdf_url : get_permalink();
$thumb_url  = get_the_post_thumbnail_url( $issue_id, 'large' );
if ( ! $thumb_url ) {
	$thumb_url = get_template_directory_uri() . '/assets/images/issue-cover-fb1.jpg';
}
?>
<article id="issue-<?php echo esc_attr( $issue_id ); ?>" class="zine-issue-card">
	<a href="<?php echo esc_url( $issue_link ); ?>" class="zine-issue-card__link" <?php echo $pdf_url ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>>
		<div class="zine-issue-card__cover">
			<img src="<?php echo esc_url( $thumb_url ); ?>" alt="<?php echo esc_attr( $issue_title ); ?>" loading="lazy" />
		</div>
		<h3 class="zine-issue-card__title">
			<span class="issue-prefix"><?php esc_html_e( 'Issue:', 'grunge' ); ?></span>
			<span class="issue-name"><?php echo esc_html( $issue_number ); ?></span>
		</h3>
		<p class="zine-issue-card__date"><?php echo esc_html( $issue_date ); ?></p>
	</a>
</article>
