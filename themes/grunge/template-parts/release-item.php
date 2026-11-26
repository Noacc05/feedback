<?php
/**
 * Template part for rendering a release schedule item.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$release_id   = get_the_ID();
$release_date = get_post_meta( $release_id, '_feedback_release_date', true );
$date_display = $release_date ? gmdate( 'm/d/y', strtotime( $release_date ) ) : get_the_date( 'm/d/y' );
?>
<div class="upcoming-item">
	<p class="upcoming-item__text">
		<?php if ( has_excerpt() ) : ?>
			<?php echo esc_html( get_the_excerpt() ); ?>
		<?php else : ?>
			<?php echo esc_html( wp_trim_words( get_the_content(), 28, '...' ) ); ?>
		<?php endif; ?>
	</p>
	<?php if ( $release_date ) : ?>
		<span class="upcoming-item__meta"><?php echo esc_html( $date_display ); ?></span>
	<?php endif; ?>
	<div class="upcoming-item__line" aria-hidden="true"></div>
</div>
