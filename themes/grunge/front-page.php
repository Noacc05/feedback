<?php
/**
 * Magazine Homepage (Page 1 of design).
 * 3-Column Zine Layout:
 * 1. WHAT'S FEEDBACK + Rotating Photo Carousel
 * 2. UPCOMING list with underline dividers
 * 3. Latest Issue (New Issue: FB#1) with cover and MM/DD/YY
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

// Fetch latest issue
$latest_issue_query = new WP_Query( array(
	'post_type'      => 'feedback_issue',
	'posts_per_page' => 1,
	'post_status'    => 'publish',
	'orderby'        => 'date',
	'order'          => 'DESC',
) );

// Fetch upcoming releases
$upcoming_query = new WP_Query( array(
	'post_type'      => 'feedback_release',
	'posts_per_page' => 4,
	'post_status'    => 'publish',
	'orderby'        => 'meta_value',
	'meta_key'       => '_feedback_release_date',
	'order'          => 'ASC',
) );

// Front page intro content
$intro_title = get_theme_mod( 'grunge_intro_title', "WHAT'S FEEDBACK" );
$intro_text  = '';
if ( have_posts() && is_page() ) {
	while ( have_posts() ) {
		the_post();
		$intro_text = get_the_content();
	}
}
if ( empty( $intro_text ) ) {
	$intro_text = get_bloginfo( 'description' );
}
if ( empty( $intro_text ) ) {
	$intro_text = 'Lorem ipsum dolor sit amet consectetur adipiscing elit. Qui maxime aliqua tempore cumque velit cum. Sint imperdiet veniam et laborum in fugiat dolorum est animi cumque. Quibusdam aliqua labore dolor ex esse repellendus aliquip quos molestias irure laborum. Dolore aliqua est quod occaecat aliquip assumenda.';
}

$sample_cover = get_template_directory_uri() . '/assets/images/issue-cover-fb1.jpg';
$sample_singer = get_template_directory_uri() . '/assets/images/article-singer-1.png';
$sample_concert = get_template_directory_uri() . '/assets/images/header-concert.jpg';
?>

<main id="primary" class="site-main site-main--home">
	<div class="home-zine-grid">

		<!-- COLUMN 1: WHAT'S FEEDBACK & PHOTO CAROUSEL -->
		<section class="home-col home-col--about" aria-labelledby="home-about-heading">
			<div class="home-about-card">
				<h1 id="home-about-heading" class="zine-headline zine-headline--large">
					<?php echo esc_html( $intro_title ); ?>
				</h1>
				<div class="zine-typewriter-text home-about-desc">
					<?php echo wp_kses_post( wpautop( $intro_text ) ); ?>
				</div>
			</div>

			<!-- ROTATING PHOTO CAROUSEL -->
			<div class="photo-carousel-container" aria-label="<?php esc_attr_e( 'Photo Carousel', 'grunge' ); ?>">
				<div class="photo-carousel" id="feedback-home-carousel">
					<div class="carousel-track">
						<div class="carousel-slide is-active">
							<div class="carousel-box">
								<div class="carousel-box__inner">
									<p class="carousel-label">Rotating<br>Photo<br>Carousel</p>
								</div>
							</div>
						</div>
						<div class="carousel-slide">
							<div class="carousel-box">
								<img src="<?php echo esc_url( $sample_singer ); ?>" alt="<?php esc_attr_e( 'Live Music at Feedback', 'grunge' ); ?>" class="carousel-img" />
								<p class="carousel-caption">Live @ The Basement</p>
							</div>
						</div>
						<div class="carousel-slide">
							<div class="carousel-box">
								<img src="<?php echo esc_url( $sample_concert ); ?>" alt="<?php esc_attr_e( 'Feedback Concert Stage', 'grunge' ); ?>" class="carousel-img" />
								<p class="carousel-caption">Feedback Soundstage</p>
							</div>
						</div>
					</div>
					<div class="carousel-nav" aria-hidden="true">
						<button type="button" class="carousel-arrow carousel-arrow--prev" data-dir="prev" aria-label="<?php esc_attr_e( 'Previous photo', 'grunge' ); ?>">&#9664;</button>
						<div class="carousel-dots">
							<span class="carousel-dot is-active" data-index="0"></span>
							<span class="carousel-dot" data-index="1"></span>
							<span class="carousel-dot" data-index="2"></span>
						</div>
						<button type="button" class="carousel-arrow carousel-arrow--next" data-dir="next" aria-label="<?php esc_attr_e( 'Next photo', 'grunge' ); ?>">&#9654;</button>
					</div>
				</div>
			</div>
		</section>

		<!-- COLUMN 2: UPCOMING -->
		<section class="home-col home-col--upcoming" aria-labelledby="home-upcoming-heading">
			<div class="upcoming-header-wrapper">
				<h2 id="home-upcoming-heading" class="zine-headline zine-headline--bar">
					<?php esc_html_e( 'UPCOMING', 'grunge' ); ?>
				</h2>
			</div>

			<div class="upcoming-list">
				<?php if ( $upcoming_query->have_posts() ) : ?>
					<?php while ( $upcoming_query->have_posts() ) : $upcoming_query->the_post(); ?>
						<?php get_template_part( 'template-parts/release-item' ); ?>
					<?php endwhile; wp_reset_postdata(); ?>
				<?php else : ?>
					<!-- Default 4 Upcoming Items matching design -->
					<?php for ( $i = 1; $i <= 4; $i++ ) : ?>
						<div class="upcoming-item">
							<p class="upcoming-item__text zine-typewriter-text">
								Lorem ipsum dolor sit amet consectetur adipiscing elit. Qui maxime aliqua tempore cumque velit cum. Sint imperdiet venia
							</p>
							<div class="upcoming-item__line" aria-hidden="true"></div>
						</div>
					<?php endfor; ?>
				<?php endif; ?>
			</div>
		</section>

		<!-- COLUMN 3: LATEST ISSUE -->
		<section class="home-col home-col--latest" aria-labelledby="home-latest-heading">
			<div class="latest-issue-wrapper">
				<?php if ( $latest_issue_query->have_posts() ) : ?>
					<?php while ( $latest_issue_query->have_posts() ) : $latest_issue_query->the_post(); ?>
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
						<article class="featured-issue-card">
							<a href="<?php echo esc_url( $issue_link ); ?>" class="featured-issue-card__link" <?php echo $pdf_url ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>>
								<div class="featured-issue-card__cover">
									<img src="<?php echo esc_url( $thumb ); ?>" alt="<?php the_title_attribute(); ?>" />
								</div>
								<h2 id="home-latest-heading" class="featured-issue-card__title">
									<?php esc_html_e( 'New Issue:', 'grunge' ); ?> <?php echo esc_html( $issue_num ); ?>
								</h2>
								<p class="featured-issue-card__date zine-typewriter-text">
									<?php echo esc_html( $issue_dt ); ?>
								</p>
							</a>
						</article>
					<?php endwhile; wp_reset_postdata(); ?>
				<?php else : ?>
					<!-- Default New Issue FB#1 matching design -->
					<article class="featured-issue-card">
						<a href="<?php echo esc_url( home_url( '/issues/' ) ); ?>" class="featured-issue-card__link">
							<div class="featured-issue-card__cover">
								<img src="<?php echo esc_url( $sample_cover ); ?>" alt="Feedback Issue #1 Cover" />
							</div>
							<h2 id="home-latest-heading" class="featured-issue-card__title">
								New Issue: FB#1
							</h2>
							<p class="featured-issue-card__date zine-typewriter-text">
								MM/DD/YY
							</p>
						</a>
					</article>
				<?php endif; ?>
			</div>
		</section>

	</div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
	var carousel = document.getElementById('feedback-home-carousel');
	if (!carousel) return;
	var slides = carousel.querySelectorAll('.carousel-slide');
	var dots = carousel.querySelectorAll('.carousel-dot');
	var prevBtn = carousel.querySelector('.carousel-arrow--prev');
	var nextBtn = carousel.querySelector('.carousel-arrow--next');
	var currentIndex = 0;
	var total = slides.length;
	var interval = null;

	function showSlide(index) {
		if (index < 0) index = total - 1;
		if (index >= total) index = 0;
		currentIndex = index;
		slides.forEach(function(s, i) {
			s.classList.toggle('is-active', i === currentIndex);
		});
		dots.forEach(function(d, i) {
			d.classList.toggle('is-active', i === currentIndex);
		});
	}

	if (prevBtn) {
		prevBtn.addEventListener('click', function(e) {
			e.preventDefault();
			showSlide(currentIndex - 1);
			resetTimer();
		});
	}
	if (nextBtn) {
		nextBtn.addEventListener('click', function(e) {
			e.preventDefault();
			showSlide(currentIndex + 1);
			resetTimer();
		});
	}
	dots.forEach(function(dot) {
		dot.addEventListener('click', function() {
			var idx = parseInt(this.getAttribute('data-index'), 10);
			showSlide(idx);
			resetTimer();
		});
	});

	function startTimer() {
		interval = setInterval(function() {
			showSlide(currentIndex + 1);
		}, 4500);
	}
	function resetTimer() {
		clearInterval(interval);
		startTimer();
	}
	startTimer();
	carousel.addEventListener('mouseenter', function() { clearInterval(interval); });
	carousel.addEventListener('mouseleave', function() { startTimer(); });
});
</script>

<?php get_footer();
