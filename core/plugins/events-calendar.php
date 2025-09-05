<?php
/**
 * The Events Calendar Compatibility Functions
 *
 * @package Enlightenment_Framework
 * @subpackage Plugins
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

function enlightenment_events_functions_directory() {
	return apply_filters( 'enlightenment_events_functions_directory', enlightenment_plugins_directory() . '/events-calendar' );
}

require_once( enlightenment_events_functions_directory() . '/template-tags.php' );
require_once( enlightenment_events_functions_directory() . '/extras.php' );
require_once( enlightenment_events_functions_directory() . '/default-hooks.php' );
