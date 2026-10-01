<?php
/**
 * Services as a bento grid (Home).
 *
 * @package bplive
 */

$bpl_roles = bpl_team_roles();
$bpl_by    = array();
foreach ( $bpl_roles as $bpl_r ) {
	$bpl_by[ $bpl_r['title'] ] = $bpl_r;
}

/**
 * Print one bento tile.
 *
 * @param array  $r     Role.
 * @param string $class Extra classes.
 * @param string $extra Extra HTML (visual).
 * @param float  $d     Reveal delay.
 */
$bpl_tile = function ( $r, $class, $extra, $d ) {
	?>
	<article class="bento-tile <?php echo esc_attr( $class ); ?>" data-reveal style="--d:<?php echo esc_attr( $d ); ?>s">
		<div class="bento-copy">
			<div class="bento-head">
				<span class="icon-tile"><i class="<?php echo esc_attr( $r['icon'] ); ?>" aria-hidden="true"></i></span>
				<?php if ( ! empty( $r['bonus'] ) ) : ?>
					<span class="bonus-pill"><?php esc_html_e( 'Free bonus', 'bplive' ); ?></span>
				<?php endif; ?>
			</div>
			<h3><?php echo esc_html( $r['title'] ); ?></h3>
			<p><?php echo esc_html( $r['desc'] ); ?></p>
			<div class="chips">
				<?php foreach ( $r['tags'] as $bpl_tag ) : ?>
					<span class="chip"><?php echo esc_html( $bpl_tag ); ?></span>
				<?php endforeach; ?>
			</div>
		</div>
		<?php echo $extra; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static markup below. ?>
	</article>
	<?php
};

$bpl_flow = '<div class="bento-visual viz-flow" aria-hidden="true">
	<div class="flow-node"><i class="fas fa-bullhorn"></i><span>Ad click</span></div>
	<div class="flow-line"><em></em></div>
	<div class="flow-node"><i class="fas fa-file-lines"></i><span>Form</span></div>
	<div class="flow-line"><em></em></div>
	<div class="flow-node is-hot"><i class="fas fa-comment-sms"></i><span>Auto SMS</span></div>
	<div class="flow-line"><em></em></div>
	<div class="flow-node"><i class="fas fa-calendar-check"></i><span>Booked</span></div>
</div>';

$bpl_chat = '<div class="bento-visual viz-chat" aria-hidden="true">
	<div class="bubble out">Hi Sarah, thanks for your enquiry! Are you free for a quick call Thursday?</div>
	<div class="bubble in">Yes, 3pm works for me.</div>
	<div class="bubble out ok"><i class="fas fa-circle-check"></i> Booked: Thu, 3:00 PM</div>
</div>';

$bpl_bars = '<div class="bento-visual viz-bars" aria-hidden="true">
	<div class="viz-bars-head"><small>ROAS</small><b>4.2x</b></div>
	<div class="viz-bars-row"><span style="--h:35%"></span><span style="--h:48%"></span><span style="--h:42%"></span><span style="--h:66%"></span><span style="--h:58%"></span><span style="--h:82%"></span></div>
</div>';

$bpl_report = '<div class="bento-visual viz-report" aria-hidden="true">
	<div class="report-card">
		<div class="report-top"><span class="pm-avatar">PM</span><div><b>Weekly report</b><small>Sent every Friday</small></div></div>
		<ul>
			<li><span>Leads</span><b>+38</b></li>
			<li><span>Calls booked</span><b>21</b></li>
			<li><span>Posts published</span><b>12</b></li>
		</ul>
	</div>
</div>';
?>
<section class="section" id="services">
	<div class="container">
		<div class="split-head">
			<div>
				<span class="eyebrow" data-reveal><?php esc_html_e( 'All roles', 'bplive' ); ?></span>
				<h2 class="h2" data-reveal style="--d:.08s">Every Role <span class="text-grad">You Can Hire</span></h2>
			</div>
			<div class="split-side" data-reveal style="--d:.16s">
				<p class="lead"><?php esc_html_e( 'Hire one role or mix several in one plan. You decide what they work on each week, and your project manager makes sure it gets done.', 'bplive' ); ?></p>
				<a class="text-link" href="<?php echo esc_url( bpl_page_url( 'services' ) ); ?>"><?php esc_html_e( 'All services', 'bplive' ); ?> <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
			</div>
		</div>

		<div class="bento">
			<?php
			$bpl_tile( $bpl_by['CRM & Web Development'], 'span-2 has-visual', $bpl_flow, 0 );
			$bpl_tile( $bpl_by['Media Buying'], 'span-2 has-visual', $bpl_bars, 0.08 );
			$bpl_tile( $bpl_by['Appointment Setting'], 'span-2 has-visual', $bpl_chat, 0 );
			$bpl_tile( $bpl_by['Sales Closing'], '', '', 0.08 );
			$bpl_tile( $bpl_by['Video Editing'], '', '', 0.16 );
			$bpl_tile( $bpl_by['SEO'], '', '', 0 );
			$bpl_tile( $bpl_by['Social Media Management'], '', '', 0.08 );
			$bpl_tile( $bpl_by['Graphic Design'], '', '', 0.16 );
			$bpl_tile( $bpl_by['Data Entry & Admin'], '', '', 0.24 );
			$bpl_tile( $bpl_by['Project Manager'], 'span-4 is-dark has-visual', $bpl_report, 0 );
			?>
		</div>
	</div>
</section>
