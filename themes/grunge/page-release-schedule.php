<?php
/** Template Name: Release Schedule */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
$feedback_schedule = new WP_Query( array(
	'post_type' => 'feedback_release',
	'posts_per_page' => -1,
	'post_status' => 'publish',
	'meta_key' => '_feedback_release_date',
	'orderby' => 'meta_value',
	'order' => 'ASC',
) );
?>
<main id="primary" class="site-main site-main--schedule">
	<header class="page-heading">
		<p class="eyebrow">Mark your calendar</p>
		<h1 class="section-title"><?php echo esc_html( get_the_title( get_queried_object_id() ) ); ?></h1>
		<div class="page-intro"><?php while ( have_posts() ) : the_post(); the_content(); endwhile; ?></div>
	</header>
	<section class="release-schedule" aria-label="<?php esc_attr_e( 'Release schedule', 'grunge' ); ?>">
		<?php if ( $feedback_schedule->have_posts() ) : ?>
			<?php while ( $feedback_schedule->have_posts() ) : $feedback_schedule->the_post(); get_template_part( 'template-parts/release-item' ); endwhile; ?>
		<?php else : ?>
			<p class="quiet-note"><?php esc_html_e( 'The next release date is being set. Check back soon.', 'grunge' ); ?></p>
		<?php endif; wp_reset_postdata(); ?>
	</section>
</main>
<?php get_footer();
