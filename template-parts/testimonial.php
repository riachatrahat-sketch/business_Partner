<?php
/**
 * Video testimonial.
 *
 * @package bplive
 */

$bpl_video = bpl_youtube_id( bpl_opt( 'testimonial_video' ) );
if ( ! $bpl_video ) {
	return;
}
$bpl_cls = ( isset( $args['white'] ) && ! $args['white'] ) ? 'section' : 'section section-white';
?>
<section class="<?php echo esc_attr( $bpl_cls ); ?>" id="testimonials">
	<div class="container">
		<div class="testi">
			<div class="testi-text">
				<div class="section-head left" style="margin-bottom:0">
					<span class="eyebrow" data-reveal><?php esc_html_e( 'Testimonials', 'bplive' ); ?></span>
					<h2 class="h2" data-reveal style="--d:.08s">What People Say <span class="text-grad">About Us</span></h2>
					<p class="lead" data-reveal style="--d:.16s"><?php esc_html_e( 'Business owners hired our marketing team for their agency’s needs. Hear it from them.', 'bplive' ); ?></p>
				</div>
				<div class="testi-points" data-reveal style="--d:.24s">
					<div><i class="fas fa-circle-play" aria-hidden="true"></i><span><?php esc_html_e( 'Real client, real words', 'bplive' ); ?></span></div>
					<div><i class="fas fa-shield-halved" aria-hidden="true"></i><span><?php esc_html_e( 'Fully managed team', 'bplive' ); ?></span></div>
				</div>
				<a class="btn btn-accent" data-reveal style="--d:.3s" href="<?php echo esc_url( bpl_booking_url() ); ?>"><?php esc_html_e( 'Get the same results', 'bplive' ); ?> <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
			</div>
			<div class="testi-video" data-reveal="scale">
				<div class="testi-frame">
					<iframe src="<?php echo esc_url( 'https://www.youtube.com/embed/' . $bpl_video ); ?>" title="<?php esc_attr_e( 'Client testimonial', 'bplive' ); ?>" loading="lazy" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
				</div>
			</div>
		</div>
	</div>
</section>
