<?php

function enlightenment_bootstrap_theme_support_args() {
	$defaults = array(
		'load_styles'       => true,
		'load_scripts'      => true,
		'navbar-position'   => 'static-top',
		'navbar-background' => 'default',
	);

	$args = get_theme_support( 'enlightenment-bootstrap' );
	$args = is_array( $args ) ? array_shift( $args ) : array();
	$args = wp_parse_args( $args, $defaults );

	global $_wp_theme_features;

	if( ! is_array( $_wp_theme_features['enlightenment-bootstrap'] ) ) {
		$_wp_theme_features['enlightenment-bootstrap'] = array();
	}

	$_wp_theme_features['enlightenment-bootstrap'][0] = $args;
}
add_action( 'after_setup_theme', 'enlightenment_bootstrap_theme_support_args', 999 );

function enlightenment_enqueue_bootstrap_script() {
	if( ! current_theme_supports( 'enlightenment-bootstrap', 'load_scripts' ) ) {
		return;
	}

	wp_enqueue_script( 'bootstrap' );
}
add_action( 'wp_enqueue_scripts', 'enlightenment_enqueue_bootstrap_script' );

function enlightenment_add_header_container() {
	$theme_support = get_theme_support( 'enlightenment-bootstrap' );
	$header_class  = enlightenment_site_header_class( array( 'echo' => false ) );

	if( false !== strpos( $header_class, 'navbar-static' ) || false !== strpos( $header_class, 'navbar-fixed' ) ) {
		add_action( 'enlightenment_site_header', 'enlightenment_open_container', 1 );
		add_action( 'enlightenment_site_header', 'enlightenment_close_container', 999 );
	}
}
add_action( 'init', 'enlightenment_add_header_container' );

function enlightenment_add_page_header_container() {
	if( has_action( 'enlightenment_page_header' ) ) {
		add_action( 'enlightenment_page_header', 'enlightenment_open_container',  9 );
		add_action( 'enlightenment_page_header', 'enlightenment_close_container', 11 );
	}
}
add_action( 'enlightenment_before_page_header', 'enlightenment_add_page_header_container', 999 );

remove_action( 'enlightenment_comment_header', 'enlightenment_comment_author_avatar', 10, 2 );

add_action( 'enlightenment_before_comment_header', 'enlightenment_comment_author_avatar', 8, 2 );

function enlightenment_open_media_body_tag() {
	echo enlightenment_open_tag( 'div', 'media-body' );
}
add_action( 'enlightenment_before_comment_header', 'enlightenment_open_media_body_tag' );

// add_action( 'enlightenment_after_comment', 'enlightenment_close_container' );
