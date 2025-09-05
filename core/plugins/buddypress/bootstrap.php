<?php

function enlightenment_bp_filter_bbp_login_form( $output ) {
	$output = str_replace( 'id="user_login"', sprintf( 'id="user_login" placeholder="%s"', __( 'Username', 'enlightenment' ) ), $output );
	$output = str_replace( 'id="user_pass"', sprintf( 'id="user_pass" placeholder="%s"', __( 'Password', 'enlightenment' ) ), $output );
	$output = str_replace( 'class="button submit user-submit"', 'class="button submit user-submit btn btn-secondary"', $output );

	return $output;
}
add_filter( 'enlightenment_bbp_login_form', 'enlightenment_bp_filter_bbp_login_form' );

function enlightenment_bp_filter_header_actions_buttons_args( $args ) {
	if( ! doing_action( 'bp_member_header_actions' ) && ! doing_action( 'bp_directory_members_actions' ) && ! doing_action( 'wp_ajax_bp_follow' ) && ! doing_action( 'wp_ajax_bp_unfollow' ) ) {
		return $args;
	}

	if( function_exists( 'bp_follow_add_profile_follow_button' ) ) {
		if( doing_action( 'bp_follow_get_add_follow_button' ) ) {
			$args['wrapper_class'] .= ' btn-group';
			$args['link_class']    .= ' btn btn-secondary';
		} else {
			$args['link_class']    .= ' dropdown-item';
		}
	} else {
		if( doing_action( 'bp_get_add_friend_button' ) ) {
			$args['wrapper_class'] .= ' btn-group';
			$args['link_class']    .= ' btn btn-secondary';
		} else {
			$args['link_class']    .= ' dropdown-item';
		}
	}

	return $args;
}
add_filter( 'bp_follow_get_add_follow_button', 'enlightenment_bp_filter_header_actions_buttons_args' );
add_filter( 'bp_get_add_friend_button', 'enlightenment_bp_filter_header_actions_buttons_args' );
add_filter( 'bp_get_send_public_message_button', 'enlightenment_bp_filter_header_actions_buttons_args' );
add_filter( 'bp_get_send_message_button_args', 'enlightenment_bp_filter_header_actions_buttons_args' );

function enlightenment_bp_directory_members_actions_open_btn_group() {
	global $members_template;

	if( ! is_user_logged_in() ) {
		return;
	}

	if( bp_is_my_profile() && ! ( bp_is_user_friends() || bp_is_current_action( 'following' ) || bp_is_current_action( 'followers' ) ) ) {
		return;
	}

	if( bp_loggedin_user_id() === bp_displayed_user_id() && ! ( bp_is_user_friends() || bp_is_current_action( 'following' ) || bp_is_current_action( 'followers' ) ) ) {
		return;
	}

	if( isset( $members_template ) && bp_loggedin_user_id() == $members_template->member->ID && ! ( bp_is_user_friends() || bp_is_current_action( 'following' ) || bp_is_current_action( 'followers' ) ) ) {
		return;
	}

	echo enlightenment_open_tag( 'div', 'btn-group' );
}
add_action( 'bp_directory_members_actions', 'enlightenment_bp_directory_members_actions_open_btn_group', 4 );

function enlightenment_bp_member_header_actions_open_dropdown() {
	global $members_template;

	if( ! is_user_logged_in() ) {
		return;
	}

	if( bp_is_my_profile() ) {
		return;
	}

	if( bp_loggedin_user_id() === bp_displayed_user_id() ) {
		return;
	}

	if( isset( $members_template ) && bp_loggedin_user_id() == $members_template->member->ID ) {
		return;
	}

	echo enlightenment_open_tag( 'div', 'more-user-actions btn-group dropdown', 'more-user-actions' );
	echo enlightenment_open_tag( 'a', 'btn btn-secondary dropdown-toggle', 'user-actions-dropdown-toggle', array(
		'href'          => '#',
		'data-toggle'   => 'dropdown',
		//'data-target'   => '#more-user-actions',
		'aria-haspopup' => 'true',
		'aria-expanded' => 'false',
	) );
	echo enlightenment_close_tag( 'a' );
	echo enlightenment_open_tag( 'div', 'dropdown-menu', 'user-actions-popup', array(
		'aria-labelledby' => 'user-actions-dropdown-toggle',
	) );
}
add_action( 'bp_member_header_actions', 'enlightenment_bp_member_header_actions_open_dropdown', 6 );

function enlightenment_bp_directory_members_actions_open_dropdown() {
	global $members_template;

	if( ! is_user_logged_in() ) {
		return;
	}

	if( bp_is_my_profile() && ! ( bp_is_user_friends() || bp_is_current_action( 'following' ) || bp_is_current_action( 'followers' ) ) ) {
		return;
	}

	if( bp_loggedin_user_id() === bp_displayed_user_id() && ! ( bp_is_user_friends() || bp_is_current_action( 'following' ) || bp_is_current_action( 'followers' ) ) ) {
		return;
	}

	if( isset( $members_template ) && bp_loggedin_user_id() == $members_template->member->ID && ! ( bp_is_user_friends() || bp_is_current_action( 'following' ) || bp_is_current_action( 'followers' ) ) ) {
		return;
	}

	echo enlightenment_open_tag( 'div', 'more-user-actions btn-group dropdown', 'more-user-actions' );
	echo enlightenment_open_tag( 'a', 'btn btn-secondary dropdown-toggle', 'user-actions-dropdown-toggle', array(
		'href'          => '#',
		'data-toggle'   => 'dropdown',
		//'data-target'   => '#more-user-actions',
		'aria-haspopup' => 'true',
		'aria-expanded' => 'false',
	) );
	echo enlightenment_close_tag( 'a' );
	echo enlightenment_open_tag( 'div', 'dropdown-menu', 'user-actions-popup', array(
		'aria-labelledby' => 'user-actions-dropdown-toggle',
	) );
}
add_action( 'bp_directory_members_actions', 'enlightenment_bp_directory_members_actions_open_dropdown', 6 );

function enlightenment_bp_member_header_actions_close_dropdown() {
	global $members_template;

	if( ! is_user_logged_in() ) {
		return;
	}

	if( bp_is_my_profile() ) {
		return;
	}

	if( bp_loggedin_user_id() === bp_displayed_user_id() ) {
		return;
	}

	if( isset( $members_template ) && bp_loggedin_user_id() == $members_template->member->ID ) {
		return;
	}

	enlightenment_close_container();
	enlightenment_close_container();
}
add_action( 'bp_member_header_actions', 'enlightenment_bp_member_header_actions_close_dropdown', 999 );

function enlightenment_bp_directory_members_actions_close_dropdown() {
	global $members_template;

	if( ! is_user_logged_in() ) {
		return;
	}

	if( bp_is_my_profile() && ! ( bp_is_user_friends() || bp_is_current_action( 'following' ) || bp_is_current_action( 'followers' ) ) ) {
		return;
	}

	if( bp_loggedin_user_id() === bp_displayed_user_id() && ! ( bp_is_user_friends() || bp_is_current_action( 'following' ) || bp_is_current_action( 'followers' ) ) ) {
		return;
	}

	if( isset( $members_template ) && bp_loggedin_user_id() == $members_template->member->ID && ! ( bp_is_user_friends() || bp_is_current_action( 'following' ) || bp_is_current_action( 'followers' ) ) ) {
		return;
	}

	enlightenment_close_container();
	enlightenment_close_container();
}
add_action( 'bp_directory_members_actions', 'enlightenment_bp_directory_members_actions_close_dropdown', 999 );

function enlightenment_bp_directory_members_actions_close_btn_group() {
	global $members_template;

	if( ! is_user_logged_in() ) {
		return;
	}

	if( bp_is_my_profile() && ! ( bp_is_user_friends() || bp_is_current_action( 'following' ) || bp_is_current_action( 'followers' ) ) ) {
		return;
	}

	if( bp_loggedin_user_id() === bp_displayed_user_id() && ! ( bp_is_user_friends() || bp_is_current_action( 'following' ) || bp_is_current_action( 'followers' ) ) ) {
		return;
	}

	if( isset( $members_template ) && bp_loggedin_user_id() == $members_template->member->ID && ! ( bp_is_user_friends() || bp_is_current_action( 'following' ) || bp_is_current_action( 'followers' ) ) ) {
		return;
	}

	enlightenment_close_container();
}
add_action( 'bp_directory_members_actions', 'enlightenment_bp_directory_members_actions_close_btn_group', 999 );

function enlightenment_bp_group_members_list_item_maybe_ob_start() {
	if( bp_is_active( 'friends' ) ) {
		ob_start();
	}
}
add_action( 'bp_group_members_list_item', 'enlightenment_bp_group_members_list_item_maybe_ob_start', 999 );

function enlightenment_bp_group_members_list_item_action() {
	global $members_template;

	$output = ob_get_clean();

	if( ! is_user_logged_in() ) {
		echo $output;
		return;
	}

	if( isset( $members_template ) && bp_loggedin_user_id() == $members_template->member->ID ) {
		echo $output;
		return;
	}

	if( function_exists( 'bp_follow_add_group_member_follow_button' ) ) {
		$friend_button = bp_get_add_friend_button( bp_get_group_member_id(), bp_get_group_member_is_friend() );

		$output = str_replace( $friend_button, '', $output );

		$friend_button = str_replace( '" class="friendship-button', '" class="friendship-button dropdown-item', $friend_button );

		$output = str_replace( '<div class="action">', '<div class="action btn-group" role="group">', $output );
		$output = str_replace( 'class="follow-button', 'class="follow-button btn-group', $output );
		$output = str_replace( 'class="follow"', 'class="follow btn btn-secondary"', $output );
		$output = str_replace( 'class="unfollow"', 'class="unfollow btn btn-secondary"', $output );

		$output .= enlightenment_open_tag( 'div', 'more-user-actions btn-group dropdown' );
		$output .= enlightenment_open_tag( 'a', 'btn btn-secondary dropdown-toggle', '', array(
			'href'          => '#',
			'data-toggle'   => 'dropdown',
			'aria-haspopup' => 'true',
			'aria-expanded' => 'false',
		) );
		$output .= enlightenment_close_tag( 'a' );
		$output .= enlightenment_open_tag( 'div', 'dropdown-menu' );
		$output .= $friend_button;
		$output .= enlightenment_close_tag( 'div' );
		$output .= enlightenment_close_tag( 'div' );
	} else {
		$output = str_replace( '<div class="friendship-button', '<div class="friendship-button btn-group', $output );
		$output = str_replace( '" class="friendship-button', '" class="friendship-button btn btn-secondary', $output );
	}

	echo $output;
}
add_action( 'bp_group_members_list_item_action', 'enlightenment_bp_group_members_list_item_action', 999 );

function enlightenment_bp_bootstrap_button( $button ) {
	$button['link_class'] .= ' btn btn-secondary';

	return $button;
}
//add_filter( 'bp_get_add_friend_button', 'enlightenment_bp_bootstrap_button' );
//add_filter( 'bp_follow_get_add_follow_button', 'enlightenment_bp_bootstrap_button' );

function enlightenment_bp_open_content_container() {
	echo enlightenment_open_tag( 'div', bp_is_activity_component() || bp_is_group_activity() ? 'col-lg-6' : 'col-lg-9' );
}

function enlightenment_bp_open_primary_sidebar_container() {
	echo enlightenment_open_tag( 'div', 'col-lg-3 stickit' );
}

function enlightenment_bp_open_secondary_sidebar_container() {
	echo enlightenment_open_tag( 'div', 'col-lg-3 stickit' );
}
