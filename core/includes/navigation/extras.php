<?php

function enlightenment_nav_menu_args( $args ) {
	if( '' != $args['theme_location'] ) {
		$args['container_class'] = sprintf( 'menu-%s-container', $args['theme_location'] );
		$args['walker']          = new Enlightenment_Walker_Nav_Menu;
	}

	return $args;
}
add_filter( 'enlightenment_wp_nav_menu_args', 'enlightenment_nav_menu_args', 20 );

function enlightenment_blog_title( $output ) {
	if( is_home() ) {
		$output = apply_filters( 'enlightenment_blog_title', __( 'From the Blog', 'enlightenment' ) );
	}

	return $output;
}
add_filter( 'get_the_archive_title', 'enlightenment_blog_title' );

function enlightenment_blog_description( $output ) {
	if( is_home() ) {
		$output = apply_filters( 'enlightenment_blog_description', '' );
	}

	return $output;
}
add_filter( 'get_the_archive_description', 'enlightenment_blog_description' );
