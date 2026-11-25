<?php
/** Footer template. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
?>
<?php if ( ! function_exists( 'elementor_theme_do_location' ) || ! elementor_theme_do_location( 'footer' ) ) : ?>
	<footer class="site-footer"><small>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?></small></footer>
<?php endif; ?>
<?php wp_footer(); ?>
</body>
</html>
