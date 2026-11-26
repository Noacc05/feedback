<?php
/** Reusable article preview. Expects the current post in the loop. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'article-card' ); ?>>
	<a class="article-card__image" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Read %s', 'grunge' ), get_the_title() ) ); ?>">
		<?php if ( has_post_thumbnail() ) : ?>
			<?php the_post_thumbnail( 'large', array( 'loading' => 'lazy' ) ); ?>
		<?php else : ?>
			<span class="article-card__image-placeholder" aria-hidden="true">FB / <?php echo esc_html( get_the_date( 'Y' ) ); ?></span>
		<?php endif; ?>
	</a>
	<div class="article-card__copy">
		<p class="eyebrow"><?php echo esc_html( get_the_date() ); ?></p>
		<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<div><?php the_excerpt(); ?></div>
		<a class="text-link" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read article →', 'grunge' ); ?></a>
	</div>
</article>
