<?php
/**
 * Template Name: Team & Contact
 * Team & Contact page matching Page 5 of design.
 * Features:
 * - Left section: "THE TEAM" with circular portraits (white border), carousel arrows (◄ ►),
 *   NAME, PRONOUNS, underline divider, and typewriter bio.
 * - Right section: "CONTACT" with business inquiry email, Instagram, GryphLife,
 *   and the iconic 3D stencil "FEED BACK" block logo.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

// Query team members from Feedback Core CPT
$team_query = new WP_Query( array(
	'post_type'      => 'feedback_team_member',
	'posts_per_page' => -1,
	'post_status'    => 'publish',
	'orderby'        => 'menu_order title',
	'order'          => 'ASC',
) );

$sample_portrait = get_template_directory_uri() . '/assets/images/team-member-portrait.jpg';
$sample_stencil  = get_template_directory_uri() . '/assets/images/feedback-stencil.png';

// Contact details (customizable via Customizer or Page Content)
$contact_email = get_theme_mod( 'grunge_contact_email', 'inquiry@feedbackmag.net' );
$instagram_url = get_theme_mod( 'grunge_instagram_url', 'https://instagram.com/feedbackmag' );
$gryphlife_val = get_theme_mod( 'grunge_gryphlife_name', 'Feedback Magazine' );
?>

<main id="primary" class="site-main site-main--team-contact">
	<div class="team-contact-container">

		<div class="team-contact-columns">

			<!-- LEFT COLUMN: THE TEAM -->
			<section class="team-section" aria-labelledby="team-heading">
				<header class="section-header">
					<h1 id="team-heading" class="zine-headline zine-headline--large">
						<?php esc_html_e( 'THE TEAM', 'grunge' ); ?>
					</h1>
				</header>

				<!-- TEAM CAROUSEL / ROW WITH ARROWS -->
				<div class="team-carousel-wrapper" id="feedback-team-carousel">
					<button type="button" class="team-arrow team-arrow--prev" data-dir="prev" aria-label="<?php esc_attr_e( 'Previous team member', 'grunge' ); ?>">
						&#9664;
					</button>

					<div class="team-track-container">
						<div class="team-track">
							<?php if ( $team_query->have_posts() ) : ?>
								<?php while ( $team_query->have_posts() ) : $team_query->the_post(); ?>
									<?php
									$pronouns = get_post_meta( get_the_ID(), '_feedback_team_pronouns', true );
									$thumb = get_the_post_thumbnail_url( get_the_ID(), 'medium' );
									if ( ! $thumb ) {
										$thumb = $sample_portrait;
									}
									?>
									<article class="team-member-card">
										<div class="team-member-portrait-frame">
											<img src="<?php echo esc_url( $thumb ); ?>" alt="<?php the_title_attribute(); ?>" class="team-member-portrait" />
										</div>
										<h2 class="team-member-name zine-typewriter-text"><?php the_title(); ?></h2>
										<p class="team-member-pronouns zine-typewriter-text"><?php echo esc_html( $pronouns ? $pronouns : 'THEY / THEM' ); ?></p>
										<div class="team-member-divider" aria-hidden="true"></div>
										<div class="team-member-bio zine-typewriter-text">
											<?php if ( has_excerpt() ) : ?>
												<?php the_excerpt(); ?>
											<?php else : ?>
												<?php the_content(); ?>
											<?php endif; ?>
										</div>
									</article>
								<?php endwhile; wp_reset_postdata(); ?>
							<?php else : ?>
								<!-- Default 3 Team Members matching Page 5 exact design -->
								<?php for ( $i = 1; $i <= 3; $i++ ) : ?>
									<article class="team-member-card">
										<div class="team-member-portrait-frame">
											<img src="<?php echo esc_url( $sample_portrait ); ?>" alt="Team Member Portrait" class="team-member-portrait" />
										</div>
										<h2 class="team-member-name zine-typewriter-text">NAME</h2>
										<p class="team-member-pronouns zine-typewriter-text">PRONOUNS</p>
										<div class="team-member-divider" aria-hidden="true"></div>
										<div class="team-member-bio zine-typewriter-text">
											alksjdldkjajsd<br>
											lkjaslkdjlakjs<br>
											dlkajsdlkjaslk<br>
											djalkjsdlkajsd<br>
											lkjasdlkjaslkd
										</div>
									</article>
								<?php endfor; ?>
							<?php endif; ?>
						</div>
					</div>

					<button type="button" class="team-arrow team-arrow--next" data-dir="next" aria-label="<?php esc_attr_e( 'Next team member', 'grunge' ); ?>">
						&#9654;
					</button>
				</div>
			</section>

			<!-- RIGHT COLUMN: CONTACT -->
			<section class="contact-section" aria-labelledby="contact-heading">
				<header class="section-header">
					<h2 id="contact-heading" class="zine-headline zine-headline--large">
						<?php esc_html_e( 'CONTACT', 'grunge' ); ?>
					</h2>
				</header>

				<div class="contact-details zine-typewriter-text">
					<!-- Custom Page Editor Content if present -->
					<?php
					if ( have_posts() ) {
						while ( have_posts() ) {
							the_post();
							$content = get_the_content();
							if ( ! empty( trim( $content ) ) ) {
								echo '<div class="contact-editorial-content">';
								the_content();
								echo '</div>';
							}
						}
					}
					?>

					<div class="contact-block">
						<span class="contact-label"><?php esc_html_e( 'For Business:', 'grunge' ); ?></span>
						<a href="mailto:<?php echo esc_attr( $contact_email ); ?>" class="contact-value contact-link">
							<?php echo esc_html( $contact_email ); ?>
						</a>
					</div>

					<div class="contact-block">
						<span class="contact-label"><?php esc_html_e( 'Instagram:', 'grunge' ); ?></span>
						<a href="<?php echo esc_url( $instagram_url ); ?>" target="_blank" rel="noopener noreferrer" class="contact-value contact-link">
							~~~~~~~~~~
						</a>
					</div>

					<div class="contact-block">
						<span class="contact-label"><?php esc_html_e( 'GryphLife:', 'grunge' ); ?></span>
						<span class="contact-value"><?php echo esc_html( $gryphlife_val ); ?></span>
					</div>
				</div>

				<!-- 3D STENCIL FEED BACK LOGO -->
				<div class="contact-stencil-wrapper">
					<img src="<?php echo esc_url( $sample_stencil ); ?>" alt="Feedback Stencil Logo" class="contact-stencil-logo" />
				</div>
			</section>

		</div>

	</div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
	var wrapper = document.getElementById('feedback-team-carousel');
	if (!wrapper) return;
	var track = wrapper.querySelector('.team-track');
	var prev = wrapper.querySelector('.team-arrow--prev');
	var next = wrapper.querySelector('.team-arrow--next');
	if (!track) return;

	var scrollAmount = 300;
	if (prev) {
		prev.addEventListener('click', function() {
			track.scrollBy({ left: -scrollAmount, behavior: 'smooth' });
		});
	}
	if (next) {
		next.addEventListener('click', function() {
			track.scrollBy({ left: scrollAmount, behavior: 'smooth' });
		});
	}
});
</script>

<?php get_footer();
