<?php
/**
 * Template Name: Careers
 *
 * Jobs come from Dashboard → Jobs. Until you add one, sample jobs are shown.
 *
 * @package bplive
 */

if ( bpl_is_elementor_page() ) {
	get_template_part( 'template-parts/elementor-page' );
	return;
}

get_header();
$bpl_jobs  = bpl_get_cards( 'bpl_job' );
$bpl_email = bpl_opt( 'careers_email' );

get_template_part(
	'template-parts/page-hero',
	null,
	array(
		'eyebrow' => 'Careers',
		'title'   => 'Join Our <span class="text-grad">Team</span>',
		'lead'    => 'We are looking for passionate people to help us build the future of digital solutions. Explore our open positions below.',
		'actions' => false,
	)
);
?>
<section class="section-tight" style="padding-top:0" data-live-search>
	<div class="container">
		<div class="toolbar is-centered" data-reveal>
			<?php get_template_part( 'template-parts/search-box', null, array( 'placeholder' => __( 'Search roles (e.g. Developer, Designer)...', 'bplive' ) ) ); ?>
		</div>
		<div class="jobs">
			<?php foreach ( $bpl_jobs as $bpl_i => $bpl_job ) : ?>
				<?php
				if ( ! empty( $bpl_job['apply'] ) && 'https://' !== $bpl_job['apply'] ) {
					$bpl_apply = $bpl_job['apply'];
				} else {
					$bpl_apply = 'mailto:' . $bpl_email . '?subject=' . rawurlencode( 'Application: ' . $bpl_job['title'] );
				}
				?>
				<article class="job" data-search-item data-reveal style="--d:<?php echo esc_attr( min( $bpl_i, 5 ) * 0.06 ); ?>s">
					<div>
						<h3><?php echo esc_html( $bpl_job['title'] ); ?></h3>
						<div class="job-meta">
							<?php if ( ! empty( $bpl_job['location'] ) ) : ?>
								<span><i class="fas fa-location-dot" aria-hidden="true"></i><?php echo esc_html( $bpl_job['location'] ); ?></span>
							<?php endif; ?>
							<?php if ( ! empty( $bpl_job['type'] ) ) : ?>
								<span><i class="far fa-clock" aria-hidden="true"></i><?php echo esc_html( $bpl_job['type'] ); ?></span>
							<?php endif; ?>
							<?php if ( ! empty( $bpl_job['salary'] ) ) : ?>
								<span><i class="fas fa-dollar-sign" aria-hidden="true"></i><?php echo esc_html( $bpl_job['salary'] ); ?></span>
							<?php endif; ?>
						</div>
						<?php if ( ! empty( $bpl_job['desc'] ) ) : ?>
							<p><?php echo esc_html( $bpl_job['desc'] ); ?></p>
						<?php endif; ?>
						<?php if ( ! empty( $bpl_job['tags'] ) ) : ?>
							<div class="chips">
								<?php foreach ( $bpl_job['tags'] as $bpl_tag ) : ?>
									<span class="chip"><?php echo esc_html( $bpl_tag ); ?></span>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>
					</div>
					<a href="<?php echo esc_url( $bpl_apply ); ?>" class="btn btn-ghost">Apply now <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
				</article>
			<?php endforeach; ?>
		</div>
		<p class="bp-no-results" hidden><?php esc_html_e( 'No roles match your search.', 'bplive' ); ?></p>
	</div>
</section>
<?php
get_template_part(
	'template-parts/cta-band',
	null,
	array(
		'title' => 'Don’t See <span class="text-grad">Your Role?</span>',
		'lead'  => 'We are always looking for talent. Send your resume to ' . $bpl_email . ' and we will keep you in mind.',
	)
);
get_footer();
