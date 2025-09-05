<?php

function enlightenment_woocommerce_template_functions( $functions ) {
	$functions['enlightenment_shopping_cart'] = __( 'Shopping Cart', 'enlightenment' );

	return $functions;
}
add_filter( 'enlightenment_template_functions', 'enlightenment_woocommerce_template_functions' );

function enlightenment_woocommerce_site_header_hooks( $hooks ) {
	$hooks['enlightenment_site_header']['functions'][] = 'enlightenment_shopping_cart';

	return $hooks;
}
add_filter( 'enlightenment_site_header_hooks', 'enlightenment_woocommerce_site_header_hooks' );
