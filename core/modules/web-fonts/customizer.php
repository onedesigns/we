<?php
/**
 * Customizer functions for Web Fonts.
 *
 * @package Enlightenment_Framework
 */

function enlightenment_safe_fonts() {
	$safe_fonts = array();

	remove_filter( 'enlightenment_available_fonts', 'enlightenment_add_web_fonts_to_available_fonts' );

	foreach( enlightenment_available_fonts() as $font => $args ) {
		$safe_fonts[ $font ] = sprintf( '%1$s, %2$s', $args['family'], $args['category'] );
	}

	add_filter( 'enlightenment_available_fonts', 'enlightenment_add_web_fonts_to_available_fonts' );
}

function enlightenment_web_fonts_customize_controls_args( $args ) {
	$args['web_fonts'] = array(
		'local'      => enlightenment_web_fonts(),
		'safe_fonts' => enlightenment_safe_fonts(),
		'ajaxerror'  => __( 'Your Google Developer API Key is invalid.', 'enlightenment' ),
	);

	return $args;
}
add_filter( 'enlightenment_customize_controls_args', 'enlightenment_web_fonts_customize_controls_args' );

function enlightenment_web_fonts_customize_preview_args( $args ) {
	$args['web_fonts'] = array(
		'local'      => enlightenment_web_fonts(),
		'subsets'    => get_theme_mod( 'subsets' ),
		'safe_fonts' => enlightenment_safe_fonts(),
		'selectors'  => enlightenment_custom_typography_selectors(),
		'ajaxerror'  => __( 'Your Google Developer API Key is invalid.', 'enlightenment' ),
	);

	return $args;
}
add_filter( 'enlightenment_customize_preview_args', 'enlightenment_web_fonts_customize_preview_args' );

function enlightenment_web_fonts_default_theme_mods( $mods ) {
	return array_merge( $mods, array(
		'google_api_key'    => 'AIzaSyAofphQv_rPBlXIvH5qrMWYcztWYE1PRgA',
		'subsets'           => array( 'latin' ),
		'filter_by_subsets' => true,
		'sort_fonts_by'     => 'popularity',
	) );
}
add_filter( 'enlightenment_default_theme_mods', 'enlightenment_web_fonts_default_theme_mods' );

function enlightenment_web_fonts_export_settings( $mods ) {
	$mods['web_fonts'] = enlightenment_web_fonts();

	return $mods;
}
add_filter( 'enlightenment_export_settings', 'enlightenment_web_fonts_export_settings' );

/**
 * Customizer settings, sections and controls.
 */
function enlightenment_web_fonts_customize_register( $wp_customize ) {
	$defaults = enlightenment_default_theme_mods();
	$cap      = 'edit_theme_options';
	$type     = 'theme_mod';

	$wp_customize->add_section( 'web_fonts', array(
		'title'          => __( 'Google Fonts', 'enlightenment' ),
		'priority'       => 100,
		'theme_supports' => 'enlightenment-web-fonts',
	) );

	$wp_customize->add_setting( 'subsets', array(
		'type'              => $type,
		'capability'        => $cap,
		'default'           => $defaults['subsets'],
		'transport'         => 'postMessage',
		'sanitize_callback' => 'enlightenment_sanitize_multiple_checkboxes',
	) );
	$wp_customize->add_control( new Enlightenment_Customize_Multiple_Checkboxes_Control( $wp_customize, 'subsets', array(
		'section'         => 'web_fonts',
		'label'           => __( 'Subsets', 'enlightenment' ),
		'description'     => __( 'Select your font subsets.', 'enlightenment' ),
		'choices'         => array(
			'latin'        => __( 'Latin', 'enlightenment' ),
			'latin-ext'    => __( 'Latin Extended', 'enlightenment' ),
			'greek'        => __( 'Greek', 'enlightenment' ),
			'greek-ext'    => __( 'Greek Extended', 'enlightenment' ),
			'cyrillic'     => __( 'Cyrillic', 'enlightenment' ),
			'cyrillic-ext' => __( 'Cyrillic Extended', 'enlightenment' ),
			'devangari'    => __( 'Devangari', 'enlightenment' ),
			'khmer'        => __( 'Khmer', 'enlightenment' ),
			'telugu'       => __( 'Telugu', 'enlightenment' ),
			'vietnamese'   => __( 'Vietnamese', 'enlightenment' ),
		),
	) ) );

	$wp_customize->add_setting( 'google_api_key', array(
		'type'              => $type,
		'capability'        => $cap,
		'default'           => $defaults['google_api_key'],
		'transport'         => 'postMessage',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'google_api_key', array(
		'section'         => 'web_fonts',
		'label'           => __( 'Google Developer API Key', 'enlightenment' ),
	) );

	$wp_customize->add_setting( 'filter_by_subsets', array(
		'type'              => $type,
		'capability'        => $cap,
		'default'           => $defaults['filter_by_subsets'],
		'transport'         => 'postMessage',
		'sanitize_callback' => 'enlightenment_sanitize_checkbox',
	) );
	$wp_customize->add_control( 'filter_by_subsets', array(
		'type'            => 'checkbox',
		'section'         => 'web_fonts',
		'label'           => __( 'Filter by Subsets', 'enlightenment' ),
		'description'     => __( 'Only display fonts with my selected subsets', 'enlightenment' ),
	) );

	$wp_customize->add_setting( 'sort_fonts_by', array(
		'type'              => $type,
		'capability'        => $cap,
		'default'           => $defaults['sort_fonts_by'],
		'transport'         => 'postMessage',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'sort_fonts_by', array(
		'type'       => 'select',
		'section'    => 'web_fonts',
		'label'      => __( 'Sort Fonts by', 'enlightenment' ),
		'choices'    => array(
			'popularity' => __( 'Popularity', 'enlightenment' ),
			'trending'   => __( 'Trending', 'enlightenment' ),
			'alpha'      => __( 'Alphabetical', 'enlightenment' ),
			'date'       => __( 'Date Added', 'enlightenment' ),
			'style'      => __( 'Most Styles', 'enlightenment' ),
		),
	) );

	$wp_customize->add_setting( 'web_fonts', array(
		'type'              => $type,
		'capability'        => $cap,
		'transport'         => 'postMessage',
		'sanitize_callback' => 'enlightenment_sanitize_web_fonts',
	) );
	$wp_customize->add_control( new Enlightenment_Customize_Web_Fonts_Control( $wp_customize, 'web_fonts', array(
		'section'         => 'web_fonts',
		'label'           => __( 'Fonts in Google Directory', 'enlightenment' ),
		'description'     => __( 'Fonts selected here will become available in typography controls.', 'enlightenment' ),
	) ) );
}
add_action( 'customize_register', 'enlightenment_web_fonts_customize_register' );

function enlightenment_sanitize_web_fonts( $input ) {
	foreach( $input as $font => $atts ) {
		$atts['category'] = sanitize_text_field( $atts['category'] );
		$atts['family']   = sanitize_text_field( $atts['family'] );

		foreach( $atts['subsets'] as $key => $subset ) {
			$atts['subsets'][ $key ] = sanitize_text_field( $subset );
		}

		foreach( $atts['variants'] as $key => $variant ) {
			$atts['variants'][ $key ] = sanitize_text_field( $variant );
		}
	}

	return $input;
}
