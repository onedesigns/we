<?php

function enlightenment_events_bar() {
	tribe_get_template_part( 'modules/bar' );
}

function enlightenment_events_notices() {
	tribe_the_notices( true );
}

function enlightenment_events_gmap_container() {
	tribe_get_template_part( 'pro/map/gmap-container' );
}

function enlightenment_events_venue_embed_google_map( $args = null ) {
	$defaults = array(
		'container'       => 'div',
		'container_class' => 'tribe-events-map-wrap',
		'container_id'    => '',
		'venue_id'        => get_the_ID(),
		'width'           => '100%',
		'height'          => '200px',
		'echo'            => true,
	);
	$defaults = apply_filters( 'enlightenment_events_venue_embed_google_map_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	$output = '';

	if ( tribe_embed_google_map() && tribe_address_exists() ) {
		$output .= enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'] );
		$output .= tribe_get_embedded_map( $args['venue_id'], $args['width'], $args['height'] );
		$output .= enlightenment_close_tag( $args['container'] );
	}

	$output = apply_filters( 'enlightenment_events_venue_embed_google_map', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}

function enlightenment_events_venue_upcoming_events( $args = null ) {
	$defaults = array(
		'container'       => 'div',
		'container_class' => 'tribe-venue-upcoming-events',
		'container_id'    => '',
		'venue_id'        => get_the_ID(),
		'echo'            => true,
	);
	$defaults = apply_filters( 'enlightenment_events_venue_upcoming_events_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	$output  = enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'] );

	ob_start();
	do_action( 'tribe_events_single_venue_before_upcoming_events' );
	$output .= ob_get_clean();

	$output .= tribe_venue_upcoming_events( $args['venue_id'] );

	ob_start();
	do_action( 'tribe_events_single_venue_after_upcoming_events' );
	$output .= ob_get_clean();

	$output .= enlightenment_close_tag( $args['container'] );

	$output = apply_filters( 'enlightenment_events_venue_upcoming_events', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}

function enlightenment_events_organizer_upcoming_events( $args = null ) {
	$defaults = array(
		'container'       => 'div',
		'container_class' => 'tribe-organizer-upcoming-events',
		'container_id'    => '',
		'organizer_id'    => get_the_ID(),
		'echo'            => true,
	);
	$defaults = apply_filters( 'enlightenment_events_organizer_upcoming_events_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	$output  = enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'] );

	ob_start();
	do_action( 'tribe_events_single_organizer_before_upcoming_events' );
	$output .= ob_get_clean();

	$output .= tribe_organizer_upcoming_events( $args['organizer_id'] );

	ob_start();
	do_action( 'tribe_events_single_organizer_after_upcoming_events' );
	$output .= ob_get_clean();

	$output .= enlightenment_close_tag( $args['container'] );

	$output = apply_filters( 'enlightenment_events_organizer_upcoming_events', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}

function enlightenment_events_month_loop() {
	$class = new Tribe__Events__Template__Month();
	$class->setup_view();

	do_action( 'enlightenment_before_entries_list' );
	tribe_get_template_part( 'month/loop', 'grid' );
	do_action( 'enlightenment_after_entries_list' );

	$class->shutdown_view();
}

function enlightenment_events_month_nav() {
	tribe_get_template_part( 'month/nav' );
}

function enlightenment_events_month_mobile_tooltip() {
	tribe_get_template_part( 'month/mobile' );
	tribe_get_template_part( 'month/tooltip' );
}

function enlightenment_events_week_loop() {
	$class = new Tribe__Events__Pro__Templates__Week();
	$class->setup_view();

	do_action( 'enlightenment_before_entries_list' );
	tribe_get_template_part( 'pro/week/loop', 'grid' );
	do_action( 'enlightenment_after_entries_list' );

	$class->shutdown_view();
}

function enlightenment_events_week_nav() {
	tribe_get_template_part( 'pro/week/nav', 'footer' );
}

function enlightenment_events_week_mobile_tooltip() {
	tribe_get_template_part( 'pro/week/mobile' );
	tribe_get_template_part( 'pro/week/tooltip' );
}

function enlightenment_events_day_loop() {
	$class = new Tribe__Events__Template__Day();
	$class->setup_view();
}

function enlightenment_tribe_events_day_time_slot() {
	global $enlightenment_events_current_timeslot, $post;

	if( ! isset( $enlightenment_events_current_timeslot ) ) {
		$enlightenment_events_current_timeslot = null;
	}

	if( $enlightenment_events_current_timeslot != $post->timeslot ) {
		$enlightenment_events_current_timeslot = $post->timeslot;

		echo enlightenment_open_tag( 'div', 'tribe-events-day-time-slot' );
		echo enlightenment_open_tag( 'h5' );
		echo esc_attr( $enlightenment_events_current_timeslot );
		echo enlightenment_close_tag( 'h5' );
		echo enlightenment_close_tag( 'div' );
	}
}

function enlightenment_events_meta() {
	do_action( 'tribe_events_single_event_before_the_meta' );
	tribe_get_template_part( 'modules/meta' );
	do_action( 'tribe_events_single_event_after_the_meta' );
}

function enlightenment_events_meta_details() {
	if( ! did_action( 'tribe_events_single_event_before_the_meta' ) ) {
		do_action( 'tribe_events_single_event_before_the_meta' );
	}

	if( ! did_action( 'tribe_events_single_meta_before' ) ) {
		do_action( 'tribe_events_single_meta_before' );
	}

	// Check for skeleton mode (no outer wrappers per section)
	$not_skeleton = ! apply_filters( 'tribe_events_single_event_the_meta_skeleton', false, get_the_ID() );

	if ( $not_skeleton ) {
		echo enlightenment_open_tag( 'div', 'tribe-events-single-section tribe-events-event-meta primary tribe-clearfix' );
	}

	if( ! did_action( 'tribe_events_single_event_meta_primary_section_start' ) ) {
		do_action( 'tribe_events_single_event_meta_primary_section_start' );
	}

	// Iclude the main event details
	tribe_get_template_part( 'modules/meta/details' );

	// Include organizer meta if appropriate
	if ( tribe_has_organizer() ) {
		tribe_get_template_part( 'modules/meta/organizer' );
	}

	if( ! did_action( 'tribe_events_single_event_meta_primary_section_end' ) ) {
		do_action( 'tribe_events_single_event_meta_primary_section_end' );
	}

	if ( $not_skeleton ) {
		echo enlightenment_close_tag( 'div' );
	}

	if( ! did_action( 'tribe_events_single_meta_after' ) ) {
		do_action( 'tribe_events_single_meta_after' );
	}

	if( ! did_action( 'tribe_events_single_event_after_the_meta' ) ) {
		do_action( 'tribe_events_single_event_after_the_meta' );
	}
}

function enlightenment_events_meta_venue() {
	// Check for skeleton mode (no outer wrappers per section)
	$not_skeleton = ! apply_filters( 'tribe_events_single_event_the_meta_skeleton', false, get_the_ID() );

	if ( $not_skeleton ) {
		echo enlightenment_open_tag( 'div', 'tribe-events-single-section tribe-events-event-meta secondary tribe-clearfix' );
	}

	if( ! did_action( 'tribe_events_single_event_meta_secondary_section_start' ) ) {
		do_action( 'tribe_events_single_event_meta_secondary_section_start' );
	}

	// Iclude the event venue
	tribe_get_template_part( 'modules/meta/venue' );

	// Embed Google Map
	tribe_get_template_part( 'modules/meta/map' );

	if( ! did_action( 'tribe_events_single_event_meta_secondary_section_end' ) ) {
		do_action( 'tribe_events_single_event_meta_secondary_section_end' );
	}

	if ( $not_skeleton ) {
		echo enlightenment_close_tag( 'div' );
	}
}
