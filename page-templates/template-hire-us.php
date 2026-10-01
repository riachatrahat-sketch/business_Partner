<?php
/**
 * Template Name: Pricing / Hire Us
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
		'eyebrow' => 'Pricing',
		'title'   => 'Hire Managed <span class="text-grad">Employees</span>',
		'lead'    => sprintf( 'A trained employee in the role you need from %1$s/month, hired and managed by us. No hiring hassle. No micromanagement. Just results.', bpl_opt( 'plan_starter_price' ) ),
		'actions' => false,
	)
);
get_template_part( 'template-parts/pricing', null, array( 'head' => false ) );
get_template_part(
	'template-parts/services-grid',
	null,
	array(
		'eyebrow' => 'Roles you can hire',
		'title'   => 'Every Role <span class="text-grad">You Can Hire</span>',
		'lead'    => 'Pick one role or mix several in one plan. Your project manager assigns the right person to each task.',
		'white'   => true,
	)
);
get_template_part( 'template-parts/process' );
bpl_calendly_section();
get_template_part( 'template-parts/faq' );
get_template_part( 'template-parts/cta-band' );

get_footer();
