<?php

remove_filter( 'template_include', array( 'Tribe__Events__Templates', 'templateChooser' ) );
remove_action( 'wp_head', array( 'Tribe__Events__Templates', 'maybeSpoofQuery' ), 100 );
remove_action( 'the_post', array( 'Tribe__Events__Templates', 'spoof_the_post' ) );

/**
 * Enqueue scripts and styles.
 */
function enlightenment_events_scripts() {
	wp_dequeue_style( 'tribe-events-full-calendar-style' );
	wp_dequeue_style( 'tribe-events-full-pro-calendar-style' );
	wp_dequeue_style( 'tribe-events-calendar-style' );
}
add_action( 'wp_enqueue_scripts', 'enlightenment_events_scripts', 12 );

function enlightenment_events_photo_grid( $grid ) {
	if( function_exists( 'tribe_is_photo' ) && tribe_is_photo() ) {
		if( current_theme_supports( 'enlightenment-bootstrap' ) ) {
			return array(
				'smartphone-portrait'  => 'onecol',
				'smartphone-landscape' => 'inherit',
				'tablet-portrait'      => 'twocol',
				'tablet-landscape'     => 'threecol',
				'desktop-laptop'       => 'inherit',
			);
		}

		return 'threecol';
	}

	return $grid;
}
add_filter( 'enlightenment_current_grid', 'enlightenment_events_photo_grid' );

function enlightenment_events_content_container() {
	echo enlightenment_open_tag( 'div', 'col-lg-8 push-lg-4' );
}

function enlightenment_events_meta_container() {
	if( has_action( 'enlightenment_entry_footer' ) ) {
		echo enlightenment_close_tag( 'div' );
		echo enlightenment_open_tag( 'div', 'col-lg-3 pull-lg-6 stickit' );
	}
}

function enlightenment_events_extra_container() {
	echo enlightenment_open_tag( 'div', 'col-lg-3' );
}

function enlightenment_tribe_events_page_title( $output ) {
	if( is_post_type_archive( 'tribe_events' ) ) {
		$output = tribe_get_events_title();
	}

	return $output;
}
add_filter( 'get_the_archive_title', 'enlightenment_tribe_events_page_title' );

add_filter( 'tribe_events_single_event_the_meta_group_venue', '__return_true' );

function enlightenment_filter_tribe_get_event_categories( $output ) {
	$label  = tribe_get_event_label_singular();
	$output = str_replace( $label, '', $output );

	return $output;
}
add_filter( 'tribe_get_event_categories', 'enlightenment_filter_tribe_get_event_categories' );

function enlightenment_events_entry_meta_args( $args ) {
	if( 'tribe_events' == get_post_type() && doing_action( 'enlightenment_entry_header' ) ) {
		$args['container_class'] .= ' tribe-events-event-meta vcard';
		$args['format'] = tribe_events_event_schedule_details() . tribe_get_venue_details();
	} elseif( is_singular( 'tribe_venue' ) ) {
		$args['container_class'] .= ' tribe-events-event-meta';
		$args['format']           = '';

		if( tribe_show_google_map_link() && tribe_address_exists() ) {
			$args['format'] .= tribe_get_meta( 'tribe_event_venue_gmap_link' );
		}

		ob_start();
		do_action( 'tribe_events_single_venue_before_the_meta' );
		$args['format'] .= ob_get_clean();

		$args['format'] .= sprintf(
			tribe_get_meta_group( 'tribe_event_venue' ),
			'venue-details',
			'venue-name',
			'venue-phone',
			'venue-address',
			'',
			'venue-website'
		);

		ob_start();
		do_action( 'tribe_events_single_venue_after_the_meta' );
		$args['format'] .= ob_get_clean();
	} elseif( is_singular( 'tribe_organizer' ) ) {
		// setup the meta definitions
		require_once( Tribe__Events__Main::instance()->pluginPath . 'src/functions/advanced-functions/meta_registration.php' );

		$args['container_class'] .= ' tribe-events-organizer-meta tribe-clearfix';
		$args['format']           = '';

		ob_start();
		do_action( 'tribe_events_single_organizer_before_the_meta' );
		$args['format'] .= ob_get_clean();

		$args['format'] .= sprintf(
			tribe_get_meta_group( 'tribe_event_organizer' ),
			'organizer-details',
			'organizer-name',
			'organizer-phone',
			'organizer-email',
			'organizer-website'
		);

		ob_start();
		do_action( 'tribe_events_single_organizer_after_the_meta' );
		$args['format'] .= ob_get_clean();
	}

	return $args;
}
add_filter( 'enlightenment_entry_meta_args', 'enlightenment_events_entry_meta_args', 12 );

function enlightenment_filter_tribe_get_venue_details( $details ) {
	if( doing_action( 'enlightenment_entry_header' ) ) {
		$details = implode( ' ', $details );
		$details = sprintf( $details, 'venue-name', 'venue-address', '' );
		$details = sprintf( '<span class="event-venue">%s</span>', $details );
	}

	return $details;
}
add_filter( 'tribe_get_venue_details', 'enlightenment_filter_tribe_get_venue_details' );

function enlightenment_events_remove_comments_template_filters() {
	if( is_singular( 'tribe_events' ) && tribe_get_option( 'showComments', false ) ) {
		remove_all_filters( 'comments_template', 10 );
	}
}
add_action( 'template_redirect', 'enlightenment_events_remove_comments_template_filters', 20 );
