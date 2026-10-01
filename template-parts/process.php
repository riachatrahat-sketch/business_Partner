<?php
/**
 * 4-step process with an animated connecting line.
 *
 * @package bplive
 */

$bpl_cls = ! empty( $args['panel'] ) ? 'section section-panel' : 'section section-white';
?>
<section class="<?php echo esc_attr( $bpl_cls ); ?>" id="process">
	<div class="container">
		<div class="section-head">
			<span class="eyebrow" data-reveal><?php esc_html_e( 'Our process', 'bplive' ); ?></span>
			<h2 class="h2" data-reveal style="--d:.08s">Here Is How <span class="text-grad">Simple It Is</span></h2>
			<p class="lead" data-reveal style="--d:.16s"><?php esc_html_e( 'Managing a team can be overwhelming, so we made the simplest process possible.', 'bplive' ); ?></p>
		</div>
		<div class="process" data-process>
			<div class="process-line" aria-hidden="true"><span></span></div>
			<?php foreach ( bpl_process_steps() as $bpl_i => $bpl_s ) : ?>
				<article class="process-step" data-reveal style="--d:<?php echo esc_attr( $bpl_i * 0.12 ); ?>s">
					<div class="process-dot"><i class="<?php echo esc_attr( $bpl_s['icon'] ); ?>" aria-hidden="true"></i></div>
					<div class="process-card">
						<span class="process-num"><?php echo esc_html( sprintf( '%02d', $bpl_i + 1 ) ); ?></span>
						<h3 class="h3"><?php echo esc_html( $bpl_s['title'] ); ?></h3>
						<p><?php echo esc_html( $bpl_s['desc'] ); ?></p>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
