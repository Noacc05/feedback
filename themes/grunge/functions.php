<?php
/**
 * Theme setup, menus, assets, and Customizer controls for Grunge.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Theme setup.
 */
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
	add_theme_support( 'custom-header', array(
		'default-image' => get_template_directory_uri() . '/assets/images/header-concert.jpg',
		'width'         => 1600,
		'height'        => 700,
		'flex-width'    => true,
		'flex-height'   => true,
	) );
	add_theme_support( 'custom-background', array(
		'default-color' => '0d0d0d',
	) );
	add_theme_support( 'html5', array(
		'search-form',
		'comment-form',
		'comment-list',
		'gallery',
		'caption',
		'style',
		'script',
	) );

	register_nav_menus( array(
		'primary' => __( 'Primary Menu', 'grunge' ),
	) );
}
add_action( 'after_setup_theme', 'grunge_theme_setup' );

/**
 * Register widget area.
 */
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

/**
 * Enqueue styles and web fonts.
 */
function grunge_enqueue_styles() {
	// Google Fonts: Oswald (Headlines) & Courier Prime (Typewriter copy)
	wp_enqueue_style(
		'grunge-fonts',
		'https://fonts.googleapis.com/css2?family=Courier+Prime:ital,wght@0,400;0,700;1,400&family=Oswald:wght@500;600;700&display=swap',
		array(),
		null
	);

	// Main stylesheet
	wp_enqueue_style( 'grunge-style', get_stylesheet_uri(), array( 'grunge-fonts' ), wp_get_theme()->get( 'Version' ) );

	// Absolute asset URLs injected as CSS variables for guaranteed cross-browser rendering
	$theme_uri     = get_template_directory_uri();
	$tape_bg_1     = $theme_uri . '/assets/images/tape-blank.png';
	$tape_bg_2     = $theme_uri . '/assets/images/tape-blank-2.png';
	$torn_divider  = $theme_uri . '/assets/images/torn-edge-strip.png';
	$default_bg    = $theme_uri . '/assets/images/header-concert.jpg';

	$text_color    = sanitize_hex_color( get_theme_mod( 'grunge_text_color', '#f4f1e9' ) );
	$accent_color  = sanitize_hex_color( get_theme_mod( 'grunge_accent_color', '#ffffff' ) );
	$surface_color = sanitize_hex_color( get_theme_mod( 'grunge_surface_color', '#121212' ) );

	$custom_css = sprintf(
		':root{
			--grunge-text:%1$s;
			--grunge-accent:%2$s;
			--grunge-surface:%3$s;
			--tape-bg-1: url("%4$s");
			--tape-bg-2: url("%5$s");
			--torn-divider-bg: url("%6$s");
			--header-default-bg: url("%7$s");
		}',
		$text_color ? $text_color : '#f4f1e9',
		$accent_color ? $accent_color : '#ffffff',
		$surface_color ? $surface_color : '#121212',
		esc_url_raw( $tape_bg_1 ),
		esc_url_raw( $tape_bg_2 ),
		esc_url_raw( $torn_divider ),
		esc_url_raw( $default_bg )
	);
	wp_add_inline_style( 'grunge-style', $custom_css );
}
add_action( 'wp_enqueue_scripts', 'grunge_enqueue_styles' );

/**
 * Fallback menu output matching the exact 4 taped nav links in the design.
 */
function grunge_fallback_menu() {
	$read_page_id = (int) get_option( 'page_for_posts' );
	$read_url     = $read_page_id ? get_permalink( $read_page_id ) : home_url( '/articles/' );
	$issues_url   = home_url( '/issues/' );
	$sched_url    = home_url( '/schedule/' );
	$team_url     = home_url( '/team-contact/' );
	?>
	<ul class="tape-nav__list">
		<li class="tape-nav__item tape-nav__item--1">
			<a href="<?php echo esc_url( $read_url ); ?>"><?php esc_html_e( 'READ ARTICLES', 'grunge' ); ?></a>
		</li>
		<li class="tape-nav__item tape-nav__item--2">
			<a href="<?php echo esc_url( $issues_url ); ?>"><?php esc_html_e( 'ISSUE ARCHIVE', 'grunge' ); ?></a>
		</li>
		<li class="tape-nav__item tape-nav__item--3">
			<a href="<?php echo esc_url( $sched_url ); ?>"><?php esc_html_e( 'SCHEDULE', 'grunge' ); ?></a>
		</li>
		<li class="tape-nav__item tape-nav__item--4">
			<a href="<?php echo esc_url( $team_url ); ?>"><?php esc_html_e( 'TEAM/CONTACT', 'grunge' ); ?></a>
		</li>
	</ul>
	<?php
}

/**
 * Add tape class to custom navigation items.
 */
function grunge_nav_menu_css_class( $classes, $item, $args, $depth ) {
	static $nav_count = 0;
	$nav_count++;
	$mod_index = ( ( $nav_count - 1 ) % 4 ) + 1;
	$classes[] = 'tape-nav__item';
	$classes[] = 'tape-nav__item--' . $mod_index;
	return $classes;
}
add_filter( 'nav_menu_css_class', 'grunge_nav_menu_css_class', 10, 4 );

/**
 * Register Customizer options.
 */
function grunge_customize_register( $wp_customize ) {
	// Section: Feedback Magazine Settings
	$wp_customize->add_section( 'grunge_feedback_section', array(
		'title'       => __( 'Feedback Magazine Settings', 'grunge' ),
		'description' => __( 'Manage content displayed across the zine templates (Contact info, social handles, intro title).', 'grunge' ),
		'priority'    => 30,
	) );

	// Homepage Intro Title
	$wp_customize->add_setting( 'grunge_intro_title', array(
		'default'           => "WHAT'S FEEDBACK",
		'sanitize_callback' => 'sanitize_text_field',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( 'grunge_intro_title', array(
		'label'       => __( 'Homepage Intro Heading', 'grunge' ),
		'description' => __( 'The big heading in the left column on the homepage.', 'grunge' ),
		'section'     => 'grunge_feedback_section',
		'type'        => 'text',
	) );

	// Contact Email
	$wp_customize->add_setting( 'grunge_contact_email', array(
		'default'           => 'inquiry@feedbackmag.net',
		'sanitize_callback' => 'sanitize_email',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( 'grunge_contact_email', array(
		'label'       => __( 'Business Inquiry Email', 'grunge' ),
		'description' => __( 'Displayed in the "For Business:" section on the Team & Contact page.', 'grunge' ),
		'section'     => 'grunge_feedback_section',
		'type'        => 'email',
	) );

	// Instagram URL
	$wp_customize->add_setting( 'grunge_instagram_url', array(
		'default'           => 'https://instagram.com/feedbackmag',
		'sanitize_callback' => 'esc_url_raw',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( 'grunge_instagram_url', array(
		'label'       => __( 'Instagram Link / URL', 'grunge' ),
		'description' => __( 'URL linked under "Instagram: ~~~~~~~~~~" on the Team & Contact page.', 'grunge' ),
		'section'     => 'grunge_feedback_section',
		'type'        => 'url',
	) );

	// GryphLife / Student Life Org Name
	$wp_customize->add_setting( 'grunge_gryphlife_name', array(
		'default'           => 'Feedback Magazine',
		'sanitize_callback' => 'sanitize_text_field',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( 'grunge_gryphlife_name', array(
		'label'       => __( 'GryphLife / Organization Name', 'grunge' ),
		'description' => __( 'Organization name displayed under GryphLife on the Team & Contact page.', 'grunge' ),
		'section'     => 'grunge_feedback_section',
		'type'        => 'text',
	) );

	// Design Section: Colors
	$wp_customize->add_section( 'grunge_design', array(
		'title'       => __( 'Theme Design & Colors', 'grunge' ),
		'description' => __( 'Adjust the zine color palette.', 'grunge' ),
		'priority'    => 35,
	) );

	$colors = array(
		'grunge_text_color'    => array( __( 'Text Color', 'grunge' ), '#f4f1e9' ),
		'grunge_accent_color'  => array( __( 'Accent / Border Line Color', 'grunge' ), '#ffffff' ),
		'grunge_surface_color' => array( __( 'Surface / Dark Card Color', 'grunge' ), '#121212' ),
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
}
add_action( 'customize_register', 'grunge_customize_register' );
