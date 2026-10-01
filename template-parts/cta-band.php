<?php
/**
 * Dark call-to-action band with glow.
 *
 * @package bplive
 *
 * @var array $args { title, lead }
 */

$bpl_a = wp_parse_args(
	$args,
	array(
		'title' => 'Let’s Talk About <span class="text-grad">Your Project</span>',
		'lead'  => 'Book a free 30-minute call. We will map out what your business needs and which plan fits.',
	)
);
?>
<section class="cta-band on-dark">
	<div class="glow glow-arc glow-top" aria-hidden="true"></div>
	<div class="glow glow-arc" aria-hidden="true"></div>
	<div class="container cta-band-inner">
		<span class="eyebrow" data-reveal><?php esc_html_e( 'Free consultation', 'bplive' ); ?></span>
		<h2 class="h2" data-reveal style="--d:.08s"><?php echo wp_kses( $bpl_a['title'], array( 'span' => array( 'class' => array() ), 'br' => array() ) ); ?></h2>
		<p class="lead" data-reveal style="--d:.16s"><?php echo esc_html( $bpl_a['lead'] ); ?></p>
		<div class="cta-band-actions" data-reveal style="--d:.24s">
			<a class="btn btn-accent" href="<?php echo esc_url( bpl_booking_url() ); ?>"><?php esc_html_e( 'Book a free call', 'bplive' ); ?> <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
			<?php if ( bpl_whatsapp_url() ) : ?>
				<a class="btn btn-ghost" href="<?php echo esc_url( bpl_whatsapp_url() ); ?>" target="_blank" rel="noopener noreferrer"><i class="fab fa-whatsapp" aria-hidden="true"></i> <?php esc_html_e( 'WhatsApp us', 'bplive' ); ?></a>
			<?php endif; ?>
		</div>
	</div>
</section>
