<?php
/**
 * 404 page.
 *
 * @package bplive
 */

get_header();
?>
<section class="page-hero">
	<div class="glow glow-arc" aria-hidden="true"></div>
	<div class="grid-bg" aria-hidden="true"></div>
	<div class="container page-hero-inner bp-404">
		<p class="code text-grad">404</p>
		<h1 class="h2" style="margin:0"><?php esc_html_e( 'Page not found', 'bplive' ); ?></h1>
		<p class="lead" style="margin:0 auto"><?php esc_html_e( 'The page you are looking for does not exist or has been moved.', 'bplive' ); ?></p>
		<a class="btn btn-accent" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to Home', 'bplive' ); ?> <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
	</div>
</section>
<?php
get_footer();
