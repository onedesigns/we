<?php

function enlightenment_add_web_fonts_to_available_fonts( $fonts ) {
	return array_merge( $fonts, enlightenment_web_fonts() );
}
add_filter( 'enlightenment_available_fonts', 'enlightenment_add_web_fonts_to_available_fonts' );

function enlightenment_theme_options_web_fonts( $fonts ) {
	$option = enlightenment_theme_option( 'web_fonts' );

	if( is_array( $option ) ) {
		$fonts = array_merge( $fonts, $option );
	}

	return $fonts;
}
add_filter( 'enlightenment_web_fonts', 'enlightenment_theme_options_web_fonts' );

function enlightenment_theme_support_fonts( $available_fonts ) {
	$theme_support = get_theme_support( 'enlightenment-web-fonts' );
	$theme_support = array_shift( $theme_support );

	$extra_fonts = $theme_support['extra_fonts'];

	if( ! is_array( $extra_fonts ) ) {
		return $available_fonts;
	}

	return wp_parse_args( $extra_fonts, $available_fonts );
}
add_filter( 'enlightenment_web_fonts', 'enlightenment_theme_support_fonts' );

add_filter( 'current_theme_supports-enlightenment-web-fonts', 'enlightenment_filter_current_theme_supports', 10, 3 );

function enlightenment_web_fonts_theme_options_args( $args ) {
	$subsets = enlightenment_theme_option( 'subsets' );

	if( ! empty( $subsets ) ) {
		$args['subsets'] = $subsets;
	}

	$google_api_key = enlightenment_theme_option( 'google_api_key' );

	if( ! empty( $google_api_key ) || '' === $google_api_key ) {
		$args['google_api_key'] = esc_attr( $google_api_key );
	}

	$filter_by_subsets = enlightenment_theme_option( 'filter_by_subsets' );

	if( ! empty( $filter_by_subsets ) || false === $filter_by_subsets ) {
		$args['filter_by_subsets'] = $filter_by_subsets;
	}

	$live_preview_fonts = enlightenment_theme_option( 'live_preview_fonts' );

	if( ! empty( $live_preview_fonts ) || false === $live_preview_fonts ) {
		$args['live_preview_fonts'] = $live_preview_fonts;
	}

	$sort_fonts_by = enlightenment_theme_option( 'sort_fonts_by' );

	if( ! empty( $sort_fonts_by ) ) {
		$args['sort_fonts_by'] = $sort_fonts_by;
	}

	return $args;
}
add_filter( 'enlightenment_web_fonts_theme_support_args', 'enlightenment_web_fonts_theme_options_args' );

function enlightenment_web_fonts_theme_stylesheet_deps( $deps ) {
	$fonts = enlightenment_fonts_to_load();

	if( ! empty( $fonts ) ) {
		$deps[] = 'enlightenment-web-fonts';
	}

	return $deps;
}
add_filter( 'enlightenment_theme_stylesheet_deps', 'enlightenment_web_fonts_theme_stylesheet_deps' );

function enlightenment_default_subsets( $option ) {
	if( empty( $option ) ) {
		$option = apply_filters( 'enlightenment_default_subsets', current_theme_supports( 'enlightenment-web-fonts', 'subsets' ) );
	}

	return $option;
}
add_filter( 'enlightenment_theme_option-subsets', 'enlightenment_default_subsets' );
