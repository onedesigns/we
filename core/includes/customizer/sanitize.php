<?php

/**
 * Sanitize checkbox inputs.
 */
function enlightenment_sanitize_checkbox( $input ) {
	return (bool) $input;
}

/**
 * Sanitize multiple checkboxes inputs.
 */
function enlightenment_sanitize_multiple_checkboxes( $input ) {
	foreach( $input as $key => $value ) {
		$input[ $key ] = sanitize_text_field( $value );
	}

	return $input;
}

/**
 * Sanitize template hook.
 */
function enlightenment_sanitize_template_hook( $input ) {
	/*$templates = enlightenment_templates();
	$tpl_hooks = enlightenment_template_hooks();

	foreach( $input as $template => $hooks ) {
		if( array_key_exists( $template, $templates ) ) {
			foreach( $hooks as $hook => $functions ) {
				$functions = explode( ',', $functions );

				foreach( $functions as $key => $function ) {
					if( ! in_array( $function, $tpl_hooks[ $hook ]['functions'] ) ) {
						unset( $functions[ $key ] );
					}
				}

				$input[ $template ][ $hook ] = $functions;
			}
		} else {
			unset( $input[ $template ] );
		}
	}*/

	return $input;
}
