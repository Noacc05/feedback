<header class="site-header">
  <div class="site-branding">
	<?php if ( function_exists( 'the_custom_logo' ) && has_custom_logo() ) : ?>
	  <?php the_custom_logo(); ?>
	<?php else : ?>
	  <a class="site-title" href="<?php echo esc_url( home_url( '/' ) ); ?>">
		<?php bloginfo( 'name' ); ?>
	  </a>
	<?php endif; ?>
  </div>

  <nav class="site-nav" aria-label="<?php esc_attr_e( 'Main navigation', 'grunge' ); ?>">
    <?php
    wp_nav_menu( [
      'theme_location' => 'primary',
      'fallback_cb'    => false,
    ] );
    ?>
  </nav>
</header>
