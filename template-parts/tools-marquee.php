<?php
/**
 * Tools marquee.
 *
 * @package bplive
 */

$bpl_tools = bpl_tools();
?>
<div class="tools-strip" data-reveal>
	<p class="tools-label"><?php esc_html_e( 'Your team works in the tools you already use', 'bplive' ); ?></p>
	<div class="marquee">
		<div class="marquee-track">
			<?php for ( $bpl_i = 0; $bpl_i < 2; $bpl_i++ ) : ?>
				<?php foreach ( $bpl_tools as $bpl_t ) : ?>
					<span class="marquee-item"<?php echo $bpl_i ? ' aria-hidden="true"' : ''; ?>><i class="<?php echo esc_attr( $bpl_t[0] ); ?>" aria-hidden="true"></i><?php echo esc_html( $bpl_t[1] ); ?></span>
				<?php endforeach; ?>
			<?php endfor; ?>
		</div>
	</div>
</div>
