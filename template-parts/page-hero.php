<?php
/**
 * Inner page hero.
 *
 * @package bplive
 *
 * @var array $args { eyebrow, title (may contain <span class="text-grad">), lead, actions (bool) }
 */

$bpl_a = wp_parse_args(
	$args,
	array(
		'eyebrow' => '',
		'title'   => '',
		'lead'    => '',
		'actions' => true,
	)
);
?>
<section class="page-hero">
	<div class="glow glow-arc" aria-hidden="true"></div>
	<div class="grid-bg" aria-hidden="true"></div>
	<div class="container page-hero-inner">
		<?php if ( $bpl_a['eyebrow'] ) : ?>
			<span class="eyebrow" data-reveal><?php echo esc_html( $bpl_a['eyebrow'] ); ?></span>
		<?php endif; ?>
		<h1 class="display" data-reveal style="--d:.08s"><?php echo wp_kses( $bpl_a['title'], array( 'span' => array( 'class' => array() ), 'br' => array() ) ); ?></h1>
		<?php if ( $bpl_a['lead'] ) : ?>
			<p class="lead" data-reveal style="--d:.16s"><?php echo esc_html( $bpl_a['lead'] ); ?></p>
		<?php endif; ?>
		<?php if ( $bpl_a['actions'] ) : ?>
			<div class="page-hero-actions" data-reveal style="--d:.24s">
				<a class="btn btn-accent" href="<?php echo esc_url( bpl_booking_url() ); ?>"><?php esc_html_e( 'Book a free call', 'bplive' ); ?> <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
				<a class="btn btn-ghost" href="<?php echo esc_url( bpl_page_url( 'hire-us' ) ); ?>"><?php esc_html_e( 'See pricing', 'bplive' ); ?></a>
			</div>
		<?php endif; ?>
		<?php if ( ! empty( $args['after'] ) && is_callable( $args['after'] ) ) { call_user_func( $args['after'] ); } ?>
	</div>
</section>
