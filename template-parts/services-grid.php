<?php
/**
 * Team roles grid.
 *
 * @package bplive
 *
 * @var array $args { title, lead, white (bool) }
 */

$bpl_a = wp_parse_args(
	isset( $args ) ? $args : array(),
	array(
		'eyebrow' => 'What your team does',
		'title'   => 'One Team. <span class="text-grad">Everything You Need.</span>',
		'lead'    => 'Hire one role or mix several in one plan. You decide what they work on each week.',
		'white'   => false,
	)
);
?>
<section class="section<?php echo $bpl_a['white'] ? ' section-white' : ''; ?>" id="services">
	<div class="container">
		<div class="section-head">
			<span class="eyebrow" data-reveal><?php echo esc_html( $bpl_a['eyebrow'] ); ?></span>
			<h2 class="h2" data-reveal style="--d:.08s"><?php echo wp_kses( $bpl_a['title'], array( 'span' => array( 'class' => array() ) ) ); ?></h2>
			<p class="lead" data-reveal style="--d:.16s"><?php echo esc_html( $bpl_a['lead'] ); ?></p>
		</div>
		<div class="grid grid-3 roles-grid">
			<?php foreach ( bpl_team_roles() as $bpl_i => $bpl_r ) : ?>
				<article class="card card-hover role-card<?php echo ! empty( $bpl_r['bonus'] ) ? ' is-bonus' : ''; ?>" data-reveal style="--d:<?php echo esc_attr( ( $bpl_i % 3 ) * 0.08 ); ?>s">
					<div class="role-head">
						<span class="icon-tile"><i class="<?php echo esc_attr( $bpl_r['icon'] ); ?>" aria-hidden="true"></i></span>
						<?php if ( ! empty( $bpl_r['bonus'] ) ) : ?>
							<span class="bonus-pill"><?php esc_html_e( 'Free bonus', 'bplive' ); ?></span>
						<?php endif; ?>
					</div>
					<h3 class="h3"><?php echo esc_html( $bpl_r['title'] ); ?></h3>
					<p><?php echo esc_html( $bpl_r['desc'] ); ?></p>
					<div class="chips">
						<?php foreach ( $bpl_r['tags'] as $bpl_tag ) : ?>
							<span class="chip"><?php echo esc_html( $bpl_tag ); ?></span>
						<?php endforeach; ?>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
