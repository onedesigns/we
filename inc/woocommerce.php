<?php
/**
 * WooCommerce Compatibility Functions
 *
 * @package Enlightenment_Framework
 * @subpackage We
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

function we_shop_setup() {
	// Set single product thumbnail size
	add_image_size( 'we-product-thumb', 260, 260, 1 );
}
add_action( 'after_setup_theme', 'we_shop_setup' );

function we_product_gallery_container() {
	echo enlightenment_open_tag( 'div', 'col-lg-3' );
}

function we_product_custom_layouts( $layouts ) {
	if( is_singular( 'product' ) ) {
		$layouts['content-sidebar']['content_class'] = 'col-lg-6';
	}

	return $layouts;
}
//add_filter( 'enlightenment_custom_layouts', 'we_product_custom_layouts', 12 );

function we_shop_grid_layout( $layout ) {
	if( ! is_post_type_archive( 'product' ) && ! is_tax( 'product_cat' ) && ! is_tax( 'product_tag' ) ) {
		return $layout;
	}

	remove_filter( 'enlightenment_current_layout', 'we_grid_layout' );

	$grids = enlightenment_current_grid();

	foreach( $grids as $breakpoint => $grid ) {
		if( 'inherit' == $grid ) {
			continue;
		}

		$atts = enlightenment_get_grid( $grid );

		if( 3 < $atts['content_columns'] ) {
			$layout[ $breakpoint ] = 'full-width';;
		}
	}

	return $layout;
}
add_filter( 'enlightenment_current_layout', 'we_shop_grid_layout', 8 );

function enlightenment_open_product_meta_container() {
	echo enlightenment_open_tag( 'div', 'col-lg-4' );
}

function enlightenment_open_product_desc_container() {
	echo enlightenment_open_tag( 'div', 'col-lg-8' );
}

function we_bootstrap_product_hooks() {
	if( ! is_singular( 'product' ) ) {
		return;
	}

	add_action( 'enlightenment_after_entry_header', 'enlightenment_open_row', 6 );

	add_action( 'enlightenment_after_entry_header', 'enlightenment_open_product_meta_container', 8 );
	add_action( 'enlightenment_after_entry_header', 'enlightenment_close_container', 12 );

	add_action( 'enlightenment_before_entry_content', 'enlightenment_open_product_desc_container', 8 );
	add_action( 'enlightenment_before_entry_content', 'enlightenment_close_container', 12 );

	add_action( 'enlightenment_before_entry_content', 'enlightenment_close_container', 14 );
}
add_action( 'wp', 'we_bootstrap_product_hooks' );

function we_shop_entry_hooks() {
	if( 'product' != get_post_type() ) {
		return;
	}

	if( is_singular() ) {
		remove_action( 'enlightenment_entry_header', 'woocommerce_show_product_images' );
		add_action( 'enlightenment_entry_header', 'we_woocommerce_product_image' );
	}
}
// add_action( 'enlightenment_before_entry', 'we_shop_entry_hooks', 7 );

function we_filter_wc_get_template_part( $template, $slug, $name ) {
	if( 'content' == $slug && 'product' == $name ) {
		$slug = apply_filters( 'enlightenment_content_template_slug', 'content' );
		$tmpl = locate_template( array( "$slug-$name.php", "$slug.php" ), false, false );

		if( $tmpl ) {
			return $tmpl;
		}
	}

	return $template;
}
// add_filter( 'wc_get_template_part', 'we_filter_wc_get_template_part', 10, 3 );

function we_shop_wp_nav_menu_args( $args ) {
	if( ! doing_action( 'enlightenment_page_header' ) ) {
		return $args;
	}

	if( ! is_post_type_archive( 'product' ) && ! is_tax( 'product_cat' ) && ! is_tax( 'product_tag' ) ) {
		return $args;
	}

	$args['theme_location']  = 'shop';
	$args['container_class'] = 'menu-container';
	$args['menu_class']      = 'menu nav';

	return $args;
}
add_filter( 'enlightenment_wp_nav_menu_args', 'we_shop_wp_nav_menu_args', 24 );

function we_shop_nav_menu_args( $args ) {
	if( doing_action( 'woocommerce_archive_description' ) ) {
		$args['container']       = 'nav';
		$args['container_class'] = 'secondary-navigation';
		$args['container_id']    = 'secondary-navigation';
		$args['collapse']        = false;
	}

	return $args;
}
add_filter( 'enlightenment_nav_menu_args', 'we_shop_nav_menu_args' );

function we_product_thumbnail_size( $size ) {
	if( is_singular( 'product' ) ) {
		return 'we-product-thumb';
	}

	return $size;
}
add_filter( 'post_thumbnail_size', 'we_product_thumbnail_size', 12 );

function we_filter_woocommerce_product_thumbnails_columns( $columns ) {
	return 3;
}
add_filter( 'woocommerce_product_thumbnails_columns', 'we_filter_woocommerce_product_thumbnails_columns' );

function we_woocommerce_product_image( $args = null ) {
	$defaults = array(
		'container'       => 'div',
		'container_id'    => '',
		'container_class' => '',
		'echo'            => true,
	);
	$defaults = apply_filters( 'we_woocommerce_product_image_args', $defaults );
	$args = wp_parse_args( $args, $defaults );

	global $post, $product;
	$columns           = apply_filters( 'woocommerce_product_thumbnails_columns', 4 );
	$post_thumbnail_id = get_post_thumbnail_id( $post->ID );
	$full_size_image   = wp_get_attachment_image_src( $post_thumbnail_id, 'full' );
	$thumbnail_post    = get_post( $post_thumbnail_id );
	$image_title       = $thumbnail_post->post_content;
	$placeholder       = has_post_thumbnail() ? 'with-images' : 'without-images';
	$wrapper_classes   = apply_filters( 'woocommerce_single_product_image_gallery_classes', array(
		'woocommerce-product-gallery',
		'woocommerce-product-gallery--' . $placeholder,
		'woocommerce-product-gallery--columns-' . absint( $columns ),
		'images',
	) );

	$class = esc_attr( implode( ' ', array_map( 'sanitize_html_class', $wrapper_classes ) ) );

	if( ! empty( $args['container_class'] ) ) {
		$class .= ' ' . $args['container_class'];
	}

	$extra_atts = array(
		'data-columns' => esc_attr( $columns ),
		'style'        => 'opacity: 0; transition: opacity .25s ease-in-out;',
	);

	$attributes = array(
		'title'                   => $image_title,
		'data-src'                => $full_size_image[0],
		'data-large_image'        => $full_size_image[0],
		'data-large_image_width'  => $full_size_image[1],
		'data-large_image_height' => $full_size_image[2],
	);

	if ( has_post_thumbnail() ) {
		$html  = '<div data-thumb="' . get_the_post_thumbnail_url( $post->ID, 'shop_thumbnail' ) . '" class="woocommerce-product-gallery__image"><a href="' . esc_url( $full_size_image[0] ) . '">';
		$html .= get_the_post_thumbnail( $post->ID, 'shop_single', $attributes );
		$html .= '</a></div>';
	} else {
		$html  = '<div class="woocommerce-product-gallery__image--placeholder">';
		$html .= sprintf( '<img src="%s" alt="%s" class="wp-post-image" />', esc_url( wc_placeholder_img_src() ), esc_html__( 'Awaiting product image', 'woocommerce' ) );
		$html .= '</div>';
	}
	$html = apply_filters( 'woocommerce_single_product_image_thumbnail_html', $html, get_post_thumbnail_id( $post->ID ) );

	$output  = enlightenment_open_tag( $args['container'], $class, '', $extra_atts );
	$output .= enlightenment_open_tag( 'figure', 'woocommerce-product-gallery__wrapper' );
	$output .= $html;
	$output .= enlightenment_close_tag( 'figure' );
	$output .= enlightenment_close_tag( $args['container'] );

	$output  = apply_filters( 'we_woocommerce_product_image', $output, $args );

	if( ! $args['echo'] ) {
		return $output;
	}

	echo $output;
}

function we_product_entry_meta_args( $args ) {
	if( is_singular( 'product' ) && doing_action( 'enlightenment_entry_header' ) ) {
		$args['container'] = 'aside';
		$args['container_class'] = 'entry-utility';
		$args['format'] = '%5$s';

		if( function_exists( 'sharing_display' ) ) {
			$args['format'] .= sharing_display();
		} else {
			ob_start();
			woocommerce_template_single_sharing();
			$args['format'] .= ob_get_clean();
		}
	}

	return $args;
}
// add_filter( 'enlightenment_entry_meta_args', 'we_product_entry_meta_args' );

add_filter( 'woocommerce_single_product_image_html', '__return_false' );
// add_filter( 'woocommerce_product_description_heading', '__return_false' );
// add_filter( 'woocommerce_product_additional_information_heading', '__return_false' );

function we_shop_product_description_heading( $output ) {
	if( is_singular( 'product' ) ) {
		$output = sprintf( '<h2>%1$s</h2> %2$s', __( 'Product Description', 'we' ), $output );
	}

	return $output;
}
// add_filter( 'the_content', 'we_shop_product_description_heading' );

function we_woocommerce_loop_add_to_cart_link( $output ) {
	$output = str_replace( 'class="button', 'class="btn btn-lg btn-primary', $output );

	if( false !== strpos( $output, 'ajax_add_to_cart' ) ) {
		$output = str_replace( '</a>', '<i class="fa fa-spinner fa-pulse"></i></a>', $output );
	}

	return $output;
}
add_filter( 'woocommerce_loop_add_to_cart_link', 'we_woocommerce_loop_add_to_cart_link' );

function we_woocommerce_output_related_products_args( $args ) {
	$args['posts_per_page'] = 3;
	$args['columns']        = 3;

	return $args;
}
add_filter( 'woocommerce_output_related_products_args', 'we_woocommerce_output_related_products_args' );
add_filter( 'woocommerce_upsell_display_args', 'we_woocommerce_output_related_products_args' );

function we_product_cover_image_post_type( $post_types ) {
	$post_types[] = 'product';

	return $post_types;
}
add_filter( 'we_cover_image_post_types', 'we_product_cover_image_post_type' );
