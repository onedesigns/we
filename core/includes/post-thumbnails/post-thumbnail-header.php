<?php

function enlightenment_post_header_image( $url ) {
	if( is_singular() && has_post_thumbnail() ) {
		$url = wp_get_attachment_image_src( get_post_thumbnail_id(), 'full' );
		$url = $url[0];
	}
	
	return $url;
}
add_filter( 'theme_mod_header_image', 'enlightenment_post_header_image' );
