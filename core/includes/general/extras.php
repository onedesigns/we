<?php

function enlightenment_register_sidebars_args( $args = null ) {
	$defaults = array(
		'before_widget' => '<aside id="%1$s" class="widget %2$s">' . "\n",
		'after_widget'  => '</aside>' . "\n",
		'before_title'  => '<h3 class="widget-title">',
		'after_title'   => '</h3>' . "\n",
	);
	$defaults = apply_filters( 'enlightenment_register_sidebars_args', $defaults );
	$args     = wp_parse_args( $args, $defaults );

	return $args;
}

function enlightenment_site_title_home_link( $title ) {
	$defaults = array(
		'container_class'      => '',
		'container_id'         => '',
		'container_extra_atts' => array( 'href' => home_url( '/' ), 'rel' => 'home' ),
	);
	$args = apply_filters( 'enlightenment_site_title_home_link_args', $defaults );

	$output  = enlightenment_open_tag( 'a',  $args['container_class'], $args['container_id'], $args['container_extra_atts'] );
	$output .= $title;
	$output .= enlightenment_close_tag( 'a' );

	return $output;
}
add_filter( 'enlightenment_site_title_format', 'enlightenment_site_title_home_link', 30 );
