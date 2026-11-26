<?php
/** Template Name: Team & Contact */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
$feedback_team = new WP_Query( array( 'post_type' => 'feedback_team_member', 'posts_per_page' => -1, 'post_status' => 'publish', 'orderby' => 'menu_order title', 'order' => 'ASC' ) );
?>
<main id="primary" class="site-main site-main--team">
	<div class="team-contact-layout">
		<section class="team-section" aria-labelledby="team-title">
			<p class="eyebrow">The people behind the noise</p>
			<h1 id="team-title" class="section-title"><?php esc_html_e( 'The Team', 'grunge' ); ?></h1>
			<?php if ( $feedback_team->have_posts() ) : ?>
				<div class="team-grid">
					<?php while ( $feedback_team->have_posts() ) : $feedback_team->the_post(); $feedback_pronouns = get_post_meta( get_the_ID(), '_feedback_team_pronouns', true ); ?>
						<article <?php post_class( 'team-card' ); ?>>
							<div class="team-card__portrait">
								<?php if ( has_post_thumbnail() ) : the_post_thumbnail( 'medium', array( 'loading' => 'lazy' ) ); else : ?><span aria-hidden="true">FB</span><?php endif; ?>
							</div>
							<h2><?php the_title(); ?></h2>
							<?php if ( $feedback_pronouns ) : ?><p class="team-card__pronouns"><?php echo esc_html( $feedback_pronouns ); ?></p><?php endif; ?>
							<div class="team-card__bio"><?php the_content(); ?></div>
						</article>
					<?php endwhile; ?>
				</div>
			<?php else : ?>
				<p class="quiet-note"><?php esc_html_e( 'Meet the team soon.', 'grunge' ); ?></p>
			<?php endif; wp_reset_postdata(); ?>
		</section>
		<section class="contact-section" aria-labelledby="contact-title">
			<p class="eyebrow">Get in touch</p>
			<h2 id="contact-title" class="section-title"><?php esc_html_e( 'Contact', 'grunge' ); ?></h2>
			<div class="contact-copy"><?php while ( have_posts() ) : the_post(); the_content(); endwhile; ?></div>
		</section>
	</div>
</main>
<?php get_footer();
