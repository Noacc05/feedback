<?php
/** Theme setup. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function grunge_setup() {
	load_theme_textdomain( 'grunge', get_template_directory() . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	// Let Elementor know this theme supports its page builder.
	add_theme_support( 'elementor' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	register_nav_menus( array( 'primary' => __( 'Primary Menu', 'grunge' ) ) );
}
add_action( 'after_setup_theme', 'grunge_setup' );

function grunge_enqueue_assets() {
	wp_enqueue_style( 'grunge-style', get_stylesheet_uri(), array(), wp_get_theme()->get( 'Version' ) );
}
add_action( 'wp_enqueue_scripts', 'grunge_enqueue_assets' );

/** Register locations for Elementor Pro's Theme Builder when it is active. */
function grunge_register_elementor_locations( $elementor_theme_manager ) {
	$elementor_theme_manager->register_location( 'header' );
	$elementor_theme_manager->register_location( 'footer' );
	$elementor_theme_manager->register_location( 'single' );
}
add_action( 'elementor/theme/register_locations', 'grunge_register_elementor_locations' );
