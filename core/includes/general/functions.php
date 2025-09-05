<?php

function enlightenment_set_content_width( $width, $force = false ) {
	global $content_width;

	if( isset( $content_width ) && ! $force ) {
		return;
	}

	$content_width = apply_filters( 'enlightenment_content_width', $width );
}

function enlightenment_filter_current_theme_supports( $support, $args ) {
	global $_wp_theme_features, $wp_current_filter;

	if( false === $support ) {
		return false;
	}

	if( false === strpos( end( $wp_current_filter ), 'current_theme_supports-' ) ) {
		_doing_it_wrong( __FUNCTION__, __( 'This function must be hooked to the \'current_theme_supports-{$theme_feature}\' filter.', 'enlightenment' ), '' );
		return;
	}

	$feature = str_replace( 'current_theme_supports-', '', end( $wp_current_filter ) );

	if( ! isset( $_wp_theme_features[$feature][0][$args[0]] ) ) {
		return false;
	}

	return $_wp_theme_features[$feature][0][$args[0]];
}

function enlightenment_current_template_file() {
	$files = get_included_files();
	return basename( end( $files ) );
}

function enlightenment_post_is_paged() {
	global $page;
	return is_singular() && isset( $page ) && 1 < $page;
}

function enlightenment_class( $class, $echo = false ) {
	if( '' == $class ) {
		$output = '';
	} else {
		$output = apply_filters( 'enlightenment_class', sprintf( ' class="%s"', trim( esc_attr( $class ) ) ) );
	}

	if( ! $echo ) {
		return $output;
	}

	echo $output;
}

function enlightenment_id( $id, $echo = false ) {
	if( '' == $id ) {
		$output = '';
	} else {
		$output = sprintf( ' id="%s"', esc_attr( $id ) );
	}

	if( ! $echo ) {
		return $output;
	}
	echo $output;
}

function enlightenment_attr_is_type( $attr, $type ) {
	if( 'data' != $type && 'aria' != $type ) {
		_doing_it_wrong( __FUNCTION__, __ ( "Second parameter can only be 'data' or 'aria'", 'enlightenment' ), '' );
		return;
	}

	$pos = strpos( $attr, $type . '-' );

	return ( false !== $pos && 0 === $pos );
}

function enlightenment_extra_atts( $atts, $echo = false ) {
	/*
	 * Attributes that load external resources like src are not safe,
	 * attributes that point to external resources like href are fine
	 * except inside tags that load the resources like <link>
	 */
	$safe_atts = apply_filters( 'enlightenment_safe_extra_atts',  array(
		'alt', 'title', 'href', 'rel', 'role', 'style', 'target', 'name',
		'type', 'value', 'checked', 'selected', 'multiple', 'placeholder',
		'width', 'height', 'action', 'method', 'enctype', 'itemscope',
		'itemprop', 'itemtype',
	) );
	// data-* attributes
	$data_atts_allowed = apply_filters( 'enlightenment_data_atts_allowed', true );
	// aria-* attributes
	$aria_atts_allowed = apply_filters( 'enlightenment_aria_atts_allowed', true );

	if( is_string( $atts ) ) {
		$atts = trim( $atts );

		$html = sprintf( '<span %s></span>', $atts );
		$atts = array();

		$dom = new DOMDocument();
		$dom->loadHTML( $html );

		$span = $dom->getElementsByTagName( 'span' )->item( 0 );
		if( $span->hasAttributes() ) {
			foreach( $span->attributes as $attr ) {
				$atts[$attr->nodeName] = $attr->nodeValue;
			}
		}

	} elseif( ! is_array( $atts ) ) {
		_doing_it_wrong( __FUNCTION__, __ ( 'First parameter must be string or associative array.', 'enlightenment' ), '' );
		return;
	}

	$output = '';

	foreach( $atts as $attr => $value ) {
		if( in_array( $attr, $safe_atts ) || ( enlightenment_attr_is_type( $attr, 'data' ) && $data_atts_allowed ) || ( enlightenment_attr_is_type( $attr, 'aria' ) && $aria_atts_allowed ) ) {
			$output .= ' ' . esc_attr( $attr ) . ( '' !== $value ? '="' . esc_attr( $value ) . '"' : '' );
		}
	}

	$output = apply_filters( 'enlightenment_extra_atts', $output );

	if( ! $echo ) {
		return $output;
	}
	echo $output;
}

function enlightenment_extra_attr( $attr, $echo = false ) {
	return enlightenment_extra_atts( $attr, $echo );
}

function enlightenment_open_tag( $container = 'div', $class = '', $id = '', $extra = '' ) {
	$container = esc_attr( $container );
	$class     = enlightenment_class( $class );
	$id        = enlightenment_id( $id );
	$extra     = enlightenment_extra_atts( $extra );
	$output    = '';

	if( '' != $container ) {
		$format = apply_filters( 'enlightenment_open_tag_format', '<%1$s%2$s%3$s%4$s>' . "\n", $container, $class, $id, $extra );
		$output = sprintf( $format, $container, $class, $id, $extra );
	}

	return apply_filters( 'enlightenment_open_tag', $output, $container, $id, $class, $extra );
}

function enlightenment_close_tag( $container = 'div' ) {
	$output = '';

	if( ! empty( $container ) ) {
		$output = sprintf( "</%s>\n", $container );
	}

	return apply_filters( 'enlightenment_close_tag', $output, $container );
}

function enlightenment_current_sidebar_name() {
	$files = array_reverse( get_included_files() );

	foreach( $files as $file ) {
		if( false !== strpos( $file, 'sidebar') ) {
			$sidebar = basename( $file );
			break;
		}
	}

	if( 'sidebar.php' == $sidebar ) {
		return 'primary';
	}

	$sidebar = str_replace( 'sidebar-', '', $sidebar );
	$sidebar = str_replace( '.php', '', $sidebar );
	
	return $sidebar;
}
