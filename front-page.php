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
		<span class="eyebrow" data-reveal><?php esc_html_e( 'Hire your team, managed by us', 'bplive' ); ?></span>
		<h1 class="display hero-title">
			<?php
			// Each word rises in on load; the green words get a soft light sweep.
			$bpl_words = array(
				array( 'Hire', false ),
				array( 'Managed', true ),
				array( 'Employees', true ),
				array( '&amp;', false ),
				array( 'Grow', false ),
				array( 'Your', false ),
				array( 'Business', false ),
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
		<p class="lead hero-lead" data-reveal style="--d:.5s">
			<?php echo esc_html( sprintf( 'Get a trained video editor, appointment setter, closer and more working on your business from %s/month. We hire, train and manage them. You give the tasks.', $bpl_plans[0]['price'] ) ); ?>
		</p>
		<div class="hero-actions" data-reveal style="--d:.6s">
			<a class="btn btn-accent" href="<?php echo esc_url( bpl_booking_url() ); ?>"><?php esc_html_e( 'Hire your employee', 'bplive' ); ?> <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
			<a class="btn btn-ghost" href="#roles"><?php esc_html_e( 'See the roles', 'bplive' ); ?></a>
		</div>
		<ul class="hero-trust" data-reveal style="--d:.7s">
			<li><i class="fas fa-user-check" aria-hidden="true"></i> <?php esc_html_e( 'No hiring or training', 'bplive' ); ?></li>
			<li><i class="fas fa-user-tie" aria-hidden="true"></i> <?php esc_html_e( 'Managed by your project manager', 'bplive' ); ?></li>
			<li><i class="fas fa-chart-line" aria-hidden="true"></i> <?php esc_html_e( 'Weekly reports', 'bplive' ); ?></li>
		</ul>

		<div class="hero-visual" data-reveal="scale" style="--d:.2s" aria-hidden="true">
			<div class="board">
				<div class="board-top">
					<div class="board-dots"><i></i><i></i><i></i></div>
					<span class="board-title"><?php esc_html_e( 'Your employees · Today', 'bplive' ); ?></span>
					<span class="board-live"><i></i> <?php esc_html_e( 'Live', 'bplive' ); ?></span>
				</div>
				<div class="board-body">
					<div class="board-col">
						<?php
						$bpl_rows = array(
							array( 'fas fa-film', 'Video Editor', '6 reels from podcast', 91 ),
							array( 'fas fa-headset', 'Appointment Setter', 'Call 24 new leads', 64 ),
							array( 'fas fa-handshake', 'Sales Closer', '5 sales calls today', 72 ),
							array( 'fas fa-bullhorn', 'Media Buyer', 'Launch new ad set', 47 ),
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
							<small><?php esc_html_e( 'Calls booked this week', 'bplive' ); ?></small>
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
get_template_part( 'template-parts/hot-roles' );
get_template_part( 'template-parts/services-bento' );
get_template_part( 'template-parts/process', null, array( 'panel' => true ) );
get_template_part( 'template-parts/pricing', null, array( 'tabs' => true ) );
get_template_part( 'template-parts/niches', null, array( 'panel' => true ) );
get_template_part( 'template-parts/testimonial', null, array( 'white' => false ) );
get_template_part( 'template-parts/faq' );
get_template_part(
	'template-parts/cta-band',
	null,
	array(
		'title' => 'Ready to Hire Your <span class="text-grad">First Employee?</span>',
		'lead'  => 'Book a free 30-minute call. Tell us the role you need and we will show you exactly how it works.',
	)
);

get_footer();
