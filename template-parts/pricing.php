<?php
/**
 * Pricing. With 'tabs' => true it shows a switch between monthly team plans and one-time projects.
 *
 * @package bplive
 *
 * @var array $args { head (bool), white (bool), tabs (bool), panel (bool), tip (string), note (bool) }
 */

$bpl_head  = ! isset( $args['head'] ) || $args['head'];
$bpl_white = ! empty( $args['white'] );
$bpl_tabs  = ! empty( $args['tabs'] );
$bpl_panel = ! empty( $args['panel'] );
$bpl_tip   = ! empty( $args['tip'] ) ? $args['tip'] : '';
$bpl_note  = ! isset( $args['note'] ) || $args['note'];
?>
<section class="section<?php echo $bpl_white ? ' section-white' : ''; ?><?php echo $bpl_panel ? ' section-panel' : ''; ?>" id="pricing">
	<div class="glow glow-soft pricing-glow" aria-hidden="true"></div>
	<div class="container" style="position:relative;z-index:1">
		<?php if ( $bpl_head ) : ?>
			<div class="section-head">
				<span class="eyebrow" data-reveal><?php esc_html_e( 'Pricing', 'bplive' ); ?></span>
				<h2 class="h2" data-reveal style="--d:.08s">Simple Pricing. <span class="text-grad">Real Hours of Work.</span></h2>
				<p class="lead" data-reveal style="--d:.16s"><?php esc_html_e( 'You pay for hours of a trained, managed employee. Pick the role, and we handle the hiring, training and quality.', 'bplive' ); ?></p>
			</div>
		<?php endif; ?>

		<?php if ( ! $bpl_tip ) : ?>
			<?php $bpl_p0 = bpl_plans()[0]; ?>
			<div class="price-math" data-reveal style="--d:.2s" aria-label="<?php esc_attr_e( 'What the Starter plan buys', 'bplive' ); ?>">
				<div><strong><?php echo esc_html( $bpl_p0['price'] ); ?></strong><span><?php esc_html_e( 'a month', 'bplive' ); ?></span></div>
				<i class="fas fa-equals" aria-hidden="true"></i>
				<div><strong><?php echo esc_html( $bpl_p0['hours'] ); ?>h</strong><span><?php esc_html_e( 'every weekday', 'bplive' ); ?></span></div>
				<i class="fas fa-equals" aria-hidden="true"></i>
				<div><strong>~<?php echo esc_html( bpl_monthly_hours( $bpl_p0['hours'] ) ); ?>h</strong><span><?php esc_html_e( 'of work a month', 'bplive' ); ?></span></div>
				<i class="fas fa-plus" aria-hidden="true"></i>
				<div><strong><?php esc_html_e( 'PM', 'bplive' ); ?></strong><span><?php esc_html_e( 'and a weekly report', 'bplive' ); ?></span></div>
			</div>
		<?php endif; ?>

		<?php if ( $bpl_tip ) : ?>
			<p class="plan-tip" data-reveal style="--d:.2s"><i class="fas fa-lightbulb" aria-hidden="true"></i> <?php echo esc_html( $bpl_tip ); ?></p>
		<?php endif; ?>

		<?php if ( $bpl_tabs ) : ?>
			<div class="price-tabs-wrap" data-reveal style="--d:.2s">
			<div class="price-tabs" role="tablist">
				<span class="price-tabs-pill" aria-hidden="true"></span>
				<button type="button" role="tab" id="tab-team" aria-controls="panel-team" aria-selected="true" class="is-active"><i class="fas fa-user-plus" aria-hidden="true"></i> <?php esc_html_e( 'Hire an employee', 'bplive' ); ?></button>
				<button type="button" role="tab" id="tab-project" aria-controls="panel-project" aria-selected="false" tabindex="-1"><i class="fas fa-rocket" aria-hidden="true"></i> <?php esc_html_e( 'One-time project', 'bplive' ); ?></button>
			</div>
			</div>
		<?php endif; ?>

		<div class="price-panel" id="panel-team" role="tabpanel" aria-labelledby="tab-team">
			<div class="plans">
				<?php foreach ( bpl_plans() as $bpl_i => $bpl_p ) : ?>
					<article class="plan<?php echo $bpl_p['featured'] ? ' is-featured' : ''; ?>" data-reveal style="--d:<?php echo esc_attr( $bpl_i * 0.1 ); ?>s">
						<?php if ( $bpl_p['featured'] ) : ?>
							<span class="plan-badge"><?php esc_html_e( 'Best value', 'bplive' ); ?></span>
						<?php endif; ?>
						<div class="plan-head">
							<span class="plan-icon"><i class="fas fa-briefcase" aria-hidden="true"></i></span>
							<h3 class="plan-name"><?php echo esc_html( $bpl_p['name'] ); ?></h3>
						</div>
						<p class="plan-desc"><?php echo esc_html( $bpl_p['desc'] ); ?></p>
						<div class="plan-price"><strong><?php echo esc_html( $bpl_p['price'] ); ?></strong><span>/<?php esc_html_e( 'month', 'bplive' ); ?></span></div>
						<p class="plan-month">
							<?php
							/* translators: %s: hours per month */
							printf( esc_html__( 'About %s hours of work a month', 'bplive' ), '<b>' . esc_html( bpl_monthly_hours( $bpl_p['hours'] ) ) . '</b>' );
							?>
						</p>
						<div class="plan-meta">
							<span><i class="fas fa-user-check" aria-hidden="true"></i> <?php esc_html_e( 'Any role', 'bplive' ); ?></span>
							<span><i class="far fa-clock" aria-hidden="true"></i> <?php echo esc_html( $bpl_p['hours'] ); ?>h/<?php esc_html_e( 'day', 'bplive' ); ?></span>
							<span><i class="far fa-calendar" aria-hidden="true"></i> <?php esc_html_e( 'Mon–Fri', 'bplive' ); ?></span>
						</div>
						<ul class="check-list">
							<?php foreach ( bpl_plan_includes() as $bpl_inc ) : ?>
								<li><?php echo esc_html( $bpl_inc ); ?></li>
							<?php endforeach; ?>
						</ul>
						<a class="btn <?php echo $bpl_p['featured'] ? 'btn-accent' : ''; ?> btn-block" href="<?php echo esc_url( bpl_booking_url() ); ?>"><?php esc_html_e( 'Get started', 'bplive' ); ?> <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
					</article>
				<?php endforeach; ?>
			</div>

			<?php if ( ! $bpl_tabs && $bpl_note ) : ?>
				<div class="plans-note" data-reveal>
					<div>
						<strong><?php esc_html_e( 'Need a one-time project instead?', 'bplive' ); ?></strong>
						<span><?php echo esc_html( sprintf( 'Websites from %1$s · Apps from %2$s · Custom software from %3$s', bpl_opt( 'price_web' ), bpl_opt( 'price_app' ), bpl_opt( 'price_software' ) ) ); ?></span>
					</div>
					<a class="btn btn-ghost btn-sm" href="<?php echo esc_url( bpl_page_url( 'start-a-project' ) ); ?>"><?php esc_html_e( 'Start a project', 'bplive' ); ?> <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
				</div>
			<?php endif; ?>
		</div>

		<?php if ( $bpl_tabs ) : ?>
			<div class="price-panel" id="panel-project" role="tabpanel" aria-labelledby="tab-project" hidden>
				<div class="plans">
					<?php foreach ( bpl_project_types() as $bpl_i => $bpl_p ) : ?>
						<article class="plan<?php echo 1 === $bpl_i ? ' is-featured' : ''; ?>">
							<div class="plan-head">
								<span class="plan-icon"><i class="<?php echo esc_attr( $bpl_p['icon'] ); ?>" aria-hidden="true"></i></span>
								<h3 class="plan-name"><?php echo esc_html( $bpl_p['title'] ); ?></h3>
							</div>
							<p class="plan-desc"><?php echo esc_html( $bpl_p['desc'] ); ?></p>
							<div class="plan-price"><span><?php esc_html_e( 'From', 'bplive' ); ?></span><strong><?php echo esc_html( $bpl_p['price'] ); ?></strong></div>
							<ul class="check-list">
								<?php foreach ( $bpl_p['features'] as $bpl_f ) : ?>
									<li><?php echo esc_html( $bpl_f ); ?></li>
								<?php endforeach; ?>
								<li><?php esc_html_e( 'Clear quote before we start', 'bplive' ); ?></li>
							</ul>
							<a class="btn <?php echo 1 === $bpl_i ? 'btn-accent' : ''; ?> btn-block" href="<?php echo esc_url( bpl_booking_url() ); ?>"><?php esc_html_e( 'Get a quote', 'bplive' ); ?> <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		<?php endif; ?>
	</div>
</section>
