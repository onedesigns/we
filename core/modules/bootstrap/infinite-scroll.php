<?php

/*function enlightenment_bootstrap_infinite_scroll_script_args( $args ) {
	if( current_theme_supports( 'enlightenment-custom-layouts' ) ) {
		$container = '.site-main > .container';

		if( 'full-width' != enlightenment_current_layout() ) {
			$layout = enlightenment_get_layout( enlightenment_current_layout() );
			$container .= ' > .row > .' . $layout['content_class'];
		}

		$args['loading']['selector'] = $container;
	}

	if( current_theme_supports( 'enlightenment-grid-loop' ) ) {
		$grid = enlightenment_get_grid( enlightenment_current_grid() );

		if( 1 != $grid['content_columns'] ) {
			$entry_class  = explode( ' ', $grid['entry_class'] );
			$itemSelector = '.' . $entry_class[0];

			$args['itemSelector'] = $args['contentSelector'] . ' ' . $itemSelector;
		}
	}

	return $args;
}
add_filter( 'enlightenment_infinite_scroll_script_args', 'enlightenment_bootstrap_infinite_scroll_script_args' );*/

function enlightenment_bootstrap_infinite_scroll_script_args( $args ) {
	if( current_theme_supports( 'enlightenment-custom-layouts' ) ) {
		$container = '.site-main > .container';

		$layouts = enlightenment_current_layout();
		$class   = '';

		foreach( $layouts as $breakpoint => $layout ) {
			if( 'inherit' == $layout ) {
				continue;
			}

			if( 'full-width' != $layout ) {
				$atts       = enlightenment_get_layout( $layout );
				$prefix     = enlightenment_bootstra_get_breakpoint_prefix( $breakpoint );
				$container .= ' > .row > .' . sprintf( $atts['content_class'], $prefix );
				break;
			}
		}

		$args['loading']['selector'] = $container;
	}

	if( current_theme_supports( 'enlightenment-grid-loop' ) ) {
		$grids = enlightenment_current_grid();

		foreach( $grids as $breakpoint => $grid ) {
			if( 'inherit' == $grid ) {
				continue;
			}

			$atts = enlightenment_get_grid( $grid );

			if( 1 != $atts['content_columns'] ) {
				$entry_class  = explode( ' ', $atts['entry_class'] );
				$prefix       = enlightenment_bootstra_get_breakpoint_prefix( $breakpoint );
				$itemSelector = '.' . sprintf( $entry_class[0], $prefix );

				$args['itemSelector'] = $args['contentSelector'] . ' ' . $itemSelector;

				break;
			}
		}
	}

	return $args;
}
add_filter( 'enlightenment_infinite_scroll_script_args', 'enlightenment_bootstrap_infinite_scroll_script_args' );
