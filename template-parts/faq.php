<?php
/**
 * FAQ accordion.
 *
 * @package bplive
 *
 * @var array $args { items (array of [question, answer]) }
 */

$bpl_faqs = ! empty( $args['items'] ) ? $args['items'] : bpl_faqs();
?>
<section class="section" id="faq">
	<div class="container">
		<div class="faq-wrap">
			<div class="section-head left" style="margin-bottom:0">
				<span class="eyebrow" data-reveal><?php esc_html_e( 'FAQ', 'bplive' ); ?></span>
				<h2 class="h2" data-reveal style="--d:.08s">Frequently Asked <span class="text-grad">Questions</span></h2>
				<p class="lead" data-reveal style="--d:.16s"><?php esc_html_e( 'Still have a question? Book a call and ask us directly.', 'bplive' ); ?></p>
				<a class="btn btn-ghost" data-reveal style="--d:.24s" href="<?php echo esc_url( bpl_booking_url() ); ?>"><?php esc_html_e( 'Ask on a call', 'bplive' ); ?> <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
			</div>
			<div class="faq-list">
				<?php foreach ( $bpl_faqs as $bpl_i => $bpl_f ) : ?>
					<div class="faq-item<?php echo 0 === $bpl_i ? ' is-open' : ''; ?>" data-reveal style="--d:<?php echo esc_attr( $bpl_i * 0.06 ); ?>s">
						<button class="faq-q" type="button" aria-expanded="<?php echo 0 === $bpl_i ? 'true' : 'false'; ?>" aria-controls="faq-<?php echo (int) $bpl_i; ?>">
							<span><?php echo esc_html( $bpl_f[0] ); ?></span><span class="faq-icon" aria-hidden="true"></span>
						</button>
						<div class="faq-a" id="faq-<?php echo (int) $bpl_i; ?>" role="region"><div><p><?php echo esc_html( $bpl_f[1] ); ?></p></div></div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>
