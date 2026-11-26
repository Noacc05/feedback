<?php
/** Magazine homepage. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
$feedback_releases = new WP_Query( array(
	'post_type' => 'feedback_release',
	'posts_per_page' => 4,
	'post_status' => 'publish',
	'meta_key' => '_feedback_release_date',
	'orderby' => 'meta_value',
	'order' => 'ASC',
	'meta_query' => array( array( 'key' => '_feedback_release_date', 'value' => current_time( 'Y-m-d' ), 'compare' => '>=', 'type' => 'DATE' ) ),
) );
$feedback_latest_issue = new WP_Query( array( 'post_type' => 'feedback_issue', 'posts_per_page' => 1, 'post_status' => 'publish' ) );
$feedback_read_page_id = (int) get_option( 'page_for_posts' );
$feedback_read_url = $feedback_read_page_id ? get_permalink( $feedback_read_page_id ) : home_url( '/read/' );
?>
<main id="primary" class="site-main site-main--home">
	<section class="home-hero" aria-labelledby="home-intro-title">
		<div class="home-intro">
			<p class="eyebrow">Independent music / community / noise</p>
			<h1 id="home-intro-title" class="section-title"><?php esc_html_e( 'What’s Feedback', 'grunge' ); ?></h1>
			<div class="home-intro__body">
				<?php if ( 'page' === get_option( 'show_on_front' ) ) : ?>
					<?php while ( have_posts() ) : the_post(); the_content(); endwhile; ?>
				<?php elseif ( get_bloginfo( 'description' ) ) : ?>
					<p><?php bloginfo( 'description' ); ?></p>
				<?php endif; ?>
			</div>
			<a class="button button--paper" href="<?php echo esc_url( $feedback_read_url ); ?>"><?php esc_html_e( 'Read articles →', 'grunge' ); ?></a>
		</div>
		<aside class="home-upcoming" aria-labelledby="upcoming-title">
			<h2 id="upcoming-title" class="section-title section-title--small"><?php esc_html_e( 'Upcoming', 'grunge' ); ?></h2>
			<?php if ( $feedback_releases->have_posts() ) : ?>
				<div class="release-list">
					<?php while ( $feedback_releases->have_posts() ) : $feedback_releases->the_post(); get_template_part( 'template-parts/release-item' ); endwhile; ?>
				</div>
			<?php else : ?>
				<p class="quiet-note"><?php esc_html_e( 'Next issue in the works. Check back soon.', 'grunge' ); ?></p>
			<?php endif; wp_reset_postdata(); ?>
		</aside>
		<aside class="home-featured-issue" aria-labelledby="featured-issue-title">
			<h2 id="featured-issue-title" class="section-title section-title--small"><?php esc_html_e( 'Latest issue', 'grunge' ); ?></h2>
			<?php if ( $feedback_latest_issue->have_posts() ) : ?>
				<?php while ( $feedback_latest_issue->have_posts() ) : $feedback_latest_issue->the_post(); get_template_part( 'template-parts/issue-card' ); endwhile; ?>
			<?php else : ?>
				<div class="issue-card__placeholder"><b>FEEDBACK</b><small><?php esc_html_e( 'New issue soon', 'grunge' ); ?></small></div>
			<?php endif; wp_reset_postdata(); ?>
		</aside>
	</section>

	<section class="home-articles" aria-labelledby="articles-title">
		<div class="section-heading">
			<p class="eyebrow">Interviews / reviews / local scenes</p>
			<h2 id="articles-title" class="section-title"><?php esc_html_e( 'Read Articles', 'grunge' ); ?></h2>
			<a class="text-link" href="<?php echo esc_url( $feedback_read_url ); ?>"><?php esc_html_e( 'All articles →', 'grunge' ); ?></a>
		</div>
		<div class="article-grid">
			<?php
			$feedback_articles = new WP_Query( array( 'post_type' => 'post', 'posts_per_page' => 4, 'post_status' => 'publish' ) );
			if ( $feedback_articles->have_posts() ) :
				while ( $feedback_articles->have_posts() ) : $feedback_articles->the_post();
					get_template_part( 'template-parts/article-card' );
				endwhile;
			else :
				?><p class="quiet-note"><?php esc_html_e( 'Articles will appear here when you publish them.', 'grunge' ); ?></p><?php
			endif;
			wp_reset_postdata();
			?>
		</div>
	</section>
</main>
<?php get_footer();
