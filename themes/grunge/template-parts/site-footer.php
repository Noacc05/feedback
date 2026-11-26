<?php
/**
 * Site Footer template part.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<footer class="site-footer feedback-footer">
	<div class="site-footer__inner">
		<?php if ( is_active_sidebar( 'footer-widgets' ) ) : ?>
			<div class="footer-widgets">
				<?php dynamic_sidebar( 'footer-widgets' ); ?>
			</div>
		<?php endif; ?>

		<div class="feedback-footer__bottom">
			<p class="footer-copy">&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?> &mdash; Independent Music / Zine Culture</p>
			<nav class="footer-nav" aria-label="<?php esc_attr_e( 'Footer Navigation', 'grunge' ); ?>">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'grunge' ); ?></a>
				<a href="<?php echo esc_url( home_url( '/articles/' ) ); ?>"><?php esc_html_e( 'Read Articles', 'grunge' ); ?></a>
				<a href="<?php echo esc_url( home_url( '/issues/' ) ); ?>"><?php esc_html_e( 'Issue Archive', 'grunge' ); ?></a>
				<a href="<?php echo esc_url( home_url( '/schedule/' ) ); ?>"><?php esc_html_e( 'Schedule', 'grunge' ); ?></a>
				<a href="<?php echo esc_url( home_url( '/team-contact/' ) ); ?>"><?php esc_html_e( 'Team/Contact', 'grunge' ); ?></a>
			</nav>
		</div>
	</div>
</footer>
