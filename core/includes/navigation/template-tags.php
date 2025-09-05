<?php

function enlightenment_nav_menu( $args = null ) {
	$defaults = array(
		'theme_location'       => '',
		'menu'                 => '',
		'container'            => 'nav',
		'container_class'      => 'main-navigation',
		'container_id'         => 'site-navigation',
		'container_extra_atts' => array( 'role' => 'navigation' ),
		'collapse'             => true,
		'menu_class'           => 'menu',
		'menu_id'              => '',
		'echo'                 => true,
		'fallback_cb'          => 'wp_page_menu',
		'before'               => '',
		'after'                => '',
		'link_before'          => '',
		'link_after'           => '',
		'items_wrap'           => '<ul id="%1$s" class="%2$s">%3$s</ul>',
		'depth'                => 0,
		'walker'               => new Enlightenment_Walker_Nav_Menu,
	);
	$defaults = apply_filters( 'enlightenment_nav_menu_args', $defaults );
	$args     = wp_parse_args( $args, $defaults );

	$nav_menu_args = wp_parse_args( array(
		'container'       => 'div',
		'container_class' => '',
		'container_id'    => '',
		'echo'            => false,
	), $args );
	$nav_menu_args = apply_filters( 'enlightenment_wp_nav_menu_args', $nav_menu_args );

	$nav_menu = wp_nav_menu( $nav_menu_args );

	if( '' == $nav_menu_args['theme_location'] ) {
		$args['container'] = '';
		$args['collapse']  = false;
	}

	$output  = enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'], $args['container_extra_atts'] );
	$output .= $args['collapse'] ? enlightenment_navicon( array( 'echo' => false ) ) : '';
	$output .= $nav_menu;
	$output .= enlightenment_close_tag( $args['container'] );

	$output = apply_filters( 'enlightenment_nav_menu', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}
	echo $output;
}

function enlightenment_navicon( $args = null ) {
	$defaults = array(
		'container'            => 'a',
		'container_class'      => 'menu-toggle',
		'container_id'         => '',
		'container_extra_atts' => array( 'href' => '#site-navigation' ),
		'target'               => '#site-navigation',
		'text'                 => __( 'Toggle Navigation', 'enlightenment' ),
		'echo'                 => true,
	);
	$defaults = apply_filters( 'enlightenment_navicon_args', $defaults );
	$args     = wp_parse_args( $args, $defaults );

	$output  = enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'], $args['container_extra_atts'] );
	$output .= $args['text'];
	$output .= enlightenment_close_tag( $args['container'] );

	$output = apply_filters( 'enlightenment_navicon', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}
	echo $output;
}

function enlightenment_archive_title( $args = null ) {
	$defaults = array(
		'container'       => is_singular() ? 'div' : 'h1',
		'container_class' => 'page-title',
		'container_id'    => '',
		'before'          => '',
		'after'           => '',
		'echo'            => true,
	);
	$defaults = apply_filters( 'enlightenment_archive_title_args', $defaults );
	$args     = wp_parse_args( $args, $defaults );

	$before  = enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'] );
	$before .= $args['before'];

	$after  = $args['after'];
	$after .= enlightenment_close_tag( $args['container'] );

	ob_start();
	the_archive_title( $before, $after);
	$output = ob_get_clean();

	$output = apply_filters( 'enlightenment_archive_title', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}
	echo $output;
}

function enlightenment_archive_description( $args = null ) {
	$defaults = array(
		'container'       => 'div',
		'container_class' => 'page-description',
		'container_id'    => '',
		'before'          => '',
		'after'           => '',
		'echo'            => true,
	);
	$defaults = apply_filters( 'enlightenment_archive_description_args', $defaults );
	$args     = wp_parse_args( $args, $defaults );

	$before  = enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'] );
	$before .= $args['before'];

	$after  = $args['after'];
	$after .= enlightenment_close_tag( $args['container'] );

	ob_start();
	the_archive_description( $before, $after);
	$output = ob_get_clean();

	$output = apply_filters( 'enlightenment_archive_description', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}
	echo $output;
}

function enlightenment_link_pages( $args = null ) {
	$defaults = array(
		'container'        => 'nav',
		'container_class'  => 'post-pagination',
		'before'           => '<p>' . __( 'Pages:', 'enlightenment' ),
		'after'            => '</p>',
		'link_before'      => '',
		'link_after'       => '',
		'next_or_number'   => 'number',
		'separator'        => ' ',
		'nextpagelink'     => __( 'Next page', 'enlightenment' ),
		'previouspagelink' => __( 'Previous page', 'enlightenment' ),
		'pagelink'         => '%',
		'echo'             => true,
	);
	$defaults = apply_filters( 'enlightenment_link_pages_args', $defaults );
	$args     = wp_parse_args( $args, $defaults );

	$html = wp_link_pages( wp_parse_args( array( 'echo' => false ), $args ) );

	if( empty( $html ) ) {
		return;
	}

	$output  = enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'] );
	$output .= $html;
	$output .= enlightenment_close_tag( $args['container'] );

	$output = apply_filters( 'enlightenment_link_pages', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}
	echo $output;
}

function enlightenment_posts_nav( $args = null ) {
	$defaults = array(
		'container'        => 'nav',
		'container_class'  => 'posts-nav posts-navigation navigation',
		'container_id'     => 'posts-nav',
		'before'           => '',
		'after'            => '',
		'link_container'   => 'div',
		'prev_class'       => 'previous',
		'next_class'       => 'next',
		'all_class'        => 'nav-all',
		'pointer_tag'      => 'span',
		'prev_label'       => __( 'Previous Page', 'enlightenment' ),
		'next_label'       => __( 'Next Page', 'enlightenment' ),
		'all_label'        => __( 'Read all Articles', 'enlightenment' ),
		'pointer_class'    => 'pointer',
		'prev_pointer'     => '&larr;',
		'next_pointer'     => '&rarr;',
		'all_pointer'      => '&rarr;',
		'paged'            => false,
		'type'             => 'plain',
		'single_home_link' => false,
		'custom_cb'        => '',
		'custom_cb_args'   => array(),
		'echo'             => true,
	);
	$defaults = apply_filters( 'enlightenment_posts_nav_args', $defaults );
	$args     = wp_parse_args( $args, $defaults );

	if( is_callable( $args['custom_cb'] ) ) {
		call_user_func_array( $args['custom_cb'], $args['custom_cb_args'] );
		return;
	}

	global $wp_query;

	if ( $wp_query->max_num_pages > 1 ) {
		$prev_label  = enlightenment_open_tag( $args['pointer_tag'], $args['pointer_class'] );
		$prev_label .= $args['prev_pointer'];
		$prev_label .= enlightenment_close_tag( $args['pointer_tag'] );
		$prev_label .= $args['prev_label'];

		$next_label  = $args['next_label'];
		$next_label .= enlightenment_open_tag( $args['pointer_tag'], $args['pointer_class'] );
		$next_label .= $args['next_pointer'];
		$next_label .= enlightenment_close_tag( $args['pointer_tag'] );

		$output  = enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'], 'role="navigation"' );
		$output .= $args['before'];

		if( $args['paged'] ) {
			$big = 999999999; // need an unlikely integer
			$paginate_links_args = apply_filters( 'enlightenment_paginate_links_args', array(
				'base' => str_replace( $big, '%#%', get_pagenum_link( $big ) ),
				'format' => '?paged=%#%',
				'current' => max( 1, get_query_var('paged') ),
				'total' => $wp_query->max_num_pages,
				'prev_text' => $prev_label,
				'next_text' => $next_label,
				'type' => $args['type']
			) );

			$output .= paginate_links( $paginate_links_args );
		} else {
			if( is_home() && ! is_paged() && $args['single_home_link'] ) {
				$all_label  = $args['all_label'];
				$all_label .= enlightenment_open_tag( $args['pointer_tag'], $args['pointer_class'] );
				$all_label .= $args['next_pointer'];
				$all_label .= enlightenment_close_tag( $args['pointer_tag'] );

				$output .= enlightenment_open_tag( $args['link_container'], $args['all_class'] );
				$output .= get_next_posts_link( $all_label ) . "\n";
				$output .= enlightenment_close_tag( $args['link_container'] );
			} else {
				if( 1 < intval( get_query_var( 'paged' ) ) ) {
					$output .= enlightenment_open_tag( $args['link_container'], $args['prev_class'] );
					$output .= get_previous_posts_link( $prev_label ) . "\n";
					$output .= enlightenment_close_tag( $args['link_container'] );
				}

				if( $wp_query->max_num_pages > intval( get_query_var( 'paged' ) ) ) {
					$output .= enlightenment_open_tag( $args['link_container'], $args['next_class'] );
					$output .= get_next_posts_link( $next_label ) . "\n";
					$output .= enlightenment_close_tag( $args['link_container'] );
				}
			}
		}

		$output .= $args['after'];
		$output .= enlightenment_close_tag( $args['container'] );

		$output = apply_filters( 'enlightenment_posts_nav', $output, $args );

		if( ! $args['echo'] ) {
			return $output;
		}
		echo $output;
	}
}

function enlightenment_comments_nav( $args = null ) {
	$defaults = array(
		'container'       => 'nav',
		'container_class' => 'comments-nav comment-navigation navigation',
		'container_id'    => 'comments-nav',
		'before'          => '',
		'after'           => '',
		'link_container'  => 'div',
		'prev_class'      => 'previous',
		'next_class'      => 'next',
		'pointer_tag'     => 'span',
		'prev_label'      => __( 'Older Comments', 'enlightenment' ),
		'next_label'      => __( 'Newer Comments', 'enlightenment' ),
		'pointer_class'   => 'pointer',
		'prev_pointer'    => '&larr;',
		'next_pointer'    => '&rarr;',
		'all_pointer'     => '&rarr;',
		'paged'           => true,
		'type'            => 'plain',
		'custom_cb'       => '',
		'custom_cb_args'  => array(),
		'echo'            => true,
	);
	$defaults = apply_filters( 'enlightenment_comments_nav_args', $defaults );
	$args     = wp_parse_args( $args, $defaults );

	if( is_callable( $args['custom_cb'] ) ) {
		call_user_func_array( $args['custom_cb'], $args['custom_cb_args'] );
		return;
	}

	if( get_comment_pages_count() > 1 && get_option( 'page_comments' ) ) {
		$prev_label  = enlightenment_open_tag( $args['pointer_tag'], $args['pointer_class'] );
		$prev_label .= $args['prev_pointer'];
		$prev_label .= enlightenment_close_tag( $args['pointer_tag'] );
		$prev_label .= $args['prev_label'];

		$next_label  = $args['next_label'];
		$next_label .= enlightenment_open_tag( $args['pointer_tag'], $args['pointer_class'] );
		$next_label .= $args['next_pointer'];
		$next_label .= enlightenment_close_tag( $args['pointer_tag'] );

		$output  = enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'], 'role="navigation"' );
		$output .= $args['before'];

		if( $args['paged'] ) {
			$big = 999999999; // need an unlikely integer
			$paginate_comments_links_args = apply_filters( 'enlightenment_paginate_comments_links_args', array(
				'prev_text' => $prev_label,
				'next_text' => $next_label,
				'type' => $args['type'],
				'echo' => false
			) );
			$links = paginate_comments_links( $paginate_comments_links_args );

			$output .= $links;
		} else {
			if( 1 < intval( get_query_var( 'cpage' ) ) ) {
				$output .= enlightenment_open_tag( $args['link_container'], $args['prev_class'] );
				$output .= get_previous_comments_link( $prev_label ) . "\n";
				$output .= enlightenment_close_tag( $args['link_container'] );
			}

			if( get_comment_pages_count() > intval( get_query_var( 'cpage' ) ) ) {
				$output .= enlightenment_open_tag( $args['link_container'], $args['next_class'] );
				$output .= get_next_comments_link( $next_label ) . "\n";
				$output .= enlightenment_close_tag( $args['link_container'] );
			}
		}

		$output .= $args['after'];
		$output .= enlightenment_close_tag( $args['container'] );

		$output = apply_filters( 'enlightenment_comments_nav', $output, $args );

		if( ! $args['echo'] ) {
			return $output;
		}
		echo $output;
	}
}
