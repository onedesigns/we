<?php

function enlightenment_site_title_logo( $site_title ) {
	$logo = enlightenment_logo_image();

	if( ! empty( $logo ) && apply_filters( 'enlightenment_site_title_logo', true ) ) {
		if( apply_filters( 'enlightenment_hide_site_title_text', false ) ) {
			$site_title = sprintf( '%1$s <span class="site-title-text hidden">%2$s</span>', $logo, $site_title );
		} else {
			$site_title = sprintf( '%1$s <span class="site-title-text">%2$s</span>', $logo, $site_title );
		}
	}
	return $site_title;
}
add_filter( 'enlightenment_site_title_format', 'enlightenment_site_title_logo' );

function enlightenment_site_title_logo_theme_option( $option ) {
	$logo = enlightenment_theme_option( 'logo' );

	if( is_array( $logo ) && isset( $logo['insert_site_title'] ) ) {
		return $logo['insert_site_title'];
	}

	return $option;
}
add_filter( 'enlightenment_site_title_logo', 'enlightenment_site_title_logo_theme_option' );

function enlightenment_hide_site_title_text_theme_option( $option ) {
	$logo = enlightenment_theme_option( 'logo' );

	if( is_array( $logo ) && isset( $logo['hide_text'] ) ) {
		return $logo['hide_text'];
	}

	return $option;
}
add_filter( 'enlightenment_hide_site_title_text', 'enlightenment_hide_site_title_text_theme_option' );

function enlightenment_logo_image_wrap_home_link( $logo ) {
	return sprintf( '<a href="%s" rel="home">%s</a>', home_url( '/' ), $logo );
}
