<?php
/**
 * Header.
 *
 * @package bplive
 */

?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#main"><?php esc_html_e( 'Skip to content', 'bplive' ); ?></a>

<?php if ( ! function_exists( 'elementor_theme_do_location' ) || ! elementor_theme_do_location( 'header' ) ) : ?>
<header class="bp-header" id="bp-header">
	<div class="bp-header-inner">
		<a class="bp-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
			<?php $bpl_logo = bpl_logo_url(); ?>
			<?php if ( $bpl_logo ) : ?>
				<img src="<?php echo esc_url( $bpl_logo ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" width="150" height="42">
			<?php else : ?>
				<span class="bp-brand-text"><?php bloginfo( 'name' ); ?></span>
			<?php endif; ?>
		</a>

		<nav class="bp-nav" id="bp-nav" aria-label="<?php esc_attr_e( 'Main menu', 'bplive' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'bp-nav-menu',
					'depth'          => 2,
					'fallback_cb'    => 'bpl_primary_menu_fallback',
				)
			);
			?>
			<a class="btn btn-accent btn-sm bp-header-cta" href="<?php echo esc_url( bpl_booking_url() ); ?>"><?php echo esc_html( bpl_opt( 'header_cta_text' ) ); ?> <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
		</nav>

		<div class="bp-header-tools">
			<button class="bp-theme-toggle" type="button" aria-label="<?php esc_attr_e( 'Switch to dark mode', 'bplive' ); ?>" data-label-dark="<?php esc_attr_e( 'Switch to dark mode', 'bplive' ); ?>" data-label-light="<?php esc_attr_e( 'Switch to light mode', 'bplive' ); ?>">
				<svg class="i-sun" viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><circle cx="12" cy="12" r="4.2" fill="currentColor"/><g stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 2.5v2.2M12 19.3v2.2M4.6 4.6l1.6 1.6M17.8 17.8l1.6 1.6M2.5 12h2.2M19.3 12h2.2M4.6 19.4l1.6-1.6M17.8 6.2l1.6-1.6"/></g></svg>
				<svg class="i-moon" viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path fill="currentColor" d="M20.2 14.6A8.6 8.6 0 0 1 9.4 3.8a.6.6 0 0 0-.8-.7A9.6 9.6 0 1 0 20.9 15.4a.6.6 0 0 0-.7-.8z"/></svg>
			</button>
			<button class="bp-menu-toggle" type="button" aria-controls="bp-nav" aria-expanded="false">
				<span class="bar"></span><span class="bar"></span><span class="bar"></span>
				<span class="screen-reader-text"><?php esc_html_e( 'Menu', 'bplive' ); ?></span>
			</button>

		</div>
	</div>
</header>
<?php endif; ?>

<main id="main" class="site-main">
