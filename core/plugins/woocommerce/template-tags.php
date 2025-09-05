<?php

/**
 * Display a Shopping Cart Dropdown.
 *
 * @since 2.0.0
 */
function enlightenment_shopping_cart( $args = null ) {
	$defaults = array(
		'container'       => 'nav',
		'container_class' => 'shopping-cart dropdown',
		'container_id'    => '',
		'echo'            => true,
	);

	$defaults = apply_filters( 'enlightenment_shopping_cart_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	global $woocommerce;
	$count = $woocommerce->cart->cart_contents_count;

	$output  = enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'] );

	$output .= enlightenment_open_tag( 'a', 'dropdown-toggle', 'shopping-cart-toggle', array(
		'href'          => wc_get_cart_url(),//$woocommerce->cart->get_cart_url(),
		'data-toggle'   => 'dropdown',
		'aria-haspopup' => 'true',
		'aria-expanded' => 'false',
	) );
		$output .= '<i class="fa fa-shopping-cart"></i>';

	$output .= enlightenment_open_tag( 'span', 'cart-contents-count' . ( empty( $count ) ? ' empty' : '' ) );
	$output .= $count;
	$output .= enlightenment_close_tag( 'span' );

	$output .= enlightenment_close_tag( 'a' );

	$output .= enlightenment_open_tag( 'div', 'cart-contents dropdown-menu', 'cart-contents', array(
		'aria-labelledby' => 'shopping-cart-toggle',
	) );

	ob_start();
	the_widget( 'WC_Widget_Cart', 'title=' );
	$output .= ob_get_clean();

	$output .= enlightenment_close_tag( 'div' );

	$output .= enlightenment_close_tag( $args['container'] );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}

function enlightenment_woocommerce_page_title( $args = null ) {
	$defaults = array(
		'container' => is_singular() ? 'div' : 'h1',
		'container_id' => '',
		'container_class' => 'page-title',
		'before' => '',
		'after' => '',
		'echo' => true,
	);
	$defaults = apply_filters( 'enlightenment_woocommerce_page_title_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	if( ! apply_filters( 'woocommerce_show_page_title', true ) ) {
		//return;
	}

	$output  = enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'] );
	$output .= $args['before'];

	$output .= woocommerce_page_title( false );

	$output .= $args['after'];
	$output .= enlightenment_close_tag( $args['container'] );

	$output = apply_filters( 'enlightenment_woocommerce_page_title', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}

function enlightenment_woocommerce_product_description_tab( $args = null ) {
	$defaults = array(
		'container'       => 'div',
		'container_class' => 'product-description',
		'container_id'    => '',
		'echo'            => true,
	);
	$defaults = apply_filters( 'enlightenment_woocommerce_product_description_tab_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	$output  = enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'] );

	ob_start();
	woocommerce_product_description_tab();
	$output .= ob_get_clean();

	$output .= enlightenment_close_tag( $args['container'] );

	$output = apply_filters( 'enlightenment_woocommerce_product_description_tab', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}

function enlightenment_woocommerce_product_additional_information_tab( $args = null ) {
	$defaults = array(
		'container'       => 'div',
		'container_class' => 'product-additional-information',
		'container_id'    => '',
		'echo'            => true,
	);
	$defaults = apply_filters( 'enlightenment_woocommerce_product_additional_information_tab_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	$output  = enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'] );

	ob_start();
	woocommerce_product_additional_information_tab();
	$output .= ob_get_clean();

	$output .= enlightenment_close_tag( $args['container'] );

	$output = apply_filters( 'enlightenment_woocommerce_product_additional_information_tab', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}
