<?php

function enlightenment_bp_archive_layouts( $layouts ) {
	return array_merge( $layouts, array(
		'activity'           => enlightenment_default_layout(),
		'members'            => enlightenment_default_layout(),
		'groups'             => enlightenment_default_layout(),
		'user-activity'      => enlightenment_default_layout(),
		'user-page'          => enlightenment_default_layout(),
		'group-activity'     => enlightenment_default_layout(),
		'group-page'         => enlightenment_default_layout(),
		'group-create'       => enlightenment_default_layout(),
	) );
}
add_filter( 'enlightenment_archive_layouts', 'enlightenment_bp_archive_layouts' );

function enlightenment_bp_current_layout( $layout ) {
	if( ! is_buddypress() ) {
		return $layout;
	}

	$layouts = enlightenment_archive_layouts();

	if( bp_is_activity_directory() ) {
		$layout = $layouts['activity'];
	} elseif( bp_is_user() ) {
		if( bp_is_user_activity() ) {
			$layout = $layouts['user-activity'];
		} else {
			$layout = $layouts['user-page'];
		}
	} elseif( bp_is_members_directory() ) {
		$layout = $layouts['members'];
	} elseif( bp_is_group() ) {
		if( bp_is_group_activity() ) {
			$layout = $layouts['group-activity'];
		} else {
			$layout = $layouts['group-page'];
		}
	} elseif( bp_is_groups_directory() ) {
		$layout = $layouts['groups'];
	} elseif( bp_is_group_create() ) {
		$layout = $layouts['group-create'];
	}

	return $layout;
}
add_filter( 'enlightenment_current_layout', 'enlightenment_bp_current_layout' );

function enlightenment_bp_layout_templates( $templates ) {
	return array_merge( $templates, array(
		'activity'           => __( 'Site-wide Activity', 'enlightenment' ),
		'members'            => __( 'Members Directory', 'enlightenment' ),
		'groups'             => __( 'Groups Directory', 'enlightenment' ),
		'user-activity'      => __( 'Member Activity', 'enlightenment' ),
		/*'user-profile'       => __( 'Member Profile', 'enlightenment' ),
		'user-friends'       => __( 'Member Friends', 'enlightenment' ),
		'user-groups'        => __( 'Member Groups', 'enlightenment' ),
		'user-messages'      => __( 'Member Messages', 'enlightenment' ),
		'user-notifications' => __( 'Member Notifications', 'enlightenment' ),
		'user-blogs'         => __( 'Member Sites', 'enlightenment' ),
		'user-settings'      => __( 'Member Settings', 'enlightenment' ),*/
		'user-page'          => __( 'Member Page', 'enlightenment' ),
		'group-activity'     => __( 'Group Activity', 'enlightenment' ),
		'group-page'         => __( 'Group Page', 'enlightenment' ),
	) );
}
add_filter( 'enlightenment_layout_templates', 'enlightenment_bp_layout_templates' );

function enlightenment_bp_current_layout_template( $template ) {
	if( ! is_buddypress() ) {
		return $template;
	}

	if( bp_is_activity_directory() ) {
		$template = 'activity';
	} elseif( bp_is_user() ) {
		if( bp_is_user_activity() ) {
			$template = 'user-activity';
		} else {
			$template = 'user-page';
		}
	} elseif( bp_is_members_directory() ) {
		$template = 'members';
	} elseif( bp_is_group() ) {
		if( bp_is_group_activity() ) {
			$template = 'group-activity';
		} else {
			$template = 'group-page';
		}
	} elseif( bp_is_groups_directory() ) {
		$template = 'groups';
	}

	return $template;
}
add_filter( 'enlightenment_current_layout_template', 'enlightenment_bp_current_layout_template' );
