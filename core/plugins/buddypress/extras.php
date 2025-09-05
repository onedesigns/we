<?php

function enlightenment_bp_scripts() {
	$deps = apply_filters( 'enlightenment_buddypress_script_deps', array( enlightenment_bp_get_js_handle() ) );

	wp_enqueue_script( 'bp-enlightenment-js', enlightenment_scripts_directory_uri() . '/buddypress.js', $deps, null, true );
}
add_action( 'bp_enqueue_scripts', 'enlightenment_bp_scripts' );

function enlightenment_open_buddypress_container() {
	echo enlightenment_open_tag( 'div', '', 'buddypress' );
}

function enlightenment_bp_get_asset_handle( $file = 'buddypress', $type = 'css' ) {
	if( current_theme_supports( 'buddypress' ) ) {
		return false;
	}

	$locations = array();
	$min       = bp_core_get_minified_asset_suffix();

	// Ensure the assets can be located when running from /src/.
	if( defined( 'BP_SOURCE_SUBDIRECTORY' ) && BP_SOURCE_SUBDIRECTORY === 'src' ) {
		$min = '';
	}

	$file = "{$file}{$min}.{$type}";

	// Subdirectories within the top-level $locations directories.
	$subdirs = array(
		'buddypress/' . $type,
		'community/' . $type,
		$type,
	);

	// No need to check child if template == stylesheet.
	if( is_child_theme() ) {
		$locations['bp-child'] = array(
			'dir'  => get_stylesheet_directory(),
			'file' => str_replace( $min, '', $file ),
		);
	}

	$locations['bp-parent'] = array(
		'dir'  => get_template_directory(),
		'file' => str_replace( $min, '', $file ),
	);

	$locations['bp-legacy'] = array(
		'dir'  => bp_get_theme_compat_dir(),
		'file' => $file,
	);

	foreach( $locations as $location_type => $location ) {
		foreach( $subdirs as $subdir ) {
			if( file_exists( trailingslashit( $location['dir'] ) . trailingslashit( $subdir ) . $location['file'] ) ) {
				return "{$location_type}-{$type}";
			}
		}
	}
}

function enlightenment_bp_get_css_handle() {
	return enlightenment_bp_get_asset_handle( 'buddypress', 'css' );
}

function enlightenment_bp_get_js_handle() {
	return enlightenment_bp_get_asset_handle( 'buddypress', 'js' );
}

function enlightenment_bp_filter_get_group_create_nav_item( $output ) {
	if( bp_is_group_create() ) {
		$output = str_replace( '<li id="group-create-nav">', '<li class="selected" id="group-create-nav">', $output );
	}

	return $output;
}
add_filter( 'bp_get_group_create_nav_item', 'enlightenment_bp_filter_get_group_create_nav_item' );
