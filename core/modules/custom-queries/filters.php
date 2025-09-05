<?php

function enlightenment_custom_query_add_slider_background_image( $atts ) {
	global $enlightenment_custom_widget_instance;

	if( 'slider' == $enlightenment_custom_widget_instance['type'] && has_post_thumbnail() ) {
		$thumbnail = wp_get_attachment_image_src( get_post_thumbnail_id(), 'full' );
		$atts     .= sprintf( ' style="background-image: url(%s);"', $thumbnail[0] );
	}

	return $atts;
}
add_filter( 'enlightenment_custom_post_extra_atts', 'enlightenment_custom_query_add_slider_background_image' );

function enlightenment_call_flexslider_script( $deps ) {
	if( is_active_widget( false, false, 'enlightenment-custom-query' ) ) {
		$deps[] = 'flexslider';
	}

	return $deps;
}
add_filter( 'enlightenment_call_js', 'enlightenment_call_flexslider_script' );

function enlightenment_custom_query_widget_post_class( $class ) {
	global $enlightenment_custom_widget_instance;

	if( 'slider' == $enlightenment_custom_widget_instance['type'] || 'carousel' == $enlightenment_custom_widget_instance['type'] ) {
		$class .= ' custom-entry-lead';
	} elseif( current_theme_supports( 'enlightenment-grid-loop' ) ) {
		global $enlightenment_custom_grid;

		if( current_theme_supports( 'enlightenment-bootstrap' ) ) {
			foreach( $enlightenment_custom_grid as $breakpoint => $grid ) {
				if( 'inherit' == $grid ) {
					continue;
				}

				$atts = enlightenment_get_grid( $grid );

				if( ! empty( $atts['entry_class'] ) ) {
					$class .= ' ' . $atts['entry_class'];
				}
			}
		} else {
			$grid = enlightenment_get_grid( $enlightenment_custom_grid );

			if( ! empty( $grid['entry_class'] ) ) {
				$class .= ' ' . $grid['entry_class'];
			}
		}
	}

	if( current_theme_supports( 'post-thumbnails' ) && has_post_thumbnail() ) {
		$class .= ' custom-entry-has-thumbnail';
	}

	$class .= ' custom-post-type-' . get_post_type();

	return $class;
}

function enlightenment_custom_query_widget_lead_post_class( $class ) {
	global $enlightenment_custom_post_counter;

	$class .= ' custom-entry-lead';

	return $class;
}

function enlightenment_custom_query_widget_excerpt_length( $length ) {
	global $enlightenment_custom_query_name;

	if( isset( $enlightenment_custom_query_name ) && 'custom_query_widget_list' == $enlightenment_custom_query_name ) {
		return apply_filters( 'enlightenment_custom_query_widget_excerpt_length', 24 );
	}

	return $length;
}
add_filter( 'excerpt_length', 'enlightenment_custom_query_widget_excerpt_length' );

add_filter( 'enlightenment_custom_query_widget_tagline', 'wpautop' );
add_filter( 'enlightenment_custom_query_widget_tagline', 'do_shortcode' );
