<?php

add_action( 'enlightenment_before_entry', 'enlightenment_bbp_the_forum', 1 );

function enlightenment_bbp_layout_hooks() {
	if( ! is_bbpress() ) {
		return;
	}

	if( bbp_is_forum_archive() ) {
		remove_action( 'enlightenment_page_content', 'enlightenment_the_loop' );
		// remove_action( 'enlightenment_entry_header', 'enlightenment_entry_title' );
		/*remove_action( 'enlightenment_entry_header', 'enlightenment_entry_meta' );
		remove_action( 'enlightenment_entry_content', 'enlightenment_post_excerpt' );
		remove_action( 'enlightenment_entry_footer', 'enlightenment_entry_meta' );*/

		add_action( 'enlightenment_page_header', 'enlightenment_bbp_global_stats' );
		add_action( 'enlightenment_page_header', 'enlightenment_bbp_nav' );

		add_action( 'enlightenment_page_content', 'enlightenment_bbp_forums_loop' );

		/*add_action( 'enlightenment_before_entries_list', 'enlightenment_bbp_body_container', 3 );

		add_action( 'enlightenment_entry_header', 'enlightenment_post_content' );
		add_action( 'enlightenment_entry_header', 'enlightenment_bbp_list_forums' );
		add_action( 'enlightenment_entry_header', 'bbp_forum_row_actions' );

		add_action( 'enlightenment_entry_footer', 'enlightenment_bbp_forum_stats' );
		add_action( 'enlightenment_entry_footer', 'enlightenment_bbp_forum_freshness' );

		add_action( 'enlightenment_after_entries_list', 'enlightenment_close_container', 992 );*/
	} elseif( bbp_is_single_forum() ) {
		remove_action( 'enlightenment_entry_header', 'enlightenment_entry_meta' );
		remove_action( 'enlightenment_entry_content', 'enlightenment_post_content' );

		add_action( 'enlightenment_entry_header', 'enlightenment_bbp_forum_stats' );
		add_action( 'enlightenment_entry_header', 'bbp_forum_subscription_link' );
		add_action( 'enlightenment_entry_header', 'enlightenment_bbp_nav' );

		add_action( 'enlightenment_entry_content', 'enlightenment_bbp_forums_loop' );
		add_action( 'enlightenment_entry_content', 'enlightenment_bbp_topics_loop' );

		add_action( 'enlightenment_after_entry_footer', 'enlightenment_bbp_topic_form' );
	} elseif( bbp_is_topic_archive() ) {
		remove_action( 'enlightenment_page_content', 'enlightenment_the_loop' );

		add_action( 'enlightenment_page_header', 'enlightenment_bbp_global_stats' );
		add_action( 'enlightenment_page_header', 'enlightenment_bbp_nav' );

		add_action( 'enlightenment_page_content', 'enlightenment_bbp_topics_loop' );
	} elseif( bbp_is_single_topic() ) {
		remove_action( 'enlightenment_entry_header', 'enlightenment_entry_meta' );

		remove_action( 'enlightenment_entry_content', 'enlightenment_post_content' );

		add_action( 'enlightenment_entry_header', 'enlightenment_bbp_single_topic_description' );
		add_action( 'enlightenment_entry_header', 'enlightenment_bbp_topic_user_actions' );

		add_action( 'enlightenment_entry_content', 'enlightenment_bbp_replies_loop' );

		add_action( 'enlightenment_entry_footer', 'enlightenment_bbp_topic_tag_list' );

		add_action( 'enlightenment_after_entry_footer', 'enlightenment_bbp_reply_form' );
	}
}
add_action( 'wp', 'enlightenment_bbp_layout_hooks', 12 );
