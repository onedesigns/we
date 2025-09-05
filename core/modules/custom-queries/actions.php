<?php

// register Enlightenment_Custom_Query widget
function enlightenment_custom_query_register_widget() {
	register_widget( 'Enlightenment_Custom_Query' );
}
add_action( 'widgets_init', 'enlightenment_custom_query_register_widget' );

function enlightenment_enqueue_flexslider_scripts() {
	if( ! is_active_widget( false, false, 'enlightenment-custom-query' ) ) {
		return;
	}

	wp_enqueue_style( 'flexslider' );

	wp_enqueue_script( 'flexslider' );

	$args = array(
		'selector'       => '.custom-query-slider',
		'controlNav'     => false,
		'fadeFirstSlide' => false,
	);
	wp_localize_script( 'flexslider', 'enlightenment_slider_args', $args );

	$args = array(
		'selector'      => '.custom-query-carousel',
		'controlNav'    => false,
		'animation'     => 'slide',
		'animationLoop' => false,
		'slideshow'     => false,
		'itemWidth'     => 155,
		'itemMargin'    => 30,
		'minItems'      => 6,
		'maxItems'      => 6,
		'move'          => 1,
	);
	wp_localize_script( 'flexslider', 'enlightenment_carousel_args', $args );
}
add_action( 'wp_enqueue_scripts', 'enlightenment_enqueue_flexslider_scripts' );

function enlightenment_custom_queries_scripts( $hook ) {
	if( 'widgets.php' != $hook ) {
		return;
	}

	wp_enqueue_style( 'enlightenment_theme_options_style', enlightenment_styles_directory_uri() . '/settings.css' );

	wp_enqueue_script( 'enlightenment-custom-queries', enlightenment_scripts_directory_uri() . '/custom-queries.js' );
}
add_action( 'admin_enqueue_scripts', 'enlightenment_custom_queries_scripts' );

function enlightenment_custom_query_add_post_thumbnail_sizes() {
	add_image_size( 'enlightenment-custom-query-small-thumb', 75, 75, 1 );
}
add_action( 'init', 'enlightenment_custom_query_add_post_thumbnail_sizes' );

function enlightenment_ajax_get_post_types() {
	$options = array();
	$posts   = get_posts( array(
		'post_type'      => esc_attr( $_POST['post_type'] ),
		'posts_per_page' => -1,
	) );

	foreach ( $posts as $post ) {
		$options[$post->ID] = get_the_title( $post->ID );
	}

	echo enlightenment_open_tag( 'p', 'post-type show' );

	enlightenment_select_box( array(
		'label'   => __( 'Post:', 'enlightenment' ),
		'name'    => $_POST['name'],
		'class'   => 'widefat',
		'id'      => $_POST['id'],
		'options' => $options,
		'value'   => $_POST['value'],
	) );

	echo enlightenment_close_tag( 'p' );

	die();
}
add_action( 'wp_ajax_enlightenment_ajax_get_post_types', 'enlightenment_ajax_get_post_types' );

function enlightenment_ajax_get_terms() {
	$options = array();
	$terms   = get_terms( esc_attr( $_POST['taxonomy'] ) );

	foreach ( $terms as $term ) {
		$options[$term->slug] = $term->name;
	}

	echo enlightenment_open_tag( 'p', 'term show' );

	enlightenment_select_box( array(
		'label'   => __( 'Term:', 'enlightenment' ),
		'name'    => $_POST['name'],
		'class'   => 'widefat',
		'id'      => $_POST['id'],
		'options' => $options,
		'value'   => $_POST['value'],
	) );

	echo enlightenment_close_tag( 'p' );

	die();
}
add_action( 'wp_ajax_enlightenment_ajax_get_terms', 'enlightenment_ajax_get_terms' );

function enlightenment_custom_query_widget_hooks( $query_name ) {
	if( 0 !== strpos( $query_name, 'custom_query_widget_' ) ) {
		return;
	}

	global $enlightenment_custom_widget_instance, $enlightenment_custom_lead_posts;

	if( current_theme_supports( 'enlightenment-bootstrap' ) && current_theme_supports( 'enlightenment-grid-loop' ) && 'slider' != $enlightenment_custom_widget_instance['type'] && 'carousel' != $enlightenment_custom_widget_instance['type'] ) {
		global $enlightenment_custom_grid;

		foreach( $enlightenment_custom_grid as $breakpoint => $grid ) {
			if( 'inherit' == $grid ) {
				continue;
			}

			$atts = enlightenment_get_grid( $grid );

			if( 1 < $atts['content_columns'] ) {
				add_action( 'enlightenment_custom_before_entries_list', 'enlightenment_open_row' );
				add_action( 'enlightenment_custom_after_entries_list',  'enlightenment_close_container' );
			}
		}
	}

	if( 'slider' == $enlightenment_custom_widget_instance['type'] || 'carousel' == $enlightenment_custom_widget_instance['type'] ) {
		add_action( 'enlightenment_custom_before_entries_list', 'enlightenment_open_slides_container' );
		add_action( 'enlightenment_custom_after_entries_list',  'enlightenment_close_slides_container' );
	}

	add_filter( 'enlightenment_custom_post_class', 'enlightenment_custom_query_widget_post_class' );

	for( $i = 1; $i <= $enlightenment_custom_lead_posts; $i++) {
		add_filter( 'enlightenment_custom_post_class-count-' . $i, 'enlightenment_custom_query_widget_lead_post_class' );
	}

	for($i; $i <= $enlightenment_custom_widget_instance['posts_per_page']; $i++) {
		remove_filter( 'enlightenment_custom_post_class-count-' . $i, 'enlightenment_custom_query_widget_lead_post_class' );
	}

	if( 'gallery' == $enlightenment_custom_widget_instance['query'] ) {
		add_filter( 'enlightenment_custom_query_widget_image_size', 'enlightenment_custom_query_post_thumbnail_size' );
		add_action( 'enlightenment_custom_entry_content', 'enlightenment_custom_query_widget_image_link' );
	} else {
		if( 'custom_query_widget_list' == $query_name ) {
			if( 'page' != $enlightenment_custom_widget_instance['query'] && 'pages' != $enlightenment_custom_widget_instance['query'] ) {
				add_filter( 'post_thumbnail_size', 'enlightenment_custom_query_post_thumbnail_size' );
				add_action( 'enlightenment_custom_entry_header', 'enlightenment_post_thumbnail' );
				add_action( 'enlightenment_custom_entry_header', 'enlightenment_entry_title' );
			}

			add_action( 'enlightenment_custom_before_entry', 'enlightenment_custom_query_widget_add_meta' );

			if( 'post_type' == $enlightenment_custom_widget_instance['query'] || 'page' == $enlightenment_custom_widget_instance['query'] || 'pages' == $enlightenment_custom_widget_instance['query'] ) {
				add_action( 'enlightenment_custom_entry_content', 'enlightenment_post_content' );
			} else {
				add_action( 'enlightenment_custom_entry_content', 'enlightenment_post_excerpt' );
			}

			add_action( 'enlightenment_custom_before_entry', 'enlightenment_custom_query_widget_content_switcher' );
		} elseif( 'custom_query_widget_slider' == $query_name ) {
			add_action( 'enlightenment_custom_before_entry_header', 'enlightenment_custom_query_widget_open_slide_container' );

			if( 'page' != $enlightenment_custom_widget_instance['query'] && 'pages' != $enlightenment_custom_widget_instance['query'] ) {
				add_action( 'enlightenment_custom_entry_header', 'enlightenment_entry_title' );
			}

			if( 'post_type' == $enlightenment_custom_widget_instance['query'] || 'page' == $enlightenment_custom_widget_instance['query'] || 'pages' == $enlightenment_custom_widget_instance['query'] ) {
				add_action( 'enlightenment_custom_entry_content', 'enlightenment_post_content' );
			}

			add_action( 'enlightenment_custom_after_entry_content', 'enlightenment_close_container' );
		} elseif( 'custom_query_widget_carousel' == $query_name ) {
			add_action( 'enlightenment_custom_entry_header', 'enlightenment_post_thumbnail' );
		}
	}

	add_action( 'enlightenment_custom_after_entry_content', 'enlightenment_clearfix' );
}
add_action( 'enlightenment_before_custom_loop', 'enlightenment_custom_query_widget_hooks' );

function enlightenment_custom_query_remove_thumbnail_size() {
	remove_filter( 'post_thumbnail_size', 'enlightenment_custom_query_post_thumbnail_size' );
	remove_filter( 'enlightenment_custom_query_widget_image_size', 'enlightenment_custom_query_post_thumbnail_size' );
}
add_action( 'enlightenment_after_custom_loop', 'enlightenment_custom_query_remove_thumbnail_size' );

function enlightenment_custom_query_slider_add_parallax_background( $query_name ) {
	if( 'custom_query_widget_slider' == $query_name ) {
		add_action( 'enlightenment_custom_before_entry_header', 'enlightenment_custom_query_slider_parallax_background' );
	}
}
add_action( 'enlightenment_before_custom_loop', 'enlightenment_custom_query_slider_add_parallax_background', 1 );

function enlightenment_custom_query_slider_remove_parallax_background( $query_name ) {
	if( 'custom_query_widget_slider' == $query_name ) {
		remove_action( 'enlightenment_custom_before_entry_header', 'enlightenment_custom_query_slider_parallax_background' );
	}
}
add_action( 'enlightenment_after_custom_loop', 'enlightenment_custom_query_slider_remove_parallax_background', 999 );

function enlightenment_custom_query_slider_parallax_background() {
	global $enlightenment_custom_widget_instance;

	$atts = '';

	if( 'slider' == $enlightenment_custom_widget_instance['type'] && has_post_thumbnail() ) {
		$thumbnail = wp_get_attachment_image_src( get_post_thumbnail_id(), 'full' );
		$atts     .= sprintf( ' style="background-image: url(%s);"', $thumbnail[0] );
	}

	echo enlightenment_open_tag( 'div', 'background-parallax', '', $atts );
	echo enlightenment_close_tag();
}

function enlightenment_custom_query_widget_add_meta() {
	global $post;

	if( 'post' == $post->post_type ) {
		add_action( 'enlightenment_custom_entry_header', 'enlightenment_entry_meta' );
	}
}

function enlightenment_custom_query_widget_content_switcher() {
	global $enlightenment_custom_widget_instance, $enlightenment_custom_query_name, $enlightenment_custom_post_counter;

	if( 'custom_query_widget_list' != $enlightenment_custom_query_name ) {
		return;
	}

	if( $enlightenment_custom_post_counter <= enlightenment_custom_query_widget_lead_posts() ) {
		return;
	}
	
	if( 'pages' == $enlightenment_custom_widget_instance['query'] ) {
		remove_action( 'enlightenment_custom_entry_content', 'enlightenment_post_content' );
		add_action( 'enlightenment_custom_entry_content', 'enlightenment_post_excerpt' );
	} else {
		remove_action( 'enlightenment_custom_entry_content', 'enlightenment_post_excerpt' );
	}
}
