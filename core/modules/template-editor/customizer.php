<?php
/**
 * Customizer functions for Template Editor.
 *
 * @package Enlightenment_Framework
 */

function enlightenment_current_template_hooks( $args ) {
	global $wp_filter;

	$settings = enlightenment_theme_option( 'template_hooks' );
	$template = enlightenment_current_query();//substr( $this->id, 15, strpos( $this->id, ']' ) - 15 );
	$hooks    = enlightenment_template_hooks();

	$args['template_editor'] = array(
		'template'  => enlightenment_current_query(),
		'hooks'     => array(),
	);

	foreach( $hooks as $hook => $atts ) {
		if( isset( $settings[ $template ][ $hook ] ) ) {
			$functions = $settings[ $template ][ $hook ];
		} else {
			$functions = array();

			if( isset( $wp_filter[ $hook ] ) && isset( $wp_filter[ $hook ][10] ) ) {
				foreach( $wp_filter[ $hook ][10] as $function ) {
					$functions[] = $function['function'];
				}
			}
		}

		$args['template_editor']['hooks'][ $hook ] = $functions;
	}

	return $args;
}

function enlightenment_hook_current_template_hooks() {
	add_filter( 'enlightenment_customize_preview_args', 'enlightenment_current_template_hooks' );
}
add_action( 'template_redirect', 'enlightenment_hook_current_template_hooks' );

function enlightenment_is_active_template( $control ) {
	$template = substr( $control->id, 15, strpos( $control->id, ']' ) - 15 );

	return enlightenment_current_query() == $template;
}

/**
 * Customizer settings, sections and controls.
 */
function enlightenment_template_editor_customize_register( $wp_customize ) {
	$type      = 'theme_mod';
	$cap       = 'edit_theme_options';
	$supports  = 'enlightenment-template-editor';
	$templates = enlightenment_templates();
	$hooks     = enlightenment_template_hooks();
	$functions = enlightenment_template_functions();

	/*$wp_customize->add_panel( 'template-editor', array(
		'title'          => __( 'Template', 'enlightenment' ),
		'description'    => '',
		'priority'       => 110,
		'theme_supports' => $supports,
	) );*/

	foreach( $templates as $template => $atts ) {
		$wp_customize->add_panel( sprintf( 'edit-template-%s', $template ), array(
			'title'          => __( 'Template', 'enlightenment' ),
			'description'    => sprintf( '<p>%s</p>', sprintf( __( 'You are customizing the %s template.', 'enlightenment' ), sprintf( '<strong>%s</strong>', $atts['name'] ) ) ),
			'priority'       => 107,
			'theme_supports' => $supports,
		) );

		foreach( $atts['hooks'] as $hook ) {
			if( ! empty( $hooks[ $hook ]['functions'] ) ) {
				$choices = array();

				foreach( $hooks[ $hook ]['functions'] as $function ) {
					$choices[ $function ] = $functions[ $function ];
				}

				$wp_customize->add_section( sprintf( 'template-%s-hook-%s', $template, $hook ), array(
					'panel'          => sprintf( 'edit-template-%s', $template ),
					'title'          => $hooks[ $hook ]['name'],
					'description'    => '',
					'theme_supports' => $supports,
				) );

				$wp_customize->add_setting( sprintf( 'template_hooks[%s][%s]', $template, $hook ), array(
					'type'              => $type,
					'capability'        => $cap,
					'theme_supports'    => $supports,
					'default'           => '',
					'transport'         => 'postMessage',
					'sanitize_callback' => 'enlightenment_sanitize_template_hook',
				) );

				$wp_customize->add_control( new Enlightenment_Customize_Template_Hook_Control( $wp_customize, sprintf( 'template_hooks[%s][%s]', $template, $hook ), array(
					'section'         => sprintf( 'template-%s-hook-%s', $template, $hook ),
					'label'           => '',//$hooks[ $hook ]['name'],
					'description'     => '',
					'choices'         => $choices,
					'active_callback' => 'enlightenment_is_active_template',
				) ) );
			}
		}
	}
}
add_action( 'customize_register', 'enlightenment_template_editor_customize_register' );
