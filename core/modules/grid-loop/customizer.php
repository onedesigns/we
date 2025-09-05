<?php
/**
 * Customizer functions for Grid Loop.
 *
 * @package Enlightenment_Framework
 */

function enlightenment_grid_templates() {
	$templates = array(
		'default'  => __( 'All',      'enlightenment' ),
		'search'   => __( 'Search',   'enlightenment' ),
		'post'     => __( 'Blog',     'enlightenment' ),
		'author'   => __( 'Author',   'enlightenment' ),
		'date'     => __( 'Date',     'enlightenment' ),
		'category' => __( 'Category', 'enlightenment' ),
		'post_tag' => __( 'Tag',      'enlightenment' ),
	);

	$post_types = get_post_types( array( 'has_archive' => true ), 'objects' );

	foreach( $post_types as $name => $post_type ) {
		$templates[ $name ] = sprintf( __( '%1$s Archive', 'enlightenment' ), $post_type->labels->name );
	}

	$taxonomies = get_taxonomies( array( 'public' => true ), 'objects' );

	foreach( $taxonomies as $name => $taxonomy ) {
		if( 'Format' == $taxonomy->labels->singular_name ) {
			$taxonomy->labels->singular_name = __( 'Post Format', 'enlightenment' );
		}

		$templates[ $name ] = $taxonomy->labels->singular_name;
	}
	return apply_filters( 'enlightenment_grid_templates', $templates );
}

function enlightenment_current_grid_template() {
	$template = '';

	if( is_home() && ! is_page() ) {
		$template = 'post';
	} elseif( is_author() ) {
		$template = 'author';
	} elseif( is_date() ) {
		$template = 'date';
	} elseif( is_post_type_archive() ) {
		$template = get_query_var( 'post_type' );
	} elseif( is_category() ) {
		$template = 'category';
	} elseif( is_tag() ) {
		$template = 'post_tag';
	} elseif( is_tax() ) {
		$template = get_queried_object()->taxonomy;
	} elseif( is_search() ) {
		$template = 'search';
	}

	return apply_filters( 'enlightenment_current_grid_template', $template );
}

function enlightenment_is_active_grid_template( $control ) {
	$template = str_replace( '][grid]',       '', $control->id );
	$template = str_replace( '][lead_posts]', '', $template );
	$template = str_replace( 'grids[',        '', $template );

	if( enlightenment_current_grid_template() == $template ) {
		return true;
	}

	return false;
}

/**
 * Customizer settings, sections and controls.
 */
function enlightenment_grid_loop_customize_register( $wp_customize ) {
	$type      = 'theme_mod';
	$cap       = 'edit_theme_options';
	$supports  = 'enlightenment-grid-loop';
	$templates = enlightenment_archive_grids();
	$columns   = enlightenment_grid_columns();
	$choices   = array();

	foreach( $columns as $grid => $atts ) {
		$choices[ $grid ] = array(
			'src' => $atts['image'],
			'alt' => $atts['name'],
		);
	}

	/*$wp_customize->add_section( 'grid-loop', array(
		'title'          => __( 'Grid Loop', 'enlightenment' ),
		'description'    => '',
		'priority'       => 106,
		'theme_supports' => $supports,
	) );*/

	foreach( $templates as $template => $atts ) {
		$wp_customize->add_section( sprintf( 'grid-loop-template-%s', $template ), array(
			'title'          => __( 'Grid', 'enlightenment' ),
			'description'    => sprintf( '<p>%s</p>', sprintf( __( 'You are customizing the grid for the <strong>%s</strong> template.', 'enlightenment' ), $template ) ),
			'priority'       => 106,
			'theme_supports' => $supports,
		) );

		$wp_customize->add_setting( sprintf( 'grids[%s][grid]', $template ), array(
			'type'              => $type,
			'capability'        => $cap,
			'theme_supports'    => $supports,
			'default'           => $atts['grid'],
			'transport'         => 'postMessage',
			'sanitize_callback' => 'sanitize_text_field',
		) );

		$wp_customize->add_control( new Enlightenment_Customize_Image_Radio_Control( $wp_customize, sprintf( 'grids[%s][grid]', $template ), array(
			'section'         => sprintf( 'grid-loop-template-%s', $template ),//'grid-loop',
			'label'           => __( 'Select Grid', 'enlightenment' ),
			'description'     => '',
			'choices'         => $choices,
			'active_callback' => 'enlightenment_is_active_grid_template',
		) ) );

		$wp_customize->add_setting( sprintf( 'grids[%s][lead_posts]', $template ), array(
			'type'              => $type,
			'capability'        => $cap,
			'theme_supports'    => $supports,
			'default'           => $atts['lead_posts'],
			'transport'         => 'postMessage',
			'sanitize_callback' => 'absint',
		) );

		$wp_customize->add_control( sprintf( 'grids[%s][lead_posts]', $template ), array(
			'section'         => sprintf( 'grid-loop-template-%s', $template ),//'grid-loop',
			'type'            => 'number',
			'label'           => __( 'Leading Posts', 'enlightenment' ),
			'description'     => '',
			'input_attrs'     => array(
				'min' => 0,
				'max' => get_option( 'posts_per_page' ),
			),
			'active_callback' => 'enlightenment_is_active_grid_template',
		) );
	}
}
add_action( 'customize_register', 'enlightenment_grid_loop_customize_register', 12 );

function enlightenment_bootstrap_is_active_grid_template( $control ) {
	$prefixes   = enlightenment_bootstrap_breakpoint_prefixes();
	$control_id = $control->id;

	foreach( $prefixes as $breakpoint => $prefix ) {
		$control_id = str_replace( sprintf( '[%s]', $breakpoint ), '', $control_id );
	}

	$template = str_replace( '][grid]',       '', $control_id );
	$template = str_replace( '][lead_posts]', '', $template );
	$template = str_replace( 'grids[',        '', $template );

	if( enlightenment_current_grid_template() == $template ) {
		return true;
	}

	return false;
}

/**
 * Customizer settings, sections and controls.
 */
function enlightenment_bootstrap_grid_loop_customize_register( $wp_customize ) {
	if( ! current_theme_supports( 'enlightenment-bootstrap' ) ) {
		return;
	}

	remove_action( 'customize_register', 'enlightenment_grid_loop_customize_register', 12 );

	$type        = 'theme_mod';
	$cap         = 'edit_theme_options';
	$supports    = 'enlightenment-grid-loop';
	$templates   = enlightenment_archive_grids();
	$columns     = enlightenment_grid_columns();
	$breakpoints = enlightenment_bootstrap_breakpoints();
	$choices     = array();

	/*$wp_customize->add_section( 'grid-loop', array(
		'title'          => __( 'Grid Loop', 'enlightenment' ),
		'description'    => '',
		'priority'       => 106,
		'theme_supports' => $supports,
	) );*/

	foreach( $templates as $template => $atts ) {
		$wp_customize->add_section( sprintf( 'grid-loop-template-%s', $template ), array(
			'title'          => __( 'Grid', 'enlightenment' ),
			'description'    => sprintf( '<p>%s</p>', sprintf( __( 'You are customizing the grid for the <strong>%s</strong> template.', 'enlightenment' ), $template ) ),
			'priority'       => 106,
			'theme_supports' => $supports,
		) );

		$prev = '';

		foreach( $breakpoints as $breakpoint => $label ) {
			$choices = array();

			if( '' != $prev ) {
				$choices['inherit'] = array(
					'src' => '',
					'alt' => sprintf( __( 'Inherit from %s', 'enlightenment' ), $prev ),
				);
			}

			$prev = $label;

			foreach( $columns as $grid => $attr ) {
				$choices[ $grid ] = array(
					'src' => $attr['image'],
					'alt' => $attr['name'],
				);
			}

			$wp_customize->add_setting( sprintf( 'grids[%s][grid][%s]', $template, $breakpoint ), array(
				'type'              => $type,
				'capability'        => $cap,
				'theme_supports'    => $supports,
				'default'           => $atts['grid'][ $breakpoint ],
				'transport'         => 'postMessage',
				'sanitize_callback' => 'sanitize_text_field',
			) );

			$wp_customize->add_control( new Enlightenment_Customize_Image_Radio_Control( $wp_customize, sprintf( 'grids[%s][grid][%s]', $template, $breakpoint ), array(
				'section'         => sprintf( 'grid-loop-template-%s', $template ),//'grid-loop',
				'label'           => $label,
				'description'     => '',
				'choices'         => $choices,
				'active_callback' => 'enlightenment_bootstrap_is_active_grid_template',
			) ) );
		}

		$wp_customize->add_setting( sprintf( 'grids[%s][lead_posts]', $template ), array(
			'type'              => $type,
			'capability'        => $cap,
			'theme_supports'    => $supports,
			'default'           => $atts['lead_posts'],
			'transport'         => 'postMessage',
			'sanitize_callback' => 'absint',
		) );

		$wp_customize->add_control( sprintf( 'grids[%s][lead_posts]', $template ), array(
			'section'         => sprintf( 'grid-loop-template-%s', $template ),//'grid-loop',
			'type'            => 'number',
			'label'           => __( 'Leading Posts', 'enlightenment' ),
			'description'     => '',
			'input_attrs'     => array(
				'min' => 0,
				'max' => get_option( 'posts_per_page' ),
			),
			'active_callback' => 'enlightenment_is_active_grid_template',
		) );
	}
}
add_action( 'customize_register', 'enlightenment_bootstrap_grid_loop_customize_register' );
