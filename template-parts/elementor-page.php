<?php
/**
 * Full-width page for Elementor content (theme header + footer, nothing else).
 *
 * @package bplive
 */

get_header();
?>
<div class="bp-elementor-content">
	<?php
	while ( have_posts() ) :
		the_post();
		the_content();
	endwhile;
	?>
</div>
<?php
get_footer();
