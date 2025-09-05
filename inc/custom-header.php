<?php
/**
 * Implementation of the Custom Header feature
 * http://codex.wordpress.org/Custom_Headers
 *
 * @package Enlightenment_Framework
 * @subpackage We
 */

/**
 * Set up the WordPress core custom header feature.
 *
 * @uses we_header_style()
 */
function we_custom_header_setup() {
	add_theme_support( 'custom-header', apply_filters( 'we_custom_header_args', array(
		'default-image'          => get_template_directory_uri() . '/images/header.jpg',
		'default-text-color'     => 'ffffff',
		'width'                  => 1920,
		'height'                 => 1080,
		'flex-width'             => true,
		'flex-height'            => true,
		'wp-head-callback'       => '__return_false',
		'admin-head-callback'    => '__return_false',
		'admin-preview-callback' => '__return_false',
	) ) );
}
add_action( 'after_setup_theme', 'we_custom_header_setup' );

/**
 * Styles the header image and text displayed on the blog
 *
 * @see we_custom_header_setup().
 */
function we_header_style( $css ) {
	$header_image = get_header_image();

	if( '' != $header_image ) {
		$css .= sprintf( ".background-parallax {\n\tbackground-image: url(%s);\n}", esc_url( $header_image ) );
	}

	return $css;
}
add_filter( 'enlightenment_theme_custom_css', 'we_header_style' );

function we_term_header_image( $url ) {
	if( function_exists( 'get_term_meta' ) && ( is_category() || is_tag() || is_tax() ) ) {
		$thumb_id = get_term_meta( get_queried_object()->term_id, 'image', true );

		if ( ! empty( $thumb_id ) ) {
			$url = wp_get_attachment_image_src( $thumb_id, 'full' );
			$url = $url[0];
		}
	}

	return $url;
}
add_filter( 'theme_mod_header_image', 'we_term_header_image' );

function we_cover_image( $url ) {
	if( function_exists( 'rwmb_meta' ) && is_singular() ) {
		$cover  = rwmb_meta( 'we_cover_image', array(
			'type'=>'image_advanced',
			'size'=>'full',
		) );

		if( ! empty( $cover ) ) {
			$cover  = array_shift( $cover );
			return esc_url( $cover['url'] );
		}
	}

	return $url;
}
add_filter( 'theme_mod_header_image', 'we_cover_image', 12 );

function we_post_type_archive_header_image( $url ) {
	if( is_post_type_archive( 'product' ) ) {
		$url = 'http://shopping-vn.tk/images/2.jpg';
	}

	if( is_post_type_archive( 'jetpack-portfolio' ) ) {
		$url = 'https://i.pinimg.com/originals/39/f0/47/39f047f697901c0c7a773d2b1d5ce61d.jpg';
	}

	if( is_post_type_archive( 'tribe_events' ) ) {
		$url = 'http://newenvisionfilmsme.leadersme.com/wp-content/uploads/2015/03/candid-event-photography.jpg';
	}

	if( is_bbpress() ) {
		$url = 'https://employers.glassdoor.com/app/uploads/2014/09/glassdoor-summit-takeaways1.jpg';
	}

	if( bp_is_groups_component() ) {
		$url = 'http://templetonhonorscollege.com/wp-content/uploads/2013/09/IMG_2887.jpg';
	}

	return $url;
}
add_filter( 'theme_mod_header_image', 'we_post_type_archive_header_image' );

function we_custom_header_archive_location_args( $args ) {
	$args['before'] = enlightenment_open_tag( 'div', 'background-parallax-container' ) . enlightenment_open_tag( 'div', 'background-parallax' ) . enlightenment_close_tag() . enlightenment_close_tag() . $args['before'];

	return $args;
}
add_filter( 'enlightenment_archive_location_args', 'we_custom_header_archive_location_args', 20 );

function we_add_custom_header_to_page_header() {
	echo enlightenment_open_tag( 'div', 'background-parallax-container' );
	echo enlightenment_open_tag( 'div', 'background-parallax' );
	echo enlightenment_close_tag();
	echo enlightenment_close_tag();
}

function we_add_action_custom_header_to_page_header() {
	if( is_singular() ) {
		return;
	}

	add_action( 'enlightenment_page_header', 'we_add_custom_header_to_page_header', 1 );
}
add_action( 'enlightenment_before_page_header', 'we_add_action_custom_header_to_page_header', 999 );

function we_post_thumbnail_header() {
	if( ! is_singular() ) {
		return;
	}

	echo enlightenment_open_tag( 'div', 'background-parallax-container' );
	echo enlightenment_open_tag( 'div', 'background-parallax' );
	echo enlightenment_close_tag();
	echo enlightenment_close_tag();
}
add_action( 'enlightenment_entry_header', 'we_post_thumbnail_header', 1 );
