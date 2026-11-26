<footer class="site-footer">
	<?php if ( is_active_sidebar( 'footer-widgets' ) ) : ?>
		<div class="footer-widgets">
			<?php dynamic_sidebar( 'footer-widgets' ); ?>
		</div>
	<?php endif; ?>
	<strong><?php bloginfo( 'name' ); ?></strong>
</footer>
