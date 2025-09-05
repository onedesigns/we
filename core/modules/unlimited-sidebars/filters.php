<?php

function enlightenment_sidebar_locations_options( $locations ) {
	if( is_singular() ) {
		global $post;

		$post_id   = isset( $post ) ? $post->ID : $_GET['post'];
		$post_type = get_post_type( $post_id );
		$sidebars  = array();

		$sidebars[$post_type] = get_post_meta( $post_id, '_enlightenment_sidebar_locations', true );

		if( '' == $sidebars[$post_type] ) {
			$sidebars = enlightenment_theme_option( 'sidebar_locations' );
		}
	} else {
		$sidebars = enlightenment_theme_option( 'sidebar_locations' );
	}
	foreach( $locations as $template => $locs ) {
		foreach( $locs as $location => $atts ) {
			if( isset( $sidebars[$template][$location] ) ) {
				$locations[$template][$location]['sidebar'] = $sidebars[$template][$location];
			}
		}
	}

	return $locations;
}
add_filter( 'enlightenment_sidebar_locations_options', 'enlightenment_sidebar_locations_options' );

function enlightenment_registered_sidebars_merge_theme_options( $sidebars ) {
	$options  = (array) enlightenment_theme_option( 'sidebars' );
	$defaults = enlightenment_registered_sidebars_default_atts();

	foreach( $options as $sidebar => $atts ) {
		$options[$sidebar] = array_merge( $defaults, $atts );
	}

	$sidebars = array_merge( $sidebars, $options );

	return $sidebars;
}
add_filter( 'enlightenment_registered_sidebars', 'enlightenment_registered_sidebars_merge_theme_options' );

function enlightenment_unlimited_sidebars_sidebar_class_args( $args ) {
	$sidebar = enlightenment_dynamic_sidebar();

	if( isset( $sidebar ) ) {
		$args['class'] .= ' custom-sidebar custom-' . $sidebar;
	}

	return $args;
}
add_filter( 'enlightenment_sidebar_class_args', 'enlightenment_unlimited_sidebars_sidebar_class_args' );

function enlightenment_unlimited_sidebars_print_css( $output ) {
	$sidebars = enlightenment_registered_sidebars();

	foreach( $sidebars as $sidebar => $atts ) {
		$selector                 = '.custom-' . $sidebar;
		$bg_selector              = $selector;
		$widget_headings_selector = $selector . ' .widget-title, ' . $selector . ' .widget h1, ' . $selector . ' .widget h2, ' . $selector . ' .widget h3, ' . $selector . ' .widget h4, ' . $selector . ' .widget h5, ' . $selector . ' .widget h6';

		if( 'parallax' == $sidebars[$sidebar]['background']['scroll'] ) {
			$bg_selector .= ' > .background-parallax';
		}

		$output .= enlightenment_print_background_options( $bg_selector, $sidebar, false );

		$output .= enlightenment_print_color_option( $selector . ' .sidebar-title', $sidebar, false );
		$output .= enlightenment_print_color_option( $selector . ' .sidebar-description', $sidebar, false );
		$output .= enlightenment_print_color_option( $widget_headings_selector, $sidebar, false );
		$output .= enlightenment_print_color_option( $selector . ' .widget', $sidebar, false );

		$output .= enlightenment_print_background_color_option( $selector . ' .widget', $sidebar, false );
	}

	return $output;
}
add_filter( 'enlightenment_theme_custom_css', 'enlightenment_unlimited_sidebars_print_css' );

function enlightenment_unlimited_sidebars_print_background_settings( $settings, $selector, $option ) {
	$sidebars = enlightenment_registered_sidebars();

	if( array_key_exists( $option, $sidebars ) ) {
		$settings = $sidebars[ $option ]['background'];
	}

	return $settings;
}
add_filter( 'enlightenment_print_background_settings', 'enlightenment_unlimited_sidebars_print_background_settings', 10, 3 );

function enlightenment_unlimited_sidebars_print_background_settings_defaults( $defaults, $selector, $option ) {
	$default_options  = enlightenment_default_theme_options();
	$default_sidebars = isset( $default_options['sidebars'] ) ? $default_options['sidebars'] : array();

	if( array_key_exists( $option, $default_sidebars ) ) {
		$defaults = $default_sidebars[ $option ]['background'];
	} else {
		$defaults = enlightenment_registered_sidebars_default_atts();
		$defaults = $defaults['background'];
	}

	return $defaults;
}
add_filter( 'enlightenment_print_background_settings_defaults', 'enlightenment_unlimited_sidebars_print_background_settings_defaults', 10, 3 );

function enlightenment_unlimited_sidebars_print_color_option_settings( $color, $selector, $option ) {
	$sidebars = enlightenment_registered_sidebars();

	if( array_key_exists( $option, $sidebars ) ) {
		if( strpos( $selector, '.sidebar-title' ) ) {
			$color = $sidebars[ $option ]['sidebar_title_color'];
		} elseif( strpos( $selector, '.sidebar-description' ) ) {
			$color = $sidebars[ $option ]['sidebar_text_color'];
		} elseif( strpos( $selector, '.widget-title' ) ) {
			$color = $sidebars[ $option ]['widgets_title_color'];
		} elseif( strpos( $selector, '.widget a' ) ) {
			$color = $sidebars[ $option ]['widgets_link_color'];
		} elseif( strpos( $selector, '.widget' ) ) {
			$color = $sidebars[ $option ]['widgets_text_color'];
		}
	}

	return $color;
}
add_filter( 'enlightenment_print_color_option_settings', 'enlightenment_unlimited_sidebars_print_color_option_settings', 10, 3 );

function enlightenment_unlimited_sidebars_print_color_option_settings_defaults( $color, $selector, $option ) {
	$default_options  = enlightenment_default_theme_options();
	$default_sidebars = isset( $default_options['sidebars'] ) ? $default_options['sidebars'] : array();

	if( array_key_exists( $option, $default_sidebars ) ) {
		if( strpos( $selector, '.sidebar-title' ) ) {
			$color = $default_sidebars[ $option ]['sidebar_title_color'];
		} elseif( strpos( $selector, '.sidebar-description' ) ) {
			$color = $default_sidebars[ $option ]['sidebar_text_color'];
		} elseif( strpos( $selector, '.widget-title' ) ) {
			$color = $default_sidebars[ $option ]['widgets_title_color'];
		} elseif( strpos( $selector, '.widget a' ) ) {
			$color = $default_sidebars[ $option ]['widgets_link_color'];
		} elseif( strpos( $selector, '.widget' ) ) {
			$color = $default_sidebars[ $option ]['widgets_text_color'];
		}
	} else {
		$defaults = enlightenment_registered_sidebars_default_atts();

		if( strpos( $selector, '.sidebar-title' ) ) {
			$color = $defaults['sidebar_title_color'];
		} elseif( strpos( $selector, '.sidebar-description' ) ) {
			$color = $defaults['sidebar_text_color'];
		} elseif( strpos( $selector, '.widget-title' ) ) {
			$color = $defaults['widgets_title_color'];
		} elseif( strpos( $selector, '.widget a' ) ) {
			$color = $defaults['widgets_link_color'];
		} elseif( strpos( $selector, '.widget' ) ) {
			$color = $defaults['widgets_text_color'];
		}
	}

	return $color;
}
add_filter( 'enlightenment_print_color_option_settings_defaults', 'enlightenment_unlimited_sidebars_print_color_option_settings_defaults', 10, 3 );

function enlightenment_unlimited_sidebars_print_background_color_option_settings( $color, $selector, $option ) {
	$sidebars = enlightenment_registered_sidebars();

	if( array_key_exists( $option, $sidebars ) ) {
		$color = $sidebars[ $option ]['widgets_background_color'];
	}

	return $color;
}
add_filter( 'enlightenment_print_background_color_option_settings', 'enlightenment_unlimited_sidebars_print_background_color_option_settings', 10, 3 );

function enlightenment_unlimited_sidebars_print_background_color_option_settings_defaults( $color, $selector, $option ) {
	$default_options  = enlightenment_default_theme_options();
	$default_sidebars = isset( $default_options['sidebars'] ) ? $default_options['sidebars'] : array();

	if( array_key_exists( $option, $default_sidebars ) ) {
		$color = $default_sidebars[ $option ]['widgets_background_color'];
	} else {
		$defaults = enlightenment_registered_sidebars_default_atts();
		$color    = $defaults['widgets_background_color'];
	}

	return $color;
}
add_filter( 'enlightenment_print_background_color_option_settings_defaults', 'enlightenment_unlimited_sidebars_print_background_color_option_settings_defaults', 10, 3 );

function enlightenment_remove_primary_sidebar_in_full_width( $is_active_sidebar, $index ) {
	if( current_theme_supports( 'enlightenment-custom-layouts' ) && 'full-width' == enlightenment_current_layout() && 'primary' == enlightenment_current_sidebar_name() ) {
		remove_filter( 'is_active_sidebar', 'enlightenment_remove_sidebar_in_full_width', 8 );
		
		return false;
	}
	return $is_active_sidebar;
}
add_filter( 'is_active_sidebar', 'enlightenment_remove_primary_sidebar_in_full_width', 5, 2 );

add_filter( 'enlightenment_sidebar_title',       'esc_html', 1 );
add_filter( 'enlightenment_sidebar_description', 'esc_html', 1 );
add_filter( 'enlightenment_sidebar_description', 'wpautop' );
