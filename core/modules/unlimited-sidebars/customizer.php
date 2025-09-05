<?php
/**
 * Customizer functions for Unlimited Sidebars.
 *
 * @package Enlightenment_Framework
 */

function enlightenment_is_active_sidebars_template( $control ) {
	$template = substr( $control->id, 18, strpos( $control->id, ']' ) - 18 );

	if( enlightenment_current_sidebars_template() == $template ) {
		return true;
	}

	return false;
}

/**
 * Customizer settings, sections and controls.
 */
function enlightenment_unlimited_sidebars_customize_register( $wp_customize ) {
	$type      = 'theme_mod';
	$cap       = 'edit_theme_options';
	$supports  = 'enlightenment-unlimited-sidebars';
	$locations = enlightenment_sidebar_locations();
	$templates = enlightenment_unlimited_sidebars_templates();
	$sidebars  = enlightenment_registered_sidebars();
	$defaults  = enlightenment_registered_sidebars_default_atts();

	foreach( $sidebars as $sidebar => $atts ) {
		$sidebars[ $sidebar ] = $atts['name'];
	}

	$sidebars = array_merge( array( '' => '&mdash;' ), $sidebars );

	if( current_theme_supports( 'enlightenment-grid-loop' ) ) {
		$columns = array();

		foreach( enlightenment_grid_columns() as $grid => $atts ) {
			$columns[ $grid ] = array(
				'src' => $atts['image'],
				'alt' => $atts['name'],
			);
		}
	}

	$wp_customize->add_panel( 'unlimited-sidebars', array(
		'title'          => __( 'Sidebars', 'enlightenment' ),
		'description'    => '',
		'priority'       => 109,
		'theme_supports' => $supports,
	) );

	/*$wp_customize->add_section( 'sidebar-locations', array(
		'panel'          => 'unlimited-sidebars',
		'title'          => __( 'Sidebar Locations', 'enlightenment' ),
		'description'    => 'You are customizing Sidebar Locations',
		'theme_supports' => $supports,
	) );*/

	foreach( $locations as $template => $settings ) {
		$wp_customize->add_section( sprintf( 'sidebar-locations-template-%s', $template ), array(
			'panel'          => 'unlimited-sidebars',
			'title'          => __( 'Sidebar Locations', 'enlightenment' ),
			'description'    => sprintf( '<p>%s</p>', sprintf( __( 'You are customizing sidebar locations for the <strong>%s</strong> template.', 'enlightenment' ), $templates[ $template ] ) ),
			'theme_supports' => $supports,
		) );

		/*$wp_customize->add_setting( sprintf( 'sidebar_locations[%s]', $template ), array(
			'type'              => $type,
			'capability'        => $cap,
			'theme_supports'    => $supports,
			'default'           => '',
			'transport'         => 'postMessage',
			'sanitize_callback' => 'sanitize_text_field',
		) );

		$wp_customize->add_control( new Enlightenment_Customize_Plain_Text_Control( $wp_customize, sprintf( 'sidebar_locations[%s]', $template ), array(
			'section'         => 'sidebar-locations',
			'label'           => '',
			'description'     => sprintf( '<p>%s</p>', sprintf( __( 'You are currently editing sidebar locations for the <strong>%s</strong> template.', 'enlightenment' ), $templates[ $template ] ) ),
			'active_callback' => 'enlightenment_is_active_sidebars_template',
		) ) );*/

		foreach( $settings as $location => $atts ) {
			$wp_customize->add_setting( sprintf( 'sidebar_locations[%s][%s]', $template, $location ), array(
				'type'              => $type,
				'capability'        => $cap,
				'theme_supports'    => $supports,
				'default'           => $atts['sidebar'],
				'transport'         => 'postMessage',
				'sanitize_callback' => 'sanitize_text_field',
			) );

			$wp_customize->add_control( new Enlightenment_Customize_Sidebar_Location_Control( $wp_customize, sprintf( 'sidebar_locations[%s][%s]', $template, $location ), array(
				'section'         => sprintf( 'sidebar-locations-template-%s', $template ),//'sidebar-locations',
				// 'type'            => 'select',
				'label'           => $atts['name'],
				'description'     => '',
				'choices'         => $sidebars,
				'active_callback' => 'enlightenment_is_active_sidebars_template',
			) ) );
		}
	}

	$wp_customize->add_section( 'add-sidebar', array(
		'panel'          => 'unlimited-sidebars',
		'title'          => __( 'Add Sidebar', 'enlightenment' ),
		'description'    => '',
		// 'priority'       => 60,
		'theme_supports' => $supports,
	) );

	$wp_customize->add_setting( 'sidebars[][name]', array(
		'type'              => $type,
		'capability'        => $cap,
		'theme_supports'    => $supports,
		'default'           => '',
		'transport'         => 'postMessage',
		'sanitize_callback' => 'sanitize_text_field',
	) );

	$wp_customize->add_control( 'sidebars[][name]', array(
		'section'         => 'add-sidebar',
		'label'           => __( 'Sidebar Title', 'enlightenment' ),
		'description'     => '',
	) );

	$wp_customize->add_setting( 'sidebars[][display_title]', array(
		'type'              => $type,
		'capability'        => $cap,
		'theme_supports'    => $supports,
		'default'           => $defaults['display_title'],
		'transport'         => 'postMessage',
		'sanitize_callback' => 'sanitize_text_field',
	) );

	$wp_customize->add_control( 'sidebars[][display_title]', array(
		'section'         => 'add-sidebar',
		'type'            => 'checkbox',
		'label'           => __( 'Show Title in Sidebar', 'enlightenment' ),
		'description'     => '',
	) );

	$wp_customize->add_setting( 'sidebars[][description]', array(
		'type'              => $type,
		'capability'        => $cap,
		'theme_supports'    => $supports,
		'default'           => $defaults['description'],
		'transport'         => 'postMessage',
		'sanitize_callback' => 'sanitize_text_field',
	) );

	$wp_customize->add_control( 'sidebars[][description]', array(
		'section'         => 'add-sidebar',
		'type'            => 'textarea',
		'label'           => __( 'Sidebar Description', 'enlightenment' ),
		'description'     => '',
	) );

	$wp_customize->add_setting( 'sidebars[][display_description]', array(
		'type'              => $type,
		'capability'        => $cap,
		'theme_supports'    => $supports,
		'default'           => $defaults['display_description'],
		'transport'         => 'postMessage',
		'sanitize_callback' => 'sanitize_text_field',
	) );

	$wp_customize->add_control( 'sidebars[][display_description]', array(
		'section'         => 'add-sidebar',
		'type'            => 'checkbox',
		'label'           => __( 'Show Description in Sidebar', 'enlightenment' ),
		'description'     => '',
	) );

	if( current_theme_supports( 'enlightenment-grid-loop' ) ) {
		if( current_theme_supports( 'enlightenment-bootstrap' ) ) {
			$breakpoints = enlightenment_bootstrap_breakpoints();
			$prev = '';

			foreach( $breakpoints as $breakpoint => $label ) {
				$cols = $columns;

				if( '' != $prev ) {
					$cols = array_merge( array(
						'inherit' => array(
							'src' => '',
							'alt' => sprintf( __( 'Inherit from %s', 'enlightenment' ), $prev ),
						)
					), $cols );
				}

				$prev = $label;

				$wp_customize->add_setting( sprintf( 'sidebars[][grid][%s]', $breakpoint ), array(
					'type'              => $type,
					'capability'        => $cap,
					'theme_supports'    => $supports,
					'default'           => $defaults['grid'][ $breakpoint ],
					'transport'         => 'postMessage',
					'sanitize_callback' => 'sanitize_text_field',
				) );

				$wp_customize->add_control( new Enlightenment_Customize_Image_Radio_Control( $wp_customize, sprintf( 'sidebars[][grid][%s]', $breakpoint ), array(
					'section'         => 'add-sidebar',
					// 'type'            => 'select',
					'label'           => $label,
					'description'     => '',
					'choices'         => $cols,
				) ) );
			}
		} else {
			$wp_customize->add_setting( 'sidebars[][grid]', array(
				'type'              => $type,
				'capability'        => $cap,
				'theme_supports'    => $supports,
				'default'           => $defaults['grid'],
				'transport'         => 'postMessage',
				'sanitize_callback' => 'sanitize_text_field',
			) );

			$wp_customize->add_control( new Enlightenment_Customize_Image_Radio_Control( $wp_customize, 'sidebars[][grid]', array(
				'section'         => 'add-sidebar',
				// 'type'            => 'select',
				'label'           => __( 'Sidebar Grid', 'enlightenment' ),
				'description'     => '',
				'choices'         => $columns,
			) ) );
		}
	}

	if( current_theme_supports( 'enlightenment-bootstrap' ) ) {
		$wp_customize->add_setting( 'sidebars[][contain_widgets]', array(
			'type'              => $type,
			'capability'        => $cap,
			'theme_supports'    => $supports,
			'default'           => $defaults['contain_widgets'],
			'transport'         => 'postMessage',
			'sanitize_callback' => 'sanitize_text_field',
		) );

		$wp_customize->add_control( 'sidebars[][contain_widgets]', array(
			'section'         => 'add-sidebar',
			'type'            => 'checkbox',
			'label'           => __( 'Center widgets in a fixed-width wrapper', 'enlightenment' ),
			'description'     => '',
		) );
	}

	$wp_customize->add_setting( 'sidebars[][background][color][hex]', array(
		'type'              => $type,
		'capability'        => $cap,
		'theme_supports'    => $supports,
		'default'           => $defaults['background']['color']['hex'],
		'transport'         => 'postMessage',
		'sanitize_callback' => 'sanitize_text_field',
	) );

	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'sidebars[][background][color][hex]', array(
		'section'         => 'add-sidebar',
		'label'           => __( 'Sidebar Background Color', 'enlightenment' ),
		'description'     => '',
	) ) );

	$wp_customize->add_setting( 'sidebars[][background][color][alpha]', array(
		'type'              => $type,
		'capability'        => $cap,
		'theme_supports'    => $supports,
		'default'           => $defaults['background']['color']['alpha'],
		'transport'         => 'postMessage',
		'sanitize_callback' => 'sanitize_text_field',
	) );

	$wp_customize->add_control( 'sidebars[][background][color][alpha]', array(
		'section'     => 'add-sidebar',
		'type'        => 'range',
		'label'       => __( 'Sidebar Background Opacity', 'enlightenment' ),
		'description' => '',
		'input_attrs' => array(
			'min'  => 0,
			'max'  => 100,
			'step' => 1,
		),
	) );

	$wp_customize->add_setting( 'sidebars[][background][image]', array(
		'type'              => $type,
		'capability'        => $cap,
		'theme_supports'    => $supports,
		'default'           => $defaults['background']['image'],
		'transport'         => 'postMessage',
		'sanitize_callback' => 'sanitize_text_field',
	) );

	$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'sidebars[][background][image]', array(
		'section'         => 'add-sidebar',
		'label'           => __( 'Sidebar Background Image', 'enlightenment' ),
		'description'     => '',
	) ) );

	$wp_customize->add_setting( 'sidebars[][background][position]', array(
		'type'              => $type,
		'capability'        => $cap,
		'theme_supports'    => $supports,
		'default'           => $defaults['background']['position'],
		'transport'         => 'postMessage',
		'sanitize_callback' => 'sanitize_text_field',
	) );

	$wp_customize->add_control( 'sidebars[][background][position]', array(
		'section'     => 'add-sidebar',
		'type'        => 'select',
		'label'       => __( 'Sidebar Background Position', 'enlightenment' ),
		'description' => '',
		'choices'     => array(
			'center'        => __( 'Center',        'enlightenment' ),
			'center-top'    => __( 'Center Top',    'enlightenment' ),
			'center-bottom' => __( 'Center Bottom', 'enlightenment' ),
			'left-top'      => __( 'Left Top',      'enlightenment' ),
			'left-center'   => __( 'Left Center',   'enlightenment' ),
			'left-bottm'    => __( 'Left Bottom',   'enlightenment' ),
			'right-top'     => __( 'Right Top',     'enlightenment' ),
			'right-center'  => __( 'Right Center',  'enlightenment' ),
			'right-bottom'  => __( 'Right Bottom',  'enlightenment' ),
		),
	) );

	$wp_customize->add_setting( 'sidebars[][background][repeat]', array(
		'type'              => $type,
		'capability'        => $cap,
		'theme_supports'    => $supports,
		'default'           => $defaults['background']['repeat'],
		'transport'         => 'postMessage',
		'sanitize_callback' => 'sanitize_text_field',
	) );

	$wp_customize->add_control( 'sidebars[][background][repeat]', array(
		'section'     => 'add-sidebar',
		'type'        => 'select',
		'label'       => __( 'Sidebar Background Repeat', 'enlightenment' ),
		'description' => '',
		'choices'     => array(
			'no-repeat' => __( 'No Repeat',          'enlightenment' ),
			'repeat'    => __( 'Tiled',              'enlightenment' ),
			'repeat-x'  => __( 'Tiled Horizontally', 'enlightenment' ),
			'repeat-y'  => __( 'Tiled Vertically',   'enlightenment' ),
		),
	) );

	$wp_customize->add_setting( 'sidebars[][background][size]', array(
		'type'              => $type,
		'capability'        => $cap,
		'theme_supports'    => $supports,
		'default'           => $defaults['background']['size'],
		'transport'         => 'postMessage',
		'sanitize_callback' => 'sanitize_text_field',
	) );

	$wp_customize->add_control( 'sidebars[][background][size]', array(
		'section'     => 'add-sidebar',
		'type'        => 'select',
		'label'       => __( 'Sidebar Background Size', 'enlightenment' ),
		'description' => '',
		'choices'     => array(
			'auto'    => __( 'Original',  'enlightenment' ),
			'cover'   => __( 'Cover',     'enlightenment' ),
			'contain' => __( 'Contained', 'enlightenment' ),
		),
	) );

	$wp_customize->add_setting( 'sidebars[][background][scroll]', array(
		'type'              => $type,
		'capability'        => $cap,
		'theme_supports'    => $supports,
		'default'           => $defaults['background']['scroll'],
		'transport'         => 'postMessage',
		'sanitize_callback' => 'sanitize_text_field',
	) );

	$wp_customize->add_control( 'sidebars[][background][scroll]', array(
		'section'     => 'add-sidebar',
		'type'        => 'select',
		'label'       => __( 'Sidebar Background Position', 'enlightenment' ),
		'description' => '',
		'choices'     => array(
			'scroll'   => __( 'Scroll', 'enlightenment' ),
			'fixed'    => __( 'Fixed', 'enlightenment' ),
			'parallax' => __( 'Parallax', 'enlightenment' ),
		),
	) );

	$wp_customize->add_setting( 'sidebars[][sidebar_title_color]', array(
		'type'              => $type,
		'capability'        => $cap,
		'theme_supports'    => $supports,
		'default'           => $defaults['sidebar_title_color'],
		'transport'         => 'postMessage',
		'sanitize_callback' => 'sanitize_text_field',
	) );

	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'sidebars[][sidebar_title_color]', array(
		'section'     => 'add-sidebar',
		'label'       => __( 'Sidebar Title Color', 'enlightenment' ),
		'description' => '',
	) ) );

	$wp_customize->add_setting( 'sidebars[][sidebar_text_color]', array(
		'type'              => $type,
		'capability'        => $cap,
		'theme_supports'    => $supports,
		'default'           => $defaults['sidebar_text_color'],
		'transport'         => 'postMessage',
		'sanitize_callback' => 'sanitize_text_field',
	) );

	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'sidebars[][sidebar_text_color]', array(
		'section'     => 'add-sidebar',
		'label'       => __( 'Sidebar Description Color', 'enlightenment' ),
		'description' => '',
	) ) );

	$wp_customize->add_setting( 'sidebars[][widgets_background_color][hex]', array(
		'type'              => $type,
		'capability'        => $cap,
		'theme_supports'    => $supports,
		'default'           => $defaults['widgets_background_color']['hex'],
		'transport'         => 'postMessage',
		'sanitize_callback' => 'sanitize_text_field',
	) );

	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'sidebars[][widgets_background_color][hex]', array(
		'section'     => 'add-sidebar',
		'label'       => __( 'Widgets Background Color', 'enlightenment' ),
		'description' => '',
	) ) );

	$wp_customize->add_setting( 'sidebars[][widgets_background_color][alpha]', array(
		'type'              => $type,
		'capability'        => $cap,
		'theme_supports'    => $supports,
		'default'           => $defaults['widgets_background_color']['alpha'],
		'transport'         => 'postMessage',
		'sanitize_callback' => 'sanitize_text_field',
	) );

	$wp_customize->add_control( 'sidebars[][widgets_background_color][alpha]', array(
		'section'     => 'add-sidebar',
		'type'        => 'range',
		'label'       => __( 'Widgets Background Opacity', 'enlightenment' ),
		'description' => '',
		'input_attrs' => array(
			'min'  => 0,
			'max'  => 100,
			'step' => 1,
		),
	) );

	$wp_customize->add_setting( 'sidebars[][widgets_title_color]', array(
		'type'              => $type,
		'capability'        => $cap,
		'theme_supports'    => $supports,
		'default'           => $defaults['widgets_title_color'],
		'transport'         => 'postMessage',
		'sanitize_callback' => 'sanitize_text_field',
	) );

	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'sidebars[][widgets_title_color]', array(
		'section'     => 'add-sidebar',
		'label'       => __( 'Widgets Headings Color', 'enlightenment' ),
		'description' => '',
	) ) );

	$wp_customize->add_setting( 'sidebars[][widgets_text_color]', array(
		'type'              => $type,
		'capability'        => $cap,
		'theme_supports'    => $supports,
		'default'           => $defaults['widgets_text_color'],
		'transport'         => 'postMessage',
		'sanitize_callback' => 'sanitize_text_field',
	) );

	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'sidebars[][widgets_text_color]', array(
		'section'     => 'add-sidebar',
		'label'       => __( 'Widgets Text Color', 'enlightenment' ),
		'description' => '',
	) ) );

	$wp_customize->add_setting( 'sidebars[][widgets_link_color]', array(
		'type'              => $type,
		'capability'        => $cap,
		'theme_supports'    => $supports,
		'default'           => $defaults['widgets_link_color'],
		'transport'         => 'postMessage',
		'sanitize_callback' => 'sanitize_text_field',
	) );

	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'sidebars[][widgets_link_color]', array(
		'section'     => 'add-sidebar',
		'label'       => __( 'Widgets Link Color', 'enlightenment' ),
		'description' => '',
	) ) );
}
add_action( 'customize_register', 'enlightenment_unlimited_sidebars_customize_register' );
