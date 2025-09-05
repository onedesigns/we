<?php
/**
 * Jetpack Compatibility Functions
 * See: https://jetpack.me/
 *
 * @package Enlightenment_Framework
 * @subpackage We
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

// Nothing to do here if Jetpack is not activated.
if( ! class_exists( 'Jetpack' ) ) {
	return;
}

function we_jetpack_portfolio_register_taxonomies() {
	if( ! in_array( 'custom-content-types', Jetpack::get_active_modules() ) ) {
		return;
	}

	register_taxonomy( 'jetpack-portfolio-skill', 'jetpack-portfolio', array(
		'label'             => 'Project Skill',
		'labels'            => array(
			'name'              => 'Project Skills',
			'singular_name'     => 'Project Skill',
			'search_items'      => __( 'Search Project Skills' ),
			'all_items'         => __( 'All Project Skills' ),
			'edit_item'         => __( 'Edit Project Skill' ),
			'update_item'       => __( 'Update Project Skill' ),
			'add_new_item'      => __( 'Add New Project Skill' ),
			'new_item_name'     => __( 'New Project Skill Name' ),
			'menu_name'         => __( 'Project Skills' ),
		),
		'show_ui'           => true,
		'rewrite' => array(
			'slug' => 'skill',
			'with_front' => false
		),
	) );
}
add_action( 'init', 'we_jetpack_portfolio_register_taxonomies' );

function we_jetpack_setup() {
	if( ! in_array( 'custom-content-types', Jetpack::get_active_modules() ) ) {
		return;
	}

	// Set single project thumbnail size
	add_image_size( 'we-project-thumb', 260, 260, 1 );
}
add_action( 'after_setup_theme', 'we_jetpack_setup' );

function we_jetpack_theme_stylesheet_deps( $deps ) {
	if( in_array( 'sharedaddy', Jetpack::get_active_modules() ) ) {
		$deps[] = 'genericons';
		$deps[] = 'jetpack_css';
	}

	return $deps;
}
//add_filter( 'enlightenment_theme_stylesheet_deps', 'we_jetpack_theme_stylesheet_deps' );

function we_isotope_script() {
	if( is_post_type_archive( 'jetpack-portfolio' ) ) {
		wp_dequeue_script( 'masonry' );
		remove_action( 'wp_enqueue_scripts', 'enlightenment_enqueue_masonry_script' );
		remove_filter( 'enlightenment_call_js', 'enlightenment_call_masonry_script' );

		wp_enqueue_script( 'imagesloaded', get_template_directory_uri() . '/js/imagesloaded.pkgd.min.js', false, null, true );
		wp_enqueue_script( 'isotope', get_template_directory_uri() . '/js/isotope.pkgd.min.js', array( 'jquery', 'imagesloaded' ), null, true );

		$container = '.entries-list';
		$grids     = enlightenment_current_grid();

		foreach( $grids as $breakpoint => $grid ) {
			if( 'inherit' == $grid ) {
				continue;
			}

			$atts = enlightenment_get_grid( $grid );

			if( 1 != $atts['content_columns'] ) {
				$entry_class  = explode( ' ', $atts['entry_class'] );
				$prefix       = enlightenment_bootstra_get_breakpoint_prefix( $breakpoint );
				$column_width = '.' . sprintf( $entry_class[0], $prefix );
				break;
			}
		}

		wp_localize_script( 'isotope', 'enlightenment_isotope_args', array(
			'container'       => $container,
			'itemSelector'    => $container . ' ' . $column_width,
			'percentPosition' => true,
			'masonry'         => array(
				'columnWidth' => $container . ' ' . $column_width,
			),
		) );
	}
}
add_action( 'wp_enqueue_scripts', 'we_isotope_script', 8 );

function we_main_script_isotope_dep( $deps ) {
	if( is_post_type_archive( 'jetpack-portfolio' ) ) {
		$deps[] = 'isotope';
	}

	return $deps;
}
add_filter( 'we_main_script_deps', 'we_main_script_isotope_dep' );

function we_jetpack_portfolio_thumbnail_size( $size ) {
	if( is_singular( 'jetpack-portfolio' ) ) {
		return 'we-project-thumb';
	}

	return $size;
}
add_filter( 'post_thumbnail_size', 'we_jetpack_portfolio_thumbnail_size', 12 );

function we_jetpack_portfolio_layout_hooks() {
	if( is_post_type_archive( 'jetpack-portfolio' ) || is_tax( 'jetpack-portfolio-type' ) || is_tax( 'jetpack-portfolio-tag' ) || is_tax( 'jetpack-portfolio-skill' ) ) {
		remove_action( 'enlightenment_page_header', 'enlightenment_nav_menu' );
		remove_action( 'enlightenment_page_content', 'enlightenment_project_types_filter' );

		add_action( 'enlightenment_page_header', 'enlightenment_project_types_filter' );
	}
}
add_action( 'wp', 'we_jetpack_portfolio_layout_hooks' );

function we_project_entry_hooks() {
	if( 'jetpack-portfolio' != get_post_type() ) {
		return;
	}

	if( is_singular() ) {
		remove_action( 'enlightenment_entry_header', 'we_yoast_breadcrumb' );
		remove_action( 'enlightenment_after_entry_header', 'enlightenment_bootstrap_open_page_content_container', 1 );
		remove_action( 'enlightenment_after_entry_footer', 'enlightenment_comments_template' );

		add_action( 'enlightenment_entry_header', 'enlightenment_post_thumbnail' );

		add_action( 'enlightenment_after_entry_header', 'we_project_gallery_container', 8 );
		add_action( 'enlightenment_after_entry_header', 'we_project_gallery' );
		add_action( 'enlightenment_after_entry_header', 'enlightenment_close_container', 12 );

		add_action( 'enlightenment_after_entry_header', 'enlightenment_close_container', 14 );
		add_action( 'enlightenment_after_entry_header', 'enlightenment_open_row', 14 );

		add_action( 'enlightenment_after_entry_header', 'enlightenment_bootstrap_open_page_content_container', 14 );

		add_action( 'enlightenment_after_entry_header', 'enlightenment_open_row', 16 );

		add_action( 'enlightenment_entry_content', 'we_project_content_container', 8 );
		add_action( 'enlightenment_after_entry_content', 'enlightenment_comments_template' );
		add_action( 'enlightenment_after_entry_content', 'enlightenment_close_container', 12 );

		add_action( 'enlightenment_before_entry_footer', 'we_project_meta_container', 999 );
		add_action( 'enlightenment_entry_footer', 'enlightenment_entry_meta' );
		add_action( 'enlightenment_after_entry_footer', 'enlightenment_close_container', 1 );

		add_action( 'enlightenment_after_entry_footer', 'enlightenment_close_container', 12 ); // row
	} else {
		remove_action( 'enlightenment_entry_header', 'enlightenment_entry_title' );
		remove_action( 'enlightenment_entry_header', 'enlightenment_entry_meta' );
		remove_action( 'enlightenment_entry_content', 'enlightenment_post_excerpt' );

		add_action( 'enlightenment_entry_footer', 'enlightenment_entry_title' );
		add_action( 'enlightenment_entry_footer', 'enlightenment_entry_meta' );
	}
}
add_action( 'enlightenment_before_entry', 'we_project_entry_hooks', 7 );

function we_project_gallery_container() {
	echo enlightenment_open_tag( 'div', 'col-lg-12' );
}

function we_project_content_container() {
	echo enlightenment_open_tag( 'div', 'col-lg-8 push-lg-4' );
}

function we_project_meta_container() {
	echo enlightenment_open_tag( 'div', 'col-lg-4 pull-lg-8 stickit' );
}

function we_jetpack_portfolio_description( $output ) {
	if( is_post_type_archive( 'jetpack-portfolio' ) ) {
		return 'Here\'s a collection of my featured works.';
	}

	return $output;
}
add_filter( 'get_the_archive_description', 'we_jetpack_portfolio_description' );

function we_wrap_project_types_filter( $output ) {
	$output = sprintf( '<nav class="secondary-navigation" id="secondary-navigation" role="navigation">%s</nav>', $output );

	return $output;
}
add_filter( 'enlightenment_project_types_filter', 'we_wrap_project_types_filter' );

function we_remove_sharing_display() {
	if( in_array( 'sharedaddy', Jetpack::get_active_modules() ) ) {
		remove_filter( 'the_content', 'sharing_display', 19 );
		remove_filter( 'the_excerpt', 'sharing_display', 19 );
	}
}
add_action( 'init', 'we_remove_sharing_display' );

function we_jetpack_sharing_entry_meta_args( $args ) {
	if( ! function_exists( 'sharing_display' ) || is_singular() || ! doing_action( 'enlightenment_entry_footer' ) ) {
		return $args;
	}

	$args['format'] .= sharing_display();

	return $args;
}
// add_filter( 'enlightenment_entry_meta_args', 'we_jetpack_sharing_entry_meta_args', 14 );

function we_jetpack_sharing_entry_utility_args( $args ) {
	$args['format'] .= sharing_display();

	return $args;
}
add_filter( 'we_entry_utility_args', 'we_jetpack_sharing_entry_utility_args', 14 );

function we_jetpack_portfolio_entry_meta_args( $args ) {
	if( ! in_array( 'custom-content-types', Jetpack::get_active_modules() ) ) {
		return $args;
	}

	if( is_singular( 'jetpack-portfolio' ) && doing_action( 'enlightenment_entry_footer' ) ) {
		$args['container'] = 'aside';
		$args['container_class'] = 'project-meta';
		$args['format'] = enlightenment_project_types( array( 'echo' => false ) );

		if( function_exists( 'rwmb_meta' ) ) {
			$client = rwmb_meta( 'we_project_client' );
			if( ! empty( $client ) ) {
				$args['format'] .= '<span class="project-client">';

				$url = rwmb_meta( 'we_client_url' );
				if( ! empty( $url ) ) {
					$args['format'] .= sprintf( __( '<strong>Client:</strong> <a href="%1$s">%2$s</a>', 'we' ), esc_url( $url ), esc_html( $client ) );
				} else {
					$args['format'] .= sprintf( __( '<strong>Client:</strong> %s', 'we' ), esc_html( $client ) );
				}

				$args['format'] .= '</span>';
			}

			$url = rwmb_meta( 'we_project_url' );
			if( ! empty( $url ) ) {
				$args['format'] .= '<span class="project-url">';
				$args['format'] .= sprintf( __( '<strong>Website:</strong> <a href="%1$s">%2$s</a>', 'we' ), esc_url( $url ), esc_html( $url ) );
				$args['format'] .= '</span>';
			}
		}

		$args['format'] .= get_the_term_list(
			get_the_ID(),
			'jetpack-portfolio-skill',
			sprintf( '<span class="project-skills"><strong>%s</strong> ', __( 'Skills:' ) ),
			', ',
			'</span>'
		);

		$args['format'] .= enlightenment_project_tags( array( 'echo' => false ) );
	}

	if( ! is_singular() && doing_action( 'enlightenment_entry_footer' ) && 'jetpack-portfolio' == get_post_type() ) {
		$args['container'] = 'aside';
		$args['container_class'] = 'entry-meta';
		$args['format'] = enlightenment_project_types( array( 'echo' => false ) );
	}

	return $args;
}
add_filter( 'enlightenment_entry_meta_args', 'we_jetpack_portfolio_entry_meta_args', 12 );

function we_project_types_args( $args ) {
	if( ! is_singular( 'jetpack-portfolio' ) ) {
		return $args;
	}

	$args['format'] = __( '<strong>Project Type:</strong> %s', 'we' );

	return $args;
}
add_filter( 'enlightenment_project_types_args', 'we_project_types_args' );

function we_project_tags_args( $args ) {
	if( ! is_singular( 'jetpack-portfolio' ) ) {
		return $args;
	}
	$args['container_class'] = 'entry-tags';
	$args['sep'] = ' ';

	return $args;
}
add_filter( 'enlightenment_project_tags_args', 'we_project_tags_args' );

function we_project_gallery( $args = null ) {
	if( ! is_singular( 'jetpack-portfolio' ) || ! function_exists( 'rwmb_meta' ) ) {
		return;
	}

	$defaults = array(
		'container' => 'div',
		'container_id' => '',
		'container_class' => 'portfolio-gallery',
		'echo' => true,
	);
	$defaults = apply_filters( 'we_project_gallery_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	$images = rwmb_meta( 'we_project_gallery', array(
		'type'=>'image_advanced',
		'size'=>'full',
	) );

	if( empty( $images ) ) {
		return;
	}

	wp_enqueue_script( 'masonry' );
	wp_localize_script( 'masonry', 'enlightenment_masonry_args', array(
		'container'    => '.portfolio-gallery',
		'columnWidth'  => '.portfolio-gallery-group:nth-child(2)',
		'itemSelector' => '.portfolio-gallery-group',
		'transitionDuration' => '0.7s',
	) );

	$output  = enlightenment_open_tag( $args['container'], $args['container_class'], $args['container_id'] );

	foreach( $images as $image ) {
		$output .= enlightenment_open_tag( 'div', 'portfolio-gallery-group' );
		$output .= enlightenment_open_tag( 'figure', 'portfolio-gallery-item' );
		$output .= wp_get_attachment_link( $image['ID'], 'full' );
		$output .= enlightenment_close_tag( 'figure' );
		$output .= enlightenment_close_tag( 'div' );
	}

	$output .= enlightenment_close_tag( $args['container'] );

	$output = apply_filters( 'we_project_gallery', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}

function we_jetpack_portfolio_register_meta_boxes( $meta_boxes ) {
	if( ! in_array( 'custom-content-types', Jetpack::get_active_modules() ) ) {
		return;
	}

	$meta_boxes[] = array(
        'id'        => 'we_project_gallery_mb',
        'title'     => __( 'Gallery', 'we' ),
        'pages'     => array( 'jetpack-portfolio' ),
        'context'   => 'normal',
        'priority'  => 'high',

        'fields'    => array(
        	array(
                'name' => __( 'Images', 'we' ),
                'id'   => 'we_project_gallery',
                'type' => 'image_advanced',
                'max_file_uploads' => 99,
            ),
        ),
    );

    $meta_boxes[] = array(
        'id'        => 'we_project_info',
        'title'     => __(' Project Info', 'we' ),
        'pages'     => array( 'jetpack-portfolio' ),
        'context'   => 'normal',
        'priority'  => 'high',

        'fields'    => array(
            array(
                'name'  => __( 'Client', 'we' ),
                'id'    => 'we_project_client',
                'type'  => 'text',
                'desc'  => __( 'Enter your client\'s name here.', 'we' ),
            ),
            array(
                'name'  => __( 'Client Websote', 'we' ),
                'id'    => 'we_client_url',
                'type'  => 'text',
                'desc'  => __( 'Enter your client\'s website here.', 'we' ),
            ),
            array(
                'name'  => __( 'Project Website', 'we' ),
                'id'    => 'we_project_url',
                'type'  => 'url',
                'desc'  => __( 'Use this for the project url.', 'we' ),
            ),
        ),
    );

	return $meta_boxes;
}
add_filter( 'rwmb_meta_boxes', 'we_jetpack_portfolio_register_meta_boxes' );

function we_jetpack_portfolio_cover_image_post_type( $post_types ) {
	$post_types[] = 'jetpack-portfolio';

	return $post_types;
}
add_filter( 'we_cover_image_post_types', 'we_jetpack_portfolio_cover_image_post_type' );
