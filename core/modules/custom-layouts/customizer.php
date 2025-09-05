<?php
/**
 * Customizer functions for Custom Layouts.
 *
 * @package Enlightenment_Framework
 */

function enlightenment_layout_templates() {
	$templates = array(
		// 'default'  => __( 'All',      'enlightenment' ),
		'error404' => __( '404',      'enlightenment' ),
		'search'   => __( 'Search',   'enlightenment' ),
		'blog'     => __( 'Blog',     'enlightenment' ),
		'post'     => __( 'Post',     'enlightenment' ),
		'page'     => __( 'Page',     'enlightenment' ),
		'author'   => __( 'Author',   'enlightenment' ),
		'date'     => __( 'Date',     'enlightenment' ),
		'category' => __( 'Category', 'enlightenment' ),
		'post_tag' => __( 'Tag',      'enlightenment' ),
	);

	$post_types = get_post_types( array( 'has_archive' => true ), 'objects' );

	foreach( $post_types as $name => $post_type ) {
		$templates[$name . '-archive'] = sprintf( __( '%1$s Archive', 'enlightenment' ), $post_type->labels->name );
	}

	$post_types = get_post_types( array( 'publicly_queryable' => true ), 'objects' );

	foreach( $post_types as $name => $post_type ) {
		$templates[$name] = $post_type->labels->singular_name;
	}

	$taxonomies = get_taxonomies( array( 'public' => true ), 'objects' );
	unset( $taxonomies['post_format'] );

	foreach( $taxonomies as $name => $taxonomy ) {
		if( 'Format' == $taxonomy->labels->singular_name ) {
			$taxonomy->labels->singular_name = __( 'Post Format', 'enlightenment' );
		}

		$templates[$name] = $taxonomy->labels->singular_name;
	}

	return apply_filters( 'enlightenment_layout_templates', $templates );
}

function enlightenment_current_layout_template() {
	if( is_404() ) {
		$template = 'error404';
	} elseif( is_search() ) {
		$template = 'search';
	} elseif( is_home() ) {
		$template = 'blog';
	} elseif( is_author() ) {
		$template = 'author';
	} elseif( is_date() ) {
		$template = 'date';
	} elseif( is_category() ) {
		$template = 'category';
	} elseif( is_tag() ) {
		$template = 'post_tag';
	} elseif( is_post_type_archive() ) {
		$template = get_query_var( 'post_type' ) . '-archive';
	} elseif( is_tax( 'post_format' ) ) {
		$template = 'blog';
	} elseif( is_tax() ) {
		$template = get_queried_object()->taxonomy;
	} elseif( is_singular() ) {
		if( ! is_singular( array( 'post', 'page', 'attachment' ) ) ) {
			$template = get_post_type();
		} elseif( is_single() ) {
			$template = 'post';
		} elseif( is_page() ) {
			$template = 'page';
		}
	} else {
		$template = 'blog';
	}

	return apply_filters( 'enlightenment_current_layout_template', $template );
}

function enlightenment_is_active_layout_template( $control ) {
	$template = str_replace( 'layouts[', '', str_replace( ']', '', $control->id ) );

	if( enlightenment_current_layout_template() == $template ) {
		return true;
	}

	return false;
}

/**
 * Customizer settings, sections and controls.
 */
function enlightenment_custom_layouts_customize_register( $wp_customize ) {
	$type     = 'theme_mod';
	$cap      = 'edit_theme_options';
	$supports = 'enlightenment-custom-layouts';
	// $defaults = enlightenment_default_theme_mods();
	$layouts  = enlightenment_archive_layouts();
	$choices  = array();

	foreach( enlightenment_custom_layouts() as $layout => $atts ) {
		$choices[ $layout ] = array(
			'src' => $atts['image'],
			'alt' => $atts['name'],
		);
	}

	/*$wp_customize->add_section( 'custom-layouts', array(
		'title'          => __( 'Layout', 'enlightenment' ),
		'description'    => '',
		'priority'       => 105,
		'theme_supports' => $supports,
	) );*/

	foreach( enlightenment_layout_templates() as $template => $name ) {
		$wp_customize->add_section( sprintf( 'custom-layouts-template-%s', $template ), array(
			'title'          => __( 'Layout', 'enlightenment' ),
			'description'    => sprintf( '<p>%s</p>', sprintf( __( 'You are customizing the layout for the <strong>%s</strong> template.', 'enlightenment' ), $name ) ),
			'priority'       => 105,
			'theme_supports' => $supports,
		) );

		$wp_customize->add_setting( sprintf( 'layouts[%s]', $template ), array(
			'type'              => $type,
			'capability'        => $cap,
			'theme_supports'    => $supports,
			'default'           => $layouts[ $template ],
			'transport'         => 'postMessage',
			'sanitize_callback' => 'sanitize_text_field',
		) );

		$wp_customize->add_control( new Enlightenment_Customize_Image_Radio_Control( $wp_customize, sprintf( 'layouts[%s]', $template ), array(
			'section'         => sprintf( 'custom-layouts-template-%s', $template ),//'custom-layouts',
			'label'           => __( 'Select Layout', 'enlightenment' ),
			'description'     => '',//sprintf( __( 'Layout settings for the %s template.', 'enlightenment' ), $name ),
			'choices'         => $choices,
			'active_callback' => 'enlightenment_is_active_layout_template',
		) ) );

		/*$wp_customize->add_setting( 'reset_layouts[' . $template . ']', array(
			'type'              => $type,
			'capability'        => $cap,
			'theme_supports'    => $supports,
			'default'           => false,
			'transport'         => 'postMessage',
			'sanitize_callback' => 'sanitize_text_field',
		) );

		$wp_customize->add_control( new Enlightenment_Customize_Reset_Control( $wp_customize, 'reset_layouts[' . $template . ']', array(
			'section'         => 'custom-layouts',
			'label'           => __( 'Reset Layout', 'enlightenment' ),
			'description'     => __( 'Reset the layout to its default setting.', 'enlightenment' ),
			'value'           => __( 'Reset Default', 'enlightenment' ),
			'active_callback' => 'enlightenment_is_active_layout_template',
		) ) );*/
	}
}
add_action( 'customize_register', 'enlightenment_custom_layouts_customize_register', 12 );

function enlightenment_bootstrap_is_active_layout_template( $control ) {
	$prefixes   = enlightenment_bootstrap_breakpoint_prefixes();
	$control_id = $control->id;

	foreach( $prefixes as $breakpoint => $prefix ) {
		$control_id = str_replace( sprintf( '[%s]', $breakpoint ), '', $control_id );
	}

	$template = str_replace( 'layouts[', '', str_replace( ']', '', $control_id ) );

	if( enlightenment_current_layout_template() == $template ) {
		return true;
	}

	return false;
}

/**
 * Customizer settings, sections and controls.
 */
function enlightenment_bootstrap_custom_layouts_customize_register( $wp_customize ) {
	if( ! current_theme_supports( 'enlightenment-bootstrap' ) ) {
		return;
	}

	remove_action( 'customize_register', 'enlightenment_custom_layouts_customize_register', 12 );

	$type        = 'theme_mod';
	$cap         = 'edit_theme_options';
	$supports    = 'enlightenment-custom-layouts';
	// $defaults    = enlightenment_default_theme_mods();
	$layouts     = enlightenment_archive_layouts();
	$breakpoints = enlightenment_bootstrap_breakpoints();

	/*$wp_customize->add_section( 'custom-layouts', array(
		'title'          => __( 'Layout', 'enlightenment' ),
		'description'    => '',
		'priority'       => 105,
		'theme_supports' => $supports,
	) );*/

	foreach( enlightenment_layout_templates() as $template => $name ) {
		$wp_customize->add_section( sprintf( 'custom-layouts-template-%s', $template ), array(
			'title'          => __( 'Layout', 'enlightenment' ),
			'description'    => sprintf( '<p>%s</p>', sprintf( __( 'You are customizing the layout for the <strong>%s</strong> template.', 'enlightenment' ), $name ) ),
			'priority'       => 105,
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

			foreach( enlightenment_custom_layouts() as $layout => $atts ) {
				$choices[ $layout ] = array(
					'src' => $atts['image'],
					'alt' => $atts['name'],
				);
			}

			$wp_customize->add_setting( sprintf( 'layouts[%s][%s]', $template, $breakpoint ), array(
				'type'              => $type,
				'capability'        => $cap,
				'theme_supports'    => $supports,
				'default'           => $layouts[ $template ][ $breakpoint ],
				'transport'         => 'postMessage',
				'sanitize_callback' => 'sanitize_text_field',
			) );

			$wp_customize->add_control( new Enlightenment_Customize_Image_Radio_Control( $wp_customize, sprintf( 'layouts[%s][%s]', $template, $breakpoint ), array(
				'section'         => sprintf( 'custom-layouts-template-%s', $template ),//'custom-layouts',
				'label'           => $label,
				'description'     => '',//sprintf( __( 'Layout settings for the %s template.', 'enlightenment' ), $name ),
				'choices'         => $choices,
				'active_callback' => 'enlightenment_bootstrap_is_active_layout_template',
			) ) );
		}

		/*$wp_customize->add_setting( 'reset_layouts[' . $template . ']', array(
			'type'              => $type,
			'capability'        => $cap,
			'theme_supports'    => $supports,
			'default'           => false,
			'transport'         => 'postMessage',
			'sanitize_callback' => 'sanitize_text_field',
		) );

		$wp_customize->add_control( new Enlightenment_Customize_Reset_Control( $wp_customize, 'reset_layouts[' . $template . ']', array(
			'section'         => 'custom-layouts',
			'label'           => __( 'Reset Layout', 'enlightenment' ),
			'description'     => __( 'Reset the layout to its default setting.', 'enlightenment' ),
			'value'           => __( 'Reset Default', 'enlightenment' ),
			'active_callback' => 'enlightenment_is_active_layout_template',
		) ) );*/
	}
}
add_action( 'customize_register', 'enlightenment_bootstrap_custom_layouts_customize_register' );
