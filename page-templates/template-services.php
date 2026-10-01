<?php
/**
 * Template Name: Services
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
		'eyebrow' => 'Hire managed employees',
		'title'   => 'The Right People to <span class="text-grad">Grow Your Business</span>',
		'lead'    => 'Hire a trained video editor, appointment setter, closer and more, managed by us. Or give us a one-time project.',
	)
);
get_template_part( 'template-parts/two-ways' );
get_template_part( 'template-parts/services-grid' );
get_template_part( 'template-parts/showcase' );
get_template_part( 'template-parts/niches' );
get_template_part( 'template-parts/cta-band' );

get_footer();
