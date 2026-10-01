<?php
/**
 * Search input used by the live-search pages.
 *
 * @package bplive
 *
 * @var array $args { placeholder: string, label: string }
 */

$bpl_placeholder = isset( $args['placeholder'] ) ? $args['placeholder'] : __( 'Search...', 'bplive' );
?>
<div class="search-wrapper">
	<svg class="search-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
		<circle cx="11" cy="11" r="8"></circle>
		<line x1="21" y1="21" x2="16.65" y2="16.65"></line>
	</svg>
	<label class="screen-reader-text" for="bp-live-search"><?php echo esc_html( $bpl_placeholder ); ?></label>
	<input type="search" id="bp-live-search" class="search-input" placeholder="<?php echo esc_attr( $bpl_placeholder ); ?>" autocomplete="off">
</div>
