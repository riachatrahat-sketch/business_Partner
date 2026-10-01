<?php
/**
 * Template Name: Contact
 *
 * All details come from Appearance → Customize → Business Partner Settings → Contact Info.
 *
 * @package bplive
 */

if ( bpl_is_elementor_page() ) {
	get_template_part( 'template-parts/elementor-page' );
	return;
}

get_header();

$bpl_email    = bpl_opt( 'email' );
$bpl_whatsapp = bpl_opt( 'whatsapp' );
$bpl_tel      = preg_replace( '/[^\d+]/', '', $bpl_whatsapp );

get_template_part(
	'template-parts/page-hero',
	null,
	array(
		'eyebrow' => 'Contact',
		'title'   => 'Get in <span class="text-grad">Touch</span>',
		'lead'    => 'Ready to start your project? Have questions about our services? We’d love to hear from you.',
		'actions' => false,
	)
);
?>
<section class="section-tight" style="padding-top:0">
	<div class="container">
		<div class="grid grid-4 contact-grid">
			<article class="card card-hover" data-reveal>
				<span class="icon-tile"><i class="far fa-envelope" aria-hidden="true"></i></span>
				<h3 class="h3">Email us</h3>
				<?php if ( $bpl_email ) : ?>
					<p><a href="mailto:<?php echo esc_attr( antispambot( $bpl_email ) ); ?>"><?php echo esc_html( antispambot( $bpl_email ) ); ?></a></p>
				<?php endif; ?>
				<small>We reply within one business day</small>
			</article>
			<article class="card card-hover" data-reveal style="--d:.08s">
				<span class="icon-tile"><i class="fab fa-whatsapp" aria-hidden="true"></i></span>
				<h3 class="h3">Call / WhatsApp</h3>
				<?php if ( $bpl_whatsapp ) : ?>
					<p><a href="tel:<?php echo esc_attr( $bpl_tel ); ?>"><?php echo esc_html( $bpl_whatsapp ); ?></a></p>
					<p><a href="<?php echo esc_url( bpl_whatsapp_url() ); ?>" target="_blank" rel="noopener noreferrer">Chat on WhatsApp <i class="fas fa-arrow-right" aria-hidden="true"></i></a></p>
				<?php endif; ?>
				<small>Speak with our team</small>
			</article>
			<article class="card card-hover" data-reveal style="--d:.16s">
				<span class="icon-tile"><i class="fas fa-location-dot" aria-hidden="true"></i></span>
				<h3 class="h3">Visit us</h3>
				<?php foreach ( bpl_lines( 'address' ) as $bpl_line ) : ?>
					<p><?php echo esc_html( $bpl_line ); ?></p>
				<?php endforeach; ?>
				<small>Our office</small>
			</article>
			<article class="card card-hover" data-reveal style="--d:.24s">
				<span class="icon-tile"><i class="far fa-clock" aria-hidden="true"></i></span>
				<h3 class="h3">Business hours</h3>
				<?php foreach ( bpl_lines( 'hours' ) as $bpl_line ) : ?>
					<p><?php echo esc_html( $bpl_line ); ?></p>
				<?php endforeach; ?>
				<small>When we're available</small>
			</article>
		</div>

		<?php
		while ( have_posts() ) :
			the_post();
			if ( '' !== trim( get_the_content() ) ) :
				?>
				<div class="entry-content" style="max-width:860px;margin:60px auto 0"><?php the_content(); ?></div>
				<?php
			endif;
		endwhile;
		?>
	</div>
</section>
<?php
bpl_calendly_section();
get_template_part( 'template-parts/faq' );
get_footer();
