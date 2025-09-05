<?php
/**
 * bbPress Compatibility Functions
 *
 * @package Enlightenment_Framework
 * @subpackage Plugins
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

if( ! function_exists( 'bbpress' ) ) {
	return;
}

function enlightenment_bbpress_functions_directory() {
	return apply_filters( 'enlightenment_bbpress_functions_directory', enlightenment_plugins_directory() . '/bbpress' );
}

require_once( enlightenment_bbpress_functions_directory() . '/template-tags.php' );
require_once( enlightenment_bbpress_functions_directory() . '/extras.php' );
require_once( enlightenment_bbpress_functions_directory() . '/default-hooks.php' );

function enlightenment_bbp_theme_supported_functions() {
	require_if_theme_supports( 'enlightenment-bootstrap', enlightenment_bbpress_functions_directory() . '/bootstrap.php' );
}
add_action( 'after_setup_theme', 'enlightenment_bbp_theme_supported_functions', 40 );
