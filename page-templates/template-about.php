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
$bpl_leaders = array(
	array( 'Alex Morgan', 'Founder & CEO', 'Visionary leader with 10+ years in software architecture. Obsessed with clean code and scalable systems.', 'photo-1560250097-0b93528c311a' ),
	array( 'Sarah Jenkins', 'Chief Technology Officer', 'Expert in cloud infrastructure and AI integration. Drives our technical strategy and innovation.', 'photo-1573496359142-b8d87734a5a2' ),
	array( 'Marcus Chen', 'Creative Director', 'Award-winning designer who believes in the power of minimalism and user-centric design.', 'photo-1519085360753-af0119f7cbe7' ),
	array( 'Elena Rodriguez', 'Head of Operations', 'Ensures smooth project delivery and client happiness. The glue that keeps the team together.', 'photo-1580489944761-15a19d654956' ),
);
$bpl_stats   = array(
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

<section class="section">
	<div class="container">
		<div class="section-head">
			<span class="eyebrow" data-reveal>Leadership</span>
			<h2 class="h2" data-reveal style="--d:.08s">Meet The <span class="text-grad">Leadership</span></h2>
		</div>
		<div class="grid grid-4">
			<?php foreach ( $bpl_leaders as $bpl_i => $bpl_m ) : ?>
				<article class="card card-hover leader" data-reveal style="--d:<?php echo esc_attr( $bpl_i * 0.08 ); ?>s">
					<div class="leader-img"><img src="<?php echo esc_url( $bpl_u . $bpl_m[3] . '?ixlib=rb-1.2.1&auto=format&fit=crop&w=300&q=80' ); ?>" alt="<?php echo esc_attr( $bpl_m[0] ); ?>" loading="lazy"></div>
					<h3><?php echo esc_html( $bpl_m[0] ); ?></h3>
					<span class="role"><?php echo esc_html( $bpl_m[1] ); ?></span>
					<p><?php echo esc_html( $bpl_m[2] ); ?></p>
				</article>
			<?php endforeach; ?>
		</div>

		<?php
		while ( have_posts() ) :
			the_post();
			if ( '' !== trim( get_the_content() ) ) :
				?>
				<div class="entry-content" style="max-width:860px;margin:70px auto 0"><?php the_content(); ?></div>
				<?php
			endif;
		endwhile;
		?>
	</div>
</section>

<?php
get_template_part( 'template-parts/cta-band', null, array( 'title' => 'Ready to <span class="text-grad">Work With Us?</span>', 'lead' => 'Let’s turn your vision into reality. Schedule a call with our team today.' ) );
get_footer();
