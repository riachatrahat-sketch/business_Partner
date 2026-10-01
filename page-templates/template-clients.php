<?php
/**
 * Template Name: Clients
 *
 * Cards come from Dashboard → Clients. Until you add one, sample cards are shown.
 *
 * @package bplive
 */

if ( bpl_is_elementor_page() ) {
	get_template_part( 'template-parts/elementor-page' );
	return;
}

get_header();
$bpl_cards = bpl_get_cards( 'bpl_client' );

get_template_part(
	'template-parts/page-hero',
	null,
	array(
		'eyebrow' => 'Clients',
		'title'   => 'Our <span class="text-grad">Valued Clients</span>',
		'lead'    => 'We are proud to have partnered with these companies to build scalable digital solutions.',
		'actions' => false,
	)
);
?>
<section class="section-tight" style="padding-top:0" data-live-search>
	<div class="container">
		<div class="toolbar is-centered" data-reveal>
			<?php get_template_part( 'template-parts/search-box', null, array( 'placeholder' => __( 'Search clients...', 'bplive' ) ) ); ?>
		</div>
		<div class="card-grid">
			<?php
			foreach ( $bpl_cards as $bpl_i => $bpl_card ) {
				get_template_part( 'template-parts/card', null, array( 'card' => $bpl_card, 'i' => $bpl_i ) );
			}
			?>
		</div>
		<p class="bp-no-results" hidden><?php esc_html_e( 'No clients match your search.', 'bplive' ); ?></p>
	</div>
</section>
<?php
get_template_part( 'template-parts/cta-band', null, array( 'title' => 'Join Our <span class="text-grad">Success Stories</span>', 'lead' => 'Partner with us and let’s build the next big thing together.' ) );
get_footer();
