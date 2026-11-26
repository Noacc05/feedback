<?php
/** Reusable issue cover and download card. Expects a feedback_issue post. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$feedback_pdf_url = get_post_meta( get_the_ID(), '_feedback_issue_pdf_url', true );
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'issue-card' ); ?>>
	<a class="issue-card__cover" href="<?php echo esc_url( $feedback_pdf_url ? $feedback_pdf_url : get_permalink() ); ?>">
		<?php if ( has_post_thumbnail() ) : ?>
			<?php the_post_thumbnail( 'large', array( 'loading' => 'lazy' ) ); ?>
		<?php else : ?>
			<span class="issue-card__placeholder"><b>FEEDBACK</b><small><?php the_title(); ?></small></span>
		<?php endif; ?>
	</a>
	<p class="eyebrow"><?php echo esc_html( get_the_date( 'F Y' ) ); ?></p>
	<h3><?php the_title(); ?></h3>
	<?php if ( has_excerpt() ) : ?><div class="issue-card__excerpt"><?php the_excerpt(); ?></div><?php endif; ?>
	<?php if ( $feedback_pdf_url ) : ?>
		<a class="button button--paper" href="<?php echo esc_url( $feedback_pdf_url ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Download issue PDF ↓', 'grunge' ); ?></a>
	<?php else : ?>
		<a class="text-link" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Issue details →', 'grunge' ); ?></a>
	<?php endif; ?>
</article>
