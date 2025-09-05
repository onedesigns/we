<?php

add_filter( 'current_theme_supports-enlightenment-bootstrap', 'enlightenment_filter_current_theme_supports', 10, 3 );

function enlightenment_bootstrap_theme_stylesheet_deps( $deps ) {
	if( current_theme_supports( 'enlightenment-bootstrap', 'load_styles' ) ) {
		$deps[] = 'bootstrap';
	}

	return $deps;
}
add_filter( 'enlightenment_theme_stylesheet_deps', 'enlightenment_bootstrap_theme_stylesheet_deps' );

function enlightenment_call_bootstrap_script( $deps ) {
	if( current_theme_supports( 'enlightenment-bootstrap', 'load_scripts' ) ) {
		$deps[] = 'bootstrap';
	}

	return $deps;
}
add_filter( 'enlightenment_call_js', 'enlightenment_call_bootstrap_script' );

function enlightenment_bootstrap_body_class( $classes ) {
	if( 'fixed-top' == current_theme_supports( 'enlightenment-bootstrap', 'navbar-position' ) ) {
		$classes[] = 'navbar-offset';
	}

	return $classes;
}
add_filter( 'body_class', 'enlightenment_bootstrap_body_class' );

function enlightenment_bootstrap_site_header_class_args( $args ) {
	$position   = esc_attr( current_theme_supports( 'enlightenment-bootstrap', 'navbar-position' ) );
	$color      = esc_attr( current_theme_supports( 'enlightenment-bootstrap', 'navbar-color' ) );
	$background = esc_attr( current_theme_supports( 'enlightenment-bootstrap', 'navbar-background' ) );

	$args['class'] .= ' navbar';

	if( '' != $position ) {
		$args['class'] .= " navbar-$position";
	}

	if( '' != $color ) {
		$args['class'] .= " navbar-$color";
	}

	if( '' != $background ) {
		$args['class'] .= " bg-$background";
	}

	return $args;
}
add_filter( 'enlightenment_site_header_class_args', 'enlightenment_bootstrap_site_header_class_args' );

function enlightenment_bootstrap_site_branding_args( $args ) {
	$args['format'] = '%1$s';
	return $args;
}
add_filter( 'enlightenment_site_branding_args', 'enlightenment_bootstrap_site_branding_args' );

function enlightenment_bootstrap_site_title_args( $args ) {
	$args['container'] = '';
	return $args;
}
add_filter( 'enlightenment_site_title_args', 'enlightenment_bootstrap_site_title_args' );

function enlightenment_bootstrap_site_title_home_link_args( $args ) {
	$args['container_class'] .= ' navbar-brand';
	return $args;
}
add_filter( 'enlightenment_site_title_home_link_args', 'enlightenment_bootstrap_site_title_home_link_args' );

function enlightenment_bootstrap_navicon_args( $args ) {
	$args['container']            = 'button';
	$args['container_class']     .= ' navbar-toggler pull-right hidden-sm-up';
	$args['container_extra_atts'] = array(
		'type'        => 'button',
		'data-toggle' => 'collapse',
		'data-target' => '.collapse',
	);

	$args['text']  = sprintf( '<span class="screen-reader-text sr-only">%s</span>', $args['text'] );
	$args['text'] .= '&#9776;' . "\n";

	return $args;
}
add_filter( 'enlightenment_navicon_args', 'enlightenment_bootstrap_navicon_args' );

function enlightenment_bootstrap_nav_menu_css_class( $classes, $item, $args ) {
	if( in_array( 'current-menu-item', $classes ) ) {
		$classes[] = 'active';
	}

	return $classes;
}
add_filter( 'nav_menu_css_class', 'enlightenment_bootstrap_nav_menu_css_class', 10, 3 );

function enlightenment_bootstrap_menu_parent_class( $items ) {
	$parents = array();
	foreach ( $items as $item ) {
		if ( $item->menu_item_parent && $item->menu_item_parent > 0 ) {
			$parents[] = $item->menu_item_parent;
		}
	}

	foreach ( $items as $item ) {
		if ( in_array( $item->ID, $parents ) ) {
			if( $item->menu_item_parent && $item->menu_item_parent > 0 )
				$item->classes[] = 'dropdown-submenu';
			else
				$item->classes[] = 'dropdown';
		}
	}

	return $items;
}
add_filter( 'wp_nav_menu_objects', 'enlightenment_bootstrap_menu_parent_class' );

function enlightenment_bootstrap_submenu_class( $class ) {
	$class .= ' dropdown-menu';

	return $class;
}
add_filter( 'enlightenment_submenu_class', 'enlightenment_bootstrap_submenu_class' );

function enlightenment_bootstrap_nav_menu_args( $args ) {
	if( '' != $args['theme_location'] ) {
		$args['container_class'] .= ' collapse';
		$args['menu_class']      .= ' nav navbar-nav pull-right';
	}

	return $args;
}
add_filter( 'enlightenment_wp_nav_menu_args', 'enlightenment_bootstrap_nav_menu_args', 22 );

function enlightenment_bootstrap_search_form_wrap( $output ) {
	if( doing_action( 'enlightenment_site_header' ) ) {
		$before  = '<div class="dropdown searchform-dropdown">';
		$before .= '<a id="toggle-search-form" data-toggle="dropdown" href="#" aria-expanded="false">';
		$before .= '<span class="glyphicon glyphicon-search"></span>';
		$before .= '</a>';
		$before .= '<ul class="dropdown-menu" role="menu" aria-labelledby="toggle-search-form">';
		$before .= '<li>';

		$after   = '</li>';
		$after  .= '</ul>';
		$after  .= '</div>';

		$output = $before . $output . $after;
	}

	return $output;
}
add_filter( 'enlightenment_search_form', 'enlightenment_bootstrap_search_form_wrap' );

function enlightenment_bootstrap_archive_title_prefix( $output ) {
	if( false !== strpos( $output, ': ' ) ) {
		$output = explode( ': ', $output );
		$prefix = $output[0];
		$title  = $output[1];

		$prefix = sprintf( '<small class="page-title-prefix">%s</small>', $prefix );
		$output = $title . "\n" . $prefix;
	}

	return $output;
}
add_filter( 'get_the_archive_title', 'enlightenment_bootstrap_archive_title_prefix' );

function enlightenment_bootstrap_link_pages_args( $args ) {
	$args['before']      = '<nav class="post-pagination"><ul class="pagination"><li class="disabled"><span>' . __( 'Pages: ', 'enlightenment' ) . '</span></li>';
	$args['after']       = '</ul></nav>';
	$args['link_before'] = '<span>';
	$args['link_after']  = '</span>';

	if( 'next' == $args['next_or_number'] ) {
		$args['before'] = '<nav class="post-pagination"><ul class="pager">';
	}

	return $args;
}
add_filter( 'wp_link_pages_args', 'enlightenment_bootstrap_link_pages_args', 22 );

function enlightenment_bootstrap_link_pages( $output ) {
	$output = str_replace( '<a',       '<li><a',                     $output );
	$output = str_replace( '</a>',     '</a></li>',                  $output );
	$output = str_replace( ' <span',   '<li class="disabled"><span', $output );
	$output = str_replace( '</span> ', '</span></li>',               $output );

	return $output;
}
add_filter( 'wp_link_pages', 'enlightenment_bootstrap_link_pages', 22 );

function enlightenment_bootstrap_posts_nav_args( $args ) {
	$args['type']           = 'list';
	$args['link_container'] = 'li';

	if( ! $args['paged'] ) {
		$args['before'] = '<ul class="pager">';
		$args['after']  = '</ul>';
	}

	return $args;
}
add_filter( 'enlightenment_posts_nav_args',    'enlightenment_bootstrap_posts_nav_args' );
add_filter( 'enlightenment_comments_nav_args', 'enlightenment_bootstrap_posts_nav_args' );

function enlightenment_bootstrap_autor_hcard_args( $args ) {
	$args['container_class'] .= ' media';
	$args['title_class']     .= ' media-heading';

	return $args;
}
add_filter( 'enlightenment_autor_hcard_args', 'enlightenment_bootstrap_autor_hcard_args' );

function enlightenment_bootstrap_autor_hcard_avatar( $avatar ) {
	$avatar = sprintf( '<span class="pull-left">%s</span><div class="media-body">', $avatar );

	return $avatar;
}
add_filter( 'enlightenment_autor_hcard_avatar', 'enlightenment_bootstrap_autor_hcard_avatar' );

function enlightenment_bootstrap_author_bio( $output ) {
	$output .= '</div>';

	return $output;
}
add_filter( 'enlightenment_author_bio', 'enlightenment_bootstrap_author_bio' );

function enlightenment_bootstrap_paginate_links( $output, $args ) {
	if( $args['paged'] ) {
		$args['prev_class'] .= ' page-numbers';
		$args['next_class'] .= ' page-numbers';

		$output = str_replace( 'prev page-numbers', $args['prev_class'], $output );
		$output = str_replace( 'next page-numbers', $args['next_class'], $output );

		$output = str_replace( '<ul class=\'page-numbers\'>', '<ul class="page-numbers pagination">', $output );

		$output = str_replace( '<li><a' . enlightenment_class( $args['prev_class'] ), '<li' . enlightenment_class( $args['prev_class'] ) . '><a', $output );
		$output = str_replace( '<li><a' . enlightenment_class( $args['next_class'] ), '<li' . enlightenment_class( $args['next_class'] ) . '><a', $output );

		$output = str_replace( "<li><a class='page-numbers'",             '<li class="page-numbers"><a',                    $output );
		$output = str_replace( "<li><span class='page-numbers current'>", '<li class="page-numbers current active"><span>', $output );
	}

	return $output;
}
add_filter( 'enlightenment_posts_nav',    'enlightenment_bootstrap_paginate_links', 10, 2 );
add_filter( 'enlightenment_comments_nav', 'enlightenment_bootstrap_paginate_links', 10, 2 );

function enlightenment_bootstrap_comment_args( $args ) {
	$args['comment_class'] .= ' media';
	return $args;
}
add_filter( 'enlightenment_comment_args', 'enlightenment_bootstrap_comment_args' );

function enlightenment_bootstrap_comment_author_avatar_args( $args ) {
	$args['avatar_container']        = 'a';
	$args['avatar_container_class'] .= ' pull-left';

	return $args;
}
add_filter( 'enlightenment_comment_author_avatar_args', 'enlightenment_bootstrap_comment_author_avatar_args' );

function enlightenment_bootstrap_comment_author_args( $args ) {
	$args['container_class'] .= ' media-heading';

	return $args;
}
add_filter( 'enlightenment_comment_author_args', 'enlightenment_bootstrap_comment_author_args' );

function enlightenment_bootstrap_comment_form_fields_args( $args ) {
	$args['author_container_class'] .= ' input-group';
	$args['author_label_class']     .= ' input-group-addon';
	$args['author_class']           .= ' form-control';

	$args['email_container_class']  .= ' input-group';
	$args['email_label_class']      .= ' input-group-addon';
	$args['email_class']            .= ' form-control';

	$args['url_container_class']    .= ' input-group';
	$args['url_label_class']        .= ' input-group-addon';
	$args['url_class']              .= ' form-control';

	$args['after_author_label'] = str_replace( '">', ' text-danger">', $args['after_author_label'] );
	$args['after_email_label']  = str_replace( '">', ' text-danger">', $args['after_email_label'] );

	return $args;
}
add_filter( 'enlightenment_comment_form_fields_args', 'enlightenment_bootstrap_comment_form_fields_args' );

function enlightenment_bootstrap_comment_form_defaults_args( $args ) {
	$args['textarea_class'] .= ' form-control';

	return $args;
}
add_filter( 'enlightenment_comment_form_defaults_args', 'enlightenment_bootstrap_comment_form_defaults_args' );

function enlightenment_bootstrap_comment_form_defaults( $args ) {
	$args['class_submit'] .= ' btn btn-primary';

	return $args;
}
add_filter( 'comment_form_defaults', 'enlightenment_bootstrap_comment_form_defaults' );

function enlightenment_bootstrap_search_form_args( $args ) {
	$args['before']        .= '<div class="input-group">';
	$args['after']         .= '</div>';
	$args['input_class']   .= ' form-control';
	$args['submit_class']  .= ' btn btn-secondary';
	$args['before_submit'] .= '<span class="input-group-btn">';
	$args['after_submit']  .= '</span>';

	return $args;
}
add_filter( 'enlightenment_search_form_args', 'enlightenment_bootstrap_search_form_args' );

function enlightenment_bootstrap_page_content_class_args( $args ) {
	if( current_theme_supports( 'enlightenment-custom-layouts' ) ) {
		return $args;
	}

	$args['class'] .= ' col-md-' . ( is_page() ? 12 : 8 );

	return $args;
}
add_filter( 'enlightenment_page_content_class_args', 'enlightenment_bootstrap_page_content_class_args' );

function enlightenment_bootstrap_sidebar_class_args( $args ) {
	if( current_theme_supports( 'enlightenment-custom-layouts' ) ) {
		return $args;
	}

	$args['class'] .= ' col-md-4';

	return $args;
}
add_filter( 'enlightenment_sidebar_class_args', 'enlightenment_bootstrap_sidebar_class_args' );

function enlightenment_bootstrap_screen_reader_class( $args ) {
	$args['container_class'] .= ' sr-only';

	return $args;
}
add_filter( 'enlightenment_skip_link_args', 'enlightenment_bootstrap_screen_reader_class' );
add_filter( 'enlightenment_nav_menu_title_args', 'enlightenment_bootstrap_screen_reader_class' );

function enlightenment_bootstrap_focusable_screen_reader_class( $args ) {
	$args['container_class'] .= ' sr-only-focusable';

	return $args;
}
add_filter( 'enlightenment_skip_link_args', 'enlightenment_bootstrap_focusable_screen_reader_class' );

function enlightenment_bootstrap_accessibility_search_form_args( $args ) {
	$args['label_class'] .= ' sr-only';

	return $args;
}
add_filter( 'enlightenment_accessibility_search_form_args', 'enlightenment_bootstrap_accessibility_search_form_args' );

function enlightenment_bootstrap_project_types_filter_args( $args ) {
	$args['container_class'] .= ' nav nav-pills';
	$args['current_term_class'] .= ' active';

	return $args;
}
add_filter( 'enlightenment_project_types_filter_args', 'enlightenment_bootstrap_project_types_filter_args' );
