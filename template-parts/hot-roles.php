<?php
/**
 * Most-hired roles: Video Editor → Appointment Setter → Sales Closer.
 * Shown as one pipeline, because together they turn content into paying clients.
 *
 * @package bplive
 */

$bpl_plans = bpl_plans();
$bpl_start = $bpl_plans[0];
$bpl_steps = array( __( 'Get attention', 'bplive' ), __( 'Book the call', 'bplive' ), __( 'Close the deal', 'bplive' ) );
$bpl_other = array(
	array( 'fas fa-bullhorn', __( 'Media Buyer', 'bplive' ) ),
	array( 'fas fa-magnifying-glass-chart', __( 'SEO Specialist', 'bplive' ) ),
	array( 'fas fa-hashtag', __( 'Social Media Manager', 'bplive' ) ),
	array( 'fas fa-pen-nib', __( 'Graphic Designer', 'bplive' ) ),
	array( 'fas fa-code', __( 'CRM & Web Developer', 'bplive' ) ),
	array( 'fas fa-table-list', __( 'Admin Assistant', 'bplive' ) ),
);
?>
<section class="section hot-roles" id="roles">
	<div class="container">
		<div class="split-head">
			<div>
				<span class="eyebrow" data-reveal><?php esc_html_e( 'Most hired', 'bplive' ); ?></span>
				<h2 class="h2" data-reveal style="--d:.08s">Hire a Managed <span class="text-grad">Editor, Setter or Closer</span></h2>
			</div>
			<div class="split-side" data-reveal style="--d:.16s">
				<p class="lead"><?php esc_html_e( 'These are the three roles business owners hire first. Hire one, or all three to turn your content into booked calls and paying clients.', 'bplive' ); ?></p>
			</div>
		</div>

		<div class="hot-grid">
			<?php foreach ( bpl_hot_roles() as $bpl_i => $bpl_r ) : ?>
				<article class="hot-card<?php echo ! empty( $bpl_r['hot'] ) ? ' is-hot' : ''; ?>" data-reveal style="--d:<?php echo esc_attr( $bpl_i * 0.1 ); ?>s">
					<div class="hot-step">
						<span class="hot-num"><?php echo (int) ( $bpl_i + 1 ); ?></span>
						<span><?php echo esc_html( $bpl_steps[ $bpl_i ] ); ?></span>
					</div>

					<div class="hot-head">
						<span class="icon-tile"><i class="<?php echo esc_attr( $bpl_r['icon'] ); ?>" aria-hidden="true"></i></span>
						<div>
							<small><?php esc_html_e( 'Hire a managed', 'bplive' ); ?></small>
							<h3><?php echo esc_html( $bpl_r['role'] ); ?></h3>
						</div>
					</div>

					<p class="hot-need"><i class="fas fa-circle-exclamation" aria-hidden="true"></i> <?php echo esc_html( $bpl_r['need'] ); ?></p>

					<div class="hot-label"><?php esc_html_e( 'What they do for you', 'bplive' ); ?></div>
					<ul class="check-list">
						<?php foreach ( $bpl_r['does'] as $bpl_d ) : ?>
							<li><?php echo esc_html( $bpl_d ); ?></li>
						<?php endforeach; ?>
					</ul>

					<p class="hot-result"><i class="fas fa-arrow-trend-up" aria-hidden="true"></i> <?php echo esc_html( $bpl_r['result'] ); ?></p>

					<div class="hot-foot">
						<div class="hot-price">
							<small><?php esc_html_e( 'From', 'bplive' ); ?></small>
							<strong><?php echo esc_html( $bpl_start['price'] ); ?></strong><span>/<?php esc_html_e( 'month', 'bplive' ); ?></span>
							<em>
								<?php
								/* translators: 1: hours per day, 2: hours per month */
								echo esc_html( sprintf( __( '%1$sh a day · about %2$sh a month', 'bplive' ), $bpl_start['hours'], bpl_monthly_hours( $bpl_start['hours'] ) ) );
								?>
							</em>
						</div>
						<a class="btn <?php echo ! empty( $bpl_r['hot'] ) ? 'btn-accent' : ''; ?> btn-block" href="<?php echo esc_url( bpl_booking_url() ); ?>">
							<?php
							/* translators: %s: role name */
							echo esc_html( sprintf( __( 'Hire a %s', 'bplive' ), $bpl_r['role'] ) );
							?>
							<i class="fas fa-arrow-right" aria-hidden="true"></i>
						</a>
					</div>
				</article>
			<?php endforeach; ?>
		</div>

		<div class="hot-other" data-reveal>
			<span><?php esc_html_e( 'You can also hire', 'bplive' ); ?></span>
			<?php foreach ( $bpl_other as $bpl_o ) : ?>
				<a class="chip" href="<?php echo esc_url( bpl_page_url( 'services' ) ); ?>"><i class="<?php echo esc_attr( $bpl_o[0] ); ?>" aria-hidden="true"></i> <?php echo esc_html( $bpl_o[1] ); ?></a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
