<?php
/**
 * Template Name: Issue Archive
 * Allows setting any WordPress page to use the Issue Archive layout.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$paged = ( get_query_var( 'paged' ) ) ? get_query_var( 'paged' ) : 1;
$search_query = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : '';

$issues_args = array(
	'post_type'      => 'feedback_issue',
	'posts_per_page' => 12,
	'paged'          => $paged,
	'post_status'    => 'publish',
	'orderby'        => 'date',
	'order'          => 'DESC',
);
if ( ! empty( $search_query ) ) {
	$issues_args['s'] = $search_query;
}

$issues_query = new WP_Query( $issues_args );
$sample_cover = get_template_directory_uri() . '/assets/images/issue-cover-fb1.jpg';
?>

<main id="primary" class="site-main site-main--issues">
	<div class="issues-container">

		<!-- HEADING & SEARCH BAR -->
		<header class="issues-header">
			<h1 class="zine-headline zine-headline--large">
				<?php esc_html_e( 'ISSUE ARCHIVE', 'grunge' ); ?>
			</h1>

			<form role="search" method="get" class="zine-inline-search" action="<?php echo esc_url( get_permalink() ); ?>">
				<label for="issue-search-input" class="zine-typewriter-text"><?php esc_html_e( 'Search:', 'grunge' ); ?></label>
				<input type="search" id="issue-search-input" class="zine-typewriter-input" name="s" value="<?php echo esc_attr( $search_query ); ?>" placeholder="____________" autocomplete="off" />
			</form>
		</header>

		<!-- ISSUES GRID WITH SCROLLBAR -->
		<div class="bento-layout-wrapper">
			<div class="issues-grid">
				<?php if ( $issues_query->have_posts() ) : ?>
					<?php while ( $issues_query->have_posts() ) : $issues_query->the_post(); ?>
						<?php
						$pdf_url   = get_post_meta( get_the_ID(), '_feedback_issue_pdf_url', true );
						$issue_num = get_post_meta( get_the_ID(), '_feedback_issue_number', true );
						if ( ! $issue_num ) {
							$issue_num = get_the_title();
						}
						$issue_dt = get_post_meta( get_the_ID(), '_feedback_issue_date', true );
						if ( ! $issue_dt ) {
							$issue_dt = get_the_date( 'm/d/y' );
						}
						$thumb = get_the_post_thumbnail_url( get_the_ID(), 'large' );
						if ( ! $thumb ) {
							$thumb = $sample_cover;
						}
						$issue_link = $pdf_url ? $pdf_url : get_permalink();
						?>
						<article id="issue-<?php the_ID(); ?>" class="issue-card-col">
							<a href="<?php echo esc_url( $issue_link ); ?>" class="issue-card-link" <?php echo $pdf_url ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>>
								<div class="issue-card-cover">
									<img src="<?php echo esc_url( $thumb ); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy" />
								</div>
								<h2 class="issue-card-title">
									<?php esc_html_e( 'Issue:', 'grunge' ); ?> <?php echo esc_html( $issue_num ); ?>
								</h2>
								<p class="issue-card-date zine-typewriter-text">
									<?php echo esc_html( $issue_dt ); ?>
								</p>
							</a>
						</article>
					<?php endwhile; wp_reset_postdata(); ?>
				<?php else : ?>
					<!-- Default 4 Sample Issues matching Page 3 of design -->
					<?php for ( $i = 1; $i <= 4; $i++ ) : ?>
						<article class="issue-card-col">
							<a href="#" class="issue-card-link">
								<div class="issue-card-cover">
									<img src="<?php echo esc_url( $sample_cover ); ?>" alt="Feedback Issue #1" />
								</div>
								<h2 class="issue-card-title">
									Issue: FB#1
								</h2>
								<p class="issue-card-date zine-typewriter-text">
									MM/DD/YY
								</p>
							</a>
						</article>
					<?php endfor; ?>
				<?php endif; ?>
			</div>

			<!-- DECORATIVE SCROLLBAR INDICATOR -->
			<div class="zine-scrollbar-indicator" aria-hidden="true">
				<div class="zine-scrollbar-thumb"></div>
			</div>
		</div>

		<!-- PAGINATION -->
		<?php if ( $issues_query->max_num_pages > 1 ) : ?>
			<div class="zine-pagination">
				<?php
				echo paginate_links( array(
					'total'   => $issues_query->max_num_pages,
					'current' => $paged,
				) );
				?>
			</div>
		<?php endif; ?>

	</div>
</main>

<?php get_footer();
