<?php

function enlightenment_bp_template_functions( $functions ) {
	$functions['enlightenment_bp_notifications']        = __( 'Notifications', 'enlightenment' );
	$functions['enlightenment_bp_header_account_login'] = __( 'Login Form',    'enlightenment' );

	return $functions;
}
add_filter( 'enlightenment_template_functions', 'enlightenment_bp_template_functions' );

function enlightenment_bp_site_header_hooks( $hooks ) {
	$hooks['enlightenment_site_header']['functions'][] = 'enlightenment_bp_notifications';
	$hooks['enlightenment_site_header']['functions'][] = 'enlightenment_bp_header_account_login';

	return $hooks;
}
add_filter( 'enlightenment_site_header_hooks', 'enlightenment_bp_site_header_hooks' );

function enlightenment_bp_templates( $templates ) {
	return array_merge( $templates, array(
		'activity' => array(
			'name' => __( 'Activity', 'enlightenment' ),
		),
		'members' => array(
			'name' => __( 'Members', 'enlightenment' ),
		),
		'groups' => array(
			'name' => __( 'Groups', 'enlightenment' ),
		),
		'user-activity' => array(
			'name' => __( 'User Activity', 'enlightenment' ),
		),
		'user-page' => array(
			'name' => __( 'User Page', 'enlightenment' ),
		),
		'group-activity' => array(
			'name' => __( 'Group Activity', 'enlightenment' ),
		),
		'group-page' => array(
			'name' => __( 'Group Page', 'enlightenment' ),
		),
	) );
}
add_filter( 'enlightenment_templates', 'enlightenment_bp_templates' );

function enlightenment_bp_current_query( $query ) {
	if( ! is_buddypress() ) {
		return $query;
	}

	if( bp_is_activity_directory() ) {
		$query = 'activity';
	} elseif( bp_is_user() ) {
		if( bp_is_user_activity() ) {
			$query = 'user-activity';
		} else {
			$query = 'user-page';
		}
	} elseif( bp_is_members_directory() ) {
		$query = 'members';
	} elseif( bp_is_group() ) {
		if( bp_is_group_activity() ) {
			$query = 'group-activity';
		} else {
			$query = 'group-page';
		}
	} elseif( bp_is_groups_directory() ) {
		$query = 'groups';
	}

	return $query;
}
add_filter( 'enlightenment_current_query', 'enlightenment_bp_current_query' );
