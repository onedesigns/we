<?php

add_filter( 'current_theme_supports-enlightenment-infinite-scroll', 'enlightenment_filter_current_theme_supports', 10, 3 );

function enlightenment_call_infinite_scroll_script( $deps ) {
	$deps[] = 'infinitescroll';
	return $deps;
}
add_filter( 'enlightenment_call_js', 'enlightenment_call_infinite_scroll_script' );
