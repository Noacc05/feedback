<?php
/**
 * Issue Archive template (`/issues/` and Page 3 of design).
 * Displays:
 * - "ISSUE ARCHIVE" heading
 * - Typewriter inline search bar: "Search: _________"
 * - 4-column zine issue grid with cover, "Issue: FB#1", and "MM/DD/YY"
 * - Decorative vertical scroll indicator
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$search_query = get_search_query();
$sample_cover = get_template_directory_uri() . '/assets/images/issue-cover-fb1.jpg';
?>

<main id="primary" class="site-main site-main--issues">
	<div class="issues-container">

		<!-- HEADING & SEARCH BAR -->
		<header class="issues-header">
			<h1 class="zine-headline zine-headline--large">
				<?php esc_html_e( 'ISSUE ARCHIVE', 'grunge' ); ?>
			</h1>

			<form role="search" method="get" class="zine-inline-search" action="<?php echo esc_url( home_url( '/' ) ); ?>">
				<input type="hidden" name="post_type" value="feedback_issue" />
				<label for="issue-search-input" class="zine-typewriter-text"><?php esc_html_e( 'Search:', 'grunge' ); ?></label>
				<input type="search" id="issue-search-input" class="zine-typewriter-input" name="s" value="<?php echo esc_attr( $search_query ); ?>" placeholder="____________" autocomplete="off" />
			</form>
		</header>

		<!-- ISSUES GRID WITH SCROLLBAR -->
		<div class="bento-layout-wrapper">
			<div class="issues-grid">
				<?php if ( have_posts() ) : ?>
					<?php while ( have_posts() ) : the_post(); ?>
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
					<?php endwhile; ?>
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
		<?php if ( get_the_posts_pagination() ) : ?>
			<div class="zine-pagination">
				<?php the_posts_pagination(); ?>
			</div>
		<?php endif; ?>

	</div>
</main>

<?php get_footer();
