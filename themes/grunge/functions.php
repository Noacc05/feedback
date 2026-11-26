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
	add_theme_support( 'custom-logo', array( 'height' => 160, 'width' => 520, 'flex-height' => true, 'flex-width' => true ) );
	add_theme_support( 'custom-header', array( 'width' => 1800, 'height' => 480, 'flex-width' => true, 'flex-height' => true, 'header-text' => false ) );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	register_nav_menus( array( 'primary' => __( 'Primary Menu', 'grunge' ) ) );
}
add_action( 'after_setup_theme', 'grunge_setup' );

function grunge_enqueue_assets() {
	wp_enqueue_style( 'grunge-display-font', 'https://fonts.googleapis.com/css2?family=Big+Shoulders+Stencil:opsz,wght@10..72,700;10..72,900&display=swap', array(), null );
	wp_enqueue_style( 'grunge-style', get_stylesheet_uri(), array(), wp_get_theme()->get( 'Version' ) );
}
add_action( 'wp_enqueue_scripts', 'grunge_enqueue_assets' );
