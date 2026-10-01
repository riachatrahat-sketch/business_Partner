<?php
/**
 * Template Name: Projects
 *
 * Cards come from Dashboard → Projects. Until you add one, sample cards are shown.
 *
 * @package bplive
 */

if ( bpl_is_elementor_page() ) {
	get_template_part( 'template-parts/elementor-page' );
	return;
}

get_header();
$bpl_cards = bpl_get_cards( 'bpl_project' );

get_template_part(
	'template-parts/page-hero',
	null,
	array(
		'eyebrow' => 'Our work',
		'title'   => 'Our <span class="text-grad">Projects</span>',
		'lead'    => 'Real solutions for real businesses. Explore projects delivered across different industries and technologies.',
		'actions' => false,
	)
);
?>
<section class="section-tight" style="padding-top:0" data-live-search>
	<div class="container">
		<div class="toolbar is-centered" data-reveal>
			<?php get_template_part( 'template-parts/search-box', null, array( 'placeholder' => __( 'Search projects...', 'bplive' ) ) ); ?>
		</div>
		<div class="card-grid">
			<?php
			foreach ( $bpl_cards as $bpl_i => $bpl_card ) {
				get_template_part( 'template-parts/card', null, array( 'card' => $bpl_card, 'i' => $bpl_i ) );
			}
			?>
		</div>
		<p class="bp-no-results" hidden><?php esc_html_e( 'No projects match your search.', 'bplive' ); ?></p>
	</div>
</section>
<?php
get_template_part( 'template-parts/cta-band', null, array( 'title' => 'Ready to <span class="text-grad">Start Your Project?</span>', 'lead' => 'Let’s discuss your vision and create something amazing together.' ) );
get_footer();
