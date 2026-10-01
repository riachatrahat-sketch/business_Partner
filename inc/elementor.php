<?php
/**
 * Elementor compatibility.
 *
 * Every page keeps its built-in design until you open it in Elementor.
 * As soon as a page is edited with Elementor, the theme shows the Elementor
 * content instead (with the theme header & footer around it).
 *
 * @package bplive
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Is Elementor active?
 *
 * @return bool
 */
function bpl_elementor_active() {
	return did_action( 'elementor/loaded' ) > 0;
}

/**
 * Should the current page be rendered by Elementor?
 * True when the page was built with Elementor, or it is open in the Elementor editor.
 *
 * @param int $id Post ID (defaults to current).
 * @return bool
 */
function bpl_is_elementor_page( $id = 0 ) {
	if ( ! bpl_elementor_active() ) {
		return false;
	}
	$id = $id ? (int) $id : (int) get_queried_object_id();
	if ( ! $id ) {
		return false;
	}
	// Page open inside the Elementor editor.
	if ( isset( $_GET['elementor-preview'] ) && (int) $_GET['elementor-preview'] === $id ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return true;
	}
	return 'builder' === get_post_meta( $id, '_elementor_edit_mode', true );
}

/**
 * Elementor Pro Theme Builder: allow custom header/footer templates.
 *
 * @param object $manager Locations manager.
 */
function bpl_elementor_locations( $manager ) {
	$manager->register_all_core_location();
}
add_action( 'elementor/theme/register_locations', 'bpl_elementor_locations' );

/**
 * One time: make Elementor widgets use the theme's colors & fonts
 * (white text on black) instead of Elementor's default blue/grey.
 */
function bpl_elementor_defaults() {
	if ( get_option( 'bpl_elementor_defaults_done' ) ) {
		return;
	}
	update_option( 'elementor_disable_color_schemes', 'yes' );
	update_option( 'elementor_disable_typography_schemes', 'yes' );
	update_option( 'bpl_elementor_defaults_done', 1 );
}
add_action( 'elementor/init', 'bpl_elementor_defaults' );

/**
 * Admin notice on pages list: explain how Elementor works with this theme (once).
 */
function bpl_elementor_notice() {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || 'edit-page' !== $screen->id || ! bpl_elementor_active() || get_option( 'bpl_elementor_notice_dismissed' ) ) {
		return;
	}
	if ( isset( $_GET['bpl_el_dismiss'] ) && check_admin_referer( 'bpl_el_dismiss' ) ) {
		update_option( 'bpl_elementor_notice_dismissed', 1 );
		return;
	}
	$dismiss = wp_nonce_url( add_query_arg( 'bpl_el_dismiss', 1 ), 'bpl_el_dismiss' );
	?>
	<div class="notice notice-info">
		<p><strong>Elementor + Business Partner Live:</strong> every page shows its built-in design until you click <em>Edit with Elementor</em>. After you edit a page with Elementor, the Elementor content is shown instead (theme header &amp; footer stay). To go back to the built-in design, open the page in Elementor and delete all sections, or use Elementor's revision history.</p>
		<p><a href="<?php echo esc_url( $dismiss ); ?>">Dismiss</a></p>
	</div>
	<?php
}
add_action( 'admin_notices', 'bpl_elementor_notice' );

/**
 * Admin bar: show "Edit with Elementor" on every page, even ones not built with Elementor yet.
 * (Elementor itself only shows it on pages that already use Elementor.)
 *
 * @param WP_Admin_Bar $bar Admin bar.
 */
function bpl_admin_bar_elementor( $bar ) {
	if ( is_admin() || ! bpl_elementor_active() || ! is_singular( 'page' ) ) {
		return;
	}
	$id = (int) get_queried_object_id();
	if ( ! $id || ! current_user_can( 'edit_post', $id ) ) {
		return;
	}
	// Elementor cannot edit the Blog (posts) page.
	if ( (int) get_option( 'page_for_posts' ) === $id ) {
		return;
	}
	// Elementor already added its own button.
	if ( $bar->get_node( 'elementor_edit_page' ) ) {
		return;
	}
	$bar->add_node(
		array(
			'id'    => 'bpl_edit_elementor',
			'title' => '<span class="ab-icon dashicons dashicons-edit" style="top:2px"></span>' . esc_html__( 'Edit with Elementor', 'bplive' ),
			'href'  => admin_url( 'post.php?post=' . $id . '&action=elementor' ),
		)
	);
}
add_action( 'admin_bar_menu', 'bpl_admin_bar_elementor', 999 );

/**
 * If the Home page was built with Elementor, the new theme Home design is hidden.
 * Show a one-click button to switch Home back to the theme design (Elementor data is kept).
 */
function bpl_home_elementor_notice() {
	if ( ! current_user_can( 'edit_pages' ) || ! bpl_elementor_active() ) {
		return;
	}
	$home = (int) get_option( 'page_on_front' );
	if ( ! $home || 'builder' !== get_post_meta( $home, '_elementor_edit_mode', true ) ) {
		return;
	}
	$url = wp_nonce_url( admin_url( 'admin-post.php?action=bpl_home_theme_design' ), 'bpl_home_theme_design' );
	?>
	<div class="notice notice-warning">
		<p><strong>Business Partner Live:</strong> your Home page is built with Elementor, so the theme's new Home design is not shown.</p>
		<p><a class="button button-primary" href="<?php echo esc_url( $url ); ?>">Use the theme's Home design</a> <span style="color:#666;margin-left:8px">Your Elementor content is kept and you can switch back with "Edit with Elementor".</span></p>
	</div>
	<?php
}
add_action( 'admin_notices', 'bpl_home_elementor_notice' );

/**
 * Handle the button above.
 */
function bpl_home_theme_design() {
	if ( ! current_user_can( 'edit_pages' ) || ! check_admin_referer( 'bpl_home_theme_design' ) ) {
		wp_die( esc_html__( 'Not allowed.', 'bplive' ) );
	}
	$home = (int) get_option( 'page_on_front' );
	if ( $home ) {
		delete_post_meta( $home, '_elementor_edit_mode' );
	}
	wp_safe_redirect( home_url( '/' ) );
	exit;
}
add_action( 'admin_post_bpl_home_theme_design', 'bpl_home_theme_design' );
