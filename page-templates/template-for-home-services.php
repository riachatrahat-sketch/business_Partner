<?php
/**
 * Template Name: For Home Services (industry page)
 *
 * Content: inc/industries.php
 *
 * @package bplive
 */

if ( bpl_is_elementor_page() ) {
	get_template_part( 'template-parts/elementor-page' );
	return;
}

get_header();
get_template_part( 'template-parts/industry-page', null, array( 'key' => 'home-services' ) );
get_footer();
