<?php

function enlightenment_logo_image_src() {
	$logo    = enlightenment_theme_option( 'logo' );
	$logo_id = is_array( $logo ) && isset( $logo['image'] ) ? $logo['image'] : false;

	if( false === $logo_id ) {
		$logo = false;
	} else {
		if( is_numeric( $logo_id ) ) {
			$logo = wp_get_attachment_image_src( $logo_id, 'enlightenment-logo' );
			$logo = $logo[0];
		} else {
			$logo = $logo;
		}
	}

	return esc_url( apply_filters( 'enlightenment_logo_image_src', $logo[0] ) );
}

function enlightenment_logo_image( $args = null ) {
	$defaults = array(
		'class' => 'site-logo',
		'alt'   => get_bloginfo( 'name' ),
	);
	$defaults = apply_filters( 'enlightenment_logo_image_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	$logo    = enlightenment_theme_option( 'logo' );
	$logo_id = is_array( $logo ) && isset( $logo['image'] ) ? $logo['image'] : false;

	if( false === $logo_id && current_theme_supports( 'enlightenment-logo', 'default-image' ) ) {
		$logo = '<img' . enlightenment_class( $args['class'] ) . ( empty( $args['alt'] ) ? '' : 'alt="' . esc_attr( $args['alt'] ) . '"' ) . ' src="' . esc_url( current_theme_supports( 'enlightenment-logo', 'default-image' ) ) . '" />';
	} elseif( false == $logo_id ) {
		$logo = '';
	} else {
		if( is_numeric( $logo_id ) ) {
			$logo = wp_get_attachment_image( $logo_id, 'enlightenment-logo', false, $args );
		} else {
			$logo = '<img' . enlightenment_class( $args['class'] ) . ( empty( $args['alt'] ) ? '' : 'alt="' . esc_attr( $args['alt'] ) . '"' ) . ' src="' . esc_url( $logo_id ) . '" />';
		}
	}

	return apply_filters( 'enlightenment_logo_image', $logo );
}
