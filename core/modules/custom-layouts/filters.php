<?php

function enlightenment_archive_layouts_merge_theme_options( $layouts ) {
	$options = enlightenment_theme_option( 'layouts' );

	if( ! is_array( $options ) ) {
		$options = array();
	}

	return array_merge( $layouts, $options );
}
add_filter( 'enlightenment_archive_layouts', 'enlightenment_archive_layouts_merge_theme_options', 14 );

function enlightenment_remove_sidebar_in_full_width( $is_active_sidebar, $index ) {
	if( 'full-width' == enlightenment_current_layout() && 'sidebar-1' == $index ) {
		return false;
	}

	return $is_active_sidebar;
}
add_filter( 'is_active_sidebar', 'enlightenment_remove_sidebar_in_full_width', 8, 2 );

function enlightenment_set_layout_body_class( $classes ) {
	$layout = enlightenment_get_layout( enlightenment_current_layout() );

	if( ! empty( $layout['body_class'] ) ) {
		$classes[] = $layout['body_class'];
	}

	return $classes;
}
add_filter( 'body_class', 'enlightenment_set_layout_body_class' );

function enlightenment_set_layout_content_class( $args ) {
	$layout = enlightenment_get_layout( enlightenment_current_layout() );

	if( ! empty( $layout['content_class'] ) ) {
		$args['class'] .= ' ' . $layout['content_class'];
	}

	return $args;
}
add_filter( 'enlightenment_page_content_class_args', 'enlightenment_set_layout_content_class' );

function enlightenment_set_layout_sidebar_class( $args ) {
	$layout = enlightenment_get_layout( enlightenment_current_layout() );

	if( ! empty( $layout['sidebar_class'] ) && 'primary' == enlightenment_current_sidebar_name() ) {
		$args['class'] .= ' ' . $layout['sidebar_class'];
	}

	return $args;
}
add_filter( 'enlightenment_sidebar_class_args', 'enlightenment_set_layout_sidebar_class' );
