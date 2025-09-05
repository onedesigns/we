<?php

function enlightenment_shop_layout_hooks() {
	if( is_post_type_archive( 'product' ) || is_tax( 'product_cat' ) || is_tax( 'product_tag' ) ) {
		remove_action( 'enlightenment_page_header', 'enlightenment_yoast_breadcrumb' );
		remove_action( 'enlightenment_page_header', 'enlightenment_archive_title' );
		remove_action( 'enlightenment_page_header', 'enlightenment_archive_description' );
		remove_action( 'enlightenment_after_entries_list', 'enlightenment_posts_nav' );
		// remove_action( 'enlightenment_after_entries_list', 'get_sidebar', 996 );

		add_action( 'enlightenment_page_header', 'enlightenment_woocommerce_page_title' );
		add_action( 'enlightenment_page_header', 'woocommerce_taxonomy_archive_description' );
		add_action( 'enlightenment_page_header', 'woocommerce_product_archive_description' );
		add_action( 'enlightenment_page_header', 'woocommerce_breadcrumb' );

		add_action( 'enlightenment_before_entries_list', 'woocommerce_result_count' );
		add_action( 'enlightenment_before_entries_list', 'woocommerce_catalog_ordering' );

		add_action( 'enlightenment_after_entries_list', 'woocommerce_pagination' );

		// add_action( 'enlightenment_after_entries_list', 'woocommerce_get_sidebar', 996 );
	} elseif( is_singular( 'product' ) ) {
		remove_action( 'enlightenment_entry_header', 'enlightenment_entry_meta' );

		remove_action( 'enlightenment_after_entry_footer', 'get_sidebar', 996 );

		// add_action( 'enlightenment_after_entry_footer', 'woocommerce_get_sidebar', 996 );
	}
}
add_action( 'wp', 'enlightenment_shop_layout_hooks' );

function enlightenment_shop_entry_hooks() {
	if( 'product' != get_post_type() ) {
		return;
	}

	if( is_singular() ) {
		// remove_action( 'enlightenment_entry_header', 'enlightenment_entry_meta' );
		remove_action( 'enlightenment_entry_header', 'enlightenment_entry_meta', 14 );
		remove_action( 'enlightenment_entry_content', 'enlightenment_post_content' );

		add_action( 'enlightenment_entry_header', 'wc_print_notices' );
		add_action( 'enlightenment_entry_header', 'woocommerce_show_product_sale_flash' );
		// add_action( 'enlightenment_entry_header', 'woocommerce_show_product_images' );
		add_action( 'enlightenment_entry_header', 'woocommerce_template_single_price' );

		add_action( 'enlightenment_after_entry_header', 'woocommerce_show_product_images' );
		// add_action( 'enlightenment_after_entry_header', 'woocommerce_show_product_thumbnails' );
		add_action( 'enlightenment_after_entry_header', 'woocommerce_template_single_rating' );
		add_action( 'enlightenment_after_entry_header', 'woocommerce_template_single_meta' );

		add_action( 'enlightenment_before_entry_content', 'woocommerce_template_single_excerpt' );
		add_action( 'enlightenment_before_entry_content', 'woocommerce_template_single_add_to_cart' );

		$tabs = apply_filters( 'woocommerce_product_tabs', array() );
		foreach( $tabs as $key => $tab ) {
			if( 'comments_template' == $tab['callback'] ) {
				continue;
			}

			add_action( 'enlightenment_entry_content', $tab['callback'] );
		}

		add_action( 'enlightenment_after_entry_footer', 'woocommerce_upsell_display' );
		add_action( 'enlightenment_after_entry_footer', 'woocommerce_output_related_products' );
	} else {
		enightenment_clear_entry_hooks();

		add_action( 'enlightenment_entry_header', 'woocommerce_show_product_loop_sale_flash' );
		add_action( 'enlightenment_entry_header', 'enlightenment_post_thumbnail' );
		add_action( 'enlightenment_entry_header', 'enlightenment_entry_title' );

		add_action( 'enlightenment_entry_footer', 'woocommerce_template_loop_rating' );
		add_action( 'enlightenment_entry_footer', 'woocommerce_template_loop_price' );
		add_action( 'enlightenment_entry_footer', 'woocommerce_template_loop_add_to_cart' );
	}
}
add_action( 'enlightenment_before_entry', 'enlightenment_shop_entry_hooks', 7 );
