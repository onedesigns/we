<?php

function enightenment_clear_entry_hooks() {
	if( ! is_singular() ) {
		remove_all_actions( 'enlightenment_entry_header',         10 );
		remove_all_actions( 'enlightenment_after_entry_header',   10 );
		remove_all_actions( 'enlightenment_before_entry_content', 10 );
		remove_all_actions( 'enlightenment_entry_content',        10 );
		remove_all_actions( 'enlightenment_after_entry_content',  10 );
		remove_all_actions( 'enlightenment_before_entry_footer',  10 );
		remove_all_actions( 'enlightenment_entry_footer',         10 );
	}
}

function enlightenment_custom_loop( $args = null ) {
	$defaults = array(
		'container'            => '',
		'container_class'      => '',
		'container_id'         => '',
		'container_extra_atts' => '',
		'query_name'           => null,
		'query_args'           => null,
		'entry_tag'            => 'article',
		'entry_class'          => '',
		'entry_id'             => '',
		'entry_extra_atts'     => '',
		'default_post_class'   => false,
		'header_tag'           => 'header',
		'header_class'         => 'entry-header',
		'echo'                 => true,
	);
	$defaults = apply_filters( 'enlightenment_custom_loop_args', $defaults );
	$args     = wp_parse_args( $args, $defaults );

	if( empty( $args['query_name'] ) ) {
		_doing_it_wrong( __FUNCTION__, 'The \'query_name\' argument is required.', '' );
		return;
	}

	if( empty( $args['query_args'] ) ) {
		return;
	}

	$query = new WP_Query( $args['query_args'] );

	if( ! $args['echo'] ) {
		ob_start();
	}
	global $enlightenment_custom_query_name;
	$enlightenment_custom_query_name = $args['query_name'];

	do_action( 'enlightenment_before_custom_loop', $args['query_name'] );

	if( $query->have_posts() ) {
		global $enlightenment_custom_post_counter;
		$enlightenment_custom_post_counter = 0;

		do_action( 'enlightenment_custom_before_entries_list' );

		echo enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'], $args['container_extra_atts'] );

		while( $query->have_posts() ) {
			$query->the_post();

			$enlightenment_custom_post_counter++;

			$count = $enlightenment_custom_post_counter;

			$post_class = ( $args['default_post_class'] ? implode( ' ', get_post_class() ) . ' ' : '' ) . $args['container_class'];
			$post_class = apply_filters( 'enlightenment_custom_post_class', $post_class );
			$post_class = apply_filters( 'enlightenment_custom_post_class-count-' . $count, $post_class );

			$post_id = apply_filters( 'enlightenment_custom_post_id', $args['container_id'] );
			$post_id = apply_filters( 'enlightenment_custom_post_id-count-' . $count, $post_id );

			$post_extra_atts = apply_filters( 'enlightenment_custom_post_extra_atts', $args['container_extra_atts'] );
			$post_extra_atts = apply_filters( 'enlightenment_custom_post_extra_atts-count-' . $count, $post_extra_atts );

			do_action( 'enlightenment_custom_before_entry' );

			echo enlightenment_open_tag( $args['entry_tag'], $post_class, $post_id, $post_extra_atts );

			do_action( 'enlightenment_custom_before_entry_header' );
			if( has_action( 'enlightenment_custom_entry_header' ) ) {
				echo enlightenment_open_tag( $args['header_tag'], $args['header_class'] );
				do_action( 'enlightenment_custom_entry_header' );
				echo enlightenment_close_tag( $args['header_tag'] );
			}
			do_action( 'enlightenment_custom_after_entry_header' );

			do_action( 'enlightenment_custom_before_entry_content' );
			do_action( 'enlightenment_custom_entry_content', '(more&hellip;)' );
			do_action( 'enlightenment_custom_after_entry_content' );

			do_action( 'enlightenment_custom_before_entry_footer' );
			do_action( 'enlightenment_custom_entry_footer' );
			do_action( 'enlightenment_custom_after_entry_footer' );

			echo enlightenment_close_tag( $args['entry_tag'] );

			do_action( 'enlightenment_custom_after_entry' );
		}

		echo enlightenment_close_tag( $args['container'] );

		do_action( 'enlightenment_custom_after_entries_list' );

		wp_reset_postdata();

		unset( $GLOBALS['enlightenment_custom_post_counter'] );
	} else {
		do_action( 'enlightenment_custom_no_entries' );
	}

	do_action( 'enlightenment_after_custom_loop', $args['query_name'] );

	unset( $GLOBALS['enlightenment_custom_query_name'] );

	if( ! $args['echo'] ) {
		$output = ob_get_clean();
		return $output;
	}
}

function enlightenment_remove_custom_loop_hooks() {
	remove_all_actions( 'enlightenment_custom_before_entries_list' );
	remove_all_actions( 'enlightenment_custom_before_entry' );
	remove_all_actions( 'enlightenment_custom_before_entry_header' );
	remove_all_actions( 'enlightenment_custom_entry_header' );
	remove_all_actions( 'enlightenment_custom_after_entry_header' );
	remove_all_actions( 'enlightenment_custom_before_entry_content' );
	remove_all_actions( 'enlightenment_custom_entry_content' );
	remove_all_actions( 'enlightenment_custom_after_entry_content' );
	remove_all_actions( 'enlightenment_custom_after_entry' );
	remove_all_actions( 'enlightenment_custom_after_entries_list' );
	remove_all_actions( 'enlightenment_custom_no_entries' );
	remove_all_actions( 'enlightenment_custom_before_entry_footer' );
	remove_all_actions( 'enlightenment_custom_entry_footer' );
	remove_all_actions( 'enlightenment_custom_after_entry_footer' );
}
add_action( 'enlightenment_after_custom_loop', 'enlightenment_remove_custom_loop_hooks', 999 );

/**
 * Returns true if a blog has more than 1 category.
 *
 * @return bool
**/
function enlightenment_categorized_blog() {
	if ( false === ( $all_the_cool_cats = get_transient( 'enlightenment_categories' ) ) ) {
		// Create an array of all the categories that are attached to posts.
		$all_the_cool_cats = get_categories( array(
			'fields'     => 'ids',
			'hide_empty' => 1,
			// We only need to know if there is more than one category.
			'number'     => 2,
		) );

		// Count the number of categories that are attached to the posts.
		$all_the_cool_cats = count( $all_the_cool_cats );

		set_transient( 'enlightenment_categories', $all_the_cool_cats );
	}

	if ( $all_the_cool_cats > 1 ) {
		// This blog has more than 1 category so _s_categorized_blog should return true.
		return true;
	} else {
		// This blog has only 1 category so _s_categorized_blog should return false.
		return false;
	}
}

/**
 * Flush out the transients used in enlightenment_categorized_blog.
**/
function enlightenment_category_transient_flusher() {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	// Like, beat it. Dig?
	delete_transient( 'enlightenment_categories' );
}
add_action( 'edit_category', 'enlightenment_category_transient_flusher' );
add_action( 'save_post',     'enlightenment_category_transient_flusher' );

function enlightenment_content_clearfix( $content ) {
	return $content . "\n" . enlightenment_clearfix( array( 'echo' => false ) );
}

function enlightenment_strip_hashtag_link( $more_link ) {
	$more_link = preg_replace( '|#more-[0-9]+|', '', $more_link );
	return $more_link;
}
