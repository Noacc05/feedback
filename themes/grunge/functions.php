<?php
/** Theme setup and Customizer settings. */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Set up features exposed by WordPress in the dashboard. */
function grunge_theme_setup() {
	load_theme_textdomain( 'grunge', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo', array(
		'height'      => 120,
		'width'       => 360,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'custom-background', array(
		'default-color' => '111111',
	) );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );

	register_nav_menus( array(
		'primary' => __( 'Primary Menu', 'grunge' ),
	) );
}
add_action( 'after_setup_theme', 'grunge_theme_setup' );

/** Register a widget area so footer content can be managed in the dashboard. */
function grunge_register_widget_areas() {
	register_sidebar( array(
		'name'          => __( 'Footer Widgets', 'grunge' ),
		'id'            => 'footer-widgets',
		'description'   => __( 'Widgets displayed above the site footer.', 'grunge' ),
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h2 class="widget-title">',
		'after_title'   => '</h2>',
	) );
}
add_action( 'widgets_init', 'grunge_register_widget_areas' );

/** Load the theme stylesheet and apply saved Customizer values. */
function grunge_enqueue_styles() {
	wp_enqueue_style( 'grunge-style', get_stylesheet_uri(), array(), wp_get_theme()->get( 'Version' ) );

	$body_font = grunge_get_font_stack( get_theme_mod( 'grunge_body_font', 'system' ) );
	$heading_font = grunge_get_font_stack( get_theme_mod( 'grunge_heading_font', 'system' ) );
	$text_color = sanitize_hex_color( get_theme_mod( 'grunge_text_color', '#f4f1e9' ) );
	$accent_color = sanitize_hex_color( get_theme_mod( 'grunge_accent_color', '#d6d2ca' ) );
	$muted_color = sanitize_hex_color( get_theme_mod( 'grunge_muted_color', '#a7a39b' ) );
	$surface_color = sanitize_hex_color( get_theme_mod( 'grunge_surface_color', '#222222' ) );
	$font_size = absint( get_theme_mod( 'grunge_font_size', 16 ) );
	$font_size = min( 22, max( 14, $font_size ) );

	$custom_css = sprintf(
		':root{--grunge-body-font:%1$s;--grunge-heading-font:%2$s;--grunge-text:%3$s;--grunge-accent:%4$s;--grunge-muted:%5$s;--grunge-surface:%6$s;--grunge-font-size:%7$dpx;}',
		$body_font,
		$heading_font,
		$text_color ? $text_color : '#f4f1e9',
		$accent_color ? $accent_color : '#d6d2ca',
		$muted_color ? $muted_color : '#a7a39b',
		$surface_color ? $surface_color : '#222222',
		$font_size
	);
	wp_add_inline_style( 'grunge-style', $custom_css );
}
add_action( 'wp_enqueue_scripts', 'grunge_enqueue_styles' );

/** Return one of the theme's built-in, safe font stacks. */
function grunge_get_font_stack( $font ) {
	$fonts = array(
		'system' => '-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif',
		'sans'   => 'Arial,Helvetica,sans-serif',
		'serif'  => 'Georgia,"Times New Roman",serif',
		'mono'   => 'ui-monospace,SFMono-Regular,Menlo,monospace',
	);

	return isset( $fonts[ $font ] ) ? $fonts[ $font ] : $fonts['system'];
}

/** Sanitize font selectors to the supported stack names. */
function grunge_sanitize_font( $font ) {
	$allowed = array( 'system', 'sans', 'serif', 'mono' );
	return in_array( $font, $allowed, true ) ? $font : 'system';
}

/** Add visual settings to Appearance > Customize. */
function grunge_customize_register( $wp_customize ) {
	$wp_customize->add_section( 'grunge_design', array(
		'title'       => __( 'Theme Design', 'grunge' ),
		'description' => __( 'Choose the site colors and typography.', 'grunge' ),
		'priority'    => 35,
	) );

	$colors = array(
		'grunge_text_color'    => array( __( 'Text Color', 'grunge' ), '#f4f1e9' ),
		'grunge_accent_color'  => array( __( 'Accent and Link Color', 'grunge' ), '#d6d2ca' ),
		'grunge_muted_color'   => array( __( 'Muted Text Color', 'grunge' ), '#a7a39b' ),
		'grunge_surface_color' => array( __( 'Card and Surface Color', 'grunge' ), '#222222' ),
	);

	foreach ( $colors as $setting => $details ) {
		$wp_customize->add_setting( $setting, array(
			'default'           => $details[1],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'refresh',
		) );
		$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, $setting, array(
			'label'   => $details[0],
			'section' => 'grunge_design',
		) ) );
	}

	$font_choices = array(
		'system' => __( 'System Sans Serif', 'grunge' ),
		'sans'   => __( 'Arial (Sans Serif)', 'grunge' ),
		'serif'  => __( 'Georgia (Serif)', 'grunge' ),
		'mono'   => __( 'Monospace', 'grunge' ),
	);

	foreach ( array(
		'grunge_body_font'    => __( 'Body Font', 'grunge' ),
		'grunge_heading_font' => __( 'Heading Font', 'grunge' ),
	) as $setting => $label ) {
		$wp_customize->add_setting( $setting, array(
			'default'           => 'system',
			'sanitize_callback' => 'grunge_sanitize_font',
			'transport'         => 'refresh',
		) );
		$wp_customize->add_control( $setting, array(
			'label'   => $label,
			'section' => 'grunge_design',
			'type'    => 'select',
			'choices' => $font_choices,
		) );
	}

	$wp_customize->add_setting( 'grunge_font_size', array(
		'default'           => 16,
		'sanitize_callback' => function ( $size ) {
			return min( 22, max( 14, absint( $size ) ) );
		},
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( 'grunge_font_size', array(
		'label'       => __( 'Body Font Size (px)', 'grunge' ),
		'description' => __( 'Choose a size from 14 to 22 pixels.', 'grunge' ),
		'section'     => 'grunge_design',
		'type'        => 'number',
		'input_attrs' => array( 'min' => 14, 'max' => 22, 'step' => 1 ),
	) );
}
add_action( 'customize_register', 'grunge_customize_register' );
