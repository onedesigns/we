<?php

/**
 * Header Account Login Dropdown.
 *
 * @since 1.0.0
 */
function enlightenment_bp_header_account_login( $args = null ) {
	$defaults = array(
		'container'       => 'nav',
		'container_class' => 'header-account-login dropdown',
		'container_id'    => 'header-account-login',
		'echo'            => true,
	);

	$defaults = apply_filters( 'enlightenment_bp_header_account_login_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	$bp = buddypress();

	$output  = enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'] );

	$output .= enlightenment_open_tag( 'a', 'dropdown-toggle', 'header-account-login-toggle', array(
		'href'          => $bp->loggedin_user->domain,
		'data-toggle'   => 'dropdown',
		'aria-haspopup' => 'true',
		'aria-expanded' => 'false',
	) );

	if ( is_user_logged_in() ) {
		$output .= sprintf( '<span class="user-avatar">%s</span>', bp_core_fetch_avatar( array(
			'item_id'    => $bp->loggedin_user->id,
			'width'      => 36,
			'height'     => 36,

		) ) );

		$output .= sprintf( '<span class="user-greeting">%s</span>', $bp->loggedin_user->fullname );
	} else {
		$avatar = get_avatar( 'email@example.com', 36, get_option( 'avatar_default', 'mystery' ) );
		$avatar = preg_replace( "/src='(.+?)'/", "src='\$1&amp;forcedefault=1'", $avatar );
		$avatar = preg_replace( "/srcset='(.+?) 2x'/", "srcset='\$1&amp;forcedefault=1 2x'", $avatar );

		$output .= sprintf( '<span class="user-avatar">%s</span>', $avatar );

		$output .= sprintf( '<span class="user-greeting">%s</span>', __( 'Welcome, Guest', 'enlightenment' ) );
	}

	$output .= enlightenment_close_tag( 'a' );

	$output .= enlightenment_open_tag( 'ul', 'header-account-login-menu dropdown-menu', 'header-account-login-menu', array(
		'aria-labelledby' => 'header-account-login-toggle',
	) );

	if ( is_user_logged_in() ) {
		$nav = buddypress()->members->nav->get_primary();

		foreach( $nav as $nav_item ) {
			if( 'following' == $nav_item->slug ) {
				$output .= enlightenment_open_tag( 'li', 'has-children' );
				$output .= sprintf( '<a class="dropdown-item" href="%1$s" title="%2$s">%3$s</a>', $nav_item->link, esc_attr( strip_tags( __( 'Follow', 'enlightenment' ) ) ), __( 'Follow', 'enlightenment' ) );

				$output .= enlightenment_open_tag( 'ul' );

				$name = preg_replace( ';<span(.*)>(.*)</span>;', '', $nav_item->name );

				$output .= enlightenment_open_tag( 'li' );
				$output .= sprintf( '<a href="%1$s" title="%2$s">%3$s</a>', $nav_item->link, esc_attr( strip_tags( $name ) ), $name );
				$output .= enlightenment_close_tag( 'li' );
			} elseif( 'followers' == $nav_item->slug ) {
				$name = preg_replace( ';<span(.*)>(.*)</span>;', '', $nav_item->name );

				$output .= enlightenment_open_tag( 'li' );
				$output .= sprintf( '<a href="%1$s" title="%2$s">%3$s</a>', $nav_item->link, esc_attr( strip_tags( $name ) ), $name );
				$output .= enlightenment_close_tag( 'li' );

				$output .= enlightenment_close_tag( 'ul' );
			} elseif( 'media' == $nav_item->slug ) {
				$name = preg_replace( ';<span(.*)>(.*)</span>;', '', $nav_item->name );

				$output .= enlightenment_open_tag( 'li', 'has-children' );
				$output .= sprintf( '<a class="dropdown-item" href="%1$s" title="%2$s">%3$s</a>', $nav_item->link, esc_attr( strip_tags( $name ) ), $name );

				$output .= enlightenment_open_tag( 'ul' );

				if ( is_rtmedia_album_enable () ) {
					$output .= enlightenment_open_tag( 'li' );
					$output .= sprintf( '<a href="%1$s" title="%2$s">%3$s</a>', trailingslashit ( get_rtmedia_user_link ( get_current_user_id () ) ) . RTMEDIA_MEDIA_SLUG . '/album/', esc_attr( strip_tags( RTMEDIA_ALBUM_PLURAL_LABEL ) ), RTMEDIA_ALBUM_PLURAL_LABEL );
					$output .= enlightenment_close_tag( 'li' );
				}

				global $rtmedia;

				foreach ( $rtmedia->allowed_types as $type ) {
					if( isset( $rtmedia->options[ 'allowedTypes_' . $type[ 'name' ] . '_enabled' ] ) ) {
						if ( ! $rtmedia->options[ 'allowedTypes_' . $type[ 'name' ] . '_enabled' ] ) {
							continue;
						}

						$output .= enlightenment_open_tag( 'li' );
						$output .= sprintf( '<a href="%1$s" title="%2$s">%3$s</a>', trailingslashit ( get_rtmedia_user_link ( get_current_user_id () ) ) . RTMEDIA_MEDIA_SLUG . '/' . constant ( 'RTMEDIA_' . strtoupper( $type[ 'name' ] ) . '_SLUG' ) . '/', esc_attr( strip_tags( $type[ 'plural_label' ] ) ), $type[ 'plural_label' ] );
						$output .= enlightenment_close_tag( 'li' );
					}
				}

				$output .= enlightenment_close_tag( 'ul' );
			} else {
				$children = buddypress()->members->nav->get_secondary( array(
					'parent_slug' => $nav_item->slug,
				) );

				$has_children = ! empty( $children );

				$name = preg_replace( ';<span(.*)>(.*)</span>;', '', $nav_item->name );

				$output .= enlightenment_open_tag( 'li', $has_children ? 'has-children' : '' );
				$output .= sprintf( '<a class="dropdown-item" href="%1$s" title="%2$s">%3$s</a>', $nav_item->link, esc_attr( strip_tags( $name ) ), $name );

				if( $has_children ) {
					$output .= enlightenment_open_tag( 'ul' );

					foreach( $children as $subnav_item ) {
						$link = $subnav_item->link;
						$name = $subnav_item->name;

						if( bp_displayed_user_domain() ) {
							$link = str_replace( bp_displayed_user_domain(), bp_loggedin_user_domain(), $subnav_item->link );
						}

						if( isset( $bp->displayed_user->userdata->user_login ) ) {
							$name = str_replace( $bp->displayed_user->userdata->user_login, $bp->loggedin_user->userdata->user_login, $subnav_item->name );
						}

						$output .= enlightenment_open_tag( 'li' );
						$output .= sprintf( '<a href="%1$s" title="%2$s">%3$s</a>', $link, esc_attr( strip_tags( $name ) ), $name );
						$output .= enlightenment_close_tag( 'li' );
					}

					$output .= enlightenment_close_tag( 'ul' );
				}
			}

			$output .= enlightenment_close_tag( 'li' );
		}

		$output .= enlightenment_open_tag( 'li' );
		$output .= sprintf( '<a class="dropdown-item" href="%1$s" title="%2$s">%2$s</a>', wp_logout_url( bp_get_requested_url() ), __( 'Log out', 'enlightenment' ) );
		$output .= enlightenment_close_tag( 'li' );
	} else {
		$output .= enlightenment_open_tag( 'li' );
//		$output .= sprintf( '<a class="dropdown-item" href="%1$s" title="%2$s">%2$s</a>', wp_login_url( bp_get_requested_url() ), __( 'Log in', 'enlightenment' ) );

		if( function_exists( 'bbp_wp_login_action' ) ) {
			ob_start();
			bbp_get_template_part( 'form', 'user-login' );
			$form = ob_get_clean();
		} else {
			$form  = enlightenment_open_tag( 'form', 'bbp-login-form', '', array(
				'action' => wp_login_url( bp_get_requested_url() ),
				'method' => 'post',
			) );
			$form .= enlightenment_open_tag( 'fieldset', 'bbp-form' );

			$form .= sprintf( '<legend>%s</legend>', __( 'Log In', 'enlightenment' ) );

			$form .= enlightenment_open_tag( 'div', 'bbp-username' );
			$form .= sprintf( '<label for="user_login">%s: </label>', __( 'Username', 'enlightenment' ) );
			$form .= sprintf( '<input type="text" name="log" value="%s" size="20" id="user_login" />', ( empty( $_REQUEST['user_login'] ) ? '' : esc_attr( stripslashes( $_REQUEST['user_login'] ) ) ) );
			$form .= enlightenment_close_tag( 'div' );

			$form .= enlightenment_open_tag( 'div', 'bbp-password' );
			$form .= sprintf( '<label for="user_pass">%s: </label>', __( 'Password', 'enlightenment' ) );
			$form .= sprintf( '<input type="password" name="pwd" value="%s" size="20" id="user_pass" autocomplete="off" />', ( empty( $_REQUEST['user_pass'] ) ? '' : esc_attr( $_REQUEST['user_pass'] ) ) );
			$form .= enlightenment_close_tag( 'div' );

			$form .= enlightenment_open_tag( 'div', 'bbp-remember-me' );
			$form .= sprintf( '<input type="checkbox" name="rememberme" value="forever" %s id="rememberme" /> ', checked( ( empty( $_REQUEST['rememberme'] ) ? false : esc_attr( $_REQUEST['rememberme'] ) ), true, false ) );
			$form .= sprintf( '<label for="rememberme">%s</label>', __( 'Keep me signed in', 'enlightenment' ) );
			$form .= enlightenment_close_tag( 'div' );

			ob_start();
			do_action( 'login_form' );
			$form .= ob_get_clean();

			$form .= enlightenment_open_tag( 'div', 'bbp-submit-wrapper' );
			$form .= sprintf( '<button type="submit" name="user-submit" class="button submit user-submit">%s</button>', __( 'Log In', 'enlightenment' ) );
			$form .= '<input type="hidden" name="user-cookie" value="1" />';
			$form .= sprintf( '<input type="hidden" id="bbp_redirect_to" name="redirect_to" value="%s" />', esc_url( remove_query_arg( 'loggedout', ( isset( $_SERVER['REQUEST_URI'] ) ? ( is_ssl() ? 'https://' : 'http://' ) . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'] : wp_get_referer() ) ) ) );
			$form .= wp_nonce_field( 'bbp-user-login', '_wpnonce', true, false );
			$form .= enlightenment_close_tag( 'div' );

			$form .= enlightenment_close_tag( 'fieldset' );
			$form .= enlightenment_close_tag( 'form' );
		}

		$output .= apply_filters( 'enlightenment_bbp_login_form', $form );

		$output .= enlightenment_close_tag( 'li' );

		$output .= enlightenment_open_tag( 'li' );
		$output .= sprintf( '<a class="dropdown-item" href="%1$s" title="%2$s"><i class="fa fa-user-plus"></i> %2$s</a>', bp_get_signup_page(), __( 'Register', 'enlightenment' ) );
		$output .= enlightenment_close_tag( 'li' );

		$output .= enlightenment_open_tag( 'li' );
		$output .= sprintf( '<a class="dropdown-item" href="%1$s" title="%2$s"><i class="fa fa-key"></i> %2$s</a>', esc_url( wp_lostpassword_url() ), __( 'Lost Password', 'enlightenment' ) );
		$output .= enlightenment_close_tag( 'li' );
	}

	$output .= enlightenment_close_tag( 'ul' );

	$output .= enlightenment_close_tag( $args['container'] );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}

/**
 * Build the "Notifications" dropdown.
 *
 * @since 1.0.0
 */
function enlightenment_bp_notifications( $args = null ) {
	if ( ! is_user_logged_in() ) {
		return false;
	}

	$defaults = array(
		'container'       => 'nav',
		'container_class' => 'bp-notifications',// dropdown',
		'container_id'    => 'bp-notifications',
		'echo'            => true,
	);

	$defaults = apply_filters( 'enlightenment_bp_notifications_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	// Setup local variables.
	$bp = buddypress();

	// Get notifications (out of the cache, or query if necessary).
	$notifications = array_reverse( bp_notifications_get_all_notifications_for_user( bp_loggedin_user_id() ) );

	$callbacks = enlightenment_bp_header_notification_callbacks();

	$renderable = array(
		'friends'  => array(
			'friendship_request'  => array(),
			'friendship_accepted' => array(),
		),
		'other'    => array(),
	); // Renderable notifications.

	// Calculate a renderable output for each notification type.
	foreach ( $notifications as $notification ) {
		$component_name = $notification->component_name;

		// We prefer that extended profile component-related notifications use
		// the component_name of 'xprofile'. However, the extended profile child
		// object in the $bp object is keyed as 'profile', which is where we need
		// to look for the registered notification callback.
		if ( 'xprofile' == $component_name ) {
			$component_name = 'profile';
		}

		// Skip if group is empty.
		if ( empty( $notification->component_action ) || 'messages' == $component_name ) {
			continue;
		}

		// Callback function exists.
		if ( isset( $callbacks[$component_name] ) && is_callable( $callbacks[$component_name] ) ) {
			// Retrieve the content of the notification using the callback.
			$content = call_user_func(
				$callbacks[$component_name],
				$notification->component_action,
				$notification->item_id,
				$notification->secondary_item_id,
				1,
				'array'
			);
		} elseif ( isset( $bp->{$component_name}->notification_callback ) && is_callable( $bp->{$component_name}->notification_callback ) ) {
			// Retrieve the content of the notification using the callback.
			$content = call_user_func(
				$bp->{$component_name}->notification_callback,
				$notification->component_action,
				$notification->item_id,
				$notification->secondary_item_id,
				1,
				'array'
			);
		// Allow non BuddyPress components to hook in.
		} else {

			// The array to reference with apply_filters_ref_array().
			$ref_array = array(
				$notification->component_action,
				$notification->item_id,
				$notification->secondary_item_id,
				1,
				'object'
			);

			/**
			 * Filters the notifications for a user.
			 *
			 * @since 1.9.0
			 *
			 * @param array $ref_array Array of properties for the current notification being rendered.
			 */
			$content = apply_filters_ref_array( 'bp_notifications_get_notifications_for_user', $ref_array );
		}

		// Minimal backpat with non-compatible notification
		// callback functions.
		if ( is_string( $content ) ) {
			$notification->content = $content;
			$notification->href    = bp_loggedin_user_domain();
		} else {
			$notification->content = $content['text'];
			$notification->href    = $content['link'];
		}

		if( 'friends' == $component_name ) {
			$renderable['friends'][$notification->component_action][] = $notification;
		} else {
			$renderable['other'][] = $notification;
		}
	}

	$renderable['friends'] = array_merge( $renderable['friends']['friendship_request'], $renderable['friends']['friendship_accepted'] );

	// If renderable is empty array, set to false.
	if ( empty( $renderable['friends'] ) ) {
		$renderable['friends'] = false;
	}

	if ( empty( $renderable['messages'] ) ) {
		$renderable['messages'] = false;
	}

	if ( empty( $renderable['other'] ) ) {
		$renderable['other'] = false;
	}

	$output = enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'] );

	// Friends Notifications
	$notifications = $renderable['friends'];
	$menu_link     = trailingslashit( bp_loggedin_user_domain() . bp_get_friends_slug() ) . 'requests/';
	$count         = ! empty( $notifications ) ? count( $notifications ) : 0;
	$alert_class   = (int) $count > 0 ? 'count pending-count alert' : 'count no-alert';

	$output .= enlightenment_open_tag( 'nav', 'bp-friends-notifications dropdown', 'bp-friends-notifications' );

	$output .= enlightenment_open_tag( 'a', 'dropdown-toggle', 'bp-friends-notifications-toggle', array(
		'href'          => $menu_link,
		'data-toggle'   => 'dropdown',
		'data-target'   => '#bp-friends-notifications',
		'aria-haspopup' => 'true',
		'aria-expanded' => 'false',
	) );
		$output .= '<i class="fa fa-users"></i>';

		$output .= enlightenment_open_tag( 'span', $alert_class, 'ab-pending-notifications' );
		$output .= number_format_i18n( $count );
		$output .= enlightenment_close_tag( 'span' );
	$output .= enlightenment_close_tag( 'a' );

	$output .= enlightenment_open_tag( 'div', 'dropdown-menu', 'bp-notifications-list', array(
		'aria-labelledby' => 'bp-notifications-toggle',
	) );
		$output .= enlightenment_open_tag( 'ul', 'notifications-list' );

		if ( ! empty( $notifications ) ) {
			foreach ( (array) $notifications as $notification ) {
				if( isset( $callbacks[$notification->component_name] ) && is_callable( $callbacks[$notification->component_name] ) ) {
					$output .= enlightenment_open_tag( 'li', 'notification dropdown-item', 'notification-' . $notification->id );
					$output .= enlightenment_open_tag( 'div', 'notification-content' );
					$output .= $notification->content;

					$output .= enlightenment_open_tag( 'a', 'time-since', '', array(
						'href'               => $notification->href,
						'data-date-notified' => strtotime( $notification->date_notified ),
					) );
					$output .= bp_core_time_since( $notification->date_notified );
					$output .= enlightenment_close_tag( 'a' );
					$output .= enlightenment_close_tag( 'li' );
				} else {
					$output .= enlightenment_open_tag( 'li', 'notification dropdown-item', 'notification-' . $notification->id );
					$output .= enlightenment_open_tag( 'a', '', '', array(
						'title'  => $notification->content,
						'href'   => $notification->href,
					) );
					$output .= $notification->content;
					$output .= enlightenment_close_tag( 'a' );
					$output .= enlightenment_close_tag( 'div' );
					$output .= enlightenment_close_tag( 'li' );
				}
			}
		} else {
			$output .= enlightenment_open_tag( 'li', 'notification dropdown-item no-notifications', 'no-notifications' );
			$output .= enlightenment_open_tag( 'a', '', '', array(
				'title'  => __( 'Friends', 'enlightenment' ),
				'href'   => $menu_link,
			) );
			$output .= __( 'No new requests', 'enlightenment' );
			$output .= enlightenment_close_tag( 'a' );
			$output .= enlightenment_close_tag( 'li' );
		}
		$output .= enlightenment_close_tag( 'ul' );
	$output .= enlightenment_close_tag( 'div' );

	$output .= enlightenment_close_tag( 'nav' );

	// Message Notifications
	$query = BP_Messages_Thread::get_current_threads_for_user( array(
		'user_id' => bp_loggedin_user_id(),
		'box'     => 'inbox',
		'type'    => 'all',
	) );

	$count = 0;

	if( $query ) {
		$threads = $query['threads'];

		foreach( $threads as $thread ) {
			$count += (int) $thread->unread_count;
		}
	}

	$menu_link     = trailingslashit( bp_loggedin_user_domain() . bp_get_notifications_slug() );
	$alert_class   = (int) $count > 0 ? 'count pending-count alert' : 'count no-alert';

	$output .= enlightenment_open_tag( 'nav', 'bp-messages-notifications dropdown', 'bp-messages-notifications' );

	$output .= enlightenment_open_tag( 'a', 'dropdown-toggle', 'bp-messages-notifications-toggle', array(
		'href'          => $menu_link,
		'data-toggle'   => 'dropdown',
		'data-target'   => '#bp-messages-notifications',
		'aria-haspopup' => 'true',
		'aria-expanded' => 'false',
	) );
		$output .= '<i class="fa fa-comments-o"></i>';

		$output .= enlightenment_open_tag( 'span', $alert_class, 'ab-pending-notifications' );
		$output .= number_format_i18n( $count );
		$output .= enlightenment_close_tag( 'span' );
	$output .= enlightenment_close_tag( 'a' );

	$output .= enlightenment_open_tag( 'div', 'dropdown-menu', 'bp-notifications-list', array(
		'aria-labelledby' => 'bp-notifications-toggle',
	) );
		$output .= enlightenment_open_tag( 'ul', 'notifications-list' );

		if( $query ) {
			foreach( $threads as $key => $thread ) {
				$last_sender_id = $thread->last_sender_id;

				if( $thread->last_sender_id == bp_loggedin_user_id() ) {
					$thread->messages = array_reverse( $thread->messages );

					foreach( $thread->messages as $message ) {
						if( $message->sender_id != bp_loggedin_user_id() ) {
							$thread->last_message_id      = $message->id;
							$thread->last_message_date    = $message->date_sent;
							$thread->last_sender_id       = $message->sender_id;
							$thread->last_message_subject = $message->subject;
							//$thread->last_message_content = $message->message;

							break;
						}
					}
				}

				$user = get_userdata( $thread->last_sender_id );

				$avatar = bp_core_fetch_avatar( array(
					'item_id' => $user->ID,
					'type'    => 'thumb',
					'width'   => 48,
					'height'  => 48,
					'email'   => $user->user_email,
				) );

				$permalink = bp_core_get_userlink( $user->ID );
				$chat_icon = count( $thread->recipients ) > 2 ? '<i class="fa fa-users"></i>' : '';
				$unread_count = $thread->unread_count ? sprintf( '<span class="unread-count">(%s)</span>', $thread->unread_count ) : '';
				$status_icon = $last_sender_id == bp_loggedin_user_id() ? ( $thread->recipients[(int) $thread->last_sender_id]->unread_count ? '<i class="fa fa-reply"></i>' : '<i class="fa fa-check"></i>' ) : '';
				$status_icon  = sprintf( '<span class="status-icon">%s</span>', $status_icon );

				$content = apply_filters( 'bp_get_the_thread_message_content', $thread->last_message_content );
				$content = strip_tags( $content );
				$content = sprintf( '<span class="last-message-content">&ldquo;%s&rdquo;</span>', $content );

				$output .= enlightenment_open_tag( 'li', sprintf( 'notification message-thread-notification dropdown-item%s', $thread->unread_count ? ' unread' : '' ), 'message-thread-notification-' . $thread->thread_id );
				$output .= enlightenment_open_tag( 'div', 'notification-content' );

				$output .= sprintf( '%1$s %2$s %3$s %4$s %5$s %6$s', $avatar, $permalink, $chat_icon, $unread_count, $status_icon, $content );

				$output .= enlightenment_open_tag( 'a', 'time-since', '', array(
					'href'               => bp_get_message_thread_view_link( $thread->thread_id ),
					'data-date-notified' => strtotime( $thread->last_message_date ),
				) );
				$output .= bp_core_time_since( $thread->last_message_date );
				$output .= enlightenment_close_tag( 'a' );
				$output .= enlightenment_close_tag( 'div' );
				$output .= enlightenment_close_tag( 'li' );
			}
		} else {
			$output .= enlightenment_open_tag( 'li', 'notification dropdown-item no-notifications', 'no-notifications' );
			$output .= enlightenment_open_tag( 'a', '', '', array(
				'title'  => __( 'Messages', 'enlightenment' ),
				'href'   => $menu_link,
			) );
			$output .= __( 'No new messages', 'enlightenment' );
			$output .= enlightenment_close_tag( 'a' );
			$output .= enlightenment_close_tag( 'li' );
		}
		$output .= enlightenment_close_tag( 'ul' );
	$output .= enlightenment_close_tag( 'div' );

	$output .= enlightenment_close_tag( 'nav' );

	// Other Notifications
	$notifications = $renderable['other'];
	$menu_link     = trailingslashit( bp_loggedin_user_domain() . bp_get_notifications_slug() );
	$count         = ! empty( $notifications ) ? count( $notifications ) : 0;
	$alert_class   = (int) $count > 0 ? 'count pending-count alert' : 'count no-alert';

	$output .= enlightenment_open_tag( 'nav', 'bp-other-notifications dropdown', 'bp-other-notifications' );

	$output .= enlightenment_open_tag( 'a', 'dropdown-toggle', 'bp-other-notifications-toggle', array(
		'href'          => $menu_link,
		'data-toggle'   => 'dropdown',
		'data-target'   => '#bp-other-notifications',
		'aria-haspopup' => 'true',
		'aria-expanded' => 'false',
	) );
		$output .= '<i class="fa fa-globe"></i>';

		$output .= enlightenment_open_tag( 'span', $alert_class, 'ab-pending-notifications' );
		$output .= number_format_i18n( $count );
		$output .= enlightenment_close_tag( 'span' );
	$output .= enlightenment_close_tag( 'a' );

	$output .= enlightenment_open_tag( 'div', 'dropdown-menu', 'bp-notifications-list', array(
		'aria-labelledby' => 'bp-notifications-toggle',
	) );
		$output .= enlightenment_open_tag( 'ul', 'notifications-list' );

		if ( ! empty( $notifications ) ) {
			foreach ( (array) $notifications as $notification ) {
				if( isset( $callbacks[$notification->component_name] ) && is_callable( $callbacks[$notification->component_name] ) ) {
					$output .= enlightenment_open_tag( 'li', 'notification dropdown-item', 'notification-' . $notification->id );
					$output .= enlightenment_open_tag( 'div', 'notification-content' );
					$output .= $notification->content;

					$output .= enlightenment_open_tag( 'a', 'time-since', '', array(
						'href'               => $notification->href,
						'data-date-notified' => strtotime( $notification->date_notified ),
					) );
					$output .= bp_core_time_since( $notification->date_notified );
					$output .= enlightenment_close_tag( 'a' );
					$output .= enlightenment_close_tag( 'div' );
					$output .= enlightenment_close_tag( 'li' );
				} else {
					$output .= enlightenment_open_tag( 'li', 'notification dropdown-item', 'notification-' . $notification->id );
					$output .= enlightenment_open_tag( 'a', '', '', array(
						'title'  => $notification->content,
						'href'   => $notification->href,
					) );
					$output .= $notification->content;
					$output .= enlightenment_close_tag( 'a' );
					$output .= enlightenment_close_tag( 'li' );
				}
			}
		} else {
			$output .= enlightenment_open_tag( 'li', 'notification dropdown-item no-notifications', 'no-notifications' );
			$output .= enlightenment_open_tag( 'a', '', '', array(
				'title'  => __( 'Notifications', 'enlightenment' ),
				'href'   => $menu_link,
			) );
			$output .= __( 'No new notifications', 'enlightenment' );
			$output .= enlightenment_close_tag( 'a' );
			$output .= enlightenment_close_tag( 'li' );
		}
		$output .= enlightenment_close_tag( 'ul' );
	$output .= enlightenment_close_tag( 'div' );

	$output .= enlightenment_close_tag( 'nav' );
	// End Notifications

	$output .= enlightenment_close_tag( $args['container'] );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}

function enlightenment_bp_setup_group_object() {
	if ( bp_has_groups() ) {
		while ( bp_groups() ) {
			bp_the_group();
		}
	}
}

function enlightenment_bp_group_admin( $args = null ) {
	$defaults = array(
		'container'       => 'div',
		'container_class' => 'group-admin-body item-body',
		'container_id'    => 'item-body',
		'echo'            => true,
	);

	$defaults = apply_filters( 'enlightenment_bp_group_admin_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	$output  = enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'] );

	ob_start();
	bp_get_template_part( 'groups/single/admin' );
	$output .= ob_get_clean();

	$output .= enlightenment_close_tag( $args['container'] );

	$output = apply_filters( 'enlightenment_bp_group_admin', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}

function enlightenment_bp_group_members( $args = null ) {
	$defaults = array(
		'container'       => 'div',
		'container_class' => 'group-members-body item-body',
		'container_id'    => 'item-body',
		'echo'            => true,
	);

	$defaults = apply_filters( 'enlightenment_bp_group_members_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	$output  = enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'] );

	ob_start();
	bp_groups_members_template_part();
	$output .= ob_get_clean();

	$output .= enlightenment_close_tag( $args['container'] );

	$output = apply_filters( 'enlightenment_bp_group_members', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}

function enlightenment_bp_group_send_invites( $args = null ) {
	$defaults = array(
		'container'       => 'div',
		'container_class' => 'group-send-invites-body item-body',
		'container_id'    => 'item-body',
		'echo'            => true,
	);

	$defaults = apply_filters( 'enlightenment_bp_group_send_invites_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	$output  = enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'] );

	ob_start();
	bp_get_template_part( 'groups/single/send-invites' );
	$output .= ob_get_clean();

	$output .= enlightenment_close_tag( $args['container'] );

	$output = apply_filters( 'enlightenment_bp_group_send_invites', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}

function enlightenment_bp_group_membership_request( $args = null ) {
	$defaults = array(
		'container'       => 'div',
		'container_class' => 'group-membership-request-body item-body',
		'container_id'    => 'item-body',
		'echo'            => true,
	);

	$defaults = apply_filters( 'enlightenment_bp_group_membership_request_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	$output  = enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'] );
	ob_start();
	bp_get_template_part( 'groups/single/request-membership' );
	$output .= ob_get_clean();

	$output .= enlightenment_close_tag( $args['container'] );

	$output = apply_filters( 'enlightenment_bp_group_membership_request', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}

function enlightenment_bp_group_plugins( $args = null ) {
	$defaults = array(
		'container'       => 'div',
		'container_class' => 'group-plugins-body item-body',
		'container_id'    => 'item-body',
		'echo'            => true,
	);

	$defaults = apply_filters( 'enlightenment_bp_group_plugins_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	$output  = enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'] );
	ob_start();
	bp_get_template_part( 'groups/single/plugins' );
	$output .= ob_get_clean();

	$output .= enlightenment_close_tag( $args['container'] );

	$output = apply_filters( 'enlightenment_bp_group_plugins', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}

function enlightenment_bp_group_avatar( $args = null ) {
	$defaults = array(
		'container'            => 'figure',
		'container_class'      => 'group-avatar',
		'container_id'         => 'item-header-avatar',
		'container_extra_atts' => '',
		'item_id'              => bp_get_group_id(),
		'width'                => 247,
		'height'               => 247,
		'echo'                 => true,
	);

	$defaults = apply_filters( 'enlightenment_bp_group_avatar_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	if ( bp_disable_group_avatar_uploads() ) {
		return;
	}

	$avatar = bp_get_group_avatar( $args );

	if( ! $avatar ) {
		return;
	}

	$output  = enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'], $args['container_extra_atts'] );

	$output .= sprintf( '<a href="%1$s" title="%2$s">', bp_get_group_permalink(), bp_get_group_name() );
	$output .= $avatar;
	$output .= '</a>';

	$output .= enlightenment_close_tag( $args['container'] );

	$output  = apply_filters( 'enlightenment_bp_group_avatar', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}

function enlightenment_bp_group_header_actions( $args = null ) {
	$defaults = array(
		'container'            => 'div',
		'container_class'      => 'group-actions btn-group',
		'container_id'         => 'item-buttons',
		'container_extra_atts' => '',
		'echo'                 => true,
	);

	$defaults = apply_filters( 'enlightenment_bp_group_header_actions_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	ob_start();
	/**
	 * Fires in the group header actions section.
	 *
	 * @since 1.2.6
	 */
	do_action( 'bp_group_header_actions' );
	$buttons = ob_get_clean();

	if( empty( $buttons ) ) {
		return;
	}

	$buttons = str_replace( 'generic-button', 'generic-button btn btn-secondary', $buttons );

	$output  = enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'], $args['container_extra_atts'] );

	$output .= $buttons;

	$output .= enlightenment_close_tag( $args['container'] );

	$output  = apply_filters( 'enlightenment_bp_group_header_actions', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}

function enlightenment_bp_group_options_nav( $args = null ) {
	$defaults = array(
		'container'            => 'nav',
		'container_class'      => 'item-list-tabs no-ajax',
		'container_id'         => 'object-nav',
		'container_extra_atts' => ' role="navigation"',
		'echo'                 => true,
	);

	$defaults = apply_filters( 'enlightenment_bp_group_options_nav_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	$output  = enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'], $args['container_extra_atts'] );
	$output .= enlightenment_open_tag( 'ul', 'menu nav' );

	ob_start();
	if ( bp_has_groups() ) : while ( bp_groups() ) : bp_the_group();
	bp_get_options_nav();
	/**
	 * Fires after the display of group options navigation.
	 *
	 * @since 1.2.0
	 */
	do_action( 'bp_group_options_nav' );
	endwhile; endif;
	$output .= ob_get_clean();

	$output .= enlightenment_close_tag( 'ul' );
	$output .= enlightenment_close_tag( $args['container'] );

	$output = apply_filters( 'enlightenment_bp_group_options_nav', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}

function enlightenment_bp_group_description( $args = null ) {
	$defaults = array(
		'container'            => 'aside',
		'container_class'      => 'widget widget_group_description',
		'container_id'         => '',
		'echo'                 => true,
	);

	$defaults = apply_filters( 'enlightenment_bp_group_description_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	$output  = enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'] );

	$output .= sprintf( '<h3 class="widget-title">%s</h3>', __( 'Description', 'enlightenment' ) );

	$output .= enlightenment_open_tag( 'div', 'group-description' );
	$output .= bp_get_group_description();
	$output .= enlightenment_close_tag( 'div' );

	$output .= enlightenment_close_tag( $args['container'] );

	$output = apply_filters( 'enlightenment_bp_group_description', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}

function enlightenment_bp_group_admins( $args = null ) {
	$defaults = array(
		'container'            => 'aside',
		'container_class'      => 'widget widget_group_admins',
		'container_id'         => '',
		'echo'                 => true,
	);

	$defaults = apply_filters( 'enlightenment_bp_group_admins_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	$output  = '';

	if( bp_group_is_visible() ) {
		$output .= enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'] );

		$output .= sprintf( '<h3 class="widget-title">%s</h3>', __( 'Group Admins', 'enlightenment' ) );

		ob_start();
		bp_group_list_admins();

		/**
		 * Fires after the display of the group's administrators.
		 *
		 * @since 1.1.0
		 */
		do_action( 'bp_after_group_menu_admins' );
		$output .= ob_get_clean();

		$output .= enlightenment_close_tag( $args['container'] );
	}

	$output = apply_filters( 'enlightenment_bp_group_admins', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}

function enlightenment_bp_group_mods( $args = null ) {
	$defaults = array(
		'container'            => 'aside',
		'container_class'      => 'widget widget_group_mods',
		'container_id'         => '',
		'echo'                 => true,
	);

	$defaults = apply_filters( 'enlightenment_bp_group_mods_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	$output  = '';

	if( bp_group_is_visible() && bp_group_has_moderators() ) {
		$output .= enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'] );

		$output .= sprintf( '<h3 class="widget-title">%s</h3>', __( 'Group Mods', 'enlightenment' ) );

		ob_start();
		/**
		 * Fires before the display of the group's moderators, if there are any.
		 *
		 * @since 1.1.0
		 */
		do_action( 'bp_before_group_menu_mods' );

		bp_group_list_mods();

		/**
		 * Fires after the display of the group's moderators, if there are any.
		 *
		 * @since 1.1.0
		 */
		do_action( 'bp_after_group_menu_mods' );
		$output .= ob_get_clean();

		$output .= enlightenment_close_tag( $args['container'] );
	}

	$output = apply_filters( 'enlightenment_bp_group_mods', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}

function enlightenment_bp_activity_directory_title( $args = null ) {
	$defaults = array(
		'container'       => 'h1',
		'container_id'    => '',
		'container_class' => 'page-title',
		'directory_title' => __( 'Activity', 'enlightenment' ),
		'before'          => '',
		'after'           => '',
		'echo'            => true,
	);
	$defaults = apply_filters( 'enlightenment_bp_activity_directory_title_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	$output  = enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'] );
	$output .= $args['before'];

	$output .= esc_html( $args['directory_title'] );

	$output .= $args['after'];
	$output .= enlightenment_close_tag( $args['container'] );

	$output = apply_filters( 'enlightenment_bp_activity_directory_title', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}

function enlightenment_bp_members_directory_title( $args = null ) {
	$defaults = array(
		'container'       => 'h1',
		'container_id'    => '',
		'container_class' => 'page-title',
		'directory_title' => __( 'Members', 'enlightenment' ),
		'before'          => '',
		'after'           => '',
		'echo'            => true,
	);
	$defaults = apply_filters( 'enlightenment_bp_members_directory_title_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	$output  = enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'] );
	$output .= $args['before'];

	$output .= esc_html( $args['directory_title'] );

	$output .= $args['after'];
	$output .= enlightenment_close_tag( $args['container'] );

	$output = apply_filters( 'enlightenment_bp_members_directory_title', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}

function enlightenment_bp_group_create_form() {
	ob_start();
	bp_get_template_part( 'groups/create' );
	$content = ob_get_clean();

	$document = new DOMDocument();

	libxml_use_internal_errors( true );
	$document->loadHTML( $content );
	libxml_clear_errors();

	$form = $document->getElementById( 'create-group-form' );

	$document = new DOMDocument();
	$document->appendChild( $document->importNode( $form, true ) );

	/**
	 * Fires at the top of the groups creation template file.
	 *
	 * @since 1.7.0
	 */
	do_action( 'bp_before_create_group_page' );

	/**
	 * Fires before the display of group creation content.
	 *
	 * @since 1.6.0
	 */
	do_action( 'bp_before_create_group_content_template' );

	echo $document->saveHTML();

	/**
	 * Fires after the display of group creation content.
	 *
	 * @since 1.6.0
	 */
	do_action( 'bp_after_create_group_content_template' );

	/**
	 * Fires at the bottom of the groups creation template file.
	 *
	 * @since 1.7.0
	 */
	do_action( 'bp_after_create_group_page' );
}

function enlightenment_bp_groups_directory_name( $args = null ) {
	$defaults = array(
		'container'       => 'h1',
		'container_id'    => '',
		'container_class' => 'page-title',
		'directory_title' => __( 'Groups', 'enlightenment' ),
		'before'          => '',
		'after'           => '',
		'echo'            => true,
	);
	$defaults = apply_filters( 'enlightenment_bp_groups_directory_name_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	$output  = enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'] );
	$output .= $args['before'];

	$output .= esc_html( $args['directory_title'] );

	$output .= $args['after'];
	$output .= enlightenment_close_tag( $args['container'] );

	$output = apply_filters( 'enlightenment_bp_groups_directory_name', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}

function enlightenment_bp_create_group_name( $args = null ) {
	$defaults = array(
		'container'       => 'h1',
		'container_id'    => '',
		'container_class' => 'page-title',
		'create_title'    => __( 'Create a Group', 'enlightenment' ),
		'before'          => '',
		'after'           => '',
		'echo'            => true,
	);
	$defaults = apply_filters( 'enlightenment_bp_create_group_name_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	$output  = enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'] );
	$output .= $args['before'];

	$output .= esc_html( $args['create_title'] );

	$output .= $args['after'];
	$output .= enlightenment_close_tag( $args['container'] );

	$output = apply_filters( 'enlightenment_bp_create_group_name', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}

function enlightenment_bp_group_name( $args = null ) {
	$defaults = array(
		'container'       => 'h1',
		'container_id'    => '',
		'container_class' => 'page-title',
		'before'          => '',
		'after'           => '',
		'echo'            => true,
	);
	$defaults = apply_filters( 'enlightenment_bp_group_name_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	$output  = enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'] );
	$output .= $args['before'];

	$output .= esc_html( bp_get_group_name() );

	$output .= $args['after'];
	$output .= enlightenment_close_tag( $args['container'] );

	$output = apply_filters( 'enlightenment_bp_group_name', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}

function enlightenment_bp_blogs_directory_name( $args = null ) {
	$defaults = array(
		'container'       => 'h1',
		'container_id'    => '',
		'container_class' => 'page-title',
		'directory_title' => __( 'Blogs', 'enlightenment' ),
		'before'          => '',
		'after'           => '',
		'echo'            => true,
	);
	$defaults = apply_filters( 'enlightenment_bp_blogs_directory_name_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	$output  = enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'] );
	$output .= $args['before'];

	$output .= esc_html( $args['directory_title'] );

	$output .= $args['after'];
	$output .= enlightenment_close_tag( $args['container'] );

	$output = apply_filters( 'enlightenment_bp_blogs_directory_name', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}

function enlightenment_bp_create_blog_name( $args = null ) {
	$defaults = array(
		'container'       => 'h1',
		'container_id'    => '',
		'container_class' => 'page-title',
		'create_title'    => __( 'Create a Site', 'enlightenment' ),
		'before'          => '',
		'after'           => '',
		'echo'            => true,
	);
	$defaults = apply_filters( 'enlightenment_bp_create_blog_name_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	$output  = enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'] );
	$output .= $args['before'];

	$output .= esc_html( $args['create_title'] );

	$output .= $args['after'];
	$output .= enlightenment_close_tag( $args['container'] );

	$output = apply_filters( 'enlightenment_bp_create_blog_name', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}

function enlightenment_bp_user_avatar( $args = null ) {
	$defaults = array(
		'container'            => 'figure',
		'container_class'      => 'user-avatar',
		'container_id'         => '',
		'container_extra_atts' => '',
		'item_id'              => bp_displayed_user_id(),
		'type'                 => 'full',
		'width'                => 192,
		'height'               => 192,
		'echo'                 => true,
	);

	$defaults = apply_filters( 'enlightenment_bp_user_avatar_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	$avatar = bp_core_fetch_avatar( $args );

	if( ! $avatar ) {
		return;
	}

	$output  = enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'], $args['container_extra_atts'] );

	$output .= $avatar;

	$output .= enlightenment_close_tag( $args['container'] );

	$output  = apply_filters( 'enlightenment_bp_user_avatar', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}

function enlightenment_bp_user_name( $args = null ) {
	$defaults = array(
		'container'       => 'h1',
		'container_id'    => '',
		'container_class' => 'page-title',
		'user_id'         => bp_displayed_user_id(),
		'before'          => '',
		'after'           => '',
		'echo'            => true,
	);
	$defaults = apply_filters( 'enlightenment_bp_user_name_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	$output  = enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'] );
	$output .= $args['before'];

	$output .= bp_core_get_user_displayname( $args['user_id'] );

	$output .= $args['after'];
	$output .= enlightenment_close_tag( $args['container'] );

	$output = apply_filters( 'enlightenment_bp_user_name', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}

function enlightenment_bp_member_header_actions( $args = null ) {
	$defaults = array(
		'container'            => 'div',
		'container_class'      => 'user-actions btn-group',
		'container_id'         => 'item-buttons',
		'container_extra_atts' => '',
		'echo'                 => true,
	);

	$defaults = apply_filters( 'enlightenment_bp_member_header_actions_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	ob_start();
	/**
	 * Fires in the member header actions section.
	 *
	 * @since 1.2.6
	 */
	do_action( 'bp_member_header_actions' );
	$buttons = ob_get_clean();

	if( empty( $buttons ) ) {
		return;
	}

//	$buttons = str_replace( 'generic-button', 'generic-button btn btn-secondary', $buttons );
//	$buttons = preg_replace('/generic-button/', 'generic-button btn-group', $buttons, 1);

	$output  = enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'], $args['container_extra_atts'] );

	$output .= $buttons;

	$output .= enlightenment_close_tag( $args['container'] );

	$output  = apply_filters( 'enlightenment_bp_member_header_actions', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}

function enlightenment_bp_members_stats( $args = null ) {
	$defaults = array(
		'container'            => 'div',
		'container_class'      => 'members-stats stats',
		'container_id'         => 'members-stats',
		'container_extra_atts' => '',
		'echo'                 => true,
	);

	$defaults = apply_filters( 'enlightenment_bp_members_stats_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	$output  = enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'], $args['container_extra_atts'] );

	$count   = bp_get_total_member_count();

	$output .= sprintf( '<span class="members-count"><strong class="number">%s</strong> %s</span>', $count, _n( 'Member', 'Members', $count, 'enlightenment' ) );

	if( is_user_logged_in() && bp_is_active( 'friends' ) && bp_get_total_friend_count( bp_loggedin_user_id() ) ) {
		$count   = bp_get_total_friend_count( bp_loggedin_user_id() );

		$output .= sprintf( '<span class="friends-count"><strong class="number">%s</strong> %s</span>', $count, _n( 'Friend', 'Friends', $count, 'enlightenment' ) );
	}

	$output .= enlightenment_close_tag( $args['container'] );

	$output  = apply_filters( 'enlightenment_bp_members_stats', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}

function enlightenment_bp_groups_stats( $args = null ) {
	$defaults = array(
		'container'            => 'div',
		'container_class'      => 'groups-stats stats',
		'container_id'         => 'groups-stats',
		'container_extra_atts' => '',
		'echo'                 => true,
	);

	$defaults = apply_filters( 'enlightenment_bp_groups_stats_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	$output  = enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'], $args['container_extra_atts'] );

	$output .= sprintf( '<span class="groups-count"><strong class="number">%s</strong> %s</span>', bp_get_total_group_count(), __( 'Groups', 'enlightenment' ) );

	$output .= enlightenment_close_tag( $args['container'] );

	$output  = apply_filters( 'enlightenment_bp_groups_stats', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}

function enlightenment_bp_group_stats( $args = null ) {
	$defaults = array(
		'container'            => 'div',
		'container_class'      => 'group-stats stats',
		'container_id'         => 'group-stats',
		'container_extra_atts' => '',
		'echo'                 => true,
	);

	$defaults = apply_filters( 'enlightenment_bp_group_stats_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	$output  = enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'], $args['container_extra_atts'] );

	global $groups_template;

	if ( 'public' == $groups_template->group->status ) {
		$type = __( 'Public', 'enlightenment' );
	} elseif ( 'hidden' == $groups_template->group->status ) {
		$type = __( 'Hidden', 'enlightenment' );
	} elseif ( 'private' == $groups_template->group->status ) {
		$type = __( 'Private', 'enlightenment' );
	} else {
		$type = esc_html( ucwords( $groups_template->group->status ) );
	}

	if ( isset( $groups_template->group->total_member_count ) ) {
		$count = (int) $groups_template->group->total_member_count;
	} else {
		$count = 0;
	}

	$output .= sprintf( '<span class="group-visibility"><strong>%s</strong> %s</span>', $type, __( 'Group', 'enlightenment' ) );
	$output .= sprintf( '<span class="group-members-count"><strong class="number">%s</strong> %s</span>', $count, __( 'Members', 'enlightenment' ) );

	$output .= enlightenment_close_tag( $args['container'] );

	$output  = apply_filters( 'enlightenment_bp_group_stats', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}

function enlightenment_bp_blogs_stats( $args = null ) {
	$defaults = array(
		'container'            => 'div',
		'container_class'      => 'blogs-stats stats',
		'container_id'         => 'blogs-stats',
		'container_extra_atts' => '',
		'echo'                 => true,
	);

	$defaults = apply_filters( 'enlightenment_bp_blogs_stats_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	$output  = enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'], $args['container_extra_atts'] );

	$output .= sprintf( '<span class="blogs-count"><strong class="number">%s</strong> %s</span>', bp_get_total_blog_count(), __( 'Sites', 'enlightenment' ) );

	$output .= enlightenment_close_tag( $args['container'] );

	$output  = apply_filters( 'enlightenment_bp_blogs_stats', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}

function enlightenment_bp_follow_stats( $args = null ) {
	if( ! function_exists( 'bp_follow_total_follow_counts' ) ) {
		return;
	}

	$defaults = array(
		'container'            => 'div',
		'container_class'      => 'follow-stats stats',
		'container_id'         => 'follow-stats',
		'container_extra_atts' => '',
		'echo'                 => true,
	);

	$defaults = apply_filters( 'enlightenment_bp_follow_stats_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	$user_id = bp_displayed_user_id();
	if( ! $user_id ) {
		global $members_template;
		$user_id = (int) $members_template->member->id;
	}

	$counts  = bp_follow_total_follow_counts( array( 'user_id' => $user_id ) );

	$output  = enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'], $args['container_extra_atts'] );

	$output .= enlightenment_open_tag( 'span', 'followers' );
	$output .= sprintf( __( '%s Followers', 'enlightenment' ), sprintf( '<span class="number">%s</span>', $counts['followers'] ) );
	$output .= enlightenment_close_tag( 'span' );

	$output .= enlightenment_open_tag( 'span', 'following' );
	$output .= sprintf( __( '%s Following', 'enlightenment' ), sprintf( '<span class="number">%s</span>', $counts['following'] ) );
	$output .= enlightenment_close_tag( 'span' );

	$output .= enlightenment_close_tag( $args['container'] );

	$output  = apply_filters( 'enlightenment_bp_follow_stats', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}

function enlightenment_bp_activity_nav( $args = null ) {
	$defaults = array(
		'container'            => 'nav',
		'container_class'      => 'activity-navigation item-list-tabs',
		'container_id'         => '',
		'container_extra_atts' => ' role="navigation"',
		'echo'                 => true,
	);

	$defaults = apply_filters( 'enlightenment_bp_activity_nav_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	$output  = enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'], $args['container_extra_atts'] );
	$output .= enlightenment_open_tag( 'ul', 'menu nav' );

	ob_start();
	/**
	 * Fires before the listing of activity type tabs.
	 *
	 * @since 1.2.0
	 */
	do_action( 'bp_before_activity_type_tab_all' );
	$output .= ob_get_clean();

	$output .= enlightenment_open_tag( 'li', 'selected', 'activity-all' );
	$output .= sprintf( '<a href="%1$s">%2$s <span>%3$s</span></a>', esc_url( bp_get_activity_directory_permalink() ), __( 'All Members', 'buddypress' ), bp_get_total_member_count() );
	$output .= enlightenment_close_tag( 'li' );

	if( is_user_logged_in() ) {
		if( bp_is_active( 'friends' ) && bp_get_total_friend_count( bp_loggedin_user_id() ) ) {
			$output .= enlightenment_open_tag( 'li', '', 'activity-friends' );
			$output .= sprintf( '<a href="%1$s">%2$s <span>%3$s</span></a>', esc_url( bp_loggedin_user_domain() . bp_get_activity_slug() . '/' . bp_get_friends_slug() . '/' ), __( 'My Friends ', 'buddypress' ), bp_get_total_friend_count( bp_loggedin_user_id() ) );
			$output .= enlightenment_close_tag( 'li' );
		}

		ob_start();
		/**
		 * Fires before the listing of groups activity type tab.
		 *
		 * @since 1.2.0
		 */
		do_action( 'bp_before_activity_type_tab_groups' );
		$output .= ob_get_clean();

		if( bp_is_active( 'groups' ) && bp_get_total_group_count_for_user( bp_loggedin_user_id() ) ) {
			$output .= enlightenment_open_tag( 'li', '', 'activity-groups' );
			$output .= sprintf( '<a href="%1$s">%2$s <span>%3$s</span></a>', esc_url( bp_loggedin_user_domain() . bp_get_activity_slug() . '/' . bp_get_groups_slug() . '/' ), __( 'My Groups ', 'buddypress' ), bp_get_total_group_count_for_user( bp_loggedin_user_id() ) );
			$output .= enlightenment_close_tag( 'li' );
		}

		ob_start();
		/**
		 * Fires before the listing of favorites activity type tab.
		 *
		 * @since 1.2.0
		 */
		do_action( 'bp_before_activity_type_tab_favorites' );
		$output .= ob_get_clean();

		if( bp_get_total_favorite_count_for_user( bp_loggedin_user_id() ) ) {
			$output .= enlightenment_open_tag( 'li', '', 'activity-favorites' );
			$output .= sprintf( '<a href="%1$s">%2$s <span>%3$s</span></a>', esc_url( bp_loggedin_user_domain() . bp_get_activity_slug() . '/favorites/' ), __( 'My Favorites ', 'buddypress' ), bp_get_total_favorite_count_for_user( bp_loggedin_user_id() ) );
			$output .= enlightenment_close_tag( 'li' );
		}

		if( bp_activity_do_mentions() ) {
			ob_start();
			/**
			 * Fires before the listing of mentions activity type tab.
			 *
			 * @since 1.2.0
			 */
			do_action( 'bp_before_activity_type_tab_mentions' );
			$output .= ob_get_clean();

			$output .= enlightenment_open_tag( 'li', '', 'activity-mentions' );
			$output .= sprintf( '<a href="%1$s">%2$s%3$s</a>', esc_url( bp_loggedin_user_domain() . bp_get_activity_slug() . '/mentions/' ), __( 'Mentions', 'buddypress' ), ( bp_get_total_mention_count_for_user( bp_loggedin_user_id() ) ? sprintf( ' <strong><span>%s</span></strong>', sprintf( _nx( '%s new', '%s new', bp_get_total_mention_count_for_user( bp_loggedin_user_id() ), 'Number of new activity mentions', 'buddypress' ), bp_get_total_mention_count_for_user( bp_loggedin_user_id() ) ) ) : '' ) );
			$output .= enlightenment_close_tag( 'li' );
		}
	}

	ob_start();
	/**
	 * Fires after the listing of activity type tabs.
	 *
	 * @since 1.2.0
	 */
	do_action( 'bp_activity_type_tabs' );
	$output .= ob_get_clean();

	$output .= enlightenment_close_tag( 'ul' );
	$output .= enlightenment_close_tag( $args['container'] );

	$output  = apply_filters( 'enlightenment_bp_activity_nav', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}

function enlightenment_bp_members_nav( $args = null ) {
	$defaults = array(
		'container'            => 'nav',
		'container_class'      => 'members-navigation item-list-tabs',
		'container_id'         => '',
		'container_extra_atts' => ' role="navigation"',
		'echo'                 => true,
	);

	$defaults = apply_filters( 'enlightenment_bp_members_nav_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	$output  = enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'], $args['container_extra_atts'] );
	$output .= enlightenment_open_tag( 'ul', 'menu nav' );

	$output .= enlightenment_open_tag( 'li', 'selected', 'members-all' );
	$output .= sprintf( '<a href="%1$s">%2$s <span>%3$s</span></a>', esc_url( bp_get_members_directory_permalink() ), __( 'All Members', 'buddypress' ), bp_get_total_member_count() );
	$output .= enlightenment_close_tag( 'li' );

	if( is_user_logged_in() && bp_is_active( 'friends' ) && bp_get_total_friend_count( bp_loggedin_user_id() ) ) {
		$output .= enlightenment_open_tag( 'li', '', 'members-personal' );
		$output .= sprintf( '<a href="%1$s">%2$s <span>%3$s</span></a>', esc_url( bp_loggedin_user_domain() . bp_get_friends_slug() . '/my-friends/' ), __( 'My Friends ', 'buddypress' ), bp_get_total_friend_count( bp_loggedin_user_id() ) );
		$output .= enlightenment_close_tag( 'li' );
	}

	ob_start();
	/**
	 * Fires inside the members directory member types.
	 *
	 * @since 1.5.0
	 */
	do_action( 'bp_members_directory_member_types' );
	$output .= ob_get_clean();

	$output .= enlightenment_close_tag( 'ul' );
	$output .= enlightenment_close_tag( $args['container'] );

	$output  = apply_filters( 'enlightenment_bp_members_nav', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}

function enlightenment_bp_groups_nav( $args = null ) {
	$defaults = array(
		'container'            => 'nav',
		'container_class'      => 'groups-navigation item-list-tabs',
		'container_id'         => '',
		'container_extra_atts' => ' role="navigation"',
		'echo'                 => true,
	);

	$defaults = apply_filters( 'enlightenment_bp_groups_nav_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	$output  = enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'], $args['container_extra_atts'] );
	$output .= enlightenment_open_tag( 'ul', 'menu nav' );

	$output .= enlightenment_open_tag( 'li', bp_is_groups_directory() ? 'selected' : '', 'groups-all' );
	$output .= sprintf( '<a href="%1$s">%2$s <span>%3$s</span></a>', esc_url( bp_get_groups_directory_permalink() ), __( 'All Groups', 'buddypress' ), bp_get_total_group_count() );
	$output .= enlightenment_close_tag( 'li' );

	if( is_user_logged_in() && bp_get_total_group_count_for_user( bp_loggedin_user_id() ) ) {
		$output .= enlightenment_open_tag( 'li', '', 'groups-personal' );
		$output .= sprintf( '<a href="%1$s">%2$s <span>%3$s</span></a>', esc_url( bp_loggedin_user_domain() . bp_get_groups_slug() . '/my-groups/' ), __( 'My Groups', 'buddypress' ), bp_get_total_group_count_for_user( bp_loggedin_user_id() ) );
		$output .= enlightenment_close_tag( 'li' );
	}

	ob_start();
	/**
	 * Fires inside the groups directory group filter input.
	 *
	 * @since 1.5.0
	 */
	do_action( 'bp_groups_directory_group_filter' );
	$output .= ob_get_clean();

	$output .= enlightenment_close_tag( 'ul' );
	$output .= enlightenment_close_tag( $args['container'] );

	$output  = apply_filters( 'enlightenment_bp_groups_nav', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}

function enlightenment_bp_blogs_nav( $args = null ) {
	$defaults = array(
		'container'            => 'nav',
		'container_class'      => 'blogs-navigation item-list-tabs',
		'container_id'         => '',
		'container_extra_atts' => ' role="navigation"',
		'echo'                 => true,
	);

	$defaults = apply_filters( 'enlightenment_bp_blogs_nav_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	$output  = enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'], $args['container_extra_atts'] );
	$output .= enlightenment_open_tag( 'ul', 'menu nav' );

	$output .= enlightenment_open_tag( 'li', 'selected', 'blogs-all' );
	$output .= sprintf( '<a href="%1$s">%2$s <span>%3$s</span></a>', esc_url( bp_get_root_domain() . '/' . bp_get_blogs_root_slug() ), __( 'All Sites', 'buddypress' ), bp_get_total_blog_count() );
	$output .= enlightenment_close_tag( 'li' );

	if( is_user_logged_in() && bp_get_total_blog_count_for_user( bp_loggedin_user_id() ) ) {
		$output .= enlightenment_open_tag( 'li', '', 'blogs-personal' );
		$output .= sprintf( '<a href="%1$s">%2$s <span>%3$s</span></a>', esc_url( bp_loggedin_user_domain() . bp_get_blogs_slug() ), __( 'My Sites', 'buddypress' ), bp_get_total_blog_count_for_user( bp_loggedin_user_id() ) );
		$output .= enlightenment_close_tag( 'li' );
	}

	ob_start();
	/**
	 * Fires inside the unordered list displaying blog types.
	 *
	 * @since 1.5.0
	 */
	do_action( 'bp_blogs_directory_blog_types' );
	$output .= ob_get_clean();

	$output .= enlightenment_close_tag( 'ul' );
	$output .= enlightenment_close_tag( $args['container'] );

	$output  = apply_filters( 'enlightenment_bp_blogs_nav', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}

function enlightenment_bp_member_types( $args = null ) {
	$defaults = array(
		'container'            => 'div',
		'container_class'      => 'member-types item-list-tabs',
		'container_id'         => 'subnav',
		'container_extra_atts' => ' role="navigation"',
		'echo'                 => true,
	);

	$defaults = apply_filters( 'enlightenment_bp_member_types_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	$output  = enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'], $args['container_extra_atts'] );
	$output .= enlightenment_open_tag( 'ul' );

	ob_start();
	/**
	 * Fires inside the members directory member sub-types.
	 *
	 * @since 1.5.0
	 */
	do_action( 'bp_members_directory_member_sub_types' );
	$output .= ob_get_clean();

	$output .= enlightenment_open_tag( 'li', 'last filter', 'members-order-select' );
	$output .= sprintf( '<label for="members-order-by">%s</label>', __( 'Order By:', 'enlightenment' ) );

	$output .= enlightenment_open_tag( 'select', '', 'members-order-by' );

	$output .= sprintf( '<option value="active">%s</option>', __( 'Last Active', 'enlightenment' ) );
	$output .= sprintf( '<option value="newest">%s</option>', __( 'Newest Registered', 'enlightenment' ) );

	if( bp_is_active( 'xprofile' ) ) {
		$output .= sprintf( '<option value="alphabetical">%s</option>', __( 'Alphabetical', 'enlightenment' ) );
	}

	ob_start();
	/**
	 * Fires inside the members directory member order options.
	 *
	 * @since 1.2.0
	 */
	do_action( 'bp_members_directory_order_options' );
	$output .= ob_get_clean();

	$output .= enlightenment_close_tag( 'select' );

	$output .= enlightenment_close_tag( 'li' );

	$output .= enlightenment_close_tag( 'ul' );
	$output .= enlightenment_close_tag( $args['container'] );

	$output  = apply_filters( 'enlightenment_bp_member_types', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}

function enlightenment_bp_groups_directory_group_types( $args = null ) {
	$defaults = array(
		'container'            => 'div',
		'container_class'      => 'groups-directory-group-types item-list-tabs',
		'container_id'         => 'subnav',
		'container_extra_atts' => ' role="navigation"',
		'echo'                 => true,
	);

	$defaults = apply_filters( 'enlightenment_bp_groups_directory_group_types_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	$output  = enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'], $args['container_extra_atts'] );
	$output .= enlightenment_open_tag( 'ul' );

	ob_start();
	/**
	 * Fires inside the groups directory group types.
	 *
	 * @since 1.2.0
	 */
	do_action( 'bp_groups_directory_group_types' );
	$output .= ob_get_clean();

	$output .= enlightenment_open_tag( 'li', 'last filter', 'groups-order-select' );
	$output .= sprintf( '<label for="groups-order-by">%s</label>', __( 'Order By:', 'enlightenment' ) );

	$output .= enlightenment_open_tag( 'select', '', 'groups-order-by' );

	$output .= sprintf( '<option value="active">%s</option>', __( 'Last Active', 'enlightenment' ) );
	$output .= sprintf( '<option value="popular">%s</option>', __( 'Most Members', 'enlightenment' ) );
	$output .= sprintf( '<option value="newest">%s</option>', __( 'Newly Created', 'enlightenment' ) );
	$output .= sprintf( '<option value="alphabetical">%s</option>', __( 'Alphabetical', 'enlightenment' ) );

	ob_start();
	/**
	 * Fires inside the groups directory group order options.
	 *
	 * @since 1.2.0
	 */
	do_action( 'bp_groups_directory_order_options' );
	$output .= ob_get_clean();

	$output .= enlightenment_close_tag( 'select' );

	$output .= enlightenment_close_tag( 'li' );

	$output .= enlightenment_close_tag( 'ul' );
	$output .= enlightenment_close_tag( $args['container'] );

	$output  = apply_filters( 'enlightenment_bp_groups_directory_group_types', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}

function enlightenment_bp_blog_types( $args = null ) {
	$defaults = array(
		'container'            => 'div',
		'container_class'      => 'blog-types item-list-tabs',
		'container_id'         => 'subnav',
		'container_extra_atts' => ' role="navigation"',
		'echo'                 => true,
	);

	$defaults = apply_filters( 'enlightenment_bp_blog_types_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	$output  = enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'], $args['container_extra_atts'] );
	$output .= enlightenment_open_tag( 'ul' );

	ob_start();
	/**
	 * Fires inside the unordered list displaying blog sub-types.
	 *
	 * @since 1.5.0
	 */
	do_action( 'bp_blogs_directory_blog_sub_types' );
	$output .= ob_get_clean();

	$output .= enlightenment_open_tag( 'li', 'last filter', 'blogs-order-select' );
	$output .= sprintf( '<label for="blogs-order-by">%s</label>', __( 'Order By:', 'enlightenment' ) );

	$output .= enlightenment_open_tag( 'select', '', 'blogs-order-by' );

	$output .= sprintf( '<option value="active">%s</option>', __( 'Last Active', 'enlightenment' ) );
	$output .= sprintf( '<option value="newest">%s</option>', __( 'Newly Created', 'enlightenment' ) );
	$output .= sprintf( '<option value="alphabetical">%s</option>', __( 'Alphabetical', 'enlightenment' ) );

	ob_start();
	/**
	 * Fires inside the select input listing blogs orderby options.
	 *
	 * @since 1.2.0
	 */
	do_action( 'bp_blogs_directory_order_options' );
	$output .= ob_get_clean();

	$output .= enlightenment_close_tag( 'select' );

	$output .= enlightenment_close_tag( 'li' );

	$output .= enlightenment_close_tag( 'ul' );
	$output .= enlightenment_close_tag( $args['container'] );

	$output  = apply_filters( 'enlightenment_bp_blog_types', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}

function enlightenment_bp_displayed_user_nav( $args = null ) {
	$defaults = array(
		'container'            => 'nav',
		'container_class'      => 'profile-navigation item-list-tabs no-ajax',
		'container_id'         => 'object-nav',
		'container_extra_atts' => ' role="navigation"',
		'echo'                 => true,
	);

	$defaults = apply_filters( 'enlightenment_bp_displayed_user_nav_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	ob_start();
	bp_get_displayed_user_nav();
	/**
	 * Fires after the display of member options navigation.
	 *
	 * @since 1.2.4
	 */
	do_action( 'bp_member_options_nav' );
	$nav = ob_get_clean();

	if( empty( $nav ) ) {
		return;
	}

	$nav = str_replace( 'class="current selected"', 'class="current selected active"', $nav );

	$output  = enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'], $args['container_extra_atts'] );
	$output .= enlightenment_open_tag( 'ul', 'menu nav' );

	$output .= $nav;

	$output .= enlightenment_close_tag( 'ul' );
	$output .= enlightenment_close_tag( $args['container'] );

	$output  = apply_filters( 'enlightenment_bp_displayed_user_nav', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}

function enlightenment_bp_activity_post_form($args = null ) {
	if( bp_is_user() ) {
		do_action( 'bp_before_member_activity_post_form' );
		if( is_user_logged_in() && bp_is_my_profile() && ( ! bp_current_action() || bp_is_current_action( 'just-me' ) ) ) {
			bp_locate_template( array( 'activity/post-form.php'), true );
		}
		do_action( 'bp_after_member_activity_post_form' );
	} elseif( bp_is_group() ) {
		/**
		 * Fires before the display of the group activity post form.
		 *
		 * @since 1.2.0
		 */
		do_action( 'bp_before_group_activity_post_form' );

		if ( is_user_logged_in() && bp_group_is_member() ) {
			bp_get_template_part( 'activity/post-form' );
		}

		/**
		 * Fires after the display of the group activity post form.
		 *
		 * @since 1.2.0
		 */
		do_action( 'bp_after_group_activity_post_form' );
	} elseif( bp_is_activity_component() ) {
		/**
		 * Fires before the activity directory display content.
		 *
		 * @since 1.2.0
		 */
		do_action( 'bp_before_directory_activity_content' );

		if ( is_user_logged_in() ) {
			bp_get_template_part( 'activity/post-form' );
		}
	}
	return;

	$defaults = array(
		'container'            => 'form',
		'container_class'      => 'activity-post-form',
		'container_id'         => 'whats-new-form',
		'container_extra_atts' => array(
			'action' => bp_get_activity_post_form_action(),
			'method' => 'post',
			'name'   => 'whats-new-form',
			'role'   => 'complementary',
		),
		'echo'                 => true,
	);

	$defaults = apply_filters( 'enlightenment_bp_activity_post_form_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	$output  = '';

	ob_start();
	/**
	 * Fires before the display of the member activity post form.
	 *
	 * @since 1.2.0
	 */
	do_action( 'bp_before_member_activity_post_form' );
	$output .= ob_get_clean();

	if ( is_user_logged_in() && bp_is_my_profile() && ( ! bp_current_action() || bp_is_current_action( 'just-me' ) ) ) {
		$output .= enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'], $args['container_extra_atts'] );

		ob_start();
		/**
		 * Fires before the activity post form.
		 *
		 * @since 1.2.0
		 */
		do_action( 'bp_before_activity_post_form' );
		$output .= ob_get_clean();

		$output .= '<p class="activity-greeting">';
		if ( bp_is_group() ) {
			$output .= sprintf( __( "What's new in %s, %s?", 'buddypress' ), bp_get_group_name(), bp_get_user_firstname( bp_get_loggedin_user_fullname() ) );
		} else {
			$output .= sprintf( __( "What's new, %s?", 'buddypress' ), bp_get_user_firstname( bp_get_loggedin_user_fullname() ) );
		}
		$output .= '</p>';

		$output .= '<div id="whats-new-content">';

		$output .= '<div id="whats-new-textarea">';

		$output .= '<label for="whats-new" class="bp-screen-reader-text">';
		$output .= __( 'Post what\'s new', 'buddypress' );
		$output .= '</label>';

		$output .= '<textarea class="bp-suggestions" name="whats-new" id="whats-new" cols="50" rows="10"';
		if ( bp_is_group() ) {
			$output .= sprintf( ' data-suggestions-group-id="%s"', esc_attr( (int) bp_get_current_group_id() ) );
		}
		$output .= '>';
		if ( isset( $_GET['r'] ) ) {
			$output .= sprintf( '@%s', esc_textarea( $_GET['r'] ) );
		}
		$output .= '</textarea>';
		$output .= '</div>';

		$output .= '<div id="whats-new-options">';

		$output .= '<div id="whats-new-submit">';
		$output .= sprintf( '<input type="submit" name="aw-whats-new-submit" id="aw-whats-new-submit" value="%s" />', esc_attr( 'Post Update', 'buddypress' ) );
		$output .= '</div>';

		if ( bp_is_active( 'groups' ) && !bp_is_my_profile() && !bp_is_group() ) {
			$output .= '<div id="whats-new-post-in-box">';
			$output .= __( 'Post in', 'buddypress' );
			$output .= sprintf( '<label for="whats-new-post-in" class="bp-screen-reader-text">%s</label>', __( 'Post in', 'buddypress' ) );

			$output .= '<select id="whats-new-post-in" name="whats-new-post-in">';
			$output .= sprintf( '<option selected="selected" value="0">%s</option>', __( 'My Profile', 'buddypress' ) );
			if( bp_has_groups( 'user_id=' . bp_loggedin_user_id() . '&type=alphabetical&max=100&per_page=100&populate_extras=0&update_meta_cache=0' ) ) {
				while ( bp_groups() ) {
					bp_the_group();
					$output .= sprintf( '<option value="<?php bp_group_id(); ?>">%s</option>', bp_get_group_name() );
				}
			}
			$output .= '</select>';
			$output .= '</div>';
			$output .= '<input type="hidden" id="whats-new-post-object" name="whats-new-post-object" value="groups" />';
		} elseif( bp_is_group_activity() ) {
			$output .= '<input type="hidden" id="whats-new-post-object" name="whats-new-post-object" value="groups" />';
			$output .= sprintf( '<input type="hidden" id="whats-new-post-in" name="whats-new-post-in" value="%s" />', bp_get_group_id() );
		}

		ob_start();
		/**
		 * Fires at the end of the activity post form markup.
		 *
		 * @since 1.2.0
		 */
		do_action( 'bp_activity_post_form_options' );
		$output .= ob_get_clean();

		$output .= '</div>';
		$output .= '</div>';

		ob_start();
		wp_nonce_field( 'post_update', '_wpnonce_post_update' );

		/**
		 * Fires after the activity post form.
		 *
		 * @since 1.2.0
		 */
		do_action( 'bp_after_activity_post_form' );
		$output .= ob_get_clean();

		$output .= enlightenment_close_tag( $args['container'] );
	}

	ob_start();
	/**
	 * Fires after the display of the member activity post form.
	 *
	 * @since 1.2.0
	 */
	do_action( 'bp_after_member_activity_post_form' );
	$output .= ob_get_clean();

	$output  = apply_filters( 'enlightenment_bp_activity_post_form', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}

function enlightenment_bp_user_activity_nav( $args = null ) {
	$defaults = array(
		'container'            => 'nav',
		'container_class'      => 'user-activity-nav item-list-tabs no-ajax',
		'container_id'         => 'subnav',
		'container_extra_atts' => ' role="navigation"',
		'echo'                 => true,
	);

	$defaults = apply_filters( 'enlightenment_bp_user_activity_nav_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	$options  = enlightenment_open_tag( 'ul', 'options-nav menu nav' );

	ob_start();
	bp_get_options_nav();
	$options .= ob_get_clean();

	$options .= enlightenment_close_tag( 'ul' );

	$options  = apply_filters( 'enlightenment_bp_get_options_nav', $options );

	$filter  = enlightenment_open_tag( 'div', 'activity-filter', 'activity-filter-select' );
	$filter .= sprintf( '<label for="activity-filter-by" class="screen-reader-text sr-only">%s</label>', __( 'Show:', 'buddypress' ) );
	$filter .= enlightenment_open_tag( 'select', '', 'activity-filter-by' );
	$filter .= sprintf( '<option value="-1">%s</option>', __( 'Everything', 'enlightenment' ) );

	ob_start();
	bp_activity_show_filters();
	/**
	 * Fires inside the select input for member activity filter options.
	 *
	 * @since 1.2.0
	 */
	do_action( 'bp_member_activity_filter_options' );
	$filter .= ob_get_clean();
	$filter .= enlightenment_close_tag( 'select' );
	$filter .= enlightenment_close_tag( 'div' );

	$filter  = apply_filters( 'enlightenment_bp_activity_show_filters', $filter );

	$output  = enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'], $args['container_extra_atts'] );
	$output .= $options;
	$output .= $filter;
	$output .= enlightenment_close_tag( $args['container'] );

	$output  = apply_filters( 'enlightenment_bp_user_activity_nav', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}

function enlightenment_bp_activity_filter( $args = null ) {
	$defaults = array(
		'container'            => 'nav',
		'container_class'      => 'item-list-tabs no-ajax',
		'container_id'         => 'subnav',
		'container_extra_atts' => ' role="navigation"',
		'echo'                 => true,
	);

	$defaults = apply_filters( 'enlightenment_bp_activity_filter_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	$output  = enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'], $args['container_extra_atts'] );
	$output .= enlightenment_open_tag( 'ul' );

	$output .= enlightenment_open_tag( 'li', 'feed' );
	$output .= sprintf( '<a href="%1$s" title="%2$s">%3$s</a>', bp_get_sitewide_activity_feed_link(), __( 'RSS Feed', 'enlightenment' ), __( 'RSS', 'enlightenment' ) );
	$output .= enlightenment_close_tag( 'li' );

	ob_start();
	/**
	 * Fires before the display of the activity syndication options.
	 *
	 * @since 1.2.0
	 */
	do_action( 'bp_activity_syndication_options' );
	$output .= ob_get_clean();

	$output .= enlightenment_open_tag( 'li', 'activity-filter last', 'activity-filter-select' );
	$output .= sprintf( '<label for="activity-filter-by" class="screen-reader-text sr-only">%s</label>', __( 'Show:', 'buddypress' ) );
	$output .= enlightenment_open_tag( 'select', '', 'activity-filter-by' );
	$output .= sprintf( '<option value="-1">%s</option>', __( 'Everything', 'enlightenment' ) );

	ob_start();
	bp_activity_show_filters();
	/**
	 * Fires inside the select input for activity filter by options.
	 *
	 * @since 1.2.0
	 */
	do_action( 'bp_activity_filter_options' );
	$output .= ob_get_clean();
	$output .= enlightenment_close_tag( 'select' );
	$output .= enlightenment_close_tag( 'li' );

	$output .= enlightenment_close_tag( 'ul' );
	$output .= enlightenment_close_tag( $args['container'] );

	$output  = apply_filters( 'enlightenment_bp_activity_filter', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}

function enlightenment_bp_group_activity_nav( $args = null ) {
	$defaults = array(
		'container'            => 'nav',
		'container_class'      => 'group-activity-nav item-list-tabs no-ajax',
		'container_id'         => 'subnav',
		'container_extra_atts' => ' role="navigation"',
		'echo'                 => true,
	);

	$defaults = apply_filters( 'enlightenment_bp_group_activity_nav_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	$output  = enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'], $args['container_extra_atts'] );
	$output .= enlightenment_open_tag( 'ul' );

	$output .= enlightenment_open_tag( 'li', 'feed' );
	$output .= sprintf( '<a href="%1$s" title="%2$s">%3$s</a>', bp_get_group_activity_feed_link(), __( 'RSS Feed', 'enlightenment' ), __( 'RSS', 'enlightenment' ) );
	$output .= enlightenment_close_tag( 'li' );

	ob_start();
	/**
	 * Fires inside the syndication options list, after the RSS option.
	 *
	 * @since 1.2.0
	 */
	do_action( 'bp_group_activity_syndication_options' );
	$output .= ob_get_clean();

	$output .= enlightenment_open_tag( 'li', 'activity-filter last', 'activity-filter-select' );
	$output .= sprintf( '<label for="activity-filter-by" class="screen-reader-text sr-only">%s</label>', __( 'Show:', 'buddypress' ) );
	$output .= enlightenment_open_tag( 'select', '', 'activity-filter-by' );
	$output .= sprintf( '<option value="-1">%s</option>', __( 'Everything', 'enlightenment' ) );

	ob_start();
	bp_activity_show_filters( 'group' );
	/**
	 * Fires inside the select input for group activity filter options.
	 *
	 * @since 1.2.0
	 */
	do_action( 'bp_group_activity_filter_options' );
	$output .= ob_get_clean();
	$output .= enlightenment_close_tag( 'select' );
	$output .= enlightenment_close_tag( 'li' );

	$output .= enlightenment_close_tag( 'ul' );
	$output .= enlightenment_close_tag( $args['container'] );

	$output  = apply_filters( 'enlightenment_bp_group_activity_nav', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}

function enlightenment_bp_get_options_nav_dropdown( $output ) {
	$bp = buddypress();

	// If we are looking at a member profile, then the we can use the current
	// component as an index. Otherwise we need to use the component's root_slug
	$component_index = ! empty( $bp->displayed_user ) ? bp_current_component() : bp_get_root_slug( bp_current_component() );
	$selected_item   = bp_current_action();

	// Default to the Members nav.
	if ( ! bp_is_single_item() ) {
		$secondary_nav_items = $bp->members->nav->get_secondary( array( 'parent_slug' => $component_index ) );

		if ( ! $secondary_nav_items ) {
			return $output;
		}

	// For a single item, try to use the component's nav.
	} else {
		$current_item = bp_current_item();
		$single_item_component = bp_current_component();

		// If the nav is not defined by the parent component, look in the Members nav.
		if ( ! isset( $bp->{$single_item_component}->nav ) ) {
			$secondary_nav_items = $bp->members->nav->get_secondary( array( 'parent_slug' => $current_item ) );
		} else {
			$secondary_nav_items = $bp->{$single_item_component}->nav->get_secondary( array( 'parent_slug' => $current_item ) );
		}

		if ( ! $secondary_nav_items ) {
			return $output;
		}
	}

	$output  = enlightenment_open_tag( 'div', 'options-nav dropdown', 'options-nav-dropdown' );

	// Loop through each navigation item.
	foreach ( $secondary_nav_items as $subnav_item ) {
		if ( empty( $subnav_item->user_has_access ) ) {
			continue;
		}

		// If the current action or an action variable matches the nav item id, then show it first.
		if ( $subnav_item->slug === $selected_item ) {
			$output .= enlightenment_open_tag( 'a', 'dropdown-toggle', '', array(
				'href'          => esc_url( $subnav_item['link'] ),
				'data-toggle'   => 'dropdown',
				'data-target'   => 'options-nav-dropdown',
				'aria-haspopup' => 'true',
				'aria-expanded' => 'false',
			) );
			$output .= $subnav_item['name'];
			$output .= enlightenment_close_tag( 'a' );
		}
	}

	$output .= enlightenment_open_tag( 'ul', 'menu nav dropdown-menu' );

	// Loop through each navigation item
	foreach ( $secondary_nav_items as $subnav_item ) {
		if ( empty( $subnav_item->user_has_access ) ) {
			continue;
		}

		// If the current action or an action variable matches the nav item id, then add a highlight CSS class.
		if ( $subnav_item->slug === $selected_item ) {
			$selected = ' class="current selected"';
		} else {
			$selected = '';
		}

		// List type depends on our current component
		$list_type = bp_is_group() ? 'groups' : 'personal';

		/**
		 * Filters the "options nav", the secondary-level single item navigation menu.
		 *
		 * This is a dynamic filter that is dependent on the provided css_id value.
		 *
		 * @since 1.1.0
		 *
		 * @param string $value         HTML list item for the submenu item.
		 * @param array  $subnav_item   Submenu array item being displayed.
		 * @param string $selected_item Current action.
		 */
		$output .= apply_filters( 'bp_get_options_nav_' . $subnav_item->css_id, '<li id="' . esc_attr( $subnav_item->css_id . '-' . $list_type . '-li' ) . '" ' . $selected . '><a id="' . esc_attr( $subnav_item->css_id ) . '" href="' . esc_url( $subnav_item->link ) . '">' . $subnav_item->name . '</a></li>', $subnav_item, $selected_item );
	}

	$output .= enlightenment_close_tag( 'ul' );
	$output .= enlightenment_close_tag( 'div' );

	return $output;
}
add_filter( 'enlightenment_bp_get_options_nav', 'enlightenment_bp_get_options_nav_dropdown' );

function enlightenment_bp_activity_loop( $args = null ) {
	do_action( 'bp_before_member_activity_content' );
	echo enlightenment_open_tag( 'div', 'activity' );
	bp_locate_template( array( 'activity/activity-loop.php' ), true );
	echo enlightenment_close_tag( 'div' );
	do_action( 'bp_after_member_activity_content' );
	return;

	$defaults = array(
		'container'            => 'div',
		'container_class'      => 'activity',
		'container_id'         => '',
		'container_extra_atts' => '',
		'echo'                 => true,
	);

	$defaults = apply_filters( 'enlightenment_bp_activity_loop_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	$output  = '';
	ob_start();
	/**
	 * Fires before the display of the member activities list.
	 *
	 * @since 1.2.0
	 */
	do_action( 'bp_before_member_activity_content' );
	$output .= ob_get_clean();

	$output .= enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'], $args['container_extra_atts'] );
	ob_start();
	/**
	 * Fires before the start of the activity loop.
	 *
	 * @since 1.2.0
	 */
	do_action( 'bp_before_activity_loop' );
	$output .= ob_get_clean();

	if ( bp_has_activities( bp_ajax_querystring( 'activity' ) ) ) {
		if( empty( $_POST['page'] ) ) {
			$output .= enlightenment_open_tag( 'div', 'activity-list item-list', 'activity-stream' );
		}

		while( bp_activities() ) {
			bp_the_activity();

			$output .= enlightenment_bp_activity_entry( array( 'echo' => false ) );
		}

		if( empty( $_POST['page'] ) ) {
			$output .= enlightenment_close_tag( 'div' );
		}
	} else {
		$output .= enlightenment_open_tag( 'div', 'info alert alert-warning', 'message' );
		$output .= __( 'Sorry, there was no activity found. Please try a different filter.', 'buddypress' );
		$output .= enlightenment_close_tag( 'div' );
	}

	ob_start();
	/**
	 * Fires after the finish of the activity loop.
	 *
	 * @since 1.2.0
	 */
	do_action( 'bp_after_activity_loop' );
	$output .= ob_get_clean();

	if( empty( $_POST['page'] ) ) {
		$output .= enlightenment_open_tag( 'form', '', 'activity-loop-form', array(
			'name'   => 'activity-loop-form',
			'action' => '',
			'method' => 'post',
		) );
		$output .= wp_nonce_field( 'activity_filter', '_wpnonce_activity_filter', true, false );
		$output .= enlightenment_close_tag( 'form' );
	}

	$output .= enlightenment_close_tag( $args['container'] );

	ob_start();
	/**
	 * Fires after the display of the member activities list.
	 *
	 * @since 1.2.0
	 */
	do_action( 'bp_after_member_activity_content' );
	$output .= ob_get_clean();

	$output  = apply_filters( 'enlightenment_bp_activity_loop', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}

function enlightenment_bp_single_activity() {
	echo enlightenment_open_tag( 'div', 'activity no-ajax' );

	if ( bp_has_activities( 'display_comments=threaded&show_hidden=true&include=' . bp_current_action() ) ) {
		echo enlightenment_open_tag( 'ul', 'activity-list item-list', 'activity-stream' );

		while ( bp_activities() ) {
			bp_the_activity();
			bp_get_template_part( 'activity/entry' );
		}

		echo enlightenment_close_tag( 'ul' );
	}

	echo enlightenment_close_tag( 'div' );
}

function enlightenment_bp_activity_entry( $args = null ) {
	$defaults = array(
		'container'            => 'article',
		'container_class'      => bp_get_activity_css_class(),
		'container_id'         => sprintf( 'activity-%s', bp_get_activity_id() ),
		'container_extra_atts' => '',
		'echo'                 => true,
	);

	$defaults = apply_filters( 'enlightenment_bp_activity_entry_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	$output  = '';
	ob_start();
	/**
	 * Fires before the display of an activity entry.
	 *
	 * @since 1.2.0
	 */
	do_action( 'bp_before_activity_entry' );
	$output .= ob_get_clean();

	$output .= enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'], $args['container_extra_atts'] );

	$output .= enlightenment_open_tag( 'div', 'activity-avatar' );
	$output .= enlightenment_open_tag( 'a', '', '', array( 'href' => bp_get_activity_user_link() ) );
	$output .= bp_get_activity_avatar( array(
		'width'  => 64,
		'height' => 64,
	) );
	$output .= enlightenment_close_tag( 'a' );
	$output .= enlightenment_close_tag( 'div' );

	$output .= enlightenment_open_tag( 'div', 'activity-content' );

	$output .= enlightenment_open_tag( 'div', 'activity-header' );
	$output .= bp_get_activity_action();
	$output .= enlightenment_close_tag( 'div' );

	if( bp_activity_has_content() ) {
		$output .= enlightenment_open_tag( 'div', 'activity-inner' );
		$output .= bp_get_activity_content_body();
		$output .= enlightenment_close_tag( 'div' );
	}

	ob_start();
	/**
	 * Fires after the display of an activity entry content.
	 *
	 * @since 1.2.0
	 */
	do_action( 'bp_activity_entry_content' );
	$output .= ob_get_clean();

	$output .= enlightenment_open_tag( 'div', 'activity-meta' );
	if( bp_get_activity_type() == 'activity_comment' ) {
		$output .= enlightenment_open_tag( 'a', 'button view bp-secondary-action', '', array(
			'href'  => bp_get_activity_thread_permalink(),
			'title' => esc_attr( 'View Conversation', 'buddypress' ),
		) );
		$output .= __( 'View Conversation', 'buddypress' );
		$output .= enlightenment_close_tag( 'a' );
	}

	if( is_user_logged_in() ) {
		if( bp_activity_can_favorite() ) {
			if( bp_get_activity_is_favorite() ) {
				$output .= enlightenment_open_tag( 'a', 'button unfav bp-secondary-action', '', array(
					'href'  => bp_get_activity_unfavorite_link(),
					'title' => esc_attr( 'Unlike', 'enlightenment' ),
				) );
				$output .= '<i class="fa fa-heart"></i> ';
				$output .= __( 'Unlike', 'enlightenment' );
				$output .= enlightenment_close_tag( 'a' );
			} else {
				$output .= enlightenment_open_tag( 'a', 'button fav bp-secondary-action', '', array(
					'href'  => bp_get_activity_favorite_link(),
					'title' => esc_attr( 'Like', 'enlightenment' ),
				) );
				$output .= '<i class="fa fa-heart"></i> ';
				$output .= __( 'Like', 'enlightenment' );
				$output .= enlightenment_close_tag( 'a' );
			}
		}

		if( bp_activity_can_comment() ) {
			$output .= enlightenment_open_tag( 'a', 'button acomment-reply bp-primary-action', sprintf( 'acomment-comment-%s', bp_get_activity_id() ), array(
				'href'  => bp_get_activity_comment_link(),
				'title' => esc_attr( 'View Conversation', 'buddypress' ),
			) );
			$output .= '<i class="fa fa-comment"></i> ';
			$output .= sprintf( __( 'Comment %s', 'buddypress' ), '<span>' . bp_activity_get_comment_count() . '</span>' );
			$output .= enlightenment_close_tag( 'a' );
		}

		if( bp_activity_user_can_delete() ) {
			$output .= bp_get_activity_delete_link();
		}

		ob_start();
		/**
		 * Fires at the end of the activity entry meta data area.
		 *
		 * @since 1.2.0
		 */
		do_action( 'bp_activity_entry_meta' );
		$output .= ob_get_clean();
	}
	$output .= enlightenment_close_tag( 'div' );

	$output .= enlightenment_close_tag( 'div' );



	$output .= enlightenment_close_tag( $args['container'] );

	ob_start();
	/**
	 * Fires after the display of an activity entry.
	 *
	 * @since 1.2.0
	 */
	do_action( 'bp_after_activity_entry' );
	$output .= ob_get_clean();

	$output  = apply_filters( 'enlightenment_bp_activity_entry', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}

function enlightenment_bp_members_loop( $args = null ) {
	$defaults = array(
		'container'            => 'div',
		'container_class'      => 'members dir-list',
		'container_id'         => 'members-dir-list',
		'container_extra_atts' => '',
		'echo'                 => true,
	);

	$defaults = apply_filters( 'enlightenment_bp_members_loop_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	$output  = enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'], $args['container_extra_atts'] );

	ob_start();
	bp_get_template_part( 'members/members-loop' );
	$output .= ob_get_clean();

	$output .= enlightenment_close_tag( $args['container'] );

	$output  = apply_filters( 'enlightenment_bp_members_loop', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}

function enlightenment_bp_groups_loop( $args = null ) {
	$defaults = array(
		'container'            => 'div',
		'container_class'      => 'groups dir-list',
		'container_id'         => 'groups-dir-list',
		'container_extra_atts' => '',
		'echo'                 => true,
	);

	$defaults = apply_filters( 'enlightenment_bp_groups_loop_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	$output  = enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'], $args['container_extra_atts'] );
	$output .= enlightenment_open_tag( 'form', 'dir-form', 'groups-directory-form', array(
		'action' => '',
		'method' => 'post',
	) );

	ob_start();
	bp_get_template_part( 'groups/groups-loop' );
	$output .= ob_get_clean();

	$output .= enlightenment_close_tag( 'form' );
	$output .= enlightenment_close_tag( $args['container'] );

	$output  = apply_filters( 'enlightenment_bp_groups_loop', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}

function enlightenment_bp_blogs_loop( $args = null ) {
	$defaults = array(
		'container'            => 'div',
		'container_class'      => 'blogs dir-list',
		'container_id'         => 'blogs-dir-list',
		'container_extra_atts' => '',
		'echo'                 => true,
	);

	$defaults = apply_filters( 'enlightenment_bp_blogs_loop_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	$output  = enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'], $args['container_extra_atts'] );

	ob_start();
	bp_get_template_part( 'blogs/blogs-loop' );
	$output .= ob_get_clean();

	$output .= enlightenment_close_tag( $args['container'] );

	$output  = apply_filters( 'enlightenment_bp_blogs_loop', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}

function enlightenment_bp_blog_create_form( $args = null ) {
	$defaults = array(
		'container'            => 'div',
		'container_class'      => '',
		'container_id'         => '',
		'container_extra_atts' => '',
		'echo'                 => true,
	);

	$defaults = apply_filters( 'enlightenment_bp_blog_create_form_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	$output  = enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'], $args['container_extra_atts'] );

	ob_start();
	bp_get_template_part( 'blogs/create' );
	$output .= ob_get_clean();

	$output .= enlightenment_close_tag( $args['container'] );

	$output  = apply_filters( 'enlightenment_bp_blog_create_form', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}

function enlightenment_bp_profile_loop( $args = null ) {
	$defaults = array(
		'container'            => 'div',
		'container_class'      => 'profile',
		'container_id'         => '',
		'container_extra_atts' => '',
		'echo'                 => true,
	);

	$defaults = apply_filters( 'enlightenment_bp_profile_loop_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	$output  = '';
	ob_start();
	/**
	 * Fires before the display of member profile content.
	 *
	 * @since 1.1.0
	 */
	do_action( 'bp_before_profile_content' );
	$output .= ob_get_clean();

	$output .= enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'], $args['container_extra_atts'] );
	ob_start();
	/** This action is documented in bp-templates/bp-legacy/buddypress/members/single/profile/profile-wp.php */
	do_action( 'bp_before_profile_loop_content' );
	$output .= ob_get_clean();

	if( bp_has_profile() ) {
		while( bp_profile_groups() ) {
			bp_the_profile_group();

			if( bp_profile_group_has_fields() ) {
				$output .= enlightenment_bp_profile_group( array( 'echo' => false ) );
			}
		}

		ob_start();
		/** This action is documented in bp-templates/bp-legacy/buddypress/members/single/profile/profile-wp.php */
		do_action( 'bp_profile_field_buttons' );
		$output .= ob_get_clean();
	}

	ob_start();
	/** This action is documented in bp-templates/bp-legacy/buddypress/members/single/profile/profile-wp.php */
	do_action( 'bp_after_profile_loop_content' );
	$output .= ob_get_clean();

	$output .= enlightenment_close_tag( $args['container'] );

	ob_start();
	/**
	 * Fires after the display of member profile content.
	 *
	 * @since 1.1.0
	 */
	do_action( 'bp_after_profile_content' );
	$output .= ob_get_clean();

	$output  = apply_filters( 'enlightenment_bp_profile_loop', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}

function enlightenment_bp_user_profile( $args = null ) {
	$defaults = array(
		'container'            => 'div',
		'container_class'      => 'item-body',
		'container_id'         => 'item-body',
		'container_extra_atts' => '',
		'echo'                 => true,
	);

	$defaults = apply_filters( 'enlightenment_bp_user_profile_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	$output  = enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'], $args['container_extra_atts'] );

	ob_start();
	bp_get_template_part( 'members/single/profile' );
	$output .= ob_get_clean();

	$output .= enlightenment_close_tag( $args['container'] );

	$output  = apply_filters( 'enlightenment_bp_user_profile', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}

function enlightenment_bp_user_friends( $args = null ) {
	$defaults = array(
		'container'            => 'div',
		'container_class'      => sprintf( 'user-friends-body%s item-body', bp_is_user_friend_requests() ? ' user-friend-requests-body' : '' ),
		'container_id'         => 'item-body',
		'container_extra_atts' => '',
		'echo'                 => true,
	);

	$defaults = apply_filters( 'enlightenment_bp_user_friends_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	$output  = enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'], $args['container_extra_atts'] );

	ob_start();
	bp_get_template_part( 'members/single/friends' );
	$output .= ob_get_clean();

	$output .= enlightenment_close_tag( $args['container'] );

	$output  = apply_filters( 'enlightenment_bp_user_friends', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}

function enlightenment_bp_user_groups( $args = null ) {
	$defaults = array(
		'container'            => 'div',
		'container_class'      => 'user-groups-body item-body',
		'container_id'         => 'item-body',
		'container_extra_atts' => '',
		'echo'                 => true,
	);

	$defaults = apply_filters( 'enlightenment_bp_user_groups_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	$output  = enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'], $args['container_extra_atts'] );

	ob_start();
	bp_get_template_part( 'members/single/groups' );
	$output .= ob_get_clean();

	$output .= enlightenment_close_tag( $args['container'] );

	$output  = apply_filters( 'enlightenment_bp_user_groups', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}

function enlightenment_bp_user_blogs( $args = null ) {
	$defaults = array(
		'container'            => 'div',
		'container_class'      => 'user-blogs-body item-body',
		'container_id'         => 'item-body',
		'container_extra_atts' => '',
		'echo'                 => true,
	);

	$defaults = apply_filters( 'enlightenment_bp_user_blogs_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	$output  = enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'], $args['container_extra_atts'] );

	ob_start();
	bp_get_template_part( 'members/single/blogs' );
	$output .= ob_get_clean();

	$output .= enlightenment_close_tag( $args['container'] );

	$output  = apply_filters( 'enlightenment_bp_user_blogs', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}

function enlightenment_bp_user_messages( $args = null ) {
	$defaults = array(
		'container'            => 'div',
		'container_class'      => 'user-messages-body item-body',
		'container_id'         => 'item-body',
		'container_extra_atts' => '',
		'echo'                 => true,
	);

	$defaults = apply_filters( 'enlightenment_bp_user_messages_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	$output  = enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'], $args['container_extra_atts'] );

	ob_start();
	bp_get_template_part( 'members/single/messages' );
	$output .= ob_get_clean();

	$output .= enlightenment_close_tag( $args['container'] );

	$output  = apply_filters( 'enlightenment_bp_user_messages', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}

function enlightenment_bp_user_notifications( $args = null ) {
	$defaults = array(
		'container'            => 'div',
		'container_class'      => 'user-notifications-body item-body',
		'container_id'         => 'item-body',
		'container_extra_atts' => '',
		'echo'                 => true,
	);

	$defaults = apply_filters( 'enlightenment_bp_user_notifications_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	$output  = enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'], $args['container_extra_atts'] );

	ob_start();
	bp_get_template_part( 'members/single/notifications' );
	$output .= ob_get_clean();

	$output .= enlightenment_close_tag( $args['container'] );

	$output  = apply_filters( 'enlightenment_bp_user_notifications', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}

function enlightenment_bp_user_settings( $args = null ) {
	$defaults = array(
		'container'            => 'div',
		'container_class'      => 'user-settings-body item-body',
		'container_id'         => 'item-body',
		'container_extra_atts' => '',
		'echo'                 => true,
	);

	$defaults = apply_filters( 'enlightenment_bp_user_settings_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	$output  = enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'], $args['container_extra_atts'] );

	ob_start();
	bp_get_template_part( 'members/single/settings' );
	$output .= ob_get_clean();

	$output .= enlightenment_close_tag( $args['container'] );

	$output  = apply_filters( 'enlightenment_bp_user_settings', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}

function enlightenment_bp_user_plugins( $args = null ) {
	$defaults = array(
		'container'            => 'div',
		'container_class'      => 'user-plugins-body item-body',
		'container_id'         => 'item-body',
		'container_extra_atts' => '',
		'echo'                 => true,
	);

	$defaults = apply_filters( 'enlightenment_bp_user_plugins_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	$output  = enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'], $args['container_extra_atts'] );

	ob_start();
	bp_get_template_part( 'members/single/plugins' );
	$output .= ob_get_clean();

	$output .= enlightenment_close_tag( $args['container'] );

	$output  = apply_filters( 'enlightenment_bp_user_plugins', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}

function enlightenment_bp_register_form( $args = null ) {
	$defaults = array(
		'container'            => 'div',
		'container_class'      => 'page',
		'container_id'         => 'register-page',
		'container_extra_atts' => '',
		'echo'                 => true,
	);

	$defaults = apply_filters( 'enlightenment_bp_register_form_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	$output  = enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'], $args['container_extra_atts'] );

	ob_start();
	bp_get_template_part( 'members/register' );
	$content = ob_get_clean();

	$document = new DOMDocument();

	libxml_use_internal_errors( true );
	$document->loadHTML( $content );
	libxml_clear_errors();

	$form = $document->getElementById( 'signup_form' );

	$document = new DOMDocument();
	$document->appendChild( $document->importNode( $form, true ) );
	$output .= $document->saveHTML();

	$output .= enlightenment_close_tag( $args['container'] );

	$output  = apply_filters( 'enlightenment_bp_register_form', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}

function enlightenment_bp_activate_page( $args = null ) {
	$defaults = array(
		'container'            => 'div',
		'container_class'      => 'page',
		'container_id'         => 'activate-page',
		'container_extra_atts' => '',
		'echo'                 => true,
	);

	$defaults = apply_filters( 'enlightenment_bp_activate_page_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	$output  = '';

	ob_start();
	/**
	 * Fires before the display of the member activation page.
	 *
	 * @since 1.1.0
	 */
	do_action( 'bp_before_activation_page' );
	$output .= ob_get_clean();

	$output .= enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'], $args['container_extra_atts'] );

	ob_start();
	/**
	 * Fires before the display of the member activation page content.
	 *
	 * @since 1.1.0
	 */
	do_action( 'bp_before_activate_content' );
	$output .= ob_get_clean();

	if( bp_account_was_activated() ) {
		$output .= enlightenment_open_tag( 'p' );

		if( isset( $_GET['e'] ) ) {
			$output .= __( 'Your account was activated successfully! Your account details have been sent to you in a separate email.', 'enlightenment' );
		} else {
			$output .= sprintf( __( 'Your account was activated successfully! You can now <a href="%s">log in</a> with the username and password you provided when you signed up.', 'enlightenment' ), wp_login_url( bp_get_root_domain() ) );
		}

		$output .= enlightenment_close_tag( 'p' );
	} else {
		$output .= sprintf( '<p>%s</p>', __( 'Please provide a valid activation key.', 'enlightenment' ) );

		$output .= enlightenment_open_tag( 'form', 'standard-form', 'activation-form', array(
			'action' => '',
			'method' => 'get',
		) );
		$output .= sprintf( '<label for="key">%s</label>', __( 'Activation Key:', 'enlightenment' ) );
		$output .= '<input type="text" name="key" id="key" value="" />';
		$output .= sprintf( '<p class="submit"><input type="submit" name="submit" value="%s" /></p>', esc_attr__( 'Activate', 'enlightenment' ) );
		$output .= enlightenment_close_tag( 'form' );
	}

	ob_start();
	/**
	 * Fires after the display of the member activation page content.
	 *
	 * @since 1.1.0
	 */
	do_action( 'bp_after_activate_content' );
	$output .= ob_get_clean();

	$output .= enlightenment_close_tag( $args['container'] );

	ob_start();
	/**
	 * Fires after the display of the member activation page.
	 *
	 * @since 1.1.0
	 */
	do_action( 'bp_after_activation_page' );
	$output .= ob_get_clean();

	$output  = apply_filters( 'enlightenment_bp_activate_page', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}

function enlightenment_bp_profile_group( $args = null ) {
	$defaults = array(
		'container'            => 'div',
		'container_class'      => sprintf( 'bp-widget %s', bp_get_the_profile_group_slug() ),
		'container_id'         => '',
		'container_extra_atts' => '',
		'echo'                 => true,
	);

	$defaults = apply_filters( 'enlightenment_bp_profile_group_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	$output  = '';
	ob_start();
	/** This action is documented in bp-templates/bp-legacy/buddypress/members/single/profile/profile-wp.php */
	do_action( 'bp_before_profile_field_content' );
	$output .= ob_get_clean();

	$output .= enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'], $args['container_extra_atts'] );

	$output .= enlightenment_open_tag( 'h4', 'profile-group-name' );
	$output .= bp_get_the_profile_group_name();
	$output .= enlightenment_close_tag( 'h4' );

	$output .= enlightenment_open_tag( 'div', 'profile-fields' );

	while( bp_profile_fields() ) {
		bp_the_profile_field();

		if( bp_field_has_data() ) {
			$output .= enlightenment_open_tag( 'div', bp_get_field_css_class() );

			$output .= enlightenment_open_tag( 'div', 'label' );
			$output .= bp_get_the_profile_field_name();
			$output .= enlightenment_close_tag( 'div' );

			$output .= enlightenment_open_tag( 'div', 'data' );
			$output .= bp_get_the_profile_field_value();
			$output .= enlightenment_close_tag( 'div' );

			$output .= enlightenment_close_tag( 'div' );
		}

		ob_start();
		/**
		 * Fires after the display of a field table row for profile data.
		 *
		 * @since 1.1.0
		 */
		do_action( 'bp_profile_field_item' );
		$output .= ob_get_clean();
	}

	$output .= enlightenment_close_tag( 'div' );

	$output .= enlightenment_close_tag( $args['container'] );

	ob_start();
	/** This action is documented in bp-templates/bp-legacy/buddypress/members/single/profile/profile-wp.php */
	do_action( 'bp_after_profile_field_content' );
	$output .= ob_get_clean();

	$output  = apply_filters( 'enlightenment_bp_profile_group', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}
