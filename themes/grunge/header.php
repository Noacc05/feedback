<?php
/** Header template. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<?php if ( ! function_exists( 'elementor_theme_do_location' ) || ! elementor_theme_do_location( 'header' ) ) : ?>
	<header class="site-header" <?php if ( get_header_image() ) : ?>style="--header-image: url('<?php echo esc_url( get_header_image() ); ?>')"<?php endif; ?>>
		<div class="site-header__inner">
			<div class="site-brand">
				<?php if ( has_custom_logo() ) : ?><?php the_custom_logo(); ?><?php else : ?>
					<a class="site-title" href="<?php echo esc_url( home_url( '/' ) ); ?>"><span><?php bloginfo( 'name' ); ?></span></a>
				<?php endif; ?>
				<?php if ( get_bloginfo( 'description' ) ) : ?><p class="site-description"><?php bloginfo( 'description' ); ?></p><?php endif; ?>
			</div>
			<?php if ( has_nav_menu( 'primary' ) ) : ?><nav class="site-nav" aria-label="<?php esc_attr_e( 'Primary menu', 'grunge' ); ?>"><?php wp_nav_menu( array( 'theme_location' => 'primary', 'menu_class' => 'site-nav__list', 'container' => false ) ); ?></nav><?php endif; ?>
		</div>
	</header>
<?php endif; ?>
