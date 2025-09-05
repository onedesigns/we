<?php

function enlightenment_web_fonts_theme_support_args() {
	$defaults = array(
		'variants'           => array( '400', 'italic', '700' ),
		'subsets'            => array( 'latin' ),
		'google_api_key'     => '',
		'filter_by_subsets'  => true,
		'live_preview_fonts' => false,
		'sort_fonts_by'      => 'popularity',
		'extra_fonts'        => array(),
		'theme_defaults'     => array(),
	);

	$args = get_theme_support( 'enlightenment-web-fonts' );
	$args = is_array( $args ) ? array_shift( $args ) : array();
	$args = wp_parse_args( $args, $defaults );
	$args = apply_filters( 'enlightenment_web_fonts_theme_support_args', $args );

	global $_wp_theme_features;
	if( ! is_array( $_wp_theme_features['enlightenment-web-fonts'] ) ) {
		$_wp_theme_features['enlightenment-web-fonts'] = array();
	}

	$_wp_theme_features['enlightenment-web-fonts'][0] = $args;
}
add_action( 'after_setup_theme', 'enlightenment_web_fonts_theme_support_args', 999 );

function enlightenment_web_fonts_theme_defaults() {
	$theme_support = get_theme_support( 'enlightenment-web-fonts' );
	$theme_support = array_shift( $theme_support );

	$fonts = $theme_support['theme_defaults'];

	foreach( $fonts as $key => $value ) {
		if( is_int( $key ) ) {
			enlightenment_enqueue_font( $value );
		} else {
			enlightenment_enqueue_font( $key, $value );
		}
	}
}
add_action( 'enlightenment_enqueue_fonts', 'enlightenment_web_fonts_theme_defaults' );

function enlightenment_register_web_fonts_style() {
	$fonts = enlightenment_fonts_to_load();

	if( ! empty( $fonts ) ) {
		wp_register_style( 'enlightenment-web-fonts', enlightenment_web_fonts_style(), false, null );
	}
}
add_action( 'init', 'enlightenment_register_web_fonts_style' );
