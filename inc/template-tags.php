<?php
/**
 * Custom template tags for this theme.
 *
 * @package Enlightenment_Framework
 * @subpackage We
 */

/**
 * Prints the search form.
 */
function we_search_form() {
	remove_filter( 'enlightenment_search_form', 'enlightenment_bootstrap_search_form_wrap' );
	
	get_search_form();
}

function we_yoast_breadcrumb( $args = null ) {
	if( ! function_exists( 'yoast_breadcrumb' ) ) {
		return;
	}
	
	$defaults = array(
		'container' => 'div',
		'container_id' => '',
		'container_class' => 'breadcrumbs',
		'before' => '',
		'after' => '',
		'echo' => true,
	);
	$defaults = apply_filters( 'enlightenment_archive_title_args', $defaults );
	$args = wp_parse_args( $args, $defaults );
	
	$before  = enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'] );
	$before .= $args['before'];
	
	$after  = $args['after'];
	$after .= enlightenment_close_tag( $args['container'] );
	
	yoast_breadcrumb( $before, $after, $args['echo'] );
}

function we_entry_utility( $args = null ) {
	$defaults = array(
		'container' => 'div',
		'container_class' => 'entry-utility',
		'format' => '%1$s %2$s',
		'echo' => true,
	);
	$defaults = apply_filters( 'we_entry_utility_args', $defaults );
	$args = wp_parse_args( $args, $defaults );
	
	$comments_link = enlightenment_comments_link( array( 'echo' => false ) );
	
	$edit_post_link = enlightenment_edit_post_link( array( 'echo' => false ) );
	
	$output  = enlightenment_open_tag( $args['container'], $args['container_class'] );
	$output .= sprintf(
		$args['format'],
		$comments_link,
		$edit_post_link
	);
	$output .= enlightenment_close_tag( $args['container'] );
		
	$output = apply_filters( 'we_entry_utility', $output, $args );
	
	if( ! $args['echo'] ) {
		return $output;
	}
	
	echo $output;
}

function we_embed_sharing_button( $args ) {
	$output = sprintf( '<a href="#" class="entry-embed-link" data-post-id="%1$s"><i class="fa fa-code"></i> <span>%2$s</span></a></span>', get_the_ID(), __( 'Embed', 'we' ) );
	
	$output = sprintf( '<span class="entry-embed">%s</span>', $output );
	
	$output = apply_filters( 'we_embed_sharing_button', $output, $args );
	
	$args['format'] = $output . $args['format'];
	
	return $args;
}
add_filter( 'we_entry_utility_args', 'we_embed_sharing_button', 12 );

function we_embed_sharing_dialog( $args = null ) {
	$defaults = array(
		'container' => 'div',
		'container_class' => 'wp-embed-share-dialog-content',
		'container_id' => '',
		'container_extra_atts' => array(
			'role' => 'dialog',
			'aria-label' => esc_attr__( 'Sharing options', 'we' ),
		),
		'post_id' => null,
		'embed_width' => 600,
		'embed_height' => 400,
		'echo' => true,
	);
	
	$defaults = apply_filters( 'we_embed_sharing_dialog_args', $defaults );
	$args = wp_parse_args( $args, $defaults );
	
	if( is_null( $args['post_id'] ) ) {
		$args['post_id'] = get_the_ID();
	}
	
	if( ! $args['post_id'] ) {
		return false;
	}
	
	ob_start();
	the_permalink( $args['post_id'] );
	$permalink = ob_get_clean();
	
	$output  = enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'], $args['container_extra_atts'] );
	
	$output .= enlightenment_open_tag( 'ul', 'nav nav-pills' );
	
	$output .= enlightenment_open_tag( 'li', 'nav-item' );
	$output .= sprintf( '<a class="nav-link active" href="#wp-embed-share-tab-wordpress" data-toggle="tab" role="tab"><i class="fa fa-wordpress"></i> %s</a>', esc_html__( 'WordPress Embed', 'we' ) );
	$output .= enlightenment_close_tag( 'li' );
	
	$output .= enlightenment_open_tag( 'li', 'nav-item' );
	$output .= sprintf( '<a class="nav-link" href="#wp-embed-share-tab-html" data-toggle="tab" role="tab"><i class="fa fa-code"></i> %s</a>', esc_html__( 'HTML Embed', 'we' ) );
	$output .= enlightenment_close_tag( 'li' );
	
	$output .= enlightenment_close_tag( 'ul' );
	
	$output .= enlightenment_open_tag( 'div', 'tab-content' );
	
	$output .= enlightenment_open_tag( 'div', 'tab-pane active', 'wp-embed-share-tab-wordpress', array( 'role' => 'tabpanel' ) );
	$output .= sprintf( '<input type="text" value="%s" class="wp-embed-share-input form-control" aria-describedby="wp-embed-share-description-wordpress" tabindex="0" readonly/>', $permalink );
	$output .= enlightenment_open_tag( 'p', 'wp-embed-share-description', 'wp-embed-share-description-wordpress' );
	$output .= __( 'Copy and paste this URL into your WordPress site to embed', 'we' );
	$output .= enlightenment_close_tag( 'p' );
	$output .= enlightenment_close_tag( 'div' );
	
	$output .= enlightenment_open_tag( 'div', 'tab-pane', 'wp-embed-share-tab-html', array( 'role' => 'tabpanel' ) );
	$output .= sprintf( '<textarea class="wp-embed-share-input form-control" aria-describedby="wp-embed-share-description-html" tabindex="0" readonly>%s</textarea>', esc_textarea( get_post_embed_html( $args['embed_width'], $args['embed_height'], $args['post_id'] ) ) );
	$output .= enlightenment_open_tag( 'p', 'wp-embed-share-description', 'wp-embed-share-description-html' );
	$output .= __( 'Copy and paste this code into your site to embed', 'we' );
	$output .= enlightenment_close_tag( 'p' );
	$output .= enlightenment_close_tag( 'div' );
	
	$output .= enlightenment_close_tag( 'div' );
	
	$output .= enlightenment_close_tag( $args['container'] );
	
	$output  = apply_filters( 'we_embed_sharing_dialog', $output, $args );
	
	if( ! $args['echo'] ) {
		return $output;
	}
	
	echo $output;
}

function we_ajax_embed_sharing_dialog() {
	echo we_embed_sharing_dialog( array( 'post_id' => $_POST['post_id'] ) );
	die();
}
add_action( 'wp_ajax_we_embed_sharing_dialog', 'we_ajax_embed_sharing_dialog' );
add_action( 'wp_ajax_nopriv_we_embed_sharing_dialog', 'we_ajax_embed_sharing_dialog' );