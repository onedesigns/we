<?php
/**
 * The Events Calendar Compatibility Functions
 *
 * @package Enlightenment_Framework
 * @subpackage We
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

function we_events_remove_customizer_controls() {
	$instance = Tribe__Events__Pro__Customizer__Main::instance();

	remove_action( 'customize_register', array( $instance, 'register' ), 15 );
	remove_action( 'wp_print_footer_scripts', array( $instance, 'print_css_template' ), 15 );
}
add_action( 'customize_register', 'we_events_remove_customizer_controls' );

add_filter( 'tribe_events_pro_customizer_is_active', '__return_false' );

function we_events_layout_hooks() {
	if( is_post_type_archive( 'tribe_events' ) ) {
		remove_action( 'enlightenment_page_header', 'enlightenment_nav_menu' );
	}
}
add_action( 'wp', 'we_events_layout_hooks' );

function we_events_custom_layouts( $layouts ) {
	if( is_singular( 'tribe_events' ) && has_action( 'enlightenment_entry_footer' ) ) {
		$layouts['content-sidebar']['content_class'] = 'col-lg-6 push-lg-3';
	}

	return $layouts;
}
add_filter( 'enlightenment_custom_layouts', 'we_events_custom_layouts', 12 );

function we_events_current_layout( $layout ) {
	if( is_post_type_archive( 'tribe_events' ) && ( tribe_is_month() || ( function_exists( 'tribe_is_week' ) && tribe_is_week() ) ) ) {
		return array(
			'smartphone-portrait'  => 'full-width',
			'smartphone-landscape' => 'inherit',
			'tablet-portrait'      => 'inherit',
			'tablet-landscape'     => 'inherit',
			'desktop-laptop'       => 'inherit',
		);
	}

	return $layout;
}
add_filter( 'enlightenment_current_layout', 'we_events_current_layout' );

function we_filter_events_venue_embed_google_map_args( $args ) {
	$args['width']  = '260px';
	$args['height'] = '260px';

	return $args;
}
add_filter( 'we_events_venue_embed_google_map_args', 'we_filter_events_venue_embed_google_map_args' );

function we_filter_tribe_events_event_schedule_details( $output, $event ) {
	if( doing_action( 'enlightenment_entry_header' ) || ( doing_action( 'enlightenment_entry_footer' ) && tribe_get_venue_details() ) ) {
		$month  = tribe_get_start_date( $event, false, 'M' );
		$day    = tribe_get_start_date( $event, false, 'j' );
		$output = sprintf( '<span class="tribe-event-date-start"><span class="month">%1$s</span> <span class="day">%2$s</span></span>', $month, $day );
	} else {

	}

	$output = sprintf( '<div class="tribe-event-schedule-details">%s</div>', $output );

	return $output;
}
add_filter( 'tribe_events_event_schedule_details', 'we_filter_tribe_events_event_schedule_details', 10, 2 );

function we_filter_tribe_events_event_schedule_details_formatting( $args ) {
	if( ! is_main_query() ) {
		$args['time'] = false;
	}

	return $args;
}
add_filter( 'tribe_events_event_schedule_details_formatting', 'we_filter_tribe_events_event_schedule_details_formatting' );

function we_events_sidebar() {
	get_sidebar( 'events' );
}

function we_events_cover_image_post_type( $post_types ) {
	$post_types[] = 'tribe_events';

	return $post_types;
}
add_filter( 'we_cover_image_post_types', 'we_events_cover_image_post_type' );
