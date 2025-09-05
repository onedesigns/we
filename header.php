<?php
/**
 * The header for our theme.
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Enlightenment_Framework
 * @subpackage We
 */

?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<?php enlightenment_head(); ?>
<?php wp_head(); ?>
</head>

<body <?php body_class() ?> <?php enlightenment_body_extra_atts(); ?>>

<?php enlightenment_before_site(); ?>

	<div id="page" class="site">

		<?php enlightenment_before_site_header(); ?>

		<header id="masthead" <?php enlightenment_site_header_class(); ?> <?php enlightenment_site_header_extra_atts(); ?>>

			<?php enlightenment_site_header(); ?>

		</header><!-- #masthead -->

		<?php enlightenment_after_site_header(); ?>

		<div id="content" class="site-content">
