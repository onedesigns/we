<?php
/**
 * Template part for displaying posts.
 *
 * @package Enlightenment_Framework
 * @subpackage We
 */

?>

<?php enlightenment_before_entry(); ?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?> <?php enlightenment_post_extra_atts(); ?>>
	
	<?php enlightenment_before_entry_header(); ?>
	<header class="entry-header">
		<?php enlightenment_entry_header(); ?>
	</header>
	<?php enlightenment_after_entry_header(); ?>
	
	<?php enlightenment_before_entry_content(); ?>
	<?php enlightenment_entry_content(); ?>
	<?php enlightenment_after_entry_content(); ?>
	
	<?php enlightenment_before_entry_footer(); ?>
	<footer class="entry-footer">
		<?php enlightenment_entry_footer(); ?>
	</footer>
	
	<?php enlightenment_after_entry_footer(); ?>
	
</article>

<?php enlightenment_after_entry(); ?>