<?php
/**
 * Industry landing page body (content comes from inc/industries.php).
 *
 * @package bplive
 *
 * @var array $args { key }
 */

$bpl_all = bpl_industries();
$bpl_key = isset( $args['key'] ) ? $args['key'] : '';
if ( ! isset( $bpl_all[ $bpl_key ] ) ) {
	return;
}
$bpl_ind    = $bpl_all[ $bpl_key ];
$bpl_fixes  = bpl_industry_fixes();
$bpl_fix    = isset( $bpl_fixes[ $bpl_key ] ) ? $bpl_fixes[ $bpl_key ] : array();
$bpl_kses   = array( 'span' => array( 'class' => array() ), 'br' => array() );
$bpl_prices = array(
	'web'      => bpl_opt( 'price_web' ),
	'app'      => bpl_opt( 'price_app' ),
	'software' => bpl_opt( 'price_software' ),
);

get_template_part(
	'template-parts/page-hero',
	null,
	array(
		'eyebrow' => $bpl_ind['eyebrow'],
		'title'   => $bpl_ind['title'],
		'lead'    => $bpl_ind['lead'],
		'actions' => true,
		'after'   => function () use ( $bpl_ind ) {
			?>
			<ul class="ind-chips" data-reveal style="--d:.32s" aria-label="<?php esc_attr_e( 'Who this is for', 'bplive' ); ?>">
				<?php foreach ( $bpl_ind['chips'] as $bpl_c ) : ?>
					<li><?php echo esc_html( $bpl_c ); ?></li>
				<?php endforeach; ?>
			</ul>
			<?php
		},
	)
);
?>

<section class="section ind-pains-section">
	<div class="container">
		<div class="section-head">
			<span class="eyebrow" data-reveal><?php esc_html_e( 'Your needs, covered', 'bplive' ); ?></span>
			<h2 class="h2" data-reveal style="--d:.08s">Your Problem. <span class="text-grad">Who Fixes It.</span></h2>
		</div>
		<div class="ind-pains">
			<?php foreach ( $bpl_ind['pains'] as $bpl_i => $bpl_p ) : ?>
				<article class="ind-pain" data-reveal style="--d:<?php echo esc_attr( $bpl_i * 0.08 ); ?>s">
					<span class="ind-pain-icon"><i class="<?php echo esc_attr( $bpl_p[0] ); ?>" aria-hidden="true"></i></span>
					<h3><?php echo esc_html( $bpl_p[1] ); ?></h3>
					<p><?php echo esc_html( $bpl_p[2] ); ?></p>
					<?php if ( ! empty( $bpl_fix[ $bpl_i ] ) ) : ?>
						<div class="ind-fixed">
							<span class="ind-fixed-label"><i class="fas fa-arrow-down" aria-hidden="true"></i> <?php esc_html_e( 'Fixed by your', 'bplive' ); ?></span>
							<span class="ind-fixed-role"><i class="<?php echo esc_attr( $bpl_fix[ $bpl_i ][0] ); ?>" aria-hidden="true"></i> <?php echo esc_html( $bpl_fix[ $bpl_i ][1] ); ?></span>
							<p><?php echo esc_html( $bpl_fix[ $bpl_i ][2] ); ?></p>
						</div>
					<?php endif; ?>
				</article>
			<?php endforeach; ?>
		</div>
		<p class="ind-fix" data-reveal><?php esc_html_e( 'You hire the role. We hire, train and manage the person.', 'bplive' ); ?></p>
	</div>
</section>

<section class="section section-panel" id="team">
	<div class="container">
		<div class="split-head">
			<div>
				<span class="eyebrow" data-reveal><?php esc_html_e( 'Roles you can hire', 'bplive' ); ?></span>
				<h2 class="h2" data-reveal style="--d:.08s"><?php echo wp_kses( $bpl_ind['roles_head'], $bpl_kses ); ?></h2>
			</div>
			<div class="split-side" data-reveal style="--d:.16s">
				<p class="lead">
					<?php
					esc_html_e( 'Hire one of these roles or mix them in one plan. Each one is trained and managed by us, with a project manager on top.', 'bplive' );
					?>
				</p>
			</div>
		</div>
		<div class="ind-roles">
			<?php foreach ( $bpl_ind['roles'] as $bpl_i => $bpl_r ) : ?>
				<article class="ind-role" data-reveal style="--d:<?php echo esc_attr( ( $bpl_i % 4 ) * 0.06 ); ?>s">
					<div class="ind-role-head">
						<span class="icon-tile"><i class="<?php echo esc_attr( $bpl_r[0] ); ?>" aria-hidden="true"></i></span>
						<h3><?php echo esc_html( $bpl_r[1] ); ?></h3>
					</div>
					<ul class="check-list">
						<?php foreach ( $bpl_r[2] as $bpl_t ) : ?>
							<li><?php echo esc_html( $bpl_t ); ?></li>
						<?php endforeach; ?>
					</ul>
				</article>
			<?php endforeach; ?>
			<article class="ind-role ind-role-pm" data-reveal>
				<div class="ind-role-head">
					<span class="icon-tile"><i class="fas fa-user-tie" aria-hidden="true"></i></span>
					<h3><?php esc_html_e( 'Plus a Project Manager, free', 'bplive' ); ?></h3>
				</div>
				<p><?php esc_html_e( 'One person to talk to. They plan the work, check the quality and send you a report every Friday. You talk on Slack and track tasks in ClickUp.', 'bplive' ); ?></p>
			</article>
		</div>
	</div>
</section>

<section class="section" id="week">
	<div class="container">
		<div class="section-head">
			<span class="eyebrow" data-reveal><?php esc_html_e( 'Example', 'bplive' ); ?></span>
			<h2 class="h2" data-reveal style="--d:.08s">A Week With <span class="text-grad">Your Team</span></h2>
			<p class="lead" data-reveal style="--d:.16s"><?php esc_html_e( 'You decide the tasks. This is what a normal week can look like.', 'bplive' ); ?></p>
		</div>
		<ol class="ind-week">
			<?php foreach ( $bpl_ind['week'] as $bpl_i => $bpl_w ) : ?>
				<li class="ind-day" data-reveal style="--d:<?php echo esc_attr( $bpl_i * 0.08 ); ?>s">
					<span class="ind-day-name"><?php echo esc_html( $bpl_w[0] ); ?></span>
					<h3><?php echo esc_html( $bpl_w[1] ); ?></h3>
					<p><?php echo esc_html( $bpl_w[2] ); ?></p>
				</li>
			<?php endforeach; ?>
		</ol>
		<?php if ( ! empty( $bpl_ind['note'] ) ) : ?>
			<div class="ind-note" data-reveal>
				<span class="ind-note-icon"><i class="<?php echo esc_attr( $bpl_ind['note']['icon'] ); ?>" aria-hidden="true"></i></span>
				<div>
					<h3><?php echo esc_html( $bpl_ind['note']['title'] ); ?></h3>
					<p><?php echo esc_html( $bpl_ind['note']['text'] ); ?></p>
				</div>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php
get_template_part(
	'template-parts/pricing',
	null,
	array(
		'tabs'  => false,
		'panel' => true,
		'tip'   => $bpl_ind['plan_tip'],
		'note'  => false,
	)
);
?>

<section class="section" id="build">
	<div class="container">
		<div class="split-head">
			<div>
				<span class="eyebrow" data-reveal><?php esc_html_e( 'One-time projects', 'bplive' ); ?></span>
				<h2 class="h2" data-reveal style="--d:.08s">Need Something <span class="text-grad">Built?</span></h2>
			</div>
			<div class="split-side" data-reveal style="--d:.16s">
				<p class="lead"><?php esc_html_e( 'Pay once, own it forever. You get a clear quote before we start.', 'bplive' ); ?></p>
				<a class="text-link" href="<?php echo esc_url( bpl_page_url( 'start-a-project' ) ); ?>"><?php esc_html_e( 'Start a project', 'bplive' ); ?> <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
			</div>
		</div>
		<div class="ind-builds">
			<?php foreach ( $bpl_ind['projects'] as $bpl_i => $bpl_b ) : ?>
				<a class="ind-build" href="<?php echo esc_url( bpl_booking_url() ); ?>" data-reveal style="--d:<?php echo esc_attr( $bpl_i * 0.08 ); ?>s">
					<span class="icon-tile"><i class="<?php echo esc_attr( $bpl_b[0] ); ?>" aria-hidden="true"></i></span>
					<h3><?php echo esc_html( $bpl_b[2] ); ?></h3>
					<p><?php echo esc_html( $bpl_b[3] ); ?></p>
					<span class="ind-build-price"><small><?php esc_html_e( 'From', 'bplive' ); ?></small> <?php echo esc_html( $bpl_prices[ $bpl_b[1] ] ); ?> <i class="fas fa-arrow-right" aria-hidden="true"></i></span>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php
get_template_part( 'template-parts/faq', null, array( 'items' => $bpl_ind['faqs'] ) );

// Links to the other industry pages.
$bpl_others = array();
foreach ( $bpl_all as $bpl_k => $bpl_o ) {
	if ( $bpl_k !== $bpl_key && get_page_by_path( $bpl_o['slug'] ) ) {
		$bpl_others[] = $bpl_o;
	}
}
if ( $bpl_others ) :
	?>
	<nav class="ind-others container" aria-label="<?php esc_attr_e( 'Other industries', 'bplive' ); ?>">
		<span><?php esc_html_e( 'We also work with', 'bplive' ); ?></span>
		<?php foreach ( $bpl_others as $bpl_o ) : ?>
			<a href="<?php echo esc_url( bpl_page_url( $bpl_o['slug'] ) ); ?>"><i class="<?php echo esc_attr( $bpl_o['icon'] ); ?>" aria-hidden="true"></i> <?php echo esc_html( $bpl_o['name'] ); ?></a>
		<?php endforeach; ?>
	</nav>
	<?php
endif;

get_template_part(
	'template-parts/cta-band',
	null,
	array(
		'title' => 'Let’s Plan <span class="text-grad">Your Team</span>',
		'lead'  => 'Book a free 30-minute call. We will look at your business and show you exactly what your team would do in the first month.',
	)
);
