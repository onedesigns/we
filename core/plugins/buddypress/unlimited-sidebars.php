<?php

function enlightenment_bp_unlimited_sidebars_templates( $templates ) {
	return array_merge( $templates, array(
		'activity'           => __( 'Site-wide Activity', 'enlightenment' ),
		'members'            => __( 'Members Directory', 'enlightenment' ),
		'groups'             => __( 'Groups Directory', 'enlightenment' ),
		'user-activity'      => __( 'Member Activity', 'enlightenment' ),
		'user-page'          => __( 'Member Page', 'enlightenment' ),
		'group-activity'     => __( 'Group Activity', 'enlightenment' ),
		'group-page'         => __( 'Group Page', 'enlightenment' ),
	) );

	return $templates;
}
add_filter( 'enlightenment_unlimited_sidebars_templates', 'enlightenment_bp_unlimited_sidebars_templates' );

function enlightenment_bp_current_sidebars_template( $template ) {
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
add_filter( 'enlightenment_current_sidebars_template', 'enlightenment_bp_current_sidebars_template' );
