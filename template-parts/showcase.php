<?php
/**
 * "What we build" – one-time project types with illustrated mockups.
 *
 * @package bplive
 *
 * @var array $args { head (bool) }
 */

$bpl_head = ! isset( $args['head'] ) || $args['head'];
?>
<section class="section" id="projects-types">
	<div class="container">
		<?php if ( $bpl_head ) : ?>
			<div class="section-head">
				<span class="eyebrow" data-reveal><?php esc_html_e( 'One-time projects', 'bplive' ); ?></span>
				<h2 class="h2" data-reveal style="--d:.08s">Websites, Apps &amp; Software <span class="text-grad">That Drive Growth</span></h2>
				<p class="lead" data-reveal style="--d:.16s"><?php esc_html_e( 'Tell us what you need. We design, build and launch it, with a clear price before we start.', 'bplive' ); ?></p>
			</div>
		<?php endif; ?>

		<div class="showcase">
			<?php foreach ( bpl_project_types() as $bpl_i => $bpl_p ) : ?>
				<article class="showcase-card<?php echo $bpl_i % 2 ? ' is-flip' : ''; ?>" data-reveal="scale">
					<div class="showcase-text">
						<span class="icon-tile"><i class="<?php echo esc_attr( $bpl_p['icon'] ); ?>" aria-hidden="true"></i></span>
						<h3 class="showcase-title"><?php echo esc_html( $bpl_p['title'] ); ?></h3>
						<p><?php echo esc_html( $bpl_p['desc'] ); ?></p>
						<ul class="check-list">
							<?php foreach ( $bpl_p['features'] as $bpl_f ) : ?>
								<li><?php echo esc_html( $bpl_f ); ?></li>
							<?php endforeach; ?>
						</ul>
						<div class="showcase-foot">
							<div class="price-tag"><span><?php esc_html_e( 'Starting from', 'bplive' ); ?></span><strong><?php echo esc_html( $bpl_p['price'] ); ?></strong></div>
							<a class="btn" href="<?php echo esc_url( bpl_booking_url() ); ?>"><?php esc_html_e( 'Book now', 'bplive' ); ?> <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
						</div>
					</div>
					<div class="showcase-visual mock-<?php echo esc_attr( $bpl_p['key'] ); ?>" aria-hidden="true">
						<?php if ( 'web' === $bpl_p['key'] ) : ?>
							<div class="mock-browser">
								<div class="mock-bar"><i></i><i></i><i></i><span></span></div>
								<div class="mock-page">
									<div class="mock-nav"><b></b><span></span><span></span><span></span><em></em></div>
									<div class="mock-hero"><strong></strong><strong class="short"></strong><p></p><em></em></div>
									<div class="mock-cards"><div></div><div></div><div></div></div>
								</div>
							</div>
							<div class="mock-float mock-toast"><i class="fas fa-bolt"></i><span><b>+38%</b> conversions</span></div>
						<?php elseif ( 'app' === $bpl_p['key'] ) : ?>
							<div class="mock-phone">
								<div class="mock-notch"></div>
								<div class="mock-app-head"><b></b><span></span></div>
								<div class="mock-app-card"></div>
								<div class="mock-app-row"><i></i><div><b></b><span></span></div></div>
								<div class="mock-app-row"><i></i><div><b></b><span></span></div></div>
								<div class="mock-app-row"><i></i><div><b></b><span></span></div></div>
								<div class="mock-app-tab"><i></i><i></i><i></i><i></i></div>
							</div>
							<div class="mock-phone mock-phone-back"></div>
							<div class="mock-float mock-toast mock-toast-2"><i class="fas fa-bell"></i><span><b>New order</b> received</span></div>
						<?php else : ?>
							<div class="mock-dash">
								<div class="mock-side"><b></b><span></span><span class="on"></span><span></span><span></span></div>
								<div class="mock-main">
									<div class="mock-kpis"><div><small></small><b></b></div><div><small></small><b></b></div><div><small></small><b></b></div></div>
									<div class="mock-chart">
										<?php foreach ( array( 38, 55, 44, 70, 62, 84, 76, 92 ) as $bpl_h ) : ?>
											<span style="--h:<?php echo (int) $bpl_h; ?>%"></span>
										<?php endforeach; ?>
									</div>
								</div>
							</div>
							<div class="mock-float mock-toast"><i class="fas fa-chart-line"></i><span><b>Live</b> analytics</span></div>
						<?php endif; ?>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
