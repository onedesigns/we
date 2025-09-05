<?php

function enlightenment_post_class( $classes, $class, $post_id ) {
	global $enlightenment_post_counter;

	$post_class = apply_filters( "enlightenment_post_class-count-{$enlightenment_post_counter}", '' );

	if( ! empty( $post_class ) ) {
		$classes[] = $post_class;
	}

	return $classes;
}
add_filter( 'post_class', 'enlightenment_post_class', 10, 3 );

function enlightenment_excerpt_more($more) {
	return ' &#8230;';
}
add_filter( 'excerpt_more', 'enlightenment_excerpt_more' );

function enlightenment_more_link_text( $args ) {
	$args['more_link_text'] = __( 'Keep reading &rarr;', 'enlightenment' );
	return $args;
}
add_filter( 'enlightenment_post_content_args', 'enlightenment_more_link_text', 10, 2 );

function enlightenment_content_link_pages( $content ) {
	return $content . "\n" . wp_link_pages( array( 'echo' => false ) );
}

add_filter( 'the_author_description', 'wpautop' );
