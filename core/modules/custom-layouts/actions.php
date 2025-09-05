<?php

function enlightenment_theme_supported_layouts() {
	$layouts = get_theme_support( 'enlightenment-custom-layouts' );
	$layouts = is_array( $layouts ) ? array_shift( $layouts ) : array();

	if( empty( $layouts ) ) {
		_doing_it_wrong(
			"add_theme_support( 'enlightenment-custom-layouts' );",
			__( 'An array of supported layouts needs to be specified as second parameter.', 'enlightenment' ),
			'1.0.0'
		);
	} elseif( 1 == count( $layouts ) ) {
		_doing_it_wrong(
			"add_theme_support( 'enlightenment-custom-layouts' );",
			__( 'At least two layouts need to be supported to use this feature.', 'enlightenment' ),
			'1.0.0'
		);
	} else {
		$available_layouts = enlightenment_available_layouts();

		foreach ( $layouts as $layout ) {
			if( ! array_key_exists( $layout, $available_layouts ) ) {
				_doing_it_wrong(
					"add_theme_support( 'enlightenment-custom-layouts' );",
					sprintf(
						__( 'The layout \'%1$s\' does not exist. You can create it using the <a href="%2$s">enlightenment_register_layout()</a> function.', 'enlightenment' ),
						esc_attr( $layout ),
						esc_url( 'http://enlightenmentcore.com/documentation/function-reference/enlightenment_register_layout' )
					),
					'1.0.0'
				);
			}
		}
	}
}
add_action( 'after_setup_theme', 'enlightenment_theme_supported_layouts', 999 );
