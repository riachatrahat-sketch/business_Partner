<?php
/**
 * Template Name: Start a Project
 *
 * @package bplive
 */

if ( bpl_is_elementor_page() ) {
	get_template_part( 'template-parts/elementor-page' );
	return;
}

get_header();

get_template_part(
	'template-parts/page-hero',
	null,
	array(
		'eyebrow' => 'One-time projects',
		'title'   => 'Start Your <span class="text-grad">Project</span>',
		'lead'    => 'Websites, mobile apps and custom software. Tell us what you need and get a clear quote.',
		'actions' => false,
	)
);
get_template_part( 'template-parts/showcase', null, array( 'head' => false ) );
get_template_part( 'template-parts/process' );
bpl_calendly_section( 'Tell us about your project', 'Book a free 30-minute call and get a clear quote.' );
get_template_part( 'template-parts/cta-band' );

get_footer();
