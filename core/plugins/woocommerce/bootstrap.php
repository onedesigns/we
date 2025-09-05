<?php

function enlightenment_woocommerce_bootstrap_cart_item_quantity( $output ) {
	$output = str_replace( 'input-text qty text', 'form-control input-text qty text', $output );

	return $output;
}
add_filter( 'woocommerce_cart_item_quantity', 'enlightenment_woocommerce_bootstrap_cart_item_quantity' );
