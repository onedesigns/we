<?php

function enlightenment_bp_layout() {
	if( ! is_buddypress() ) {
		return;
	}

	add_action( 'enlightenment_before_site_content', 'enlightenment_open_buddypress_container', 999 );
	add_action( 'enlightenment_after_site_content', 'enlightenment_close_container', 1 ); //buddypress_container
}
add_action( 'init', 'enlightenment_bp_layout' );

function enlightenment_bp_setup_objects() {
	if( ! is_buddypress() ) {
		return;
	}

	if( bp_is_group() ) {
		add_action( 'enlightenment_before_site_content', 'enlightenment_bp_setup_group_object', 999 );
	}
}
add_action( 'wp', 'enlightenment_bp_setup_objects' );

function enlightenment_bp_template_hooks() {
	if( ! is_buddypress() ) {
		return;
	}

	remove_action( 'enlightenment_page_header', 'enlightenment_archive_title' );
	remove_action( 'enlightenment_page_header', 'enlightenment_archive_description' );
	remove_action( 'enlightenment_page_header', 'enlightenment_nav_menu' );

	remove_action( 'enlightenment_page_content', 'enlightenment_the_loop' );

	if( bp_is_activity_directory() ) {
		add_action( 'enlightenment_page_header', 'enlightenment_bp_activity_directory_title' );
		add_action( 'enlightenment_page_header', 'enlightenment_bp_members_stats' );
		add_action( 'enlightenment_page_header', 'enlightenment_bp_activity_nav' );

		add_action( 'enlightenment_page_content', 'enlightenment_bp_activity_post_form' );
		add_action( 'enlightenment_page_content', 'enlightenment_bp_activity_filter' );
		add_action( 'enlightenment_page_content', 'enlightenment_bp_activity_loop' );
	} elseif( bp_is_user() ) {
		add_action( 'enlightenment_page_header', 'enlightenment_bp_user_avatar' );
		add_action( 'enlightenment_page_header', 'enlightenment_bp_user_name' );
		add_action( 'enlightenment_page_header', 'enlightenment_bp_member_header_actions' );
		add_action( 'enlightenment_page_header', 'enlightenment_bp_follow_stats' );
		add_action( 'enlightenment_page_header', 'enlightenment_bp_displayed_user_nav' );

		if( bp_is_user_activity() ) {
			if( bp_is_single_activity() ) {
				add_action( 'enlightenment_page_content', 'enlightenment_bp_single_activity' );
			} else {
				add_action( 'enlightenment_page_content', 'enlightenment_bp_activity_post_form' );
				add_action( 'enlightenment_page_content', 'enlightenment_bp_user_activity_nav' );
				add_action( 'enlightenment_page_content', 'enlightenment_bp_activity_loop' );
			}
		} elseif( bp_is_user_blogs() ) {
			add_action( 'enlightenment_page_content', 'enlightenment_bp_user_blogs' );
		} elseif( bp_is_user_friends() ) {
			add_action( 'enlightenment_page_content', 'enlightenment_bp_user_friends' );
		} elseif( bp_is_user_groups() ) {
			add_action( 'enlightenment_page_content', 'enlightenment_bp_user_groups' );
		} elseif( bp_is_user_messages() ) {
			add_action( 'enlightenment_page_content', 'enlightenment_bp_user_messages' );
		} elseif( bp_is_user_profile() ) {
			add_action( 'enlightenment_page_content', 'enlightenment_bp_user_profile' );
		} elseif( bp_is_user_notifications() ) {
			add_action( 'enlightenment_page_content', 'enlightenment_bp_user_notifications' );
		} elseif( bp_is_user_settings() ) {
			add_action( 'enlightenment_page_content', 'enlightenment_bp_user_settings' );
		} else {
			add_action( 'enlightenment_page_content', 'enlightenment_bp_user_plugins' );
		}
	} elseif( bp_is_members_directory() ) {
		add_action( 'enlightenment_page_header', 'enlightenment_bp_members_directory_title' );
		add_action( 'enlightenment_page_header', 'enlightenment_bp_members_stats' );
		add_action( 'enlightenment_page_header', 'enlightenment_bp_members_nav' );

		add_action( 'enlightenment_page_content', 'enlightenment_bp_member_types' );
		add_action( 'enlightenment_page_content', 'enlightenment_bp_members_loop' );
	} elseif( bp_is_group() ) {
		add_action( 'enlightenment_page_header', 'enlightenment_bp_group_avatar' );
		add_action( 'enlightenment_page_header', 'enlightenment_bp_group_name' );
		add_action( 'enlightenment_page_header', 'enlightenment_bp_group_stats' );
		add_action( 'enlightenment_page_header', 'enlightenment_bp_group_header_actions' );
		add_action( 'enlightenment_page_header', 'enlightenment_bp_group_options_nav' );

		// Group Admin
		if( bp_is_group_admin_page() ) {
			add_action( 'enlightenment_page_content', 'enlightenment_bp_group_admin' );
		// Group Activity
		} elseif( bp_is_group_activity() ) {
			add_action( 'enlightenment_before_page_content', 'enlightenment_bp_group_description' );
			add_action( 'enlightenment_before_page_content', 'enlightenment_bp_group_admins' );
			add_action( 'enlightenment_before_page_content', 'enlightenment_bp_group_mods' );

			add_action( 'enlightenment_page_content', 'enlightenment_bp_activity_post_form' );
			add_action( 'enlightenment_page_content', 'enlightenment_bp_group_activity_nav' );
			add_action( 'enlightenment_page_content', 'enlightenment_bp_activity_loop' );
		// Group Members
		} elseif( bp_is_group_members() ) {
			add_action( 'enlightenment_page_content', 'enlightenment_bp_group_members' );
		// Group Invitations
		} elseif( bp_is_group_invites() ) {
			add_action( 'enlightenment_page_content', 'enlightenment_bp_group_send_invites' );
		// Membership request
		} elseif( bp_is_group_membership_request() ) {
			add_action( 'enlightenment_page_content', 'enlightenment_bp_group_membership_request' );
		// Anything else (plugins mostly)
		} else {
			add_action( 'enlightenment_page_content', 'enlightenment_bp_group_plugins' );
		}
	} elseif( bp_is_groups_directory() ) {
		add_action( 'enlightenment_page_header', 'enlightenment_bp_groups_directory_name' );
		add_action( 'enlightenment_page_header', 'enlightenment_bp_groups_stats' );
		add_action( 'enlightenment_page_header', 'enlightenment_bp_groups_nav' );
		add_action( 'enlightenment_page_header', 'enlightenment_bp_groups_directory_group_types' );

		add_action( 'enlightenment_page_content', 'enlightenment_bp_groups_loop' );
	} elseif( bp_is_group_create() ) {
		add_action( 'enlightenment_page_header', 'enlightenment_bp_create_group_name' );
		add_action( 'enlightenment_page_header', 'enlightenment_bp_groups_stats' );
		add_action( 'enlightenment_page_header', 'enlightenment_bp_groups_nav' );

		add_action( 'enlightenment_page_content', 'enlightenment_bp_group_create_form' );
	} elseif( bp_is_blogs_directory() ) {
		add_action( 'enlightenment_page_header', 'enlightenment_bp_blogs_directory_name' );
		add_action( 'enlightenment_page_header', 'enlightenment_bp_blogs_stats' );
		add_action( 'enlightenment_page_header', 'enlightenment_bp_blogs_nav' );
		add_action( 'enlightenment_page_header', 'enlightenment_bp_blog_types' );

		add_action( 'enlightenment_page_content', 'enlightenment_bp_blogs_loop' );
	} elseif( bp_is_create_blog() ) {
		add_action( 'enlightenment_page_header', 'enlightenment_bp_create_blog_name' );
		add_action( 'enlightenment_page_header', 'enlightenment_bp_blogs_stats' );
		add_action( 'enlightenment_page_header', 'enlightenment_bp_blogs_nav' );

		add_action( 'enlightenment_page_content', 'enlightenment_bp_blog_create_form' );
	} elseif( bp_is_register_page() ) {
		add_action( 'enlightenment_page_content', 'enlightenment_bp_register_form' );
	} elseif( bp_is_activation_page() ) {
		add_action( 'enlightenment_page_content', 'enlightenment_bp_activate_page' );
	}
}
add_action( 'wp', 'enlightenment_bp_template_hooks' );
