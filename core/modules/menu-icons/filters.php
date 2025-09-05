<?php

function enlightenment_menu_icons_item_element( $menu_item ) {
	$menu_item->icon = get_post_meta( $menu_item->ID, '_enlightenment_menu_item_icon', true );
    return $menu_item;
}
add_filter( 'wp_setup_nav_menu_item', 'enlightenment_menu_icons_item_element' );

function enlightenment_menu_icons_nav_menu_css_class( $classes, $item, $args ) {
	if( '' != $item->icon ) {
		$classes[] = 'menu-item-has-icon';
	}

	return $classes;
}
add_filter( 'nav_menu_css_class', 'enlightenment_menu_icons_nav_menu_css_class', 10, 3 );

function enlightenment_menu_icons_nav_menu_link_before( $output, $item ) {
	if( '' != $item->icon ) {
		$output .= '<span class="glyphicon glyphicon-' . esc_attr( $item->icon ) . '"></span> ';
	}
	
	return $output;
}
add_filter( 'enlightenment_nav_menu_link_before', 'enlightenment_menu_icons_nav_menu_link_before', 10, 2 );
