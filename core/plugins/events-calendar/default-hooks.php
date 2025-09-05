<?php

function enlightenment_events_layout_hooks() {
	if( is_post_type_archive( 'tribe_events' ) ) {
		remove_action( 'enlightenment_page_header', 'enlightenment_nav_menu' );
		remove_action( 'enlightenment_after_entries_list', 'get_sidebar', 996 );

		add_action( 'enlightenment_page_header', 'enlightenment_events_bar' );

		add_action( 'enlightenment_before_entry', 'tribe_events_list_the_date_headers' );

		if( tribe_is_month() ) {
			remove_action( 'enlightenment_page_content', 'enlightenment_the_loop' );

			add_action( 'enlightenment_page_content', 'enlightenment_events_month_loop' );
			add_action( 'enlightenment_after_entries_list', 'enlightenment_events_month_nav' );
			add_action( 'enlightenment_after_entries_list', 'enlightenment_events_month_mobile_tooltip' );
		} elseif( function_exists( 'tribe_is_week' ) && tribe_is_week() ) {
			remove_action( 'enlightenment_page_content', 'enlightenment_the_loop' );

			add_action( 'enlightenment_page_content', 'enlightenment_events_week_loop' );
			add_action( 'enlightenment_after_entries_list', 'enlightenment_events_week_nav' );
			add_action( 'enlightenment_after_entries_list', 'enlightenment_events_week_mobile_tooltip' );
		} elseif( function_exists( 'tribe_is_day' ) && tribe_is_day() ) {
			remove_action( 'enlightenment_before_entry', 'tribe_events_list_the_date_headers' );

			add_action( 'enlightenment_before_entries_list', 'enlightenment_events_day_loop' );
			add_action( 'enlightenment_before_entry', 'enlightenment_tribe_events_day_time_slot' );
		} elseif( function_exists( 'tribe_is_map' ) && tribe_is_map() ) {
			remove_action( 'enlightenment_page_header', 'enlightenment_archive_title' );
			remove_action( 'enlightenment_page_header', 'enlightenment_yoast_breadcrumb' );

			add_action( 'enlightenment_page_header', 'enlightenment_events_gmap_container' );
		} elseif( function_exists( 'tribe_is_photo' ) && tribe_is_photo() ) {
			remove_action( 'enlightenment_before_entry', 'tribe_events_list_the_date_headers' );
		}
	} elseif( is_singular( 'tribe_events' ) ) {
		remove_action( 'enlightenment_entry_header', 'enlightenment_yoast_breadcrumb' );
		remove_action( 'enlightenment_after_entry_footer', 'enlightenment_comments_template' );
		remove_action( 'enlightenment_after_entry_footer', 'get_sidebar', 996 );
		remove_action( 'enlightenment_after_entry_footer', 'enlightenment_close_container', 8 );

		add_action( 'enlightenment_entry_header', 'enlightenment_events_notices' );
		add_action( 'enlightenment_entry_header', 'enlightenment_post_thumbnail' );

		// add_action( 'enlightenment_before_entry_content', 'enlightenment_open_row', 999 );

		// add_action( 'enlightenment_before_entry_content', 'enlightenment_events_content_container', 999 );
		add_action( 'enlightenment_entry_content', 'enlightenment_events_meta_venue' );
		add_action( 'enlightenment_after_entry_content', 'enlightenment_comments_template' );
		// add_action( 'enlightenment_after_entry_content', 'enlightenment_close_container', 11 ); // events_content_container

		add_action( 'enlightenment_before_entry_footer', 'enlightenment_events_meta_container', 999 );
		add_action( 'enlightenment_entry_footer', 'enlightenment_events_meta_details' );
		// add_action( 'enlightenment_after_entry_footer', 'enlightenment_close_container', 1 ); // events_meta_container

		// add_action( 'enlightenment_after_entry_footer', 'enlightenment_close_container', 13 ); // row
	} elseif( is_singular( 'tribe_venue' ) ) {
		remove_action( 'enlightenment_entry_header', 'enlightenment_yoast_breadcrumb' );
		remove_action( 'enlightenment_after_entry_footer', 'enlightenment_comments_template' );
		remove_action( 'enlightenment_after_entry_footer', 'get_sidebar', 996 );

		add_action( 'enlightenment_entry_header', 'enlightenment_events_venue_embed_google_map' );

		add_action( 'enlightenment_entry_footer', 'enlightenment_events_venue_upcoming_events' );
	} elseif( is_singular( 'tribe_organizer' ) ) {
		remove_action( 'enlightenment_entry_header', 'enlightenment_yoast_breadcrumb' );
		remove_action( 'enlightenment_after_entry_footer', 'enlightenment_comments_template' );
		remove_action( 'enlightenment_after_entry_footer', 'get_sidebar', 996 );

		add_action( 'enlightenment_entry_header', 'enlightenment_post_thumbnail' );

		add_action( 'enlightenment_entry_footer', 'enlightenment_events_organizer_upcoming_events' );
	}
}
add_action( 'wp', 'enlightenment_events_layout_hooks' );
