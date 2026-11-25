<?php
/** Footer template. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
?>
<footer class="site-footer"><small>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?></small></footer>
<?php wp_footer(); ?>
</body>
</html>
