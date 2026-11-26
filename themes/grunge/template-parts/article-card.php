<?php
/**
 * Template part for rendering an article card.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$post_id   = get_the_ID();
$has_thumb = has_post_thumbnail( $post_id );
$thumb_url = $has_thumb ? get_the_post_thumbnail_url( $post_id, 'medium' ) : '';
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'article-card' . ( $has_thumb ? ' article-card--has-image' : ' article-card--text-only' ) ); ?>>
	<div class="article-card__inner">
		<div class="article-card__content">
			<h2 class="article-card__title">
				<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
			</h2>
			<div class="article-card__excerpt">
				<?php the_excerpt(); ?>
			</div>
		</div>
		<?php if ( $has_thumb ) : ?>
			<div class="article-card__media">
				<a href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
					<img src="<?php echo esc_url( $thumb_url ); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy" />
				</a>
			</div>
		<?php endif; ?>
	</div>
</article>
