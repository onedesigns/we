<?php

function we_register_layouts() {
	enlightenment_register_layout(
		'sidebar-content-sidebar',
		__( 'Sidebar / Content / Sidebar', 'we' ),
		get_template_directory_uri() . '/images/sidebar-content-sidebar.png',
		$body_class = 'layout%s-sidebar-content-sidebar',
		$content_class = 'col%s-6 push%s-3',
		$sidebar_class = 'col%s-3 pull%s-6 stickit',
		array(
			'alt_sidebar_class' => 'col%s-3 stickit',
		)
	);
}
add_action( 'enlightenment_register_layouts', 'we_register_layouts' );

function we_bootstrap_custom_layouts( $layouts ) {
	$layouts['content-sidebar']['content_class']             = 'col%s-9';
	$layouts['content-sidebar']['sidebar_class']             = 'col%1$s-3 d%1$s-block stickit';

	$layouts['sidebar-content']['content_class']             = 'col%1$s-9 push%1$s-3';
	$layouts['sidebar-content']['sidebar_class']             = 'col%1$s-3 pull%1$s-9 d%1$s-block stickit';

	$layouts['sidebar-content-sidebar']['content_class']     = 'col%1$s-6 push%1$s-3';
	$layouts['sidebar-content-sidebar']['sidebar_class']     = 'col%1$s-3 pull%1$s-6 d%1$s-block stickit';
	$layouts['sidebar-content-sidebar']['alt_sidebar_class'] = 'col%1$s-3 d%1$s-block stickit';

	global $wp_filter;
	if( isset( $wp_filter['enlightenment_before_page_content']->callbacks[10] ) && ! empty( $wp_filter['enlightenment_before_page_content']->callbacks[10] ) ) {
		$layouts['content-sidebar']['content_class'] = 'col%s-6';
	}

	return $layouts;
}
add_filter( 'enlightenment_custom_layouts', 'we_bootstrap_custom_layouts', 12 );

function we_filter_template_functions( $functions ) {
	$functions['we_search_form']      = __( 'Search Form',       'enlightenment' );
	$functions['we_yoast_breadcrumb'] = __( 'Breadcrumbs',       'enlightenment' );
	$functions['we_entry_utility']    = __( 'Post Utility',      'enlightenment' );
	$functions['we_sidebar_alt']      = __( 'Secondary Sidebar', 'enlightenment' );

	return $functions;
}
add_filter( 'enlightenment_template_functions', 'we_filter_template_functions' );

function we_filter_site_header_hooks( $hooks ) {
	$hooks['enlightenment_site_header']['functions'][] = 'we_search_form';

	return $hooks;
}
add_filter( 'enlightenment_site_header_hooks', 'we_filter_site_header_hooks' );

function we_filter_page_content_hooks( $hooks ) {
	$hooks['enlightenment_page_header']['functions'][] = 'we_yoast_breadcrumb';
	$hooks['enlightenment_page_header']['functions'][] = 'enlightenment_nav_menu';

	return $hooks;
}
add_filter( 'enlightenment_page_content_hooks', 'we_filter_page_content_hooks' );

function we_filter_entry_hooks( $hooks ) {
	$hooks['enlightenment_entry_header']['functions'][] = 'we_yoast_breadcrumb';
	$hooks['enlightenment_entry_header']['functions'][] = 'we_entry_utility';

	return $hooks;
}
add_filter( 'enlightenment_entry_hooks', 'we_filter_entry_hooks' );

function we_filter_sidebar_locations( $sidebars ) {
	return array_merge( $sidebars, array(
		'alt' => array(
			'name'      => __( 'Secondary Sidebar', 'we' ),
			'contained' => true,
			'sidebar'   => '',
		),
	) );
}
add_filter( 'enlightenment_sidebar_locations', 'we_filter_sidebar_locations' );

function we_filter_registered_sidebars( $sidebars ) {
	$defaults = enlightenment_registered_sidebars_default_atts();

	$options = array(
		'sidebar-2' => array(
			'name' => 'BuddyPress',
			'id'   => 'sidebar-2',
		),
		'sidebar-3' => array(
			'name' => 'Member',
			'id'   => 'sidebar-3',
		),
		'sidebar-4' => array(
			'name' => 'Shop',
			'id'   => 'sidebar-4',
		),
		'sidebar-5' => array(
			'name' => 'Events',
			'id'   => 'sidebar-5',
		),
	);

	foreach( $options as $sidebar => $atts ) {
		$options[$sidebar] = array_merge( $defaults, $atts );
	}

	$sidebars = array_merge( (array) $sidebars, $options );

	return $sidebars;
}
// add_filter( 'enlightenment_registered_sidebars', 'we_filter_registered_sidebars' );
add_filter( 'enlightenment_theme_option-sidebars', 'we_filter_registered_sidebars' );

function we_filter_dynamic_sidebar_id( $sidebar_id ) {
	$template  = enlightenment_current_sidebars_template();
	$sidebar   = enlightenment_current_sidebar_name();

	if( is_buddypress() ) {
		if( 'activity' == $template || 'user-activity' == $template ) {
			if( 'primary' == $sidebar ) {
				$sidebar_id = 'sidebar-3';
			} else {
				$sidebar_id = 'sidebar-2';
			}
		} else {
			$sidebar_id = 'sidebar-2';
		}
	} elseif( is_post_type_archive( 'product' ) ) {
		$sidebar_id = 'sidebar-4';
	}

	return $sidebar_id;
}
add_filter( 'enlightenment_dynamic_sidebar', 'we_filter_dynamic_sidebar_id' );

/*function we_content_container() {
	$layout = enlightenment_get_layout( enlightenment_current_layout() );
	echo enlightenment_open_tag( 'div', $layout['content_class'] );
}*/

function we_content_container() {
	$layouts = enlightenment_current_layout();
	$class   = '';

	foreach( $layouts as $breakpoint => $layout ) {
		if( 'inherit' == $layout ) {
			continue;
		}

		$atts = enlightenment_get_layout( $layout );

		if( '' != $atts['content_class'] ) {
			$prefix = enlightenment_bootstra_get_breakpoint_prefix( $breakpoint );
			$class .= ' ' . sprintf( $atts['content_class'], $prefix );
		}
	}

	$class = trim( $class );

	echo enlightenment_open_tag( 'div', $class );
}

function we_entry_container() {
	echo enlightenment_open_tag( 'div', 'entry' );
}

/*function we_sidebar_container() {
	$layout = enlightenment_get_layout( enlightenment_current_layout() );
	echo enlightenment_open_tag( 'div', $layout['sidebar_class'] );
}*/

function we_sidebar_container() {
	$layouts = enlightenment_current_layout();
	$class   = '';

	foreach( $layouts as $breakpoint => $layout ) {
		if( 'inherit' == $layout ) {
			continue;
		}

		$atts = enlightenment_get_layout( $layout );

		if( '' != $atts['sidebar_class'] ) {
			$prefix = enlightenment_bootstra_get_breakpoint_prefix( $breakpoint );
			$class .= ' ' . sprintf( $atts['sidebar_class'], $prefix );
		}
	}

	$class = trim( $class );

	echo enlightenment_open_tag( 'div', $class );
}

/*function we_bootstrap_open_sidebar_container() {
	$layout = enlightenment_get_layout( enlightenment_current_layout() );

	if( 'alt' == enlightenment_current_sidebar_name() ) {
		echo enlightenment_open_tag( 'div', $layout['alt_sidebar_class'] );
	} elseif( doing_action( 'enlightenment_before_page_content' ) ) {
		echo enlightenment_open_tag( 'div', 'col-lg-3 stickit' );
	}
}
add_action( 'enlightenment_before_sidebar', 'we_bootstrap_open_sidebar_container', 999 );*/

function we_bootstrap_open_sidebar_container() {
	if( 'alt' == enlightenment_current_sidebar_name() ) {
		$layouts = enlightenment_current_layout();
		$class   = '';

		foreach( $layouts as $breakpoint => $layout ) {
			if( 'inherit' == $layout ) {
				continue;
			}

			$atts = enlightenment_get_layout( $layout );

			if( isset( $atts['alt_sidebar_class'] ) && '' != $atts['alt_sidebar_class'] ) {
				$prefix = enlightenment_bootstra_get_breakpoint_prefix( $breakpoint );
				$class .= ' ' . sprintf( $atts['alt_sidebar_class'], $prefix );
			}
		}

		$class = trim( $class );

		echo enlightenment_open_tag( 'div', $class );
	} elseif( doing_action( 'enlightenment_before_page_content' ) ) {
		echo enlightenment_open_tag( 'div', 'col-lg-3 stickit' );
	}
}
add_action( 'enlightenment_before_sidebar', 'we_bootstrap_open_sidebar_container', 999 );

function we_bootstrap_close_sidebar_container() {
	if( 'alt' == enlightenment_current_sidebar_name() ) {
		enlightenment_close_container();
	}
}
add_action( 'enlightenment_after_sidebar', 'we_bootstrap_close_sidebar_container', 1 );

function we_bootstrap_layout_hooks() {
	remove_action( 'enlightenment_before_site_content', 'enlightenment_bootstrap_open_page_content_container', 999 );
	remove_action( 'enlightenment_after_site_content',  'enlightenment_bootstrap_close_page_content_container', 1 );

	if( has_action( 'enlightenment_before_page_content' ) ) {
		add_action( 'enlightenment_before_page_content', 'we_bootstrap_open_sidebar_container', 9 );
		add_action( 'enlightenment_before_page_content', 'enlightenment_close_container', 11 );
	}

	if( is_singular() ) {
		add_action( 'enlightenment_entry_header', 'enlightenment_open_container', 1 );
		add_action( 'enlightenment_entry_header', 'enlightenment_close_container', 999 );

		add_action( 'enlightenment_after_entry_header', 'enlightenment_open_container', 1 );
		add_action( 'enlightenment_after_entry_header', 'enlightenment_open_row', 1 );

		add_action( 'enlightenment_after_entry_header', 'enlightenment_bootstrap_open_page_content_container', 1 );
		add_action( 'enlightenment_after_entry_footer',   'enlightenment_bootstrap_close_page_content_container', 994 );

		add_action( 'enlightenment_after_entry_footer', 'enlightenment_close_container', 998 );
		add_action( 'enlightenment_after_entry_footer', 'enlightenment_close_container', 999 );
	} else {
		add_action( 'enlightenment_before_page_content', 'enlightenment_open_container', 4 );
		add_action( 'enlightenment_before_page_content', 'enlightenment_open_content_row', 6 );

		add_action( 'enlightenment_page_content', 'enlightenment_bootstrap_open_page_content_container', 9 );
		add_action( 'enlightenment_page_content', 'enlightenment_bootstrap_close_page_content_container', 11 );

		add_action( 'enlightenment_after_page_content', 'enlightenment_close_content_row', 14 ); //row
		add_action( 'enlightenment_after_page_content', 'enlightenment_close_container', 16 ); //container
	}
}
add_action( 'wp', 'we_bootstrap_layout_hooks' );

function we_layout_hooks() {
	remove_action( 'enlightenment_site_header', 'enlightenment_nav_menu' );

	add_action( 'enlightenment_site_header', 'we_search_form' );
	add_action( 'enlightenment_site_header', 'enlightenment_bp_notifications' );
	add_action( 'enlightenment_site_header', 'enlightenment_shopping_cart' );
	add_action( 'enlightenment_site_header', 'enlightenment_nav_menu' );
	add_action( 'enlightenment_site_header', 'enlightenment_bp_header_account_login' );

	if( is_singular() ) {
		add_action( 'enlightenment_entry_header', 'enlightenment_entry_meta' );
		add_action( 'enlightenment_entry_header', 'we_yoast_breadcrumb' );
		add_action( 'enlightenment_entry_header', 'we_entry_utility' );

		// add_action( 'enlightenment_before_entry_content', 'we_content_container', 997 );
		if( 'post' == get_post_type() ) {
			add_action( 'enlightenment_before_entry_content', 'we_entry_container', 998 );
			add_action( 'enlightenment_after_entry_footer', 'enlightenment_close_container', 993 );
		}
		// add_action( 'enlightenment_after_entry_footer', 'enlightenment_close_container', 994 );

		// add_action( 'enlightenment_after_entry_footer', 'we_sidebar_container', 995 );
		add_action( 'enlightenment_after_entry_footer', 'get_sidebar', 996 );
		// add_action( 'enlightenment_after_entry_footer', 'enlightenment_close_container', 997 );
	} else {
		add_action( 'enlightenment_page_header', 'we_yoast_breadcrumb' );
		add_action( 'enlightenment_page_header', 'enlightenment_nav_menu' );
		// add_action( 'enlightenment_before_entries_list', 'enlightenment_open_container', 1 );
		// add_action( 'enlightenment_before_entries_list', 'enlightenment_open_row', 1 );

		// add_action( 'enlightenment_before_entries_list', 'we_content_container', 1 );

		remove_action( 'enlightenment_entry_content', 'enlightenment_post_thumbnail' );
		remove_action( 'enlightenment_entry_header', 'enlightenment_entry_title' );
		add_action( 'enlightenment_entry_header', 'enlightenment_post_thumbnail' );
		add_action( 'enlightenment_entry_header', 'enlightenment_entry_title' );

		remove_action( 'enlightenment_entry_content', 'enlightenment_post_content' );
		add_action( 'enlightenment_entry_content', 'enlightenment_post_excerpt' );

		add_action( 'enlightenment_entry_footer', 'enlightenment_entry_meta' );

		// add_action( 'enlightenment_after_entries_list', 'enlightenment_close_container', 994 );

		// add_action( 'enlightenment_after_entries_list', 'we_sidebar_container', 995 );
		add_action( 'enlightenment_after_page_content', 'get_sidebar' );
		add_action( 'enlightenment_after_page_content', 'we_sidebar_alt' );
		// add_action( 'enlightenment_after_entries_list', 'enlightenment_close_container', 997 );

		// add_action( 'enlightenment_after_entries_list', 'enlightenment_close_container', 998 );
		// add_action( 'enlightenment_after_entries_list', 'enlightenment_close_container', 999 );
	}
}
add_action( 'wp', 'we_layout_hooks' );

/*function enlightenment_open_content_row() {
	$layout = enlightenment_get_layout( enlightenment_current_layout() );

	if( '' != $layout['content_class'] ) {
		echo enlightenment_open_tag( 'div', 'row' );
	}
}*/

function enlightenment_open_content_row() {
	$layouts = enlightenment_current_layout();
	$open    = false;

	foreach( $layouts as $breakpoint => $layout ) {
		if( 'inherit' == $layout ) {
			continue;
		}

		$atts = enlightenment_get_layout( $layout );

		if( '' != $atts['content_class'] ) {
			$open = true;
			break;
		}
	}

	if( $open ) {
		echo enlightenment_open_tag( 'div', 'row' );
	}
}

/*function enlightenment_close_content_row() {
	$layout = enlightenment_get_layout( enlightenment_current_layout() );

	if( '' != $layout['content_class'] ) {
		echo enlightenment_close_tag( 'div' );
	}
}*/

function enlightenment_close_content_row() {
	$layouts = enlightenment_current_layout();
	$close   = false;

	foreach( $layouts as $breakpoint => $layout ) {
		if( 'inherit' == $layout ) {
			continue;
		}

		$atts = enlightenment_get_layout( $layout );

		if( '' != $atts['content_class'] ) {
			$close = true;
			break;
		}
	}

	if( $close ) {
		echo enlightenment_close_tag( 'div' );
	}
}

/*function we_sidebar_alt() {
	if( 'sidebar-content-sidebar' != enlightenment_current_layout() ) {
		return;
	}

	get_sidebar( 'alt' );
}*/

function we_sidebar_alt() {
	$layouts = enlightenment_current_layout();
	$active  = false;

	foreach( $layouts as $breakpoint => $layout ) {
		if( 'inherit' == $layout ) {
			continue;
		}

		if( 'sidebar-content-sidebar' == $layout ) {
			$active = true;
			break;
		}
	}

	if( $active ) {
		get_sidebar( 'alt' );
	}
}

function we_site_branding_args( $args ) {
	$args['format'] = '%1$s%2$s';
	return $args;
}
add_filter( 'enlightenment_site_branding_args', 'we_site_branding_args', 20 );

function we_site_description_args( $args ) {
	$args['container'] = 'span';
	return $args;
}
add_filter( 'enlightenment_site_description_args', 'we_site_description_args' );

function we_navicon_args( $args ) {
	$args['container_class'] = str_replace( ' pull-right hidden-sm-up', '', $args['container_class'] );
	$args['text']            = str_replace( '&#9776;', '<i class="fa fa-navicon"></i>', $args['text'] );

	return $args;
}
add_filter( 'enlightenment_navicon_args', 'we_navicon_args', 20 );

function we_nav_menu_args( $args ) {
	$args['fallback_cb'] = '__return_false';

	if( doing_action( 'enlightenment_site_header' ) ) {
		$args['theme_location']  = 'primary';
	} elseif( doing_action( 'enlightenment_page_header' ) ) {
		$args['theme_location']  = 'blog';
	}

	return $args;
}
add_filter( 'enlightenment_wp_nav_menu_args', 'we_nav_menu_args' );

function we_secondary_wp_nav_menu_args( $args ) {
	if( ! doing_action( 'enlightenment_page_header' ) ) {
		return $args;
	}

	$args['container_class'] = 'menu-container';
	$args['menu_class']      = 'menu nav';

	return $args;
}
add_filter( 'enlightenment_wp_nav_menu_args', 'we_secondary_wp_nav_menu_args', 30 );

function we_secondary_nav_menu_args( $args ) {
	if( ! doing_action( 'enlightenment_page_header' ) ) {
		return $args;
	}

	$args['container']       = 'nav';
	$args['container_class'] = 'secondary-navigation';
	$args['container_id']    = 'secondary-navigation';
	$args['collapse']        = false;

	return $args;
}
add_filter( 'enlightenment_nav_menu_args', 'we_secondary_nav_menu_args' );

function we_search_form_args( $args ) {
	$args['submit']      = sprintf( '<i class="fa fa-search"></i><span class="screen-reader-text sr-only">%s</span>', $args['submit'] );
	$args['placeholder'] = __( 'Type and press enter to search &#8230;', 'we' );

	return $args;
}
add_filter( 'enlightenment_search_form_args', 'we_search_form_args' );

function we_blog_title( $output ) {
	return __( 'Our Blog', 'we' );
}
add_filter( 'enlightenment_blog_title', 'we_blog_title' );

function we_blog_description( $output ) {
	return __( 'Genuine ideas we share on a regular basis.', 'we' );
}
add_filter( 'enlightenment_blog_description', 'we_blog_description' );

function we_entry_meta_args( $args ) {
	$args['format'] = '%8$s %1$s %2$s'; // avatar author date

	if( ! is_singular() && doing_action( 'enlightenment_entry_footer' ) ) {
		$args['container'] = 'div';
		$args['container_class'] = 'entry-utility';
		$args['format'] = '%5$s';
	} elseif( is_singular() && doing_action( 'enlightenment_entry_footer' ) ) {
		$args['container'] = '';
		$args['format'] = '%3$s %4$s';
	}

	return $args;
}
add_filter( 'enlightenment_entry_meta_args', 'we_entry_meta_args' );

function we_author_avatar_args( $args ) {
	$args['avatar_size'] = 64;

	return $args;
}
add_filter( 'enlightenment_author_avatar_args', 'we_author_avatar_args' );

function we_categories_list_args( $args ) {
	$args['format'] = __( 'Filed Under %s', 'we' );

	return $args;
}
add_action( 'enlightenment_categories_list_args', 'we_categories_list_args' );

function we_tags_list_args( $args ) {
	$args['sep'] = ' ';

	return $args;
}
add_action( 'enlightenment_tags_list_args', 'we_tags_list_args' );

function we_comments_link_args( $args ) {
	$args['format'] = array(
		'zero' => '<i class="fa fa-comment"></i> 0',
		'one'  => '<i class="fa fa-comment"></i> 1',
		'more' => '<i class="fa fa-comment"></i> %',
	);

	return $args;
}
add_filter( 'enlightenment_comments_link_args', 'we_comments_link_args' );

function we_edit_post_link_args( $args ) {
	$args['format'] = sprintf( '<i class="fa fa-edit"></i> <span>%s</span>', $args['format'] );

	return $args;
}
add_filter( 'enlightenment_edit_post_link_args', 'we_edit_post_link_args' );

function we_excerpt_length( $length ) {
	$grids = array_reverse( enlightenment_current_grid() );

	foreach( $grids as $breakpoint => $grid ) {
		if( 'inherit' == $grid ) {
			continue;
		}

		$atts = enlightenment_get_grid( $grid );
		break;
	}

	if( 2 == $atts['content_columns'] || 3 == $atts['content_columns'] ) {
		return 24;
	}

	if( 4 == $atts['content_columns'] ) {
		return 18;
	}

	return 80;
}
add_filter( 'excerpt_length', 'we_excerpt_length' );

add_filter( 'the_content', 'enlightenment_content_link_pages' );

function we_remove_bootstrap_comment_styling() {
	remove_filter( 'enlightenment_comment_args', 'enlightenment_bootstrap_comment_args' );
	add_action( 'enlightenment_comment_header', 'enlightenment_comment_author_avatar', 8, 2 );
	remove_action( 'enlightenment_before_comment_header', 'enlightenment_comment_author_avatar', 8, 2 );
	remove_filter( 'enlightenment_comment_author_avatar_args', 'enlightenment_bootstrap_comment_author_avatar_args' );
	remove_filter( 'enlightenment_comment_author_args', 'enlightenment_bootstrap_comment_author_args' );
	remove_action( 'enlightenment_before_comment_header', 'enlightenment_open_media_body_tag' );
	// remove_filter( 'enlightenment_after_comment', 'enlightenment_close_tag' );

	remove_filter( 'enlightenment_comment_form_fields_args', 'enlightenment_bootstrap_comment_form_fields_args' );
}
add_action( 'init', 'we_remove_bootstrap_comment_styling' );

function we_comment_form_fields_args( $args ) {
	$args['author_label_class'] .= ' screen-reader-text sr-only';
	$args['author_class'] .= ' form-control';
	$args['author_extra_atts'] .= sprintf( ' placeholder="%s"', __( 'Name', 'we' ) );

	$args['email_label_class'] .= ' screen-reader-text sr-only';
	$args['email_class'] .= ' form-control';
	$args['email_extra_atts'] .= sprintf( ' placeholder="%s"', __( 'Email', 'we' ) );

	$args['url_label_class'] .= ' screen-reader-text sr-only';
	$args['url_class'] .= ' form-control';
	$args['url_extra_atts'] .= sprintf( ' placeholder="%s"', __( 'Website', 'we' ) );

	return $args;
}
add_filter( 'enlightenment_comment_form_fields_args', 'we_comment_form_fields_args' );

function we_comment_form_defaults_args( $args ) {
	$args['label_class'] .= ' screen-reader-text sr-only';
	$args['textarea_extra_atts'] .= sprintf( ' placeholder="%s"', __( 'Click to leave a comment &#8230;', 'we' ) );

	return $args;
}
add_filter( 'enlightenment_comment_form_defaults_args', 'we_comment_form_defaults_args' );

function we_comment_form_defaults( $args ) {
	$req           = get_option( 'require_name_email' );
	$required_text = sprintf( ' ' . __( 'Required fields are marked %s', 'we' ), '<span class="required">*</span>' );

	$args['comment_notes_before'] = '';
	$args['comment_notes_after']  = '<p class="comment-notes"><span id="email-notes">' . __( 'Your email address will not be published.', 'we' ) . '</span>'. ( $req ? $required_text : '' ) . '</p>';

	return $args;
}
add_filter( 'comment_form_defaults', 'we_comment_form_defaults' );

function enlightenment_add_footer_container() {
	add_action( 'enlightenment_site_footer', 'enlightenment_open_container', 1 );
	add_action( 'enlightenment_site_footer', 'enlightenment_close_container', 999 );
}

add_action( 'init', 'enlightenment_add_footer_container' );

function we_archive_grids( $grids ) {
	$grids['category'] = array(
		'grid' => array(
			'smartphone-portrait'  => 'onecol',
			'smartphone-landscape' => 'inherit',
			'tablet-portrait'      => 'twocol',
			'tablet-landscape'     => 'threecol',
			'desktop-laptop'       => 'inherit',
		),
		'lead_posts' => 0,
	);

	$grids['product'] = array(
		'grid' => array(
			'smartphone-portrait'  => 'onecol',
			'smartphone-landscape' => 'inherit',
			'tablet-portrait'      => 'twocol',
			'tablet-landscape'     => 'threecol',
			'desktop-laptop'       => 'inherit',
		),
		'lead_posts' => 0,
	);

	$grids['product_cat'] = array(
		'grid' => array(
			'smartphone-portrait'  => 'onecol',
			'smartphone-landscape' => 'inherit',
			'tablet-portrait'      => 'twocol',
			'tablet-landscape'     => 'threecol',
			'desktop-laptop'       => 'inherit',
		),
		'lead_posts' => 0,
	);

	$grids['product_tag'] = array(
		'grid' => array(
			'smartphone-portrait'  => 'onecol',
			'smartphone-landscape' => 'inherit',
			'tablet-portrait'      => 'twocol',
			'tablet-landscape'     => 'threecol',
			'desktop-laptop'       => 'inherit',
		),
		'lead_posts' => 0,
	);

	return $grids;
}
add_filter( 'enlightenment_archive_grids', 'we_archive_grids' );

function we_grid_layout( $layout ) {
	if( is_singular() ) {
		return $layout;
	}

	$grids = enlightenment_current_grid();

	foreach( $grids as $breakpoint => $grid ) {
		if( 'inherit' == $grid ) {
			continue;
		}

		$atts = enlightenment_get_grid( $grid );

		if( 2 < $atts['content_columns'] ) {
			$layout[ $breakpoint ] = 'full-width';
			// return 'full-width';
		}
	}

	return $layout;
}
add_filter( 'enlightenment_current_layout', 'we_grid_layout' );

function we_teaser_entry_hooks() {
	if( ! enlightenment_is_lead_post() ) {
		add_action( 'enlightenment_entry_header', 'enlightenment_entry_meta' );
	}
}
add_action( 'enlightenment_before_entry', 'we_teaser_entry_hooks', 5 );

function we_post_thumbnail_size( $size ) {
	if( 'post' == get_post_type() && ! enlightenment_is_lead_post() ) {
		return 'enlightenment-teaser-thumb';
	}

	return $size;
}
add_filter( 'post_thumbnail_size', 'we_post_thumbnail_size', 12 );

function we_filter_enlightenment_list_comments_args( $args ) {
	$args['avatar_size'] = 64;
	return $args;
}
add_filter( 'enlightenment_list_comments_args', 'we_filter_enlightenment_list_comments_args' );

function we_register_meta_boxes( $meta_boxes ) {
	$meta_boxes[] = array(
        'id'         => 'we_cover_image_mb',
        'title'      => __( 'Cover Image', 'we' ),
        'post_types' => apply_filters( 'we_cover_image_post_types', array( 'post', 'page' ) ),
        'context'    => 'side',
        'priority'   => 'low',

        'fields'     => array(
            array(
                'name' => '',
                'id'   => 'we_cover_image',
                'type' => 'image_advanced',
                'max_file_uploads' => 1,
            ),
        ),
    );

	return $meta_boxes;
}
add_filter( 'rwmb_meta_boxes', 'we_register_meta_boxes' );
