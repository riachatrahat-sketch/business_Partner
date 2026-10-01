<?php
/**
 * Image card for Projects & Clients.
 *
 * @package bplive
 *
 * @var array $args { card: array, i: int }
 */

$bpl_c = isset( $args['card'] ) ? $args['card'] : array();
if ( ! $bpl_c ) {
	return;
}
$bpl_i    = isset( $args['i'] ) ? (int) $args['i'] : 0;
$bpl_link = ! empty( $bpl_c['link'] ) && 'https://' !== $bpl_c['link'] ? $bpl_c['link'] : '';
?>
<article class="item-card" data-search-item data-reveal style="--d:<?php echo esc_attr( ( $bpl_i % 3 ) * 0.08 ); ?>s">
	<div class="item-thumb">
		<?php if ( ! empty( $bpl_c['image'] ) ) : ?>
			<img src="<?php echo esc_url( $bpl_c['image'] ); ?>" alt="<?php echo esc_attr( $bpl_c['title'] ); ?>" loading="lazy">
		<?php else : ?>
			<div class="thumb-placeholder"><i class="fas fa-briefcase" aria-hidden="true"></i></div>
		<?php endif; ?>
		<?php if ( ! empty( $bpl_c['badge'] ) ) : ?>
			<span class="item-badge"><?php echo esc_html( $bpl_c['badge'] ); ?></span>
		<?php endif; ?>
		<?php if ( ! empty( $bpl_c['year'] ) ) : ?>
			<span class="item-year"><?php echo esc_html( $bpl_c['year'] ); ?></span>
		<?php endif; ?>
	</div>
	<div class="item-body">
		<div class="item-top">
			<h3 class="item-title"><?php echo esc_html( $bpl_c['title'] ); ?></h3>
			<?php if ( ! empty( $bpl_c['country'] ) ) : ?>
				<span class="item-country"><i class="fas fa-location-dot" aria-hidden="true"></i><?php echo esc_html( $bpl_c['country'] ); ?></span>
			<?php endif; ?>
		</div>
		<?php if ( ! empty( $bpl_c['desc'] ) ) : ?>
			<p class="item-desc"><?php echo esc_html( $bpl_c['desc'] ); ?></p>
		<?php endif; ?>
		<?php if ( ! empty( $bpl_c['tags'] ) ) : ?>
			<div class="chips">
				<?php foreach ( $bpl_c['tags'] as $bpl_tag ) : ?>
					<span class="chip"><?php echo esc_html( $bpl_tag ); ?></span>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
		<?php if ( $bpl_link ) : ?>
			<a class="item-link" href="<?php echo esc_url( $bpl_link ); ?>" target="_blank" rel="noopener noreferrer">Visit <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
		<?php endif; ?>
	</div>
</article>
