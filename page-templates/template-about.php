<?php
/**
 * Template Name: About Us
 *
 * @package bplive
 */

if ( bpl_is_elementor_page() ) {
	get_template_part( 'template-parts/elementor-page' );
	return;
}

get_header();

$bpl_u       = 'https://images.unsplash.com/';
$bpl_stats = array(
	array( '5', '+', 'Years experience' ),
	array( '150', '+', 'Projects shipped' ),
	array( '25', '+', 'Team members' ),
	array( '98', '%', 'Client retention' ),
);

get_template_part(
	'template-parts/page-hero',
	null,
	array(
		'eyebrow' => 'About us',
		'title'   => 'Who We <span class="text-grad">Are</span>',
		'lead'    => 'Innovators, problem solvers and detail obsessives. We build the technology and marketing that power growing businesses.',
		'actions' => false,
	)
);
?>
<section class="section section-white">
	<div class="container">
		<div class="about-split">
			<div class="about-photo" data-reveal="left">
				<img src="<?php echo esc_url( $bpl_u . 'photo-1522071820081-009f0129c71c?ixlib=rb-1.2.1&auto=format&fit=crop&w=1000&q=80' ); ?>" alt="Our team at work" loading="lazy">
			</div>
			<div class="about-copy" data-reveal="right">
				<span class="eyebrow">Our story</span>
				<h2 class="h2" style="margin-top:18px">Driven by Passion, <span class="text-grad">Defined by Excellence</span></h2>
				<p>Founded in 2020, our agency started with a simple mission: to bridge the gap between complex technology and intuitive user experiences. We believe great software shouldn't just work, it should feel magical to use.</p>
				<p>From humble beginnings as a small remote team, we have grown into a global collective of designers, developers and strategists. Our diverse backgrounds let us approach problems from unique angles and deliver solutions that drive real growth for our clients.</p>
				<a class="btn btn-accent" href="<?php echo esc_url( bpl_booking_url() ); ?>">Work with us <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
			</div>
		</div>

		<div class="stats-band" data-reveal>
			<?php foreach ( $bpl_stats as $bpl_s ) : ?>
				<div><strong data-count="<?php echo esc_attr( $bpl_s[0] ); ?>" data-suffix="<?php echo esc_attr( $bpl_s[1] ); ?>"><?php echo esc_html( $bpl_s[0] . $bpl_s[1] ); ?></strong><span><?php echo esc_html( $bpl_s[2] ); ?></span></div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php
// Text added to this page in the editor is shown here.
while ( have_posts() ) :
	the_post();
	if ( '' !== trim( get_the_content() ) ) :
		?>
		<section class="section">
			<div class="container">
				<div class="entry-content" style="max-width:860px;margin:0 auto"><?php the_content(); ?></div>
			</div>
		</section>
		<?php
	endif;
endwhile;
?>

<?php
get_template_part( 'template-parts/cta-band', null, array( 'title' => 'Ready to <span class="text-grad">Work With Us?</span>', 'lead' => 'Let’s turn your vision into reality. Schedule a call with our team today.' ) );
get_footer();
