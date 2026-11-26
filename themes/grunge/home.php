<?php
/**
 * Template Name: Read Articles
 * Articles listing page matching Page 2 of design.
 * Bento-style newspaper grid with thin white borders,
 * condensed bold headlines, typewriter text, and embedded photos.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$paged = ( get_query_var( 'paged' ) ) ? get_query_var( 'paged' ) : 1;
$articles_query = new WP_Query( array(
	'post_type'      => 'post',
	'posts_per_page' => 5,
	'paged'          => $paged,
	'post_status'    => 'publish',
) );

$sample_singer1 = get_template_directory_uri() . '/assets/images/article-singer-1.png';
$sample_singer2 = get_template_directory_uri() . '/assets/images/article-singer-2.png';
?>

<main id="primary" class="site-main site-main--articles">
	<div class="articles-container">

		<!-- PAGE HEADING -->
		<header class="zine-page-header">
			<h1 class="zine-headline zine-headline--large">
				<?php esc_html_e( 'READ ARTICLES', 'grunge' ); ?>
			</h1>
		</header>

		<!-- ARTICLES BENTO GRID -->
		<div class="bento-layout-wrapper">
			<div class="articles-bento-grid">
				<?php if ( $articles_query->have_posts() ) : ?>
					<?php
					$index = 0;
					$posts_list = $articles_query->posts;
					$total_posts = count( $posts_list );

					// Row 1: Left card (with media if available), Right card (text)
					$p1 = isset( $posts_list[0] ) ? $posts_list[0] : null;
					$p2 = isset( $posts_list[1] ) ? $posts_list[1] : null;
					$p3 = isset( $posts_list[2] ) ? $posts_list[2] : null;
					$p4 = isset( $posts_list[3] ) ? $posts_list[3] : null;
					$p5 = isset( $posts_list[4] ) ? $posts_list[4] : null;
					?>

					<!-- Top Row Left -->
					<?php if ( $p1 ) : setup_postdata( $GLOBALS['post'] =& $p1 ); ?>
						<article class="bento-card bento-card--top-left">
							<div class="bento-card__body">
								<h2 class="bento-card__title">
									<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
								</h2>
								<div class="bento-card__excerpt zine-typewriter-text">
									<?php echo wp_trim_words( get_the_excerpt(), 24, '...' ); ?>
								</div>
							</div>
							<div class="bento-card__media">
								<?php if ( has_post_thumbnail() ) : ?>
									<?php the_post_thumbnail( 'medium' ); ?>
								<?php else : ?>
									<img src="<?php echo esc_url( $sample_singer1 ); ?>" alt="<?php the_title_attribute(); ?>" />
								<?php endif; ?>
							</div>
						</article>
					<?php endif; ?>

					<!-- Top Row Right -->
					<?php if ( $p2 ) : setup_postdata( $GLOBALS['post'] =& $p2 ); ?>
						<article class="bento-card bento-card--top-right">
							<div class="bento-card__body">
								<h2 class="bento-card__title">
									<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
								</h2>
								<div class="bento-card__excerpt zine-typewriter-text">
									<?php echo wp_trim_words( get_the_excerpt(), 45, '...' ); ?>
								</div>
							</div>
						</article>
					<?php endif; ?>

					<!-- Bottom Row Left Subgrid -->
					<div class="bento-bottom-left-group">
						<?php if ( $p3 ) : setup_postdata( $GLOBALS['post'] =& $p3 ); ?>
							<article class="bento-card bento-card--sub">
								<div class="bento-card__body">
									<h2 class="bento-card__title">
										<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
									</h2>
									<div class="bento-card__excerpt zine-typewriter-text">
										<?php echo wp_trim_words( get_the_excerpt(), 28, '...' ); ?>
									</div>
								</div>
							</article>
						<?php endif; ?>

						<?php if ( $p4 ) : setup_postdata( $GLOBALS['post'] =& $p4 ); ?>
							<article class="bento-card bento-card--sub">
								<div class="bento-card__body">
									<h2 class="bento-card__title">
										<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
									</h2>
									<div class="bento-card__excerpt zine-typewriter-text">
										<?php echo wp_trim_words( get_the_excerpt(), 28, '...' ); ?>
									</div>
								</div>
							</article>
						<?php endif; ?>
					</div>

					<!-- Bottom Row Right -->
					<?php if ( $p5 ) : setup_postdata( $GLOBALS['post'] =& $p5 ); ?>
						<article class="bento-card bento-card--bottom-right">
							<div class="bento-card__body">
								<h2 class="bento-card__title">
									<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
								</h2>
								<div class="bento-card__excerpt zine-typewriter-text">
									<?php echo wp_trim_words( get_the_excerpt(), 30, '...' ); ?>
								</div>
							</div>
							<div class="bento-card__media">
								<?php if ( has_post_thumbnail() ) : ?>
									<?php the_post_thumbnail( 'medium' ); ?>
								<?php else : ?>
									<img src="<?php echo esc_url( $sample_singer2 ); ?>" alt="<?php the_title_attribute(); ?>" />
								<?php endif; ?>
							</div>
						</article>
					<?php endif; ?>

					<?php wp_reset_postdata(); ?>

				<?php else : ?>

					<!-- DEFAULT EXACT PDF REPLICA (Sample Articles) -->
					<!-- Top Left Card -->
					<article class="bento-card bento-card--top-left">
						<div class="bento-card__body">
							<h2 class="bento-card__title">
								<a href="#"><?php esc_html_e( 'Lorem ipsum dolor sit amet consectetur adipiscing elit.', 'grunge' ); ?></a>
							</h2>
							<div class="bento-card__excerpt zine-typewriter-text">
								Qui maxime aliqua tempore cumque velit cum. Sint imperdiet veniam et laborum in fugiat dolorum est animi
							</div>
						</div>
						<div class="bento-card__media">
							<img src="<?php echo esc_url( $sample_singer1 ); ?>" alt="Feedback Article Artist" />
						</div>
					</article>

					<!-- Top Right Card -->
					<article class="bento-card bento-card--top-right">
						<div class="bento-card__body">
							<h2 class="bento-card__title">
								<a href="#"><?php esc_html_e( 'Lorem ipsum dolor sit amet consectetur adipiscing elit.', 'grunge' ); ?></a>
							</h2>
							<div class="bento-card__excerpt zine-typewriter-text">
								Qui maxime aliqua tempore cumque velit cum. Sint imperdiet veniam et laborum in fugiat dolorum est animi cumque. Quibusdam aliqua labore dolor ex esse repellendus aliquip quos molestias irure laborum. Dolore aliqua est quod occaecat aliquip assumenda.
							</div>
						</div>
					</article>

					<!-- Bottom Left Group -->
					<div class="bento-bottom-left-group">
						<article class="bento-card bento-card--sub">
							<div class="bento-card__body">
								<h2 class="bento-card__title">
									<a href="#"><?php esc_html_e( 'Lorem ipsum dolor sit amet consectetur adipiscing elit.', 'grunge' ); ?></a>
								</h2>
								<div class="bento-card__excerpt zine-typewriter-text">
									Qui maxime aliqua tempore cumque velit cum. Sint imperdiet veniam et laborum in fugiat dolorum est animi cumque. Quibusdam aliqua labore dolor ex esse repellendus aliquip quos molestias irure
								</div>
							</div>
						</article>

						<article class="bento-card bento-card--sub">
							<div class="bento-card__body">
								<h2 class="bento-card__title">
									<a href="#"><?php esc_html_e( 'Lorem ipsum dolor sit amet consectetur adipiscing elit.', 'grunge' ); ?></a>
								</h2>
								<div class="bento-card__excerpt zine-typewriter-text">
									Qui maxime aliqua tempore cumque velit cum. Sint imperdiet veniam et laborum in fugiat dolorum est animi cumque. Quibusdam aliqua labore dolor ex esse repellendus aliquip quos molestias irure
								</div>
							</div>
						</article>
					</div>

					<!-- Bottom Right Card -->
					<article class="bento-card bento-card--bottom-right">
						<div class="bento-card__body">
							<h2 class="bento-card__title">
								<a href="#"><?php esc_html_e( 'Lorem ipsum dolor sit amet consectetur adipiscing elit.', 'grunge' ); ?></a>
							</h2>
							<div class="bento-card__excerpt zine-typewriter-text">
								Qui maxime aliqua tempore cumque velit cum. Sint imperdiet veniam et laborum in fugiat dolorum est animi cumque. Quibusdam aliqua labore dolor ex esse repellendus aliquip quos
							</div>
						</div>
						<div class="bento-card__media">
							<img src="<?php echo esc_url( $sample_singer2 ); ?>" alt="Feedback Article Artist" />
						</div>
					</article>

				<?php endif; ?>
			</div>

			<!-- DECORATIVE SCROLLBAR INDICATOR -->
			<div class="zine-scrollbar-indicator" aria-hidden="true">
				<div class="zine-scrollbar-thumb"></div>
			</div>
		</div>

		<!-- PAGINATION -->
		<?php if ( $articles_query->max_num_pages > 1 ) : ?>
			<div class="zine-pagination">
				<?php
				echo paginate_links( array(
					'total'   => $articles_query->max_num_pages,
					'current' => $paged,
				) );
				?>
			</div>
		<?php endif; ?>

	</div>
</main>

<?php get_footer();
