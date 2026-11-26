<?php
/** Reusable release schedule row. Expects a feedback_release post. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$feedback_release_date = get_post_meta( get_the_ID(), '_feedback_release_date', true );
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'release-item' ); ?>>
	<p class="release-item__date">
		<?php if ( $feedback_release_date ) : ?>
			<time datetime="<?php echo esc_attr( $feedback_release_date ); ?>"><?php echo esc_html( date_i18n( get_option( 'date_format' ), strtotime( $feedback_release_date ) ) ); ?></time>
		<?php else : ?>
			<span><?php echo esc_html( get_the_date() ); ?></span>
		<?php endif; ?>
	</p>
	<div class="release-item__copy">
		<h3><?php the_title(); ?></h3>
		<div><?php the_excerpt(); ?></div>
	</div>
</article>
