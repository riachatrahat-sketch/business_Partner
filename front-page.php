<?php
/**
 * Home page.
 *
 * @package bplive
 */

if ( bpl_is_elementor_page() ) {
	get_template_part( 'template-parts/elementor-page' );
	return;
}

get_header();

$bpl_plans = bpl_plans();
?>
<section class="home-hero">
	<div class="grid-bg" aria-hidden="true"></div>
	<div class="glow glow-arc hero-glow" aria-hidden="true"></div>

	<div class="container hero-inner">
		<span class="eyebrow" data-reveal><?php esc_html_e( 'Simple. Scalable. Managed.', 'bplive' ); ?></span>
		<h1 class="display hero-title">
			<?php
			// Each word rises in on load; the green words get a soft light sweep.
			$bpl_words = array(
				array( 'Your', false ),
				array( 'Complete', false ),
				array( 'Tech', true ),
				array( '&amp;', true ),
				array( 'Growth', true ),
				array( 'Partner', false ),
			);
			foreach ( $bpl_words as $bpl_wi => $bpl_w ) {
				printf(
					'<span class="hw" style="--i:%1$d"><span class="hw-in%2$s">%3$s</span></span> ',
					(int) $bpl_wi,
					$bpl_w[1] ? ' text-grad hw-shine' : '',
					$bpl_w[0] // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed text above.
				);
			}
			?>
		</h1>
		<p class="lead hero-lead" data-reveal style="--d:.16s">
			<?php echo esc_html( sprintf( 'Hire a managed team of %1$s marketing, tech and admin professionals from %2$s/month, or let us build your website, app or software.', bpl_opt( 'plan_people' ), $bpl_plans[0]['price'] ) ); ?>
		</p>
		<div class="hero-actions" data-reveal style="--d:.24s">
			<a class="btn btn-accent" href="<?php echo esc_url( bpl_booking_url() ); ?>"><?php esc_html_e( 'Book a free call', 'bplive' ); ?> <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
			<a class="btn btn-ghost" href="#services"><?php esc_html_e( 'See what we do', 'bplive' ); ?></a>
		</div>
		<ul class="hero-trust" data-reveal style="--d:.32s">
			<li><i class="fas fa-users" aria-hidden="true"></i> <?php echo esc_html( bpl_opt( 'plan_people' ) ); ?> <?php esc_html_e( 'professionals', 'bplive' ); ?></li>
			<li><i class="fas fa-user-tie" aria-hidden="true"></i> <?php esc_html_e( 'Project manager included', 'bplive' ); ?></li>
			<li><i class="fas fa-chart-line" aria-hidden="true"></i> <?php esc_html_e( 'Weekly reports', 'bplive' ); ?></li>
		</ul>

		<div class="hero-visual" data-reveal="scale" style="--d:.2s" aria-hidden="true">
			<div class="board">
				<div class="board-top">
					<div class="board-dots"><i></i><i></i><i></i></div>
					<span class="board-title"><?php esc_html_e( 'Your team · Today', 'bplive' ); ?></span>
					<span class="board-live"><i></i> <?php esc_html_e( 'Live', 'bplive' ); ?></span>
				</div>
				<div class="board-body">
					<div class="board-col">
						<?php
						$bpl_rows = array(
							array( 'fas fa-bullhorn', 'Media Buying', 'Launch spring ad set', 82 ),
							array( 'fas fa-headset', 'Appointment Setting', 'Call 24 new leads', 64 ),
							array( 'fas fa-film', 'Video Editing', '6 reels from podcast', 91 ),
							array( 'fas fa-magnifying-glass-chart', 'SEO', 'Google Maps reviews', 47 ),
						);
						foreach ( $bpl_rows as $bpl_r ) :
							?>
							<div class="board-row">
								<span class="board-ic"><i class="<?php echo esc_attr( $bpl_r[0] ); ?>"></i></span>
								<div class="board-info">
									<b><?php echo esc_html( $bpl_r[1] ); ?></b>
									<span><?php echo esc_html( $bpl_r[2] ); ?></span>
								</div>
								<div class="board-bar"><span style="--w:<?php echo (int) $bpl_r[3]; ?>%"></span></div>
							</div>
						<?php endforeach; ?>
					</div>
					<div class="board-side">
						<div class="board-stat">
							<small><?php esc_html_e( 'Leads booked this week', 'bplive' ); ?></small>
							<strong data-count="38">38</strong>
							<div class="spark">
								<?php foreach ( array( 30, 45, 38, 60, 52, 74, 88 ) as $bpl_h ) : ?>
									<span style="--h:<?php echo (int) $bpl_h; ?>%"></span>
								<?php endforeach; ?>
							</div>
						</div>
						<div class="board-pm">
							<span class="pm-avatar">PM</span>
							<div><b><?php esc_html_e( 'Weekly report sent', 'bplive' ); ?></b><span><?php esc_html_e( 'Friday, 5:00 PM', 'bplive' ); ?></span></div>
						</div>
					</div>
				</div>
			</div>
			<div class="float-toast t1"><i class="fas fa-calendar-check"></i><span><b><?php esc_html_e( 'New call booked', 'bplive' ); ?></b><small><?php esc_html_e( '2 min ago', 'bplive' ); ?></small></span></div>
			<div class="float-toast t2"><i class="fab fa-slack"></i><span><b><?php esc_html_e( 'Task done', 'bplive' ); ?></b><small><?php esc_html_e( 'Landing page updated', 'bplive' ); ?></small></span></div>
		</div>
	</div>

	<div class="container">
		<?php get_template_part( 'template-parts/tools-marquee' ); ?>
	</div>
</section>

<?php
get_template_part( 'template-parts/services-bento' );
get_template_part( 'template-parts/process', null, array( 'panel' => true ) );
get_template_part( 'template-parts/pricing', null, array( 'tabs' => true ) );
get_template_part( 'template-parts/niches', null, array( 'panel' => true ) );
get_template_part( 'template-parts/testimonial', null, array( 'white' => false ) );
get_template_part( 'template-parts/faq' );
get_template_part( 'template-parts/cta-band' );

get_footer();
