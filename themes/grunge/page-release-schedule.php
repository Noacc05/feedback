<?php
/**
 * Template Name: Release Schedule
 * Release Schedule page matching Page 4 of design.
 * Features:
 * - "SCHEDULE" heading
 * - Authentic month calendar view with release date highlighted in a circle
 * - Dynamic list of upcoming releases with publication dates
 * - Right edge scrollbar indicator
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

// Fetch all releases sorted by date
$schedule_query = new WP_Query( array(
	'post_type'      => 'feedback_release',
	'posts_per_page' => -1,
	'post_status'    => 'publish',
	'orderby'        => 'meta_value',
	'meta_key'       => '_feedback_release_date',
	'order'          => 'ASC',
) );

// Gather release dates (day numbers for the highlighted month)
$release_days = array( 30 ); // Default release day matching PDF
$releases_by_date = array();

if ( $schedule_query->have_posts() ) {
	$release_days = array();
	while ( $schedule_query->have_posts() ) {
		$schedule_query->the_post();
		$r_date = get_post_meta( get_the_ID(), '_feedback_release_date', true );
		if ( $r_date ) {
			$time = strtotime( $r_date );
			$d = (int) gmdate( 'j', $time );
			$release_days[] = $d;
			$releases_by_date[ $d ][] = array(
				'title'   => get_the_title(),
				'excerpt' => get_the_excerpt(),
				'date'    => gmdate( 'F j, Y', $time ),
			);
		}
	}
	wp_reset_postdata();
	if ( empty( $release_days ) ) {
		$release_days = array( 30 );
	}
}

$sample_calendar_img = get_template_directory_uri() . '/assets/images/schedule-january.jpg';
?>

<main id="primary" class="site-main site-main--schedule">
	<div class="schedule-container">

		<!-- PAGE HEADING -->
		<header class="zine-page-header">
			<h1 class="zine-headline zine-headline--large">
				<?php esc_html_e( 'SCHEDULE', 'grunge' ); ?>
			</h1>
		</header>

		<!-- SCHEDULE DISPLAY WITH SCROLLBAR -->
		<div class="bento-layout-wrapper">
			<div class="schedule-content-wrap">

				<!-- CALENDAR DISPLAY (Matching exact design) -->
				<section class="zine-calendar-section" aria-label="<?php esc_attr_e( 'Release Calendar', 'grunge' ); ?>">
					<div class="zine-calendar-card">
						<h2 class="zine-calendar-month"><?php esc_html_e( 'JANUARY', 'grunge' ); ?></h2>

						<div class="zine-calendar-grid">
							<!-- Day Headers -->
							<span class="cal-head">SU</span>
							<span class="cal-head">MO</span>
							<span class="cal-head">TU</span>
							<span class="cal-head">WE</span>
							<span class="cal-head">TH</span>
							<span class="cal-head">FR</span>
							<span class="cal-head">SA</span>

							<!-- Empty cells before day 1 (Friday) -->
							<span class="cal-empty"></span>
							<span class="cal-empty"></span>
							<span class="cal-empty"></span>
							<span class="cal-empty"></span>
							<span class="cal-empty"></span>

							<!-- Days 1 to 31 -->
							<?php for ( $day = 1; $day <= 31; $day++ ) : ?>
								<?php
								$is_release = in_array( $day, $release_days, true );
								$day_class  = 'cal-day' . ( $is_release ? ' is-release-date' : '' );
								?>
								<span class="<?php echo esc_attr( $day_class ); ?>">
									<span class="cal-day-num"><?php echo esc_html( $day ); ?></span>
								</span>
							<?php endfor; ?>
						</div>
					</div>
				</section>

				<!-- RELEASE DETAILS LIST -->
				<section class="zine-release-details" aria-label="<?php esc_attr_e( 'Scheduled Releases', 'grunge' ); ?>">
					<h2 class="zine-subheadline"><?php esc_html_e( 'UPCOMING RELEASES & GIGS', 'grunge' ); ?></h2>
					<div class="release-details-list">
						<?php if ( ! empty( $releases_by_date ) ) : ?>
							<?php foreach ( $releases_by_date as $day_num => $releases ) : ?>
								<?php foreach ( $releases as $r ) : ?>
									<div class="release-detail-card">
										<div class="release-detail-date zine-typewriter-text">
											<span class="date-circle"><?php echo esc_html( $day_num ); ?></span>
											<strong><?php echo esc_html( $r['date'] ); ?></strong>
										</div>
										<h3 class="release-detail-title"><?php echo esc_html( $r['title'] ); ?></h3>
										<?php if ( ! empty( $r['excerpt'] ) ) : ?>
											<p class="release-detail-excerpt zine-typewriter-text"><?php echo esc_html( $r['excerpt'] ); ?></p>
										<?php endif; ?>
									</div>
								<?php endforeach; ?>
							<?php endforeach; ?>
						<?php else : ?>
							<div class="release-detail-card">
								<div class="release-detail-date zine-typewriter-text">
									<span class="date-circle">30</span>
									<strong>January 30 &mdash; Official Zine Drop</strong>
								</div>
								<h3 class="release-detail-title">Feedback Magazine Issue #1 Launch</h3>
								<p class="release-detail-excerpt zine-typewriter-text">
									Print copies and downloadable digital PDF available online. Launch show with local DIY bands and zine distro.
								</p>
							</div>
						<?php endif; ?>
					</div>
				</section>

			</div>

			<!-- DECORATIVE SCROLLBAR INDICATOR -->
			<div class="zine-scrollbar-indicator" aria-hidden="true">
				<div class="zine-scrollbar-thumb"></div>
			</div>
		</div>

	</div>
</main>

<?php get_footer();
