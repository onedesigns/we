<?php
/**
 * The main template file.
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * E.g., it puts together the home page when no home.php file exists.
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package Enlightenment_Framework
 * @subpackage We
 */

get_header();

enlightenment_before_site_content(); ?>

	<div id="primary" class="content-area">
		<main id="main" <?php enlightenment_page_content_class(); ?> <?php enlightenment_page_content_extra_atts(); ?>>

			<?php enlightenment_before_page_header(); ?>

			<?php if( has_action( 'enlightenment_page_header' ) ) : ?>
				<header class="page-header">
					<?php enlightenment_page_header(); ?>
				</header>
			<?php endif; ?>

			<?php
			enlightenment_after_page_header();

			enlightenment_before_page_content();

			enlightenment_page_content();

			enlightenment_after_page_content();
			?>

		</main><!-- #main -->
	</div><!-- #primary -->

<?php

enlightenment_after_site_content();

get_footer();
