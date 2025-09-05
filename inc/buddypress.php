<?php
/**
 * BuddyPress Compatibility Functions
 *
 * @package Enlightenment_Framework
 * @subpackage We
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

if( ! function_exists( 'buddypress' ) ) {
	return;
}

function we_bp_cover_image_settings( $settings = array() ) {
	$settings['width']        = 1920;
	$settings['height']       = 1080;
	$settings['callback']     = 'we_bp_cover_image';
	$settings['theme_handle'] = enlightenment_bp_get_css_handle();

	return $settings;
}
add_filter( 'bp_before_xprofile_cover_image_settings_parse_args', 'we_bp_cover_image_settings' );
add_filter( 'bp_before_groups_cover_image_settings_parse_args', 'we_bp_cover_image_settings' );

function we_bp_cover_image( $args = null ) {
	if ( empty( $args ) || ! isset( $args['cover_image'] ) || empty( $args['cover_image'] ) ) {
		return;
	}

	return sprintf( ".background-parallax {\n\tbackground-image: url(%s);\n}", esc_url( $args['cover_image'] ) );
}

function we_bp_filter_archive_layouts( $layouts ) {
	$layouts['activity']       = array(
		'smartphone-portrait'  => 'full-width',
		'smartphone-landscape' => 'inherit',
		'tablet-portrait'      => 'inherit',
		'tablet-landscape'     => 'sidebar-content-sidebar',
		'desktop-laptop'       => 'inherit',
	);

	$layouts['user-activity']  = array(
		'smartphone-portrait'  => 'full-width',
		'smartphone-landscape' => 'inherit',
		'tablet-portrait'      => 'inherit',
		'tablet-landscape'     => 'sidebar-content-sidebar',
		'desktop-laptop'       => 'inherit',
	);

	return $layouts;
}
add_filter( 'enlightenment_archive_layouts', 'we_bp_filter_archive_layouts', 12 );

function we_bp_bootstrap_layout_hooks() {
	if( ! is_buddypress() ) {
		return;
	}

	if( is_singular() ) {
		add_action( 'enlightenment_before_page_content', 'enlightenment_open_container', 4 );
		add_action( 'enlightenment_before_page_content', 'enlightenment_open_row', 6 );
	}

	add_action( 'enlightenment_page_content', 'enlightenment_bootstrap_open_page_content_container', 9 );
	add_action( 'enlightenment_page_content', 'enlightenment_bootstrap_close_page_content_container', 11 );

	add_action( 'enlightenment_after_page_content', 'get_sidebar' );
	add_action( 'enlightenment_after_page_content', 'we_sidebar_alt' );

	if( is_singular() ) {
		add_action( 'enlightenment_after_page_content', 'enlightenment_close_container', 14 ); //row
		add_action( 'enlightenment_after_page_content', 'enlightenment_close_container', 16 ); //container
	}
}
add_action( 'wp', 'we_bp_bootstrap_layout_hooks' );

function we_bp_sidebar() {
	get_sidebar( 'buddypress' );
}

function we_member_sidebar() {
	get_sidebar( 'member' );
}

function we_activity_delete_link_icon( $output ) {
	$output = str_replace( 'rel="nofollow">', 'rel="nofollow"><i class="fa fa-trash"></i> ', $output );

	return $output;
}
add_filter( 'bp_get_activity_delete_link', 'we_activity_delete_link_icon' );

function we_bp_follow_button_feed_icon( $button ) {
	if( false === strpos( $button['link_class'], 'unfollow' ) ) {
		$button['link_text'] = '<i class="fa fa-rss"></i> ' . $button['link_text'];
	}

	return $button;
}
add_filter( 'bp_follow_get_add_follow_button', 'we_bp_follow_button_feed_icon' );

function we_bp_core_set_avatar_constants() {
	define( 'BP_AVATAR_THUMB_WIDTH', 64 );
	define( 'BP_AVATAR_THUMB_HEIGHT', 64 );
	define( 'BP_AVATAR_FULL_WIDTH', 247 );
	define( 'BP_AVATAR_FULL_HEIGHT', 247 );
}
add_action( 'bp_init', 'we_bp_core_set_avatar_constants', 2 );

function we_bp_scripts() {
	wp_enqueue_script( 'we-bp-js', get_template_directory_uri() . '/js/buddypress.new.js', array( 'bp-enlightenment-js' ), null, true );
}
add_action( 'bp_enqueue_scripts', 'we_bp_scripts' );

function we_bp_add_action_custom_header_to_page_header() {
	if( ! is_buddypress() ) {
		return;
	}

	add_action( 'enlightenment_page_header', 'we_add_custom_header_to_page_header', 1 );
}
add_action( 'enlightenment_before_page_header', 'we_bp_add_action_custom_header_to_page_header', 999 );

function we_bp_template_hooks() {
	if( ! is_buddypress() ) {
		return;
	}

	remove_action( 'enlightenment_page_header', 'we_yoast_breadcrumb' );
	remove_action( 'enlightenment_page_header', 'enlightenment_nav_menu' );

	if( bp_is_user() ) {
		add_action( 'enlightenment_page_header', 'we_social_profiles' );

		if( bp_is_user_activity() ) {
			// add_action( 'enlightenment_after_page_content', 'we_member_sidebar' );
		}
	}

	// add_action( 'enlightenment_after_page_content', 'we_bp_sidebar' );
}
add_action( 'wp', 'we_bp_template_hooks' );

function we_bp_filter_meta_labels( $translated_text, $text, $domain ) {
	if( $domain != 'buddypress' ) {
		return $translated_text;
	}

	if( $text == 'Favorite' ) {
		$translated_text = sprintf( '<i class="fa fa-heart"></i> %s', $translated_text );
	} elseif( $text == 'Remove Favorite' ) {
		if( 'esc_attr_e' !== debug_backtrace()[3]['function'] ) {
			$translated_text = sprintf( '<i class="fa fa-heart-o"></i> %s', $translated_text );
		}
	} elseif( $text == 'Comment %s' ) {
		$translated_text = sprintf( '<i class="fa fa-comment"></i> %s', $translated_text );
	} elseif( $text == 'View Conversation' ) {
		if( 'esc_attr_e' !== debug_backtrace()[3]['function'] ) {
			$translated_text = sprintf( '<i class="fa fa-comment"></i> %s', $translated_text );
		}
	} elseif( $text == 'Spam' ) {
		$translated_text = sprintf( '<i class="fa fa-shield"></i> %s', $translated_text );
	}

	return $translated_text;
}
add_filter( 'gettext', 'we_bp_filter_meta_labels', 10, 3 );

function we_bp_reorder_user_activity_nav_positions() {
	buddypress()->members->nav->edit_nav( array(
		'position' => 30,
		'name'     => str_replace( esc_html__( 'Media', 'buddypress-media' ), __( 'Photos', 'we' ), buddypress()->members->nav->get('media')['name'] ),
	), 'media' );

	buddypress()->members->nav->edit_nav( array(
		'position' => 40,
	), 'friends' );

	buddypress()->members->nav->edit_nav( array(
		'position' => 50,
	), 'following' );

	buddypress()->members->nav->edit_nav( array(
		'position' => 60,
	), 'followers' );

	buddypress()->members->nav->edit_nav( array(
		'position' => 70,
	), 'groups' );

	buddypress()->members->nav->edit_nav( array(
		'position' => 80,
	), 'forums' );

	buddypress()->members->nav->edit_nav( array(
		'position' => 90,
	), 'blogs' );

	buddypress()->members->nav->edit_nav( array(
		'position' => 100,
	), 'notifications' );

	buddypress()->members->nav->edit_nav( array(
		'position' => 110,
	), 'messages' );

	buddypress()->members->nav->edit_nav( array(
		'position' => 120,
	), 'settings' );
}
add_action( 'bp_actions','we_bp_reorder_user_activity_nav_positions', 12 );

function we_bp_filter_follow_following_nav_position( $position ) {
	return 50;
}
add_filter( 'bp_follow_following_nav_position', 'we_bp_filter_follow_following_nav_position' );

function we_bp_filter_follow_followers_nav_position( $position ) {
	return 60;
}
add_filter( 'bp_follow_followers_nav_position', 'we_bp_filter_follow_followers_nav_position' );

function we_bp_filter_url_scraper_args( $args ) {
	$args['loading'] = '<i class="fa fa-spinner fa-pulse"></i>';

	return $args;
}
add_filter( 'bp_url_scraper_args', 'we_bp_filter_url_scraper_args' );

function we_bp_filter_activity_share_link_args( $args ) {
	$args['link_text'] = sprintf( '<i class="fa fa-share"></i> %s', $args['link_text'] );

	return $args;
}
add_filter( 'bp_activity_share_link_args', 'we_bp_filter_activity_share_link_args' );

function we_bp_strip_rtmedia_empty_activity_text( $content ) {
	$content = str_replace( '<div class="rtmedia-activity-text">&nbsp;</div>', '', $content );

	return $content;
}
add_filter( 'bp_get_activity_content_body', 'we_bp_strip_rtmedia_empty_activity_text', 0 );

//add_action('bp_activity_entry_meta', 'bp_update_activitiy_visibility_selectbox',10);

function we_bp_open_activity_meta_dropdown() {
	global $wp_filter;

	if( ! empty( $wp_filter['bp_activity_entry_meta'][10] ) ) {
		echo enlightenment_open_tag( 'div', 'more-activity-meta dropdown' );

		echo enlightenment_open_tag( 'a', 'dropdown-toggle', '', array(
			'href'          => '#',
			'data-toggle'   => 'dropdown',
			'aria-haspopup' => 'true',
			'aria-expanded' => 'false',
		) );
		echo '<i class="fa fa-angle-down"></i>';
		echo enlightenment_close_tag( 'a' );

		echo enlightenment_open_tag( 'div', 'dropdown-menu' );
	}
}
add_action( 'bp_activity_entry_meta', 'we_bp_open_activity_meta_dropdown', 9 );

function we_bp_close_activity_meta_dropdown() {
	global $wp_filter;

	if( ! empty( $wp_filter['bp_activity_entry_meta'][10] ) ) {
		enlightenment_close_container();
		enlightenment_close_container();
	}
}
add_action( 'bp_activity_entry_meta', 'we_bp_close_activity_meta_dropdown', 11 );

function we_bp_filter_rtmedia_like_button( $output ) {
	if( doing_filter( 'rtmedia_like_label_text' ) && ! doing_action( 'rtmedia_pre_action_like' ) ) {
		return $output;
	}

	$rtmimodel = new RTMediaInteractionModel();
	$user_id   = bp_loggedin_user_id();

	if( doing_filter( 'rtmedia_like_label_text' ) ) {
		global $rtmedia_query;
		$media_id = $rtmedia_query->action_query->id;
	} else {
		$media_id = rtmedia_id();
	}

	if( $rtmimodel->check( $user_id, $media_id, 'like' ) ) {
		$results = $rtmimodel->get_row( $user_id, $media_id, 'like' );
		$row     = $results[0];

		if ( 1 === intval( $row->value ) ) {
			$icon = '<i class="fa fa-heart-o"></i>';
		} else {
			$icon = '<i class="fa fa-heart"></i>';
		}
	} else {
		$like_media = get_user_meta( $user_id, 'rtmedia_liked_media', true );

		if ( strpos( ',' . $like_media . ',', ',' . $media_id . ',' ) === false ) {
			$icon = '<i class="fa fa-heart"></i>';
		} else {
			$icon = '<i class="fa fa-heart-o"></i>';
		}
	}

	//$output = $icon . ' ' . $output;
	//$output = str_replace( '<span>', $icon . ' <span>', $output );
	if( doing_filter( 'rtmedia_like_label_text' ) ) {
		return $icon . ' ' . $output;
	}

	return str_replace( '<span>', '<span>' . $icon . ' ', $output );
}
add_filter( 'rtmedia_like_button_filter', 'we_bp_filter_rtmedia_like_button' );
add_filter( 'rtmedia_like_label_text', 'we_bp_filter_rtmedia_like_button' );

function we_add_activity_spam_button() {
	bp_button( array(
		'block_self' => false,
		'component'  => 'activity',
		'id'         => 'activity_make_spam_' . bp_get_activity_id(),
		'link_class' => 'bp-secondary-action spam-activity confirm button item-button',
		'link_href'  => wp_nonce_url( bp_get_root_domain() . '/' . bp_get_activity_slug() . '/spam/' . bp_get_activity_id() . '/', 'bp_activity_akismet_spam_' . bp_get_activity_id() ),
		'link_text'  => __( 'Spam', 'buddypress' ),
		'wrapper'    => false,
	) );
}
add_action( 'bp_activity_entry_meta', 'we_add_activity_spam_button' );

function we_add_activity_comment_spam_button() {
	bp_button(
		array(
			'block_self' => false,
			'component'  => 'activity',
			'id'         => 'activity_make_spam_' . bp_get_activity_comment_id(),
			'link_class' => 'bp-secondary-action spam-activity-comment confirm',
			'link_href'  => wp_nonce_url( bp_get_root_domain() . '/' . bp_get_activity_slug() . '/spam/' . bp_get_activity_comment_id() . '/?cid=' . bp_get_activity_comment_id(), 'bp_activity_akismet_spam_' . bp_get_activity_comment_id() ),
			'link_text'  => __( 'Spam', 'buddypress' ),
			'wrapper'    => false,
		)
	);
}
add_action( 'bp_activity_comment_options', 'we_add_activity_comment_spam_button' );

function we_filter_bp_activity_recurse_comments_end_ul( $output ) {
	global $activities_template;

	$count = count($activities_template->activity->children);

	if( 2 < $count ) {
		$output = sprintf( '<li class="show-all"><a href="#">%s</a></li></ul>', sprintf( __( 'Show %d more comments', 'we' ), intval( $count - 2 ) ) );
	}

	return $output;
}
//add_filter( 'bp_activity_recurse_comments_end_ul', 'we_filter_bp_activity_recurse_comments_end_ul' );

function we_bp_custom_profile_edit_fields_visibility_ob_start() {
	ob_start();
}
add_action( 'bp_custom_profile_edit_fields_pre_visibility', 'we_bp_custom_profile_edit_fields_visibility_ob_start', 999 );

function we_bp_custom_profile_edit_fields_visibility_ob_end_clean() {
	ob_end_clean();
}
add_action( 'bp_custom_profile_edit_fields', 'we_bp_custom_profile_edit_fields_visibility_ob_end_clean', 0 );

function we_bp_custom_profile_edit_fields_visibility() {
	$output = enlightenment_open_tag( 'div', 'field-visibility-settings', sprintf( 'field-visibility-settings-%s', bp_get_the_profile_field_id() ) );

	if( bp_current_user_can( 'bp_xprofile_change_field_visibility' ) ) {
		$radio = bp_profile_get_visibility_radio_buttons();
		$radio = str_replace( '<ul class="radio">', '', $radio );
		$radio = str_replace( '<li class="', '<span class="dropdown-item ', $radio );
		$radio = str_replace( '_public">', '_public"><i class="fa fa-globe"></i>', $radio );
		$radio = str_replace( '_adminsonly">', '_adminsonly"><i class="fa fa-eye"></i>', $radio );
		$radio = str_replace( '_loggedin">', '_loggedin"><i class="fa fa-user"></i>', $radio );
		$radio = str_replace( '_friends">', '_friends"><i class="fa fa-star"></i>', $radio );
		$radio = str_replace( '</li>', '</span>', $radio );
		$radio = str_replace( '</ul>', '', $radio );

		$menu  = enlightenment_open_tag( 'div', 'dropdown' );
		$menu .= enlightenment_open_tag( 'a', 'current-visibility-level dropdown-toggle', '', array(
			'href'          => '#',
			'data-toggle'   => 'dropdown',
			'aria-haspopup' => 'true',
			'aria-expanded' => 'false',
		) );
		$menu .= bp_get_the_profile_field_visibility_level_label();
		$menu .= enlightenment_close_tag( 'a' );
		$menu .= enlightenment_open_tag( 'div', 'dropdown-menu' );
		$menu .= sprintf( '<span class="dropdown-header">%s</span>', __( 'Who can see this field?', 'we' ) );
		$menu .= $radio;
		$menu .= enlightenment_close_tag( 'div' );
		$menu .= enlightenment_close_tag( 'div' );

		$output .= sprintf( __( 'This field can be seen by: %s', 'we' ), $menu );
	} else {
		$output .= sprintf( __( 'This field can be seen by: %s', 'we' ), '<span class="current-visibility-level">' . bp_get_the_profile_field_visibility_level_label() . '</span>' );
	}

	$output .= enlightenment_close_tag( 'div' );

	echo apply_filters( 'we_bp_custom_profile_edit_fields_visibility', $output );
}
add_action( 'bp_custom_profile_edit_fields', 'we_bp_custom_profile_edit_fields_visibility', 1 );

function we_bp_get_group_avatar( $avatar, $args ) {
	global $groups_template;

	$r = bp_parse_args( array(
		'type'   => 'full',
		'width'  => 247,
		'height' => 247,
	), $args );

	// Fetch the avatar from the folder.
	$avatar = bp_core_fetch_avatar( array(
		'item_id'    => $groups_template->group->id,
		'title'      => $groups_template->group->name,
		'avatar_dir' => 'group-avatars',
		'object'     => 'group',
		'type'       => $r['type'],
		'alt'        => $r['alt'],
		'css_id'     => $r['id'],
		'class'      => $r['class'],
		'width'      => $r['width'],
		'height'     => $r['height']
	) );

	// If No avatar found, provide some backwards compatibility.
	if ( empty( $avatar ) ) {
		$avatar = '<img src="' . esc_url( $groups_template->group->avatar_thumb ) . '" class="avatar" alt="' . esc_attr( $groups_template->group->name ) . '" />';
	}

	return $avatar;
}
add_filter( 'bp_get_group_avatar', 'we_bp_get_group_avatar', 10, 2 );

function we_bp_get_member_avatar( $avatar ) {
	if( bp_is_members_directory() || bp_is_user_friends() || bp_is_group_members() || bp_is_current_action( 'following' ) || bp_is_current_action( 'followers' ) ) {
		global $members_template;

		$fullname = !empty( $members_template->member->fullname ) ? $members_template->member->fullname : $members_template->member->display_name;

		$avatar = bp_core_fetch_avatar( array(
			'item_id' => $members_template->member->id,
			'type'    => 'full',
			'alt'     => sprintf( __( 'Profile picture of %s', 'we' ), $fullname ),
			'css_id'  => false,
			'class'   => 'avatar',
			'width'   => 96,
			'height'  => 96,
			'email'   => $members_template->member->user_email,
		) );
	}

	return $avatar;
}
add_filter( 'bp_get_member_avatar', 'we_bp_get_member_avatar' );
add_filter( 'bp_get_group_member_avatar_thumb', 'we_bp_get_member_avatar' );

function we_bp_filter_get_group_class( $classes ) {
	global $groups_template;

	if( ! bp_is_active( 'groups', 'cover_image' ) || bp_disable_group_cover_image_uploads() ) {
		return $classes;
	}

	$cover_image = bp_attachments_get_attachment( 'url', array(
		'object_dir' => 'groups',
		'item_id'    => $groups_template->group->id,
	) );

	if ( empty( $cover_image ) ) {
		return $classes;
	}

	$classes[] = 'group-has-cover';

	return $classes;
}
add_filter( 'bp_get_group_class', 'we_bp_filter_get_group_class' );

function we_bp_filter_get_member_class( $classes ) {
	global $members_template;

	if( ! bp_is_active( 'xprofile', 'cover_image' ) ) {
		return $classes;
	}

	$cover_image = bp_attachments_get_attachment( 'url', array(
		'object_dir' => 'members',
		'item_id'    => $members_template->member->id,
	) );

	if ( empty( $cover_image ) ) {
		return $classes;
	}

	$classes[] = 'member-has-cover';

	return $classes;
}
add_filter( 'bp_get_member_class', 'we_bp_filter_get_member_class' );

function we_bp_add_group_cover() {
	global $groups_template;

	if( ! bp_is_active( 'groups', 'cover_image' ) || bp_disable_group_cover_image_uploads() ) {
		return;
	}

	$cover_image = bp_attachments_get_attachment( 'url', array(
		'object_dir' => 'groups',
		'item_id'    => $groups_template->group->id,
	) );

	if ( empty( $cover_image ) ) {
		return;
	}

	printf( '<div class="cover-image" style="background-image: url(%s);"></div>', esc_url( $cover_image ) );
}
add_action( 'bp_directory_groups_item', 'we_bp_add_group_cover' );

function we_bp_add_member_cover() {
	global $members_template;

	if( ! bp_is_active( 'xprofile', 'cover_image' ) ) {
		return;
	}

	$cover_image = bp_attachments_get_attachment( 'url', array(
		'object_dir' => 'members',
		'item_id'    => $members_template->member->id,
	) );

	if ( empty( $cover_image ) ) {
		return;
	}

	printf( '<div class="cover-image" style="background-image: url(%s);"></div>', esc_url( $cover_image ) );
}
add_action( 'bp_directory_members_item', 'we_bp_add_member_cover' );
add_action( 'bp_group_members_list_item', 'we_bp_add_member_cover' );

add_action( 'bp_directory_members_actions', 'enlightenment_bp_follow_stats', 2 );

function we_bp_filter_get_group_type( $output ) {
	global $groups_template;

	if ( empty( $group ) ) {
		$group =& $groups_template->group;
	}

	if ( 'public' == $group->status ) {
		$type = __( 'Public', 'we' );
	} elseif ( 'hidden' == $group->status ) {
		$type = __( 'Hidden', 'we' );
	} elseif ( 'private' == $group->status ) {
		$type = __( 'Private', 'we' );
	} else {
		$type = ucwords( $group->status );
	}

	$output = sprintf( '<span class="group-visibility"><strong>%s</strong> %s</span>', $type, __( 'Group', 'we' ) );

	return $output;
}
add_filter( 'bp_get_group_type', 'we_bp_filter_get_group_type' );

function we_bp_filter_get_group_member_count( $output ) {
	global $groups_template;

	if ( isset( $groups_template->group->total_member_count ) ) {
		$count = (int) $groups_template->group->total_member_count;
	} else {
		$count = 0;
	}

	$output = sprintf( '<span class="group-members-count"><strong class="count">%s</strong> %s</span>', bp_core_number_format( $count ), _n( 'Member', 'Members', $count, 'we' ) );

	return $output;
}
add_filter( 'bp_get_group_member_count', 'we_bp_filter_get_group_member_count' );

function we_bp_filter_get_group_description_excerpt( $output, $group ) {
	if( bp_is_groups_directory() ) {
		$output = bp_get_group_description( $group );
	} else {
		$output = strip_tags( $output );
	}

	return $output;
}
add_filter( 'bp_get_group_description_excerpt', 'we_bp_filter_get_group_description_excerpt', 10, 2 );

function we_bp_filter_excerpt_append_text( $output ) {
	return '&#8230;';
}
add_filter( 'bp_excerpt_append_text', 'we_bp_filter_excerpt_append_text' );

function we_bp_group_members( $args = null ) {
	$defaults = array(
		'container'            => 'aside',
		'container_class'      => 'group-members-preview',
		'container_id'         => '',
		'echo'                 => true,
	);

	$defaults = apply_filters( 'we_bp_group_members_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	global $groups_template;

	if ( isset( $groups_template->group->total_member_count ) ) {
		$count = (int) $groups_template->group->total_member_count;
	} else {
		$count = 0;
	}

	if( ! $count ) {
		return;
	}

	if( is_user_logged_in() ) {
		$friend_ids = friends_get_friend_user_ids( bp_loggedin_user_id() );

		if( ! empty( $friend_ids ) ) {
		}

		$friends = groups_get_group_members( array(
			'user_id'    => bp_loggedin_user_id(),
			'group_id'   => $groups_template->group->id,
			'page'       => 1,
			'per_page'   => 6,
			'group_role' => array( 'member', 'mod', 'admin' ),
			'exclude'    => array( bp_loggedin_user_id() ),
		) );
		$friends = $friends['members'];

		/*$friend_ids = friends_get_friend_user_ids( $user_id );
		$friend_ids = implode( ',', wp_parse_id_list( $friend_ids ) );

		if ( ! empty( $friend_ids ) ) {
			$sql['where'][] = "u.{$this->uid_name} IN ({$friend_ids})";

		// If the user has no friends, the query should always
		// return no users.
		} else {
			$sql['where'][] = $this->no_results['where'];
		}*/

		$count = count( $friends );
	} else {
		$count = 0;
	}

	if( 6 == $count ) {
		$members = $friends;
	} elseif( $count && 6 > $count ) {
		$exclude = array( bp_loggedin_user_id() );

		foreach( $friends as $friend ) {
			$exclude[] = $friend->ID;
		}

		$members = groups_get_group_members( array(
			'group_id'   => $groups_template->group->id,
			'page'       => 1,
			'per_page'   => ( 6 - $count ),
			'group_role' => array( 'member', 'mod', 'admin' ),
			'exclude'    => $exclude,
		) );
		$members = array_merge( $friends, $members['members'] );
	} else {
		$exclude = is_user_logged_in() ? array( bp_loggedin_user_id() ) : false;

		$members = groups_get_group_members( array(
			'group_id'   => $groups_template->group->id,
			'page'       => 1,
			'per_page'   => 6,
			'group_role' => array( 'member', 'mod', 'admin' ),
			'exclude'    => $exclude,
		) );
		$members = $members['members'];
	}

	$output  = enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'] );

	$output .= enlightenment_open_tag( 'p' );
	if( $count ) {
		if( ! empty( $groups_template->group->is_member ) ) {
			$output .= sprintf( _n( 'You and one other friend have joined', 'You and %s other friends have joined', $count, 'we' ), $count );
		} else {
			$output .= sprintf( _n( 'One of your friends has joined', '%s of your friends have joined', $count, 'we' ), $count );
		}
	} elseif( is_user_logged_in() ) {
		if( bp_group_is_member() ) {
			$count = count( $members );

			if( $count ) {
				$output .= sprintf( _n( 'You and one other member have joined', 'You and %s other members have joined', $count, 'we' ), $count );
			} else {
				$output .= __( 'You have joined', 'we' );
			}
		} else {
			$output .= __( 'Be the first of your friends to join', 'we' );
		}
	} else {
		$count = count( $members );

		$output .= sprintf( _n( 'One member has joined', '%s members have joined', $count, 'we' ), $count );
	}
	$output .= enlightenment_close_tag( 'p' );

	$output .= enlightenment_open_tag( 'ul' );
	foreach( $members as $member ) {
		$output .= enlightenment_open_tag( 'li' );
		$output .= sprintf( '<a href="%s">%s</a>', bp_core_get_user_domain(
			$member->ID,
			$member->user_nicename,
			$member->user_login
		), bp_core_fetch_avatar( array(
			'item_id' => $member->ID,
			'type' => 'thumb',
			'email' => $member->user_email,
			'alt' => sprintf( __( 'Profile picture of %s', 'we' ), $member->display_name ),
		) ) );
		$output .= enlightenment_close_tag( 'li' );
	}
	$output .= enlightenment_close_tag( 'ul' );

	$output .= enlightenment_close_tag( $args['container'] );

	$output  = apply_filters( 'we_bp_group_members', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}
add_action( 'bp_directory_groups_item', 'we_bp_group_members' );

function we_bp_group_manage_members_admin_tabs( $args = null ) {
	$defaults = array(
		'container'            => 'ul',
		'container_class'      => 'nav nav-tabs',
		'container_id'         => '',
		'container_extra_atts' => array( 'role' => 'tablist' ),
		'tabs'                 => array(
			'members' => __( 'Members', 'we' ),
			'admins'  => __( 'Administrators', 'we' ),
			'mods'    => __( 'Moderators', 'we' ),
		),
		'echo'                 => true,
	);

	$defaults = apply_filters( 'we_bp_group_members_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	$output  = enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'], $args['container_extra_atts'] );

	foreach( $args['tabs'] as $id => $label ) {
		$output .= enlightenment_open_tag( 'li', 'nav-item' );
		$output .= sprintf(
			'<a class="nav-link%s" data-toggle="tab" href="#group-%s-list" role="tab">%s</a>',
			( 'members' == $id ? ' active' : '' ),
			$id,
			$label );
		$output .= enlightenment_close_tag( 'li' );
	}

	$output .= enlightenment_close_tag( $args['container'] );

	$output  = apply_filters( 'we_bp_group_manage_members_admin_tabs', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}
add_action( 'bp_before_group_manage_members_admin', 'we_bp_group_manage_members_admin_tabs' );

function we_bp_group_manage_members_admin_buffer() {
	ob_start();
}
add_action( 'bp_before_group_manage_members_admin', 'we_bp_group_manage_members_admin_buffer' );

function we_bp_group_manage_members_admin_panes() {
	$output = ob_get_clean();

	$output = str_replace( '<div aria', '<div class="tab-content" aria', $output );

	$output = str_replace( 'group-admins-list"', 'group-admins-list tab-pane" id="group-admins-list" role="tabpanel"', $output );
	$output = str_replace( 'group-mods-list"', 'group-mods-list tab-pane" id="group-mods-list" role="tabpanel"', $output );
	$output = str_replace( 'group-members-list"', 'group-members-list tab-pane active" id="group-members-list" role="tabpanel"', $output );

	$output = str_replace( 'class="section-header"', 'class="section-header bp-screen-reader-text"', $output );

	echo $output;
}
add_action( 'bp_after_group_manage_members_admin', 'we_bp_group_manage_members_admin_panes' );

function we_bp_group_manage_members_admin_item_buffer() {
	ob_start();
}
add_action( 'bp_group_manage_members_admin_item', 'we_bp_group_manage_members_admin_item_buffer', 999 );

function we_bp_bootstrap_group_manage_members_admin_actions() {
	$output = ob_get_clean();

	if( false !== strpos( $output, 'class="button' ) ) {
		$output  = str_replace( '<div class="action">', '<div class="action dropdown"><button class="btn btn-secondary dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">' . __( 'Manage', 'we' ) . '</button><div class="dropdown-menu">', $output );

		$output  = str_replace( 'class="button', 'class="button dropdown-item', $output );

		$output .= '</div>';
	}

	echo $output;
}
add_action( 'bp_group_manage_members_admin_actions', 'we_bp_bootstrap_group_manage_members_admin_actions', 999 );

function we_filter_bp_get_message_thread_avatar( $output ) {
	global $messages_template;

	$output = bp_core_fetch_avatar( array(
		'item_id' => $messages_template->thread->last_sender_id,
		'type' => 'thumb',
		'width' => 42,
		'height' => 42,
		'class' => 'avatar',
		'css_id' => false,
		'alt' => sprintf( __( 'Profile picture of %s', 'we' ), bp_core_get_user_displayname( $messages_template->thread->last_sender_id ) ),
	) );

	return $output;
}
add_filter( 'bp_get_message_thread_avatar', 'we_filter_bp_get_message_thread_avatar' );

function we_filter_bp_get_the_thread_message_sender_avatar_thumb( $output ) {
	global $thread_template;

	$output = bp_core_fetch_avatar( array(
		'item_id' => $thread_template->message->sender_id,
		'type' => 'thumb',
		'width' => 64,
		'height' => 64,
		'alt' => bp_core_get_user_displayname( $thread_template->message->sender_id ),
	) );

	return $output;
}
add_filter( 'bp_get_the_thread_message_sender_avatar_thumb', 'we_filter_bp_get_the_thread_message_sender_avatar_thumb' );

function we_filter_bp_get_blog_avatar( $output ) {
	global $blogs_template;

	if ( ! buddypress()->avatar->show_avatars ) {
		return false;
	}

	$author_displayname = bp_core_get_user_displayname( $blogs_template->blog->admin_user_id );

	$output = bp_core_fetch_avatar( array(
		'item_id' => $blogs_template->blog->admin_user_id,
		'title' => sprintf( __( 'Profile picture of site author %s', 'buddypress' ), esc_attr( $author_displayname ) ),
		'type' => 'full',
		'alt' => sprintf( __( 'Profile picture of site author %s', 'buddypress' ), esc_attr( $author_displayname ) ),
		'css_id' => false,
		'class' => 'avatar',
		'width' => 96,
		'height' => 96,
	) );

	$output = apply_filters( 'bp_get_blog_avatar_' . $blogs_template->blog->blog_id, $output );

	return $output;
}
add_filter( 'bp_get_blog_avatar', 'we_filter_bp_get_blog_avatar' );

function we_bp_filter_share_activity_args( $args ) {
	$args['loading']   = '<i class="fa fa-spinner fa-pulse"></i>';
	$args['formwidth'] = 550;

	return $args;
}
add_filter( 'bp_share_activity_args', 'we_bp_filter_share_activity_args' );

function we_bp_activity_embed_sharing_button() {
	if( ! bp_is_active( 'activity', 'embeds' ) ) {
		return;
	}

	$output = sprintf( '<a href="#" class="button embed bp-secondary-action" data-activity-id="%1$s"><i class="fa fa-code"></i> <span>%2$s</span></a></span>', bp_get_activity_id(), __( 'Embed', 'we' ) );

	echo apply_filters( 'we_bp_activity_embed_sharing_button', $output );
}
add_action( 'bp_activity_entry_meta', 'we_bp_activity_embed_sharing_button' );

function we_bp_ajax_embed_sharing_dialog() {
	// Fake a WP post so we can use get_post_embed_html().
	$post = new stdClass;
	$post->post_content = '';
	$post->post_title   = '';

	echo we_embed_sharing_dialog( array( 'post_id' => $post ) );
	die();
}
add_action( 'wp_ajax_we_bp_embed_sharing_dialog', 'we_bp_ajax_embed_sharing_dialog' );
add_action( 'wp_ajax_nopriv_we_bp_embed_sharing_dialog', 'we_bp_ajax_embed_sharing_dialog' );

function we_bp_filter_embed_url( $url ) {
	if( ! doing_action( 'wp_ajax_we_bp_embed_sharing_dialog' ) && ! doing_action( 'wp_ajax_nopriv_we_bp_embed_sharing_dialog' ) ) {
		return $url;
	}

	$item_id = $_POST['post_id'];

	//$url = bp_get_requested_url();
	// Get the activity details.
	$activity = new BP_Activity_Activity( $item_id );

	// Do not redirect at default.
	$url = bp_activity_get_permalink( $item_id );

	// Redirect based on the type of activity.
	if ( bp_is_active( 'groups' ) && $activity->component == buddypress()->groups->id ) {

		// Activity is a user update.
		if ( ! empty( $activity->user_id ) ) {
			$url = bp_core_get_user_domain( $activity->user_id, $activity->user_nicename, $activity->user_login ) . bp_get_activity_slug() . '/' . $activity->id . '/';

		// Activity is something else.
		} else {

			// Set redirect to group activity stream.
			if ( $group = groups_get_group( array( 'group_id' => $activity->item_id ) ) ) {
				$url = bp_get_group_permalink( $group ) . bp_get_activity_slug() . '/' . $activity->id . '/';
			}
		}

	// Set redirect to users' activity stream.
	} elseif ( ! empty( $activity->user_id ) ) {
		$url = bp_core_get_user_domain( $activity->user_id, $activity->user_nicename, $activity->user_login ) . bp_get_activity_slug() . '/' . $activity->id . '/';
	}

	// If set, add the original query string back onto the redirect URL.
	if ( ! empty( $_SERVER['QUERY_STRING'] ) ) {
		$query_frags = array();
		wp_parse_str( $_SERVER['QUERY_STRING'], $query_frags );
		$url = add_query_arg( urlencode_deep( $query_frags ), $url );
	}

	/**
	 * Filter the intended redirect url before the redirect occurs for the single activity item.
	 *
	 * @since 1.2.2
	 *
	 * @param array $value Array with url to redirect to and activity related to the redirect.
	 */
	$url = apply_filters_ref_array( 'bp_activity_permalink_redirect_url', array( $url, &$activity ) );

	// Remove querystring from bp_get_requested_url()
	if ( false !== strpos( $url, '?' ) ) {
		$url = substr( $url, 0, strpos( $url, '?' ) );
	}

	$url = trailingslashit( $url );

	// This is for the 'WordPress Embed' block
	// @see bp_activity_embed_comments_button()
	if ( 'the_permalink' !== current_filter() ) {
		$url = add_query_arg( 'embed', 'true', trailingslashit( $url ) );
	}

	return $url;
}
add_filter( 'the_permalink', 'we_bp_filter_embed_url' );
add_filter( 'post_embed_url', 'we_bp_filter_embed_url' );

function we_bp_filter_embed_html( $output ) {
	//buddypress()->activity->oembed;

	/*if ( false === isset( buddypress()->{$this->slug_endpoint}->embedurl_in_progress ) && ! $this->is_page() ) {
		return $retval;
	}*/
	if( ! doing_action( 'wp_ajax_we_bp_embed_sharing_dialog' ) && ! doing_action( 'wp_ajax_nopriv_we_bp_embed_sharing_dialog' ) ) {
		return $output;
	}

	//$url = $this->set_permalink();

	$item_id = $_POST['post_id'];

	// Change 'Embedded WordPress Post' to custom title.
	$title_pos = strpos( $output, 'title=' ) + 7;
	$title_end_pos = strpos( $output, '"', $title_pos );
	$output = substr_replace( $output, __( 'Embedded Activity Item', 'we' ), $title_pos, $title_end_pos - $title_pos );

	// Add 'max-width' CSS attribute to IFRAME.
	// This will make our oEmbeds responsive.
	if ( false === strpos( $output, 'style="max-width' ) ) {
		$output = str_replace( '<iframe', '<iframe style="max-width:100%"', $output );
	}

	// Remove default <blockquote>
	$output = substr( $output, strpos( $output, '</blockquote>' ) + 13 );

	// Set up new fallback HTML
	// @todo Maybe use KSES?
	$activity    = new BP_Activity_Activity( $item_id );
	$mentionname = bp_activity_do_mentions() ? ' (@' . bp_activity_get_user_mentionname( $activity->user_id ) . ')' : '';
	$date        = date_i18n( get_option( 'date_format' ), strtotime( $activity->date_recorded ) );

	// Make sure we can use some activity functions that depend on the loop.
	$GLOBALS['activities_template'] = new stdClass;
	$GLOBALS['activities_template']->activity = $activity;

	// 'wp-embedded-content' CSS class is necessary due to how the embed JS works.
	$blockquote = sprintf( '<blockquote class="wp-embedded-content bp-activity-item">%1$s%2$s %3$s</blockquote>',
		bp_activity_get_embed_excerpt( $activity->content ),
		'- ' . bp_core_get_user_displayname( $activity->user_id ) . $mentionname,
		'<a href="' . esc_url( bp_activity_get_permalink( $item_id ) ) . '">' . $date . '</a>'
	);

	// Clean up.
	unset( $GLOBALS['activities_template'] );

	/**
	 * Filters the fallback HTML used when embedding a BP activity item.
	 *
	 * @since 2.6.0
	 *
	 * @param string               $blockquote Current fallback HTML
	 * @param BP_Activity_Activity $activity   Activity object
	 */
	$fallback_html = apply_filters( 'bp_activity_embed_fallback_html', $blockquote, $activity );

	/**
	 * Dynamic filter to return BP oEmbed HTML.
	 *
	 * @since 2.6.0
	 *
	 * @var string $output
	 */
	return apply_filters( 'bp_activity_embed_html', $fallback_html . $output );
}
add_filter( 'embed_html', 'we_bp_filter_embed_html' );

function we_bp_filter_infinite_scroll_args( $args ) {
	$args['loadingIcon'] = '<i class="fa fa-spinner fa-pulse"></i>';

	return $args;
}
add_filter( 'bp_infinite_scroll_args', 'we_bp_filter_infinite_scroll_args' );

add_filter( 'pre_option_bp_ap_use_custom_styled_selectbox',     '__return_false' );
add_filter( 'blog_option_bp_ap_use_custom_styled_selectbox',    '__return_false' );
add_filter( 'default_option_bp_ap_use_custom_styled_selectbox', '__return_false' );
add_filter( 'option_bp_ap_use_custom_styled_selectbox',         '__return_false' );

function we_post_like_button( $args ) {
	if( ! class_exists( 'BP_Fav2Like' ) ) {
		return $args;
	}

	if( ! is_user_logged_in() ) {
		return $args;
	}

	if( ! bp_is_active( 'blogs' ) ) {
		return $args;
	}

	if( ! bp_activity_can_favorite() ) {
		return $args;
	}

	$query = bp_activity_get( array(
		'max' => 1,
		'fields' => 'ids',
		'filter' => array(
			'action'       => 'new_blog_post',
			'primary_id'   => get_current_blog_id(),
			'secondary_id' => get_the_ID(),
		),
	) );

	if( empty( $query['activities'] ) ) {
		return $args;
	}

	$activity_id = $query['activities'][0]->id;

	$my_favs = bp_get_user_meta( bp_loggedin_user_id(), 'bp_favorite_activities', true );
	$is_fav  = (bool) apply_filters( 'bp_get_activity_is_favorite', in_array( $activity_id, (array) $my_favs ) );
	$count   = BP_Fav2Like::get_like_count( $activity_id );

	if( $is_fav ) {
		$link = apply_filters( 'bp_get_activity_unfavorite_link', wp_nonce_url( home_url( bp_get_activity_root_slug() . '/unfavorite/' . $activity_id . '/' ), 'unmark_favorite' ) );

		$output = sprintf( '<a href="%1$s" class="entry-unfavorite-link" rel="nofollow" data-activity-id="%2$s"><i class="fa fa-heart-o"></i> <span>%3$s</span></a>', $link, $activity_id, $count );
	} else {
		$link = apply_filters( 'bp_get_activity_favorite_link', wp_nonce_url( home_url( bp_get_activity_root_slug() . '/favorite/' . $activity_id . '/' ), 'mark_favorite' ) );

		$output = sprintf( '<a href="%1$s" class="entry-favorite-link" rel="nofollow" data-activity-id="%2$s"><i class="fa fa-heart"></i> <span>%3$s</span></a>', $link, $activity_id, $count );
	}

	$output = sprintf( '<span class="entry-favorites">%s</span>', $output );

	$output = apply_filters( 'we_post_like_button', $output, $activity_id );

	$args['format'] = $output . $args['format'];

	return $args;
}
add_filter( 'we_entry_utility_args', 'we_post_like_button', 12 );

function we_post_share_button( $args ) {
	if( ! class_exists( 'BP_Share_Activity' ) ) {
		return $args;
	}

	if( ! is_user_logged_in() ) {
		return $args;
	}

	if( ! bp_is_active( 'blogs' ) ) {
		return $args;
	}

	$query = bp_activity_get( array(
		'max' => 1,
		'fields' => 'ids',
		'filter' => array(
			'action'       => 'new_blog_post',
			'primary_id'   => get_current_blog_id(),
			'secondary_id' => get_the_ID(),
		),
	) );

	if( empty( $query['activities'] ) ) {
		return $args;
	}

	$activity_id = $query['activities'][0]->id;

	if( empty( $activity_id ) ) {
		return $args;
	}

	$my_shares  = bp_get_user_meta( bp_loggedin_user_id(), 'bp_shared_activities', true );
	$is_shared  = in_array( $activity_id, (array) $my_shares );
	$count      = BP_Share_Activity::get_share_count( $activity_id );

	$link = wp_nonce_url( home_url( bp_get_activity_root_slug() . '/share/' . absint( $activity_id ) . '/' ), 'share_activity' );

	$output = sprintf( '<a href="%1$s" class="entry-share-link%2$s" rel="nofollow" data-activity-id="%3$s"><i class="fa fa-share"></i> <span>%4$s</span></a>', $link, ( $is_shared ? 'shared' : '' ), $activity_id, $count );

	$output = sprintf( '<span class="entry-shares">%s</span>', $output );

	$output = apply_filters( 'we_post_share_button', $output, $activity_id );

	$args['format'] = $args['format'] . $output;

	return $args;
}
add_filter( 'we_entry_utility_args', 'we_post_share_button', 12 );

function we_comment_like_button( $comment, $args ) {
	if( ! class_exists( 'BP_Share_Activity' ) ) {
		return;
	}

	if( ! is_user_logged_in() ) {
		return;
	}

	if( ! bp_is_active( 'blogs' ) ) {
		return;
	}

	$activity_id = get_comment_meta( $comment->comment_ID, 'bp_activity_comment_id', true );

	if( empty( $activity_id ) ) {
		return;
	}

	$my_shares  = bp_get_user_meta( bp_loggedin_user_id(), 'bp_shared_activities', true );
	$is_shared  = in_array( $activity_id, (array) $my_shares );
	$count      = BP_Share_Activity::get_share_count( $activity_id );

	$link = wp_nonce_url( home_url( bp_get_activity_root_slug() . '/share/' . absint( $activity_id ) . '/' ), 'share_activity' );

	$output = sprintf( '<a href="%1$s" class="comment-share-link%2$s" rel="nofollow" data-activity-id="%3$s"><i class="fa fa-share"></i> %4$s <span>%5$s</span></a>', $link, ( $is_shared ? ' shared' : '' ), $activity_id, __( 'Share', 'we' ), $count );

	echo apply_filters( 'we_comment_share_button', $output, $activity_id );
}
add_action( 'enlightenment_comment_footer', 'we_comment_like_button', 10, 2 );

function we_comment_share_button( $comment, $args ) {
	if( ! class_exists( 'BP_Fav2Like' ) ) {
		return;
	}

	if( ! is_user_logged_in() ) {
		return;
	}

	if( ! bp_is_active( 'blogs' ) ) {
		return;
	}

	if( ! bp_activity_can_favorite() ) {
		return;
	}

	$activity_id = get_comment_meta( $comment->comment_ID, 'bp_activity_comment_id', true );

	if( empty( $activity_id ) ) {
		return;
	}

	$my_favs = bp_get_user_meta( bp_loggedin_user_id(), 'bp_favorite_activities', true );
	$is_fav  = (bool) apply_filters( 'bp_get_activity_is_favorite', in_array( $activity_id, (array) $my_favs ) );
	$count   = BP_Fav2Like::get_like_count( $activity_id );

	if( $is_fav ) {
		$link = apply_filters( 'bp_get_activity_unfavorite_link', wp_nonce_url( home_url( bp_get_activity_root_slug() . '/unfavorite/' . $activity_id . '/' ), 'unmark_favorite' ) );

		$output = sprintf( '<a href="%1$s" class="comment-unfavorite-link" rel="nofollow" data-activity-id="%2$s"><i class="fa fa-heart-o"></i> %3$s <span>%4$s</span></a>', $link, $activity_id, __( 'Unlike', 'bpfav2like' ), $count );
	} else {
		$link = apply_filters( 'bp_get_activity_favorite_link', wp_nonce_url( home_url( bp_get_activity_root_slug() . '/favorite/' . $activity_id . '/' ), 'mark_favorite' ) );

		$output = sprintf( '<a href="%1$s" class="comment-favorite-link" rel="nofollow" data-activity-id="%2$s"><i class="fa fa-heart"></i> %3$s <span>%4$s</span></a>', $link, $activity_id, __( 'Like', 'bpfav2like' ), $count );
	}

	echo apply_filters( 'we_comment_like_button', $output, $activity_id );
}
add_action( 'enlightenment_comment_footer', 'we_comment_share_button', 10, 2 );

function we_social_profiles( $args = null ) {
	$defaults = array(
		'container'       => 'nav',
		'container_class' => 'social-profiles',
		'container_id'    => 'social-profiles',
		'echo'            => true,
	);
	$defaults = apply_filters( 'we_social_profiles_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	$urls = get_user_meta( bp_displayed_user_id(), '_we_social_profiles', true );

	if( empty( $urls ) ) {
		return;
	}

	$output  = enlightenment_open_tag( $args['container'], $args['container_class'] );

	$output .= enlightenment_open_tag( 'ul', 'menu nav' );

	foreach( $urls as $url ) {
		$output .= enlightenment_open_tag( 'li', 'menu-item nav-item' );
		$output .= enlightenment_open_tag( 'a', 'nav-link', '', array(
			'href' => esc_url( $url ),
		) );
		$output .= enlightenment_close_tag( 'a' );
		$output .= enlightenment_close_tag( 'li' );
	}

	$output .= enlightenment_close_tag( 'ul' );

	$output .= enlightenment_close_tag( $args['container'] );

	$output  = apply_filters( 'we_bbp_global_stats', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}

function we_bp_add_social_profiles_nav() {
	/*buddypress()->members->nav->add_nav( array(
		'name'                    => __( 'Social Media Profiles', 'we' ),
		'slug'                    => 'edit-social-profiles',
		'parent_slug'             => 'profile',
		'link'                    => trailingslashit( bp_loggedin_user_domain() . 'profile/edit-social-profiles' ),
		'css_id'                  => 'edit-social-profiles',
		'user_has_access'         => true,
		'show_for_displayed_user' => false,
		'position'                => 99,
		'screen_function'         => false,//&$r['screen_function'],
		'default_subnav_slug'	  => false,//$r['default_subnav_slug'],
	) );*/

	bp_core_new_subnav_item( array(
		'name'                    => __( 'Social Media Profiles', 'we' ),
		'slug'                    => 'edit-social-profiles',
		'parent_slug'             => buddypress()->profile->slug,
		'parent_url'              => trailingslashit( bp_displayed_user_domain() . buddypress()->profile->slug ),
//		'link'                    => trailingslashit( bp_loggedin_user_domain() . 'profile/edit-social-profiles' ),
//		'css_id'                  => 'edit-social-profiles',
		'user_has_access'         => ( bp_is_my_profile() || is_super_admin() ),
//		'show_for_displayed_user' => false,
//		'position'                => 99,
		'screen_function'         => 'we_bp_edit_social_profiles',//&$r['screen_function'],
//		'default_subnav_slug'	  => false,//$r['default_subnav_slug'],
	), 'members' );
}
add_action( 'bp_setup_nav', 'we_bp_add_social_profiles_nav', 100 );

function we_bp_edit_social_profiles() {
	if( isset( $_POST['we_social_profiles'] ) ) {
		$request = array(
			'we_social_profiles'       => $_POST['we_social_profiles'],
			'we_social_profiles_nonce' => isset( $_POST['we_social_profiles_nonce'] ) ? $_POST['we_social_profiles_nonce'] : '',
			'_wp_http_referer'         => isset( $_POST['_wp_http_referer'] ) ? $_POST['_wp_http_referer'] : '',
		);

		we_save_user_social_profiles( 'update', bp_displayed_user_id(), $request );
	}

	//add_action( 'bp_enqueue_scripts',   'we_bp_edit_social_profiles_enqueue_scripts' );
	add_filter( 'we_main_script_deps', 'we_bp_edit_social_profiles_scripts' );
	add_action( 'bp_template_title',   'we_bp_edit_social_profiles_template_title' );
	add_action( 'bp_template_content', 'we_bp_edit_social_profiles_template_content' );

	bp_core_load_template( apply_filters( 'bp_core_template_plugin', 'members/single/plugins' ) );
}

function we_bp_edit_social_profiles_scripts( $deps ) {
	$deps[] = 'jquery-ui-sortable';

	return $deps;
}

function we_bp_edit_social_profiles_enqueue_scripts() {
	//wp_enqueue_style( 'we-bp-members-css', get_template_directory_uri() . '/css/bp-admin.css', array( 'dashicons' ), null );
	//wp_enqueue_script( 'we-bp-members-js', get_template_directory_uri() . '/js/bp-admin.js', array( 'jquery', 'jquery-ui-sortable' ), null, true );
}

function we_bp_edit_social_profiles_template_title() {
	_e( 'Social Media Profiles', 'we' );
}

function we_bp_edit_social_profiles_template_content() {
	echo enlightenment_open_tag( 'form', '', 'we_social_profiles', array(
		'action' => trailingslashit( bp_displayed_user_domain() . buddypress()->profile->slug . '/edit-social-profiles' ),
		'method' => 'post',
	) );

	// Add an nonce field so we can check for it later.
	wp_nonce_field( 'we_social_profiles', 'we_social_profiles' . '_nonce' );

	/*
	 * Use get_post_meta() to retrieve an existing value
	 * from the database and use the value for the form.
	 */
	$urls = get_user_meta( bp_displayed_user_id(), '_we_social_profiles', true );

	echo enlightenment_open_tag( 'div', 'social-profiles', 'we_social_profiles' );

	foreach( (array)$urls as $url ) {
		echo enlightenment_open_tag( 'p', 'input-group' );
		echo enlightenment_open_tag( 'span', 'handle input-group-addon' );
		echo enlightenment_open_tag( 'i', 'dashicons dashicons-leftright' );
		echo enlightenment_close_tag( 'i' );
		echo enlightenment_close_tag( 'span' );
		echo '<input class="form-control" type="text" name="we_social_profiles[]" value="' . esc_attr( $url ) . '" size="25" />';
		echo enlightenment_open_tag( 'span', 'input-group-btn' );
		echo '<input type="button" class="button remove-link btn btn-secondary" value="' . esc_attr__( 'Remove', 'we' ) . '" />';
		echo enlightenment_close_tag( 'span' );
		echo enlightenment_close_tag( 'p' );
	}

	echo enlightenment_close_tag( 'div' );

	echo '<input type="button" class="button add-new-link btn btn-secondary" value="' . esc_attr__( 'Add new link', 'we' ) . '" />' . "\n";
	echo '<input type="submit" class="button btn btn-primary" value="' . esc_attr__( 'Save Changes ', 'we' ) . '" />';

	echo enlightenment_close_tag( 'form' );
}

function we_bp_members_admin_enqueue_scripts( $current_screen_id, $screen_id ) {
	if( ( 'users_page_bp-profile-edit' == $current_screen_id ) || ( 'users_page_bp-profile-edit-network' == $current_screen_id ) ) {
		wp_enqueue_style( 'we-bp-members-css', get_template_directory_uri() . '/css/bp-admin.css', array( 'dashicons' ), null );
		wp_enqueue_script( 'we-bp-members-js', get_template_directory_uri() . '/js/bp-admin.js', array( 'jquery', 'jquery-ui-sortable' ), null, true );
	}
}
add_action( 'bp_members_admin_enqueue_scripts', 'we_bp_members_admin_enqueue_scripts', 10, 2 );

function we_bp_meta_boxes() {
	add_meta_box(
		'we_social_profiles',
		'Social Profiles',
		'we_social_profiles_mb',
		array( 'users_page_bp-profile-edit', 'users_page_bp-profile-edit-network' ),
		'side',
		'low'
	);
}
add_action( 'bp_members_admin_user_metaboxes', 'we_bp_meta_boxes' );

function we_social_profiles_mb( $user, $args ) {
	// Add an nonce field so we can check for it later.
	wp_nonce_field( $args['id'], $args['id'] . '_nonce' );

	/*
	 * Use get_post_meta() to retrieve an existing value
	 * from the database and use the value for the form.
	 */
	$urls = get_user_meta( $user->ID, '_' . $args['id'], true );

	echo enlightenment_open_tag( 'div', 'social-profiles' );

	foreach( (array)$urls as $url ) {
		echo enlightenment_open_tag( 'p' );
		echo enlightenment_open_tag( 'span', 'handle' );
		echo enlightenment_open_tag( 'i', 'dashicons dashicons-leftright' );
		echo enlightenment_close_tag( 'i' );
		echo enlightenment_close_tag( 'span' );
		echo '<input type="text" name="' . esc_attr( $args['id'] ) . '[]" value="' . esc_attr( $url ) . '" size="25" />';
		echo '<input type="button" class="button remove-link" value="' . esc_attr__( 'Remove', 'we' ) . '" />';
		echo enlightenment_close_tag( 'p' );
	}

	echo enlightenment_close_tag( 'div' );

	echo '<input type="button" class="button add-new-link" value="' . esc_attr__( 'Add new link', 'we' ) . '" />';
}

function we_save_user_social_profiles( $action, $user_id, $request, $redirect = '' ) {
	if( 'update' != $action || ! current_user_can( 'edit_user', $user_id ) ) {
		return;
	}

	$urls = $request['we_social_profiles'];

	foreach( (array)$urls as $key => $url ) {
		if( empty( $url ) ) {
			unset( $urls[$key] );
		} else {
			$urls[$key] = esc_url_raw( $url );
		}
	}

	if( empty( $urls ) ) {
		$urls = '';
	}

	update_user_meta( $user_id, '_we_social_profiles', $urls );
}
add_action( 'bp_members_admin_update_user', 'we_save_user_social_profiles', 10, 4 );
