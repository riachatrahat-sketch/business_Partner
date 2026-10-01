<?php
/**
 * Who we help.
 *
 * @package bplive
 *
 * @var array $args { panel (bool) }
 */

$bpl_cls = ! empty( $args['panel'] ) ? 'section section-panel' : 'section';
?>
<section class="<?php echo esc_attr( $bpl_cls ); ?>" id="who-we-help">
	<div class="container">
		<div class="split-head">
			<div>
				<span class="eyebrow" data-reveal><?php esc_html_e( 'Who we help', 'bplive' ); ?></span>
				<h2 class="h2" data-reveal style="--d:.08s">Built for Busy <span class="text-grad">Business Owners</span></h2>
			</div>
			<div class="split-side" data-reveal style="--d:.16s">
				<p class="lead"><?php esc_html_e( 'If leads come in faster than you can answer them, or marketing keeps slipping down your to-do list, we are for you.', 'bplive' ); ?></p>
			</div>
		</div>
		<div class="niche-grid">
			<?php foreach ( bpl_niches() as $bpl_i => $bpl_n ) : ?>
				<?php
				$bpl_url = '';
				if ( ! empty( $bpl_n[3] ) && get_page_by_path( $bpl_n[3] ) ) {
					$bpl_url = bpl_page_url( $bpl_n[3] );
				}
				$bpl_tag = $bpl_url ? 'a' : 'article';
				?>
				<<?php echo esc_html( $bpl_tag ); ?> class="niche<?php echo $bpl_url ? ' is-link' : ''; ?>"<?php echo $bpl_url ? ' href="' . esc_url( $bpl_url ) . '"' : ''; ?> data-reveal style="--d:<?php echo esc_attr( ( $bpl_i % 4 ) * 0.06 ); ?>s">
					<span class="niche-icon"><i class="<?php echo esc_attr( $bpl_n[0] ); ?>" aria-hidden="true"></i></span>
					<div>
						<h3><?php echo esc_html( $bpl_n[1] ); ?><?php if ( $bpl_url ) : ?> <i class="fas fa-arrow-right niche-go" aria-hidden="true"></i><?php endif; ?></h3>
						<p><?php echo esc_html( $bpl_n[2] ); ?></p>
					</div>
				</<?php echo esc_html( $bpl_tag ); ?>>
			<?php endforeach; ?>
		</div>
	</div>
</section>
