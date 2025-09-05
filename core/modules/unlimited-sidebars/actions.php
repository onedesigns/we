<?php

function enlightenment_register_dynamic_sidebars() {
	$sidebars = (array) enlightenment_theme_option( 'sidebars' );

	foreach ( $sidebars as $sidebar => $atts ) {
		$before = '';
		$after  = '';

		if( current_theme_supports( 'enlightenment-grid-loop' ) && isset( $atts['grid'] ) ) {
			if( current_theme_supports( 'enlightenment-bootstrap' ) ) {
				foreach( $atts['grid'] as $breakpoint => $grid ) {
					if( 'inherit' == $grid ) {
						continue;
					}

					$attr = enlightenment_get_grid( $grid );

					if( 1 < $attr['content_columns'] ) {
						$before = enlightenment_open_tag( 'div', $attr['entry_class'] );
						$after  = enlightenment_close_tag( 'div' );

						break;
					}
				}
			} else {
				$grid = enlightenment_get_grid( $atts['grid'] );

				if( 1 < $grid['content_columns'] ) {
					$before = enlightenment_open_tag( 'div', $grid['entry_class'] );
					$after  = enlightenment_close_tag( 'div' );
				}
			}
		}

		register_sidebar( array(
			'name'          => $atts['name'],
			'id'            => $sidebar,
			'before_widget' => $before . '<section id="%1$s" class="widget %2$s">' . "\n",
			'after_widget'  => '</section>' . $after . "\n",
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>' . "\n",
		) );
	}
}
add_action( 'widgets_init', 'enlightenment_register_dynamic_sidebars', 30 );

function enlightenment_unlimited_sidebars_add_parallax_background() {
	$sidebars = enlightenment_registered_sidebars();
	$sidebar  = enlightenment_dynamic_sidebar();

	if( 'parallax' == $sidebars[$sidebar]['background']['scroll'] && ! empty( $sidebars[$sidebar]['background']['image'] ) ) {
		echo enlightenment_open_tag( 'div', 'background-parallax' );
		echo enlightenment_close_tag();
	}
}
add_action( 'enlightenment_before_widgets', 'enlightenment_unlimited_sidebars_add_parallax_background', 1 );

function enlightenment_sidebar_heading( $args = null ) {
	$defaults = array(
		'container'                      => 'header',
		'container_class'                => 'sidebar-heading',
		'container_id'                   => '',
		'container_extra_atts'           => '',
		'sidebar_title_tag'              => 'h2',
		'sidebar_title_class'            => 'sidebar-title',
		'sidebar_title_id'               => '',
		'sidebar_title_extra_atts'       => '',
		'sidebar_description_tag'        => 'div',
		'sidebar_description_class'      => 'sidebar-description',
		'sidebar_description_id'         => '',
		'sidebar_description_extra_atts' => '',
		'echo'                           => true,
	);
	$defaults = apply_filters( 'enlightenment_sidebar_header_args', $defaults );
	$args     = wp_parse_args( $args, $defaults );

	$locations = enlightenment_sidebar_locations();
	$template  = enlightenment_current_sidebars_template();
	$location  = enlightenment_current_sidebar_name();

	if( '' == $locations[$template][$location]['sidebar'] ) {
		return;
	}

	$sidebars = enlightenment_registered_sidebars();
	$sidebar  = $sidebars[ $locations[$template][$location]['sidebar'] ];

	$sidebar_title       = apply_filters( 'enlightenment_sidebar_title',       $sidebar['name'] );
	$sidebar_description = apply_filters( 'enlightenment_sidebar_description', $sidebar['description'] );

	if( ! $sidebar['display_title'] && ! ( $sidebar['display_description'] ) ) {
		return;
	}

	$output = enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'], $args['container_extra_atts'] );

	if( $sidebar['display_title'] ) {
		$output .= enlightenment_open_tag( $args['sidebar_title_tag'],  $args['sidebar_title_class'], $args['sidebar_title_id'], $args['sidebar_title_extra_atts'] );
		$output .= $sidebar_title;
		$output .= enlightenment_close_tag( $args['sidebar_title_tag'] );
	}

	if( $sidebar['display_description'] && ! empty( $sidebar_description ) ) {
		$output .= enlightenment_open_tag( $args['sidebar_description_tag'], $args['sidebar_description_class'], $args['sidebar_description_id'], $args['sidebar_description_extra_atts'] );
		$output .= $sidebar_description . "\n";
		$output .= enlightenment_close_tag( $args['sidebar_description_tag'] );
	}

	$output .= enlightenment_close_tag( $args['container'] );
	$output  = apply_filters( 'enlightenment_sidebar_header', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}
add_action( 'enlightenment_before_widgets', 'enlightenment_sidebar_heading', 9 );
