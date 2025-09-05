<?php

function enlightenment_open_container() {
	echo enlightenment_open_tag( 'div', 'container' );
}

function enlightenment_open_container_fluid() {
	echo enlightenment_open_tag( 'div', 'container-fluid' );
}

function enlightenment_close_container() {
	echo enlightenment_close_tag();
}

function enlightenment_open_row() {
	echo enlightenment_open_tag( 'div', 'row' );
}

function enlightenment_bootstrap_breakpoints() {
	$breakpoints = array(
		'smartphone-portrait'  => __( 'Smartphone Portrait', 'enlightenment' ),
		'smartphone-landscape' => __( 'Smartphone Landscape', 'enlightenment' ),
		'tablet-portrait'      => __( 'Tablet Portrait', 'enlightenment' ),
		'tablet-landscape'     => __( 'Tablet Landscape', 'enlightenment' ),
		'desktop-laptop'       => __( 'Desktops &amp; Laptops', 'enlightenment' ),
	);

	return apply_filters( 'enlightenment_bootstrap_breakpoints', $breakpoints );
}

function enlightenment_bootstrap_breakpoint_prefixes() {
	$prefixes = array(
		'smartphone-portrait'  => '',
		'smartphone-landscape' => '-sm',
		'tablet-portrait'      => '-md',
		'tablet-landscape'     => '-lg',
		'desktop-laptop'       => '-xl',
	);

	return apply_filters( 'enlightenment_bootstrap_breakpoint_prefixes', $prefixes );
}

function enlightenment_bootstra_get_breakpoint_prefix( $breakpoint ) {
	$prefixes = enlightenment_bootstrap_breakpoint_prefixes();

	if( array_key_exists( $breakpoint, $prefixes ) ) {
		return $prefixes[ $breakpoint ];
	}

	return false;
}
