<?php
/**
 * We functions and definitions
 *
 * @package Enlightenment_Framework
 * @subpackage We
 */

/**
 * Initialize Enlightenment Framework.
 *
 * Loading the framework with require_once allows child themes to load
 * the framework functions and modules independently and have them
 * readily available for use and customization.
 */
require_once( get_template_directory() . '/core/init.php' );

if ( ! function_exists( 'we_setup' ) ) :
/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function we_setup() {
	/*
	 * Make theme available for translation.
	 * Translations can be filed in the /languages/ directory.
	 * If you're building a theme based on _s, use a find and replace
	 * to change '_s' to the name of your theme in all the template files
	 */
	load_theme_textdomain( 'we', get_template_directory() . '/languages' );

	// Set up the Site Logo feature
	add_theme_support( 'custom-logo', array(
		'width'  => 48,
		'height' => 48,
		'flex-height' => true,
		'flex-width'  => true,
		'header-text' => array( 'site-title', 'site-description' ),
	) );

	/*
	 * Enable support for Post Thumbnails on posts and pages.
	 *
	 * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
	 */
	add_theme_support( 'post-thumbnails' );

	// Show featured images as cover photos on single posts.
	add_theme_support( 'enlightenment-post-thumbnail-header' );

	// Set default post thumbnail size
	add_image_size( 'enlightenment-post-thumb', 800, 333, 1 );

	// Set teaser post thumbnail size
	add_image_size( 'enlightenment-teaser-thumb', 365, 9999 );

	// Extra Navigation Menus
	register_nav_menus( array(
		'blog' => __( 'Blog', 'we' ),
		'shop' => __( 'Shop', 'we' ),
	) );

	// Set up the Customizer API feature
	add_theme_support( 'enlightenment-customizer-api' );

	// Set up the Google Fonts feature
	add_theme_support( 'enlightenment-web-fonts', array(
		'theme_defaults' => array(
			'Merriweather Sans' => array( '300', '400', '700' ),
			'PT Serif'          => array( '400', 'italic', '700' ),
		),
	) );

	// Set up the Accessibility feature
	add_theme_support( 'enlightenment-accessibility' );

	// Set up the Bootstrap Framework feature
	add_theme_support( 'enlightenment-bootstrap', array(
		'navbar-position'   => 'fixed-top',
		'navbar-color'      => 'light',
		'navbar-background' => 'faded',
	) );

	// Set up the Schema Markup feature
	add_theme_support( 'enlightenment-schema-markup' );

	// Set up the Menu Icons feature
	add_theme_support( 'enlightenment-menu-icons' );

	// Set up the Menu Description feature
	add_theme_support( 'enlightenment-menu-descriptions' );

	// Set up the Lightbox feature
	add_theme_support( 'enlightenment-lightbox', array(
		'script' => 'fluidbox',
	) );

	// Set up the Infinite Scroll feature
	add_theme_support( 'enlightenment-infinite-scroll', array(
		'loading' => array(
			'selector'    => '.site-main',
			'msgText'     => '<span><i class="fa fa-spinner fa-pulse"></i></span>',
			'finishedMsg' => sprintf( '<span>%s</span>', __( 'There are no more posts to display.', 'enlightenment' ) ),
		),
	) );

	// Set up the Custom Layouts feature
	add_theme_support( 'enlightenment-custom-layouts', array(
		'content-sidebar',
		'sidebar-content',
		'sidebar-content-sidebar',
		'full-width',
	) );

	// Set up the Grid Loop feature
	add_theme_support( 'enlightenment-grid-loop' );

	// Set up the Unlimited Sidebars feature
	add_theme_support( 'enlightenment-unlimited-sidebars' );

	// Set up the Template Editor feature
	add_theme_support( 'enlightenment-template-editor' );

	// Set up the Custom Queries feature
	//add_theme_support( 'enlightenment-custom-queries' );

	add_theme_support( 'enlightenment-bbpress' );
	add_theme_support( 'enlightenment-buddypress' );
	add_theme_support( 'enlightenment-events-calendar' );
	add_theme_support( 'enlightenment-jetpack' );
	add_theme_support( 'enlightenment-woocommerce' );
}
endif; // we_setup
add_action( 'after_setup_theme', 'we_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function we_content_width() {
	enlightenment_set_content_width( apply_filters( 'we_content_width', 720 ) );
}
add_action( 'after_setup_theme', 'we_content_width', 0 );

function we_widgets_init() {
	register_sidebar( wp_parse_args( enlightenment_register_sidebars_args(), array(
		'name'        => 'Sidebar',
		'id'          => 'sidebar-1',
		'description' => __( 'The Primary Sidebar', 'enlightenment' ),
	) ) );
}
add_action( 'widgets_init', 'we_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function we_scripts() {
	wp_dequeue_style( 'bp-activity-privacy-font-awesome-css' );

	wp_enqueue_style( 'fontawesome', get_template_directory_uri() . '/css/font-awesome.min.css', false, null );
	wp_enqueue_style( 'select2', get_template_directory_uri() . '/css/select2.css', false, null );

	wp_enqueue_script( 'select2', get_template_directory_uri() . '/js/select2.js', array( 'jquery' ), null, true );
	wp_enqueue_script( 'sticky-kit', get_template_directory_uri() . '/js/sticky-kit.min.js', array( 'jquery' ), null, true );
	wp_enqueue_script( 'stickyscroll', get_template_directory_uri() . '/js/cstickyscroll.js', array( 'jquery' ), null, true );

	// Main theme script. Calls all theme dependent functions.
	$deps = apply_filters( 'we_main_script_deps', array( 'jquery', 'select2', 'sticky-kit' ) );
	wp_enqueue_script( 'we-main', get_template_directory_uri() . '/js/main.js', $deps, null, true );
}
add_action( 'wp_enqueue_scripts', 'we_scripts' );

function we_theme_stylesheet_deps( $deps ) {
	$deps[] = 'select2';

	return $deps;
}
add_filter( 'enlightenment_theme_stylesheet_deps', 'we_theme_stylesheet_deps' );

function we_call_js( $deps ) {
	$deps[] = 'fitvids';

	return $deps;
}
add_filter( 'enlightenment_call_js', 'we_call_js' );

/**
 * Implement the Custom Background feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Custom functions that act independently of the theme templates.
 */
require get_template_directory() . '/inc/extras.php';

/**
 * BuddyPress compatibility functions.
 */
require get_template_directory() . '/inc/buddypress.php';

/**
 * bbPress compatibility functions.
 */
require get_template_directory() . '/inc/bbpress.php';

/**
 * WooCommerce compatibility functions.
 */
require get_template_directory() . '/inc/woocommerce.php';

/**
 * The Events Calendar compatibility functions.
 */
require get_template_directory() . '/inc/events-calendar.php';

/**
 * Jetpack compatibility functions.
 */
require get_template_directory() . '/inc/jetpack.php';
