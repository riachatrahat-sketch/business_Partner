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
		'title'   => 'Hire Your <span class="text-grad">Dedicated Team</span>',
		'lead'    => sprintf( 'A fully managed team of %1$s professionals from %2$s/month. No hiring hassle. No micromanagement. Just results.', bpl_opt( 'plan_people' ), bpl_opt( 'plan_starter_price' ) ),
		'actions' => false,
	)
);
get_template_part( 'template-parts/pricing', null, array( 'head' => false ) );
get_template_part(
	'template-parts/services-grid',
	null,
	array(
		'eyebrow' => 'Included in every plan',
		'title'   => 'Everything Your <span class="text-grad">Team Can Do</span>',
		'lead'    => 'All roles are included. Your project manager assigns the right person to each task.',
		'white'   => true,
	)
);
get_template_part( 'template-parts/process' );
bpl_calendly_section();
get_template_part( 'template-parts/faq' );
get_template_part( 'template-parts/cta-band' );

get_footer();
