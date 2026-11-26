<?php
/**
 * Site Header template part.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$header_img = get_header_image();
if ( ! $header_img ) {
	$header_img = get_template_directory_uri() . '/assets/images/header-concert.jpg';
}
$logo_fallback = get_template_directory_uri() . '/assets/images/feedback-logo.png';
?>
<header class="site-header feedback-masthead" style="--masthead-bg: url('<?php echo esc_url( $header_img ); ?>');">
	<div class="site-header__overlay"></div>

	<div class="site-header__content">
		<div class="site-branding">
			<?php if ( function_exists( 'the_custom_logo' ) && has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<a class="site-logo-link" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
					<img src="<?php echo esc_url( $logo_fallback ); ?>" alt="<?php bloginfo( 'name' ); ?> Magazine" class="feedback-distressed-logo" />
				</a>
			<?php endif; ?>
			<div class="masthead-stamp" aria-hidden="true">Pleis!</div>
		</div>

		<nav class="site-nav tape-nav" aria-label="<?php esc_attr_e( 'Main navigation', 'grunge' ); ?>">
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu( array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'tape-nav__list',
					'fallback_cb'    => 'grunge_fallback_menu',
				) );
			} else {
				grunge_fallback_menu();
			}
			?>
		</nav>
	</div>

	<div class="torn-paper-divider" aria-hidden="true"></div>
</header>
