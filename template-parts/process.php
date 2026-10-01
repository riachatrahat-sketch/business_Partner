<?php
/**
 * 4-step process with an animated connecting line.
 *
 * @package bplive
 */

$bpl_cls = ! empty( $args['panel'] ) ? 'section section-panel' : 'section section-white';

// Inline icons (no icon font needed, so they always show).
$bpl_svg = array(
	'<path d="M21 11.5a8.5 8.5 0 0 1-12.4 7.6L3.5 20.5l1.4-4.8A8.5 8.5 0 1 1 21 11.5z"/><path d="M8.5 11.5h.01M12 11.5h.01M15.5 11.5h.01"/>',
	'<path d="M14 3H6.5A2.5 2.5 0 0 0 4 5.5v13A2.5 2.5 0 0 0 6.5 21h11a2.5 2.5 0 0 0 2.5-2.5V9z"/><path d="M14 3v6h6"/><path d="M8.5 15l2.2 2.2L15.5 12.5"/>',
	'<path d="M10 6.5h10M10 12h10M10 17.5h10"/><path d="M3.5 6.5l1.5 1.5 2.5-2.5M3.5 12l1.5 1.5 2.5-2.5M3.5 17.5l1.5 1.5 2.5-2.5"/>',
	'<path d="M3.5 3.5v17h17"/><path d="M7.5 15l4-4.5 3 3 5.5-6.5"/><path d="M16 7h4v4"/>',
);
?>
<section class="<?php echo esc_attr( $bpl_cls ); ?>" id="process">
	<div class="container">
		<div class="section-head">
			<span class="eyebrow" data-reveal><?php esc_html_e( 'Our process', 'bplive' ); ?></span>
			<h2 class="h2" data-reveal style="--d:.08s">Here Is How <span class="text-grad">Simple It Is</span></h2>
			<p class="lead" data-reveal style="--d:.16s"><?php esc_html_e( 'Managing a team can be overwhelming, so we made the simplest process possible.', 'bplive' ); ?></p>
		</div>
		<div class="process" data-process>
			<div class="process-line" aria-hidden="true"><span></span><i class="process-runner"></i></div>
			<?php foreach ( bpl_process_steps() as $bpl_i => $bpl_s ) : ?>
				<article class="process-step" data-reveal style="--s:<?php echo (int) $bpl_i; ?>;--d:<?php echo esc_attr( $bpl_i * 0.12 ); ?>s">
					<div class="process-dot">
						<span class="process-ring" aria-hidden="true"></span>
						<svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><?php echo $bpl_svg[ $bpl_i % count( $bpl_svg ) ]; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed SVG above. ?></svg>
					</div>
					<div class="process-card">
						<span class="process-bg-num" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $bpl_i + 1 ) ); ?></span>
						<span class="process-num"><?php echo esc_html( sprintf( 'Step %02d', $bpl_i + 1 ) ); ?></span>
						<h3 class="h3"><?php echo esc_html( $bpl_s['title'] ); ?></h3>
						<p><?php echo esc_html( $bpl_s['desc'] ); ?></p>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
