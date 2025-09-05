<?php

function enlightenment_bbp_the_forum() {
	if( bbp_is_forum_archive() ) {
		bbp_the_forum();
	}
}

function enlightenment_bbp_template_include_theme_supports( $template ) {
	bbpress()->theme_compat->bbpress_template = $template;

	return $template;
}
add_filter( 'bbp_template_include_theme_supports', 'enlightenment_bbp_template_include_theme_supports' );

function enlightenment_bbp_global_stats( $args = null ) {
	$defaults = array(
		'container'       => 'div',
		'container_class' => 'stats bbp-global-stats',
		'echo'            => true,
	);
	$defaults = apply_filters( 'enlightenment_bbp_global_stats_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	$stats = bbp_get_statistics();

	$output  = enlightenment_open_tag( $args['container'], $args['container_class'] );

	$output .= enlightenment_open_tag( 'span', 'bbp-forums-count' );
	$output .= sprintf( __( '%s Forums', 'enlightenment' ), sprintf( '<strong class="number">%s</strong>',esc_html( $stats['forum_count'] ) ) );
	$output .= enlightenment_close_tag( 'span' );

	$output .= enlightenment_open_tag( 'span', 'bbp-topics-count' );
	$output .= sprintf( __( '%s Topics', 'enlightenment' ), sprintf( '<strong class="number">%s</strong>', esc_html( $stats['topic_count'] ) ) );
	$output .= enlightenment_close_tag( 'span' );

	$output .= enlightenment_close_tag( $args['container'] );

	$output  = apply_filters( 'enlightenment_bbp_global_stats', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}

function enlightenment_bbp_single_topic_description() {
	if( post_password_required() ) {
		return;
	}

	bbp_single_topic_description();
}

function enlightenment_bbp_topic_user_actions( $args = null ) {
	$defaults = array(
		'container'            => 'nav',
		'container_class'      => 'user-actions',
		'echo'                 => true,
	);
	$defaults = apply_filters( 'enlightenment_bbp_topic_user_actions_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	$output  = enlightenment_open_tag( $args['container'], $args['container_class'] );

	$output .= bbp_get_topic_subscription_link();
	$output .= bbp_get_user_favorites_link();

	$output .= enlightenment_close_tag( $args['container'] );

	$output  = apply_filters( 'enlightenment_bbp_topic_user_actions', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}

function enlightenment_bbp_nav( $args = null ) {
	$defaults = array(
		'container'            => 'nav',
		'container_class'      => 'secondary-navigation',
		'container_id'         => 'bbp-nav',
		'container_extra_atts' => ' role="navigation"',
		'echo'                 => true,
	);
	$defaults = apply_filters( 'enlightenment_bbp_nav_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	$output  = enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_class'], $args['container_extra_atts'] );

	$output .= enlightenment_open_tag( 'ul', 'menu nav' );

	$output .= enlightenment_open_tag( 'li', 'menu-item nav-item' . ( bbp_is_forum_archive() ? ' current-menu-item active' : '' ) );
	$output .= sprintf( '<a class="nav-link" href="%1$s">%2$s</a>', bbp_get_forums_url(), __( 'Forums', 'enlightenment' ) );
	$output .= enlightenment_close_tag( 'li' );

	$output .= enlightenment_open_tag( 'li', 'menu-item nav-item' . ( bbp_is_topic_archive() ? ' current-menu-item active' : '' ) );
	$output .= sprintf( '<a class="nav-link" href="%1$s">%2$s</a>', bbp_get_topics_url(), __( 'Reccent Topics', 'enlightenment' ) );
	$output .= enlightenment_close_tag( 'li' );

	if( is_user_logged_in() ) {
		if( bbp_is_favorites_active() ) {
			$output .= enlightenment_open_tag( 'li', 'menu-item nav-item' . ( bbp_is_favorites() ? ' current-menu-item active' : '' ) );
			$output .= sprintf( '<a class="nav-link" href="%1$s">%2$s</a>', bbp_get_favorites_permalink( get_current_user_id() ), __( 'Favorite Topics', 'enlightenment' ) );
			$output .= enlightenment_close_tag( 'li' );
		}

		if( bbp_is_subscriptions_active() ) {
			$output .= enlightenment_open_tag( 'li', 'menu-item nav-item' . ( bbp_is_subscriptions() ? ' current-menu-item active' : '' ) );
			$output .= sprintf( '<a class="nav-link" href="%1$s">%2$s</a>', bbp_get_subscriptions_permalink( get_current_user_id() ), __( 'Followed Topics', 'enlightenment' ) );
			$output .= enlightenment_close_tag( 'li' );
		}
	}

	foreach( array_keys( bbp_get_views() ) as $view ) {
		$output .= enlightenment_open_tag( 'li', 'menu-item nav-item' . ( ( bbp_is_single_view() && ( bbp_get_view_id( $view ) == bbp_get_view_id() ) ) ? ' current-menu-item active' : '' ) );
		$output .= sprintf( '<a class="nav-link bbp-view-title" href="%1$s">%2$s</a>', bbp_get_view_url( $view ), bbp_get_view_title( $view ) );
		$output .= enlightenment_close_tag( 'li' );
	}

	$output .= enlightenment_close_tag( 'ul' );

	$output .= enlightenment_close_tag( $args['container'] );

	$output  = apply_filters( 'enlightenment_bbp_nav', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}

function enlightenment_bbp_forums_loop() {
	if( post_password_required() ) {
		return;
	}

	if( bbp_has_forums() ) {
		bbp_get_template_part( 'loop', 'forums' );
	}
}

function enlightenment_bbp_topics_loop() {
	if( bbp_is_forum_category() ) {
		return;
	}

	if ( post_password_required() ) {
		bbp_get_template_part( 'form', 'protected' );
	} elseif( bbp_has_topics() ) {
		bbp_get_template_part( 'pagination', 'topics' );
		bbp_get_template_part( 'loop', 'topics' );
		bbp_get_template_part( 'pagination', 'topics' );
	} else {
		bbp_get_template_part( 'feedback', 'no-topics' );
	}
}

function enlightenment_bbp_replies_loop() {
	if( post_password_required() ) {
		bbp_get_template_part( 'form', 'protected' );
	} else {
		if( bbp_show_lead_topic() ) {
			bbp_get_template_part( 'content', 'single-topic-lead' );
		}

		if( bbp_has_replies() ) {
			bbp_get_template_part( 'pagination', 'replies' );

			ob_start();
			bbp_get_template_part( 'loop',       'replies' );
			$output = ob_get_clean();

			$output = str_replace( '<li class="bbp-body">', '<li class="bbp-body"><ul class="bbp-replies-list">', $output );
			$output = str_replace( '</li><!-- .bbp-body -->', '</ul></li><!-- .bbp-body -->', $output );

			if( ! bbp_thread_replies() ) {
				$output = str_replace( '<div id="post-', '<li><div id="post-', $output );
				$output = str_replace( '</div><!-- .reply -->', '</div><!-- .reply --></li>', $output );
			}

			echo $output;

			bbp_get_template_part( 'pagination', 'replies' );
		}
	}
}

function enlightenment_bbp_topic_tag_list() {
	if( post_password_required() ) {
		return;
	}

	bbp_topic_tag_list();
}

function enlightenment_bbp_list_forums( $args = null ) {
	$defaults = array();
	$defaults = apply_filters( 'enlightenment_bbp_list_forums_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	do_action( 'bbp_theme_before_forum_sub_forums' );
	bbp_list_forums( $args );
	do_action( 'bbp_theme_after_forum_sub_forums' );
}

function enlightenment_bbp_forum_stats( $args = null ) {
	$defaults = array(
		'container'       => 'div',
		'container_class' => 'stats forum-stats',
		'echo'            => true,
	);
	$defaults = apply_filters( 'enlightenment_bbp_forum_stats_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	$output  = enlightenment_open_tag( $args['container'], $args['container_class'] );

	$output .= enlightenment_open_tag( 'span', 'bbp-forum-topic-count' );
	$output .= bbp_get_forum_topic_count();
	$output .= enlightenment_close_tag( 'span' );

	$output .= enlightenment_open_tag( 'span', 'bbp-forum-reply-count' );
	$output .= bbp_show_lead_topic() ? bbp_get_forum_reply_count() : bbp_get_forum_post_count();
	$output .= enlightenment_close_tag( 'span' );

	$output .= enlightenment_close_tag( $args['container'] );

	$output  = apply_filters( 'enlightenment_bbp_forum_stats', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}

function enlightenment_bbp_forum_freshness( $args = null ) {
	$defaults = array(
		'container'       => 'div',
		'container_class' => 'bbp-forum-freshness',
		'echo'            => true,
	);
	$defaults = apply_filters( 'enlightenment_bbp_forum_freshness_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	$output  = enlightenment_open_tag( $args['container'], $args['container_class'] );

	ob_start();
	do_action( 'bbp_theme_before_forum_freshness_link' );
	$output .= ob_get_clean();

	$output .= bbp_get_forum_freshness_link();

	ob_start();
	do_action( 'bbp_theme_after_forum_freshness_link' );
	$output .= ob_get_clean();

	$output .= enlightenment_bbp_topic_meta( array( 'echo' => false ) );

	$output .= enlightenment_close_tag( $args['container'] );

	$output  = apply_filters( 'enlightenment_bbp_forum_freshness', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}

function enlightenment_bbp_topic_meta( $args = null ) {
	$defaults = array(
		'container'       => 'p',
		'container_class' => 'bbp-topic-meta',
		'avatar_size'     => 48,
		'echo'            => true,
	);
	$defaults = apply_filters( 'enlightenment_bbp_topic_meta_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	$output  = enlightenment_open_tag( $args['container'], $args['container_class'] );

	ob_start();
	do_action( 'bbp_theme_before_topic_author' );
	$output .= ob_get_clean();

	$output .= sprintf( '<span class="bbp-topic-freshness-author">%s</span>', bbp_get_author_link( array(
		'post_id' => bbp_get_forum_last_active_id(),
		'size' => $args['avatar_size'],
	) ) );

	ob_start();
	do_action( 'bbp_theme_after_topic_author' );
	$output .= ob_get_clean();

	$output .= enlightenment_close_tag( $args['container'] );

	$output  = apply_filters( 'enlightenment_bbp_topic_meta', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}

function enlightenment_bbp_topic_form() {
	if( post_password_required() || bbp_is_forum_category() ) {
		return;
	}

	bbp_get_template_part( 'form', 'topic');
}

function enlightenment_bbp_reply_form() {
	if( post_password_required() ) {
		return;
	}

	bbp_get_template_part( 'form', 'reply' );
}
