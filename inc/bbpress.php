<?php
/**
 * bbPress Compatibility Functions
 *
 * @package Enlightenment_Framework
 * @subpackage We
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

if( ! function_exists( 'bbpress' ) ) {
	return;
}

remove_action( 'init', 'jetpack_bbpress_compat', 11 );

function we_bbp_layout_hooks() {
	if( bbp_is_forum_archive() || bbp_is_topic_archive() ) {
		remove_action( 'enlightenment_page_header', 'enlightenment_nav_menu' );
	} elseif( bbp_is_single_forum() ) {
		remove_action( 'enlightenment_entry_header', 'we_entry_utility' );
	}
}
add_action( 'wp', 'we_bbp_layout_hooks' );

function we_bbp_filter_single_topic_description_args( $args ) {
	$args['before'] = enlightenment_open_tag( 'div', 'stats topic-stats' );
	$args['after']  = enlightenment_close_tag( 'div' );

	return $args;
}
add_filter( 'bbp_after_get_single_topic_description_parse_args', 'we_bbp_filter_single_topic_description_args' );

function we_bbp_filter_single_topic_description( $output, $args ) {
	// Validate topic_id
	$topic_id = bbp_get_topic_id( $args['topic_id'] );

	// Unhook the 'view all' query var adder
	remove_filter( 'bbp_get_topic_permalink', 'bbp_add_view_all' );

	$voice_count = sprintf( '<span class="bbp-topic-voice-count">%s</span>', bbp_get_topic_voice_count() );
	$reply_count = sprintf( '<span class="bbp-topic-reply-count">%s</span>', ( bbp_show_lead_topic() ? bbp_get_topic_reply_count() : bbp_get_topic_post_count() ) );

	$output = sprintf( '%1$s%2$s%3$s%4$s', $args['before'], $voice_count, $reply_count, $args['after'] );

	// Add the 'view all' filter back
	add_filter( 'bbp_get_topic_permalink', 'bbp_add_view_all' );

	return $output;
}
add_filter( 'bbp_get_single_topic_description', 'we_bbp_filter_single_topic_description', 10, 2 );

function we_bbp_filter_user_subscribe_link_args( $args ) {
	$args['before'] = '';

	return $args;
}
add_filter( 'bbp_after_get_user_subscribe_link_parse_args', 'we_bbp_filter_user_subscribe_link_args' );

function we_bbp_filter_topic_tag_list_args( $args ) {
	$args['before'] = sprintf( '<div class="bbp-topic-tags"><h3 class="bbp-topic-tags-title">%s</h3> ', esc_html__( 'Tagged:', 'we' ) );
	$args['after']  = '</div>';
	$args['sep']    = ' ';

	return $args;
}
add_filter( 'bbp_after_get_topic_tag_list_parse_args', 'we_bbp_filter_topic_tag_list_args' );

function we_bbp_filter_list_forums_args( $args ) {
	$args['show_topic_count'] = false;
	$args['show_reply_count'] = false;

	return $args;
}
add_filter( 'we_bbp_list_forums_args', 'we_bbp_filter_list_forums_args' );

function we_bbp_format_forum_topic_count( $output ) {
	if( bbp_is_forum_archive() && doing_action( 'enlightenment_entry_header' ) ) {
		return $output;
	}

	$output = sprintf( _n( '%s Topic', '%s Topics', $output, 'we' ), sprintf( '<strong class="number">%s</strong>', $output ) );

	return $output;
}
add_filter( 'bbp_get_forum_topic_count', 'we_bbp_format_forum_topic_count' );

function we_bbp_add_format_forum_topic_count() {
	add_filter( 'bbp_get_forum_topic_count', 'we_bbp_format_forum_topic_count' );
}
add_action( 'bbp_theme_after_forum_sub_forums', 'we_bbp_add_format_forum_topic_count' );

function we_bbp_remove_format_forum_topic_count() {
	remove_filter( 'bbp_get_forum_topic_count', 'we_bbp_format_forum_topic_count' );
}
add_action( 'bbp_theme_before_forum_sub_forums', 'we_bbp_remove_format_forum_topic_count' );

function we_bbp_format_topic_voice_count( $output ) {
	if( bbp_is_forum_archive() && doing_action( 'enlightenment_entry_header' ) ) {
		return $output;
	}

	$output = sprintf( _n( '%s Voice', '%s Voices', $output, 'we' ), sprintf( '<strong class="number">%s</strong>', $output ) );

	return $output;
}
add_filter( 'bbp_get_topic_voice_count', 'we_bbp_format_topic_voice_count' );

function we_bbp_format_reply_count( $output ) {
	if( bbp_is_forum_archive() && doing_action( 'enlightenment_entry_header' ) ) {
		return $output;
	}


	$output = sprintf( _n( '%s Reply', '%s Replies', $output, 'we' ), sprintf( '<strong class="number">%s</strong>', $output ) );

	return $output;
}
add_filter( 'bbp_get_forum_reply_count', 'we_bbp_format_reply_count' );
add_filter( 'bbp_get_forum_post_count', 'we_bbp_format_reply_count' );
add_filter( 'bbp_get_topic_reply_count', 'we_bbp_format_reply_count' );
add_filter( 'bbp_get_topic_post_count', 'we_bbp_format_reply_count' );

function we_bbp_add_format_forum_reply_count() {
	add_filter( 'bbp_get_forum_reply_count', 'we_bbp_format_reply_count' );
	add_filter( 'bbp_get_forum_post_count', 'we_bbp_format_reply_count' );
}
add_action( 'bbp_theme_after_forum_sub_forums', 'we_bbp_add_format_forum_reply_count' );

function we_bbp_remove_format_forum_reply_count() {
	remove_filter( 'bbp_get_forum_reply_count', 'we_bbp_format_reply_count' );
	remove_filter( 'bbp_get_forum_post_count', 'we_bbp_format_reply_count' );
}
add_action( 'bbp_theme_before_forum_sub_forums', 'we_bbp_remove_format_forum_reply_count' );

function we_bbp_filter_topic_author_link_args( $args ) {
	if( ! doing_action( 'bbp_before_get_author_link_parse_args' ) && ! doing_action( 'bbp_after_get_author_link_parse_args' ) ) {
		$args['type'] = 'name';
	}

	return $args;
}
//add_filter( 'bbp_after_get_topic_author_link_parse_args', 'we_bbp_filter_topic_author_link_args' );

function we_bbp_filter_author_link_args( $args ) {
	$args['size'] = 48;

	return $args;
}
add_filter( 'bbp_after_get_author_link_parse_args', 'we_bbp_filter_author_link_args' );

function we_bbp_filter_forum_freshness_topic_meta( $output, $args ) {
	$output = str_replace(
		enlightenment_open_tag( $args['container'], $args['container_class'] ),
		enlightenment_open_tag( $args['container'], $args['container_class'] ) . we_bbp_topic_meta( array( 'echo' => false ) ),
		$output
	);

	return $output;
}
add_filter( 'we_bbp_forum_freshness', 'we_bbp_filter_forum_freshness_topic_meta', 10, 2 );

function we_bbp_filter_single_forum_description( $output ) {
	if( ! doing_action( 'bp_template_content' ) ) {
		return $output;
	}

	$output  = enlightenment_open_tag( 'div', 'stats group-forum-stats' );

	$output .= enlightenment_open_tag( 'span', 'bbp-forum-topic-count' );
	$output .= bbp_get_forum_topic_count();
	$output .= enlightenment_close_tag( 'span' );

	$output .= enlightenment_open_tag( 'span', 'bbp-forum-reply-count' );
	$output .= bbp_get_forum_reply_count();
	$output .= enlightenment_close_tag( 'span' );

	$output .= enlightenment_close_tag( 'div' );

	return $output;
}
add_filter( 'bbp_get_single_forum_description', 'we_bbp_filter_single_forum_description' );
