<?php

if( ! current_theme_supports( 'jetpack-portfolio' ) ) {
	return;
}

if( ! class_exists( 'Jetpack' ) ) {
	return;
}

if( ! in_array( 'custom-content-types', Jetpack::get_active_modules() ) ) {
	return;
}

function enlightenment_portfolio_actions() {
	if( ! is_post_type_archive( 'jetpack-portfolio' ) && !is_tax( 'jetpack-portfolio-type' ) ) {
		return;
	}

	add_action( 'enlightenment_page_content', 'enlightenment_project_types_filter' );
}
add_action( 'wp', 'enlightenment_portfolio_actions', 7 );

add_action( 'enlightenment_before_entry', 'enlightenment_project_actions', 5 );

function enlightenment_project_actions() {
	if( ! is_post_type_archive( 'jetpack-portfolio' ) && ! is_tax( 'jetpack-portfolio-type' ) && ! is_tax( 'jetpack-portfolio-tag' ) ) {
		return;
	}

	remove_action( 'enlightenment_entry_header', 'enlightenment_entry_title' );
	remove_action( 'enlightenment_entry_header', 'enlightenment_entry_meta' );

	remove_action( 'enlightenment_entry_content', 'enlightenment_post_thumbnail' );
	remove_action( 'enlightenment_entry_content', 'enlightenment_post_content' );
	remove_action( 'enlightenment_entry_content', 'enlightenment_post_excerpt' );

	add_action( 'enlightenment_entry_header', 'enlightenment_post_thumbnail' );
	add_action( 'enlightenment_entry_header', 'enlightenment_entry_title' );
	add_action( 'enlightenment_entry_header', 'enlightenment_entry_meta' );

	add_action( 'enlightenment_entry_content', 'enlightenment_post_excerpt' );
}
add_action( 'enlightenment_before_entry', 'enlightenment_project_teaser_actions', 7 );

function enlightenment_project_teaser_actions() {
	if( ! current_theme_supports( 'enlightenment-grid-loop' ) ) {
		return;
	}

	if( ! enlightenment_is_lead_post() ) {
		return;
	}

	if( ! is_post_type_archive( 'jetpack-portfolio' ) && ! is_tax( 'jetpack-portfolio-type' ) && ! is_tax( 'jetpack-portfolio-tag' ) ) {
		return;
	}

	enightenment_clear_entry_hooks();

	add_action( 'enlightenment_entry_header', 'enlightenment_post_thumbnail' );
	add_action( 'enlightenment_entry_header', 'enlightenment_entry_title' );
}
