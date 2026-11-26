<header class="site-header">
  <a class="site-title" href="<?php echo esc_url( home_url( '/' ) ); ?>">
    <?php bloginfo( 'name' ); ?>
  </a>

  <nav class="site-nav" aria-label="<?php esc_attr_e( 'Main navigation', 'grunge' ); ?>">
    <?php
    wp_nav_menu( [
      'theme_location' => 'primary',
      'fallback_cb'    => false,
    ] );
    ?>
  </nav>
</header>