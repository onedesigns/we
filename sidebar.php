<?php
/**
 * The sidebar containing the main widget area.
 *
 * @package Enlightenment_Framework
 * @subpackage We
 */

if ( ! is_active_sidebar( enlightenment_dynamic_sidebar() ) ) {
	return;
}
?>

<?php enlightenment_before_sidebar(); ?>

<div id="secondary" <?php enlightenment_sidebar_class(); ?> <?php enlightenment_sidebar_extra_atts(); ?>>

	<?php enlightenment_before_widgets(); ?>

	<?php dynamic_sidebar( enlightenment_dynamic_sidebar() ); ?>

	<?php enlightenment_after_widgets(); ?>

</div>

<?php enlightenment_after_sidebar(); ?>
