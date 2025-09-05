<?php

function enlightenment_bbp_open_content_container() {
	echo enlightenment_open_tag( 'div', 'col-lg-9' );
}

function enlightenment_bbp_open_sidebar_container() {
	echo enlightenment_open_tag( 'div', 'col-lg-3 stickit' );
}

function enlightenment_bbp_bootstrap_topic_user_actions_args( $args ) {
	$args['container_class'] .= ' btn-group';

	return $args;
}
add_filter( 'enlightenment_bbp_topic_user_actions_args', 'enlightenment_bbp_bootstrap_topic_user_actions_args' );

function enlightenment_bbp_bootstrap_topic_user_actions( $output, $args ) {
	if( ! is_user_logged_in() ) {
		return $output;
	}

	if( ! bbp_is_single_forum() && ! bbp_is_single_topic() ) {
		return $output;
	}

	$output  = enlightenment_open_tag( $args['container'], $args['container_class'] );

	$output .= bbp_get_topic_subscription_link();

	$output .= sprintf( '<button type="button" class="btn btn-secondary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><span class="sr-only">%s</span></button>', __( 'Toggle Dropdown', 'enlightenment' ) );
	$output .= enlightenment_open_tag( 'div', 'dropdown-menu' );
	$output .= bbp_get_user_favorites_link();
	$output .= enlightenment_close_tag( 'div' );

	$output .= enlightenment_close_tag( $args['container'] );

	return $output;
}
add_filter( 'enlightenment_bbp_topic_user_actions', 'enlightenment_bbp_bootstrap_topic_user_actions', 10, 2 );

function enlightenment_bbp_bootstrap_user_subscribe_link( $output ) {
	if( ! bbp_is_single_forum() && ! bbp_is_single_topic() ) {
		return $output;
	}

	// $output = str_replace( 'class="subscription-toggle"', 'class="subscription-toggle btn btn-secondary"', $output );
	$output = str_replace( 'id="subscription-toggle"', 'id="subscription-toggle" class="btn btn-secondary"', $output );

	if( doing_action( 'bp_template_content' ) && ! bbp_is_single_forum() ) {
		$output = enlightenment_open_tag( 'nav' ,'group-topic-actions btn-group' ) . $output;
	}

	return $output;
}
add_filter( 'bbp_get_user_subscribe_link', 'enlightenment_bbp_bootstrap_user_subscribe_link' );

function enlightenment_bbp_bootstrap_user_favorites_link( $output ) {
	if( ! bbp_is_single_forum() && ! bbp_is_single_topic() ) {
		return $output;
	}

	// $output = str_replace( 'class="favorite-toggle"', 'class="favorite-toggle btn btn-secondary"', $output );
	$output = str_replace( 'id="favorite-toggle"', 'id="favorite-toggle" class="dropdown-item"', $output );

	if( doing_action( 'bp_template_content' ) ) {
		$link = $output;

		$output  = sprintf( '<button type="button" class="btn btn-secondary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><span class="sr-only">%s</span></button>', __( 'Toggle Dropdown', 'enlightenment' ) );
		$output .= enlightenment_open_tag( 'div', 'dropdown-menu' );
		$output .= $link;
		$output .= enlightenment_close_tag( 'div' );

		$output .= enlightenment_close_tag( 'nav' );
	}

	return $output;
}
add_filter( 'bbp_get_user_favorites_link', 'enlightenment_bbp_bootstrap_user_favorites_link' );
