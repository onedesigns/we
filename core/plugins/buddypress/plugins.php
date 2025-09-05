<?php

function enlightenment_bp_body_class( $classes ) {
	if( class_exists( 'RTMedia' ) ) {
		$classes[] = 'rtmedia-active';
	}

	return $classes;
}
add_filter( 'body_class', 'enlightenment_bp_body_class' );

function enlightenment_bp_move_follow_button_first() {
	if( function_exists( 'bp_follow_add_profile_follow_button' ) ) {
		remove_action( 'bp_member_header_actions', 'bp_follow_add_profile_follow_button' );
		remove_action( 'bp_member_header_actions', 'bp_add_friend_button', 5 );

		add_action( 'bp_member_header_actions', 'bp_follow_add_profile_follow_button', 5 );
		add_action( 'bp_member_header_actions', 'bp_add_friend_button' );
	}

	if( function_exists( 'bp_follow_add_listing_follow_button' ) ) {
		remove_action( 'bp_directory_members_actions', 'bp_follow_add_listing_follow_button' );
		add_action( 'bp_directory_members_actions', 'bp_follow_add_listing_follow_button', 5 );
	}
}
add_action( 'init', 'enlightenment_bp_move_follow_button_first' );

function enlightenment_translate_bp_followers_text( $translated_text, $text, $domain ) {
	if( $domain != 'bp-follow' ) {
		return $translated_text;
	}

	$user_id = bp_is_user() ? bp_displayed_user_id() : bp_loggedin_user_id();
	$counts  = array( 'following' => 0, 'followers' => 0 );
	$counts  = bp_follow_total_follow_counts( array( 'user_id' => bp_displayed_user_id() ) );
//	$counts  = bp_follow_total_follow_counts( array( 'user_id' => $user_id ) );

	if( $text == 'Following <span>%d</span>' ) {
		if( 0 === $counts['following'] ) {
			$translated_text = __( 'Following <span class="no-count">%d</span>', 'enlightenment' );
		} else {
			$translated_text = __( 'Following <span class="count">%d</span>', 'enlightenment' );
		}
	} elseif( $text == 'Followers <span>%d</span>' ) {
		if( 0 === $counts['followers'] ) {
			$translated_text = __( 'Followers <span class="no-count">%d</span>', 'enlightenment' );
		} else {
			$translated_text = __( 'Followers <span class="count">%d</span>', 'enlightenment' );
		}
	}

	return $translated_text;
}
//add_filter( 'gettext', 'enlightenment_translate_bp_followers_text', 10, 3 );

function enlightenment_bp_register_rtmedia_update_action() {
	if( is_admin() ) {
		return;
	}

	bp_activity_set_action( 'rtmedia_update', 'rtmedia_update', __( 'Uploaded photos', 'enlightenment' ), false, __( 'Photo Uploads', 'enlightenment' ), array( 'member', 'group' ) );
}
add_action( 'bp_register_activity_actions', 'enlightenment_bp_register_rtmedia_update_action' );

function enlightenment_bp_filter_rtmedia_activity_action( $args ) {
	if( is_admin() && 'rtmedia_update' == $args['key'] ) {
		$args['value']   = __( 'Uploaded photos', 'enlightenment' );
		$args['label']   = __( 'Photo Uploads', 'enlightenment' );
		$args['context'] = array( 'activity', 'group' );
	}

	return $args;
}
add_filter( 'bp_activity_set_action', 'enlightenment_bp_filter_rtmedia_activity_action' );

function enlightenment_bp_rtmedia_template_content() {
	global $rtmedia_query;

	if( ! isset( $rtmedia_query ) ) {
		return;
	}

	rtmedia_load_template();
}
add_action( 'bp_template_content', 'enlightenment_bp_rtmedia_template_content' );

function enlightenment_bp_rtmedia_sub_nav() {
	global $rtmedia_query;

	if( ! isset( $rtmedia_query ) ) {
		return;
	}

	rtmedia_sub_nav();
	do_action( 'rtmedia_sub_nav' ) ;
}
add_action( 'bp_member_plugin_options_nav', 'enlightenment_bp_rtmedia_sub_nav' );

function enlightenment_bp_rtmedia_sub_nav_space( $output ) {
	$output = str_replace( '<span>', ' <span>', $output );

	return $output;
}
add_filter( 'rtmedia_sub_nav_all', 'enlightenment_bp_rtmedia_sub_nav_space' );
add_filter( 'rtmedia_sub_nav_albums', 'enlightenment_bp_rtmedia_sub_nav_space' );
add_filter( 'rtmedia_sub_nav_photo', 'enlightenment_bp_rtmedia_sub_nav_space' );
add_filter( 'rtmedia_sub_nav_video', 'enlightenment_bp_rtmedia_sub_nav_space' );
add_filter( 'rtmedia_sub_nav_music', 'enlightenment_bp_rtmedia_sub_nav_space' );

add_filter( 'bp_get_options_nav_album', '__return_false' );

function enlightenment_change_rtmedia_activity_username_single_media( $action, $username, $count, $user_nicename, $media_type ) {
    $user_id  = get_current_user_id();
    $user     = get_userdata( $user_id );
    $username = '<a href="' . get_rtmedia_user_link ( $user_id ) . '">' . $user->display_name . '</a>';
    $media_type_label = $count > 1 ? constant( 'RTMEDIA_' . strtoupper( $media_type ) .  '_PLURAL_LABEL' ) : constant( 'RTMEDIA_' . strtoupper( $media_type ) .  '_LABEL' );
    $action   = sprintf( __( '%s added %d %s', 'buddypress-media' ), $username, $count, $media_type_label );
    return $action;
}
add_filter('rtmedia_buddypress_action_text_fitler', 'enlightenment_change_rtmedia_activity_username_single_media', 10, 5);

function enlightenment_change_rtmedia_activity_username_multiple_media( $action, $username, $count, $user_nicename ) {
    $user_id  = get_current_user_id();
    $user     = get_userdata( $user_id );
    $username = '<a href="' . get_rtmedia_user_link ( $user_id ) . '">' . $user->display_name . '</a>';
    $action   = sprintf( __( '%s added %d %s', 'buddypress-media' ), $username, $count, RTMEDIA_MEDIA_SLUG );
    return $action;
}
add_filter('rtmedia_buddypress_action_text_fitler_multiple_media', 'enlightenment_change_rtmedia_activity_username_multiple_media', 10, 4);
