<?php
/**
 * Footer.
 *
 * @package bplive
 */

$bpl_email    = bpl_opt( 'email' );
$bpl_whatsapp = bpl_opt( 'whatsapp' );
?>
</main>

<?php if ( ! function_exists( 'elementor_theme_do_location' ) || ! elementor_theme_do_location( 'footer' ) ) : ?>
<footer class="site-footer">
	<div class="container">
		<div class="footer-top">

			<div class="footer-brand">
				<a class="footer-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<img src="<?php echo esc_url( bpl_logo_url() ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" loading="lazy" width="190" height="76">
				</a>
				<p class="footer-desc"><?php echo esc_html( bpl_opt( 'footer_desc' ) ); ?></p>
				<div class="social-links">
					<?php foreach ( bpl_socials() as $bpl_s ) : ?>
						<a href="<?php echo esc_url( $bpl_s['url'] ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( $bpl_s['label'] ); ?>"><i class="<?php echo esc_attr( $bpl_s['icon'] ); ?>" aria-hidden="true"></i></a>
					<?php endforeach; ?>
				</div>
			</div>

			<div>
				<h4 class="footer-title"><?php esc_html_e( 'Company', 'bplive' ); ?></h4>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'depth'          => 1,
						'fallback_cb'    => 'bpl_footer_menu_fallback',
					)
				);
				?>
			</div>

			<div>
				<h4 class="footer-title"><?php esc_html_e( 'Services', 'bplive' ); ?></h4>
				<ul>
					<li><a href="<?php echo esc_url( bpl_page_url( 'hire-us' ) ); ?>"><?php esc_html_e( 'Dedicated Team', 'bplive' ); ?></a></li>
					<li><a href="<?php echo esc_url( bpl_page_url( 'start-a-project' ) ); ?>"><?php esc_html_e( 'Website Development', 'bplive' ); ?></a></li>
					<li><a href="<?php echo esc_url( bpl_page_url( 'start-a-project' ) ); ?>"><?php esc_html_e( 'App Development', 'bplive' ); ?></a></li>
					<li><a href="<?php echo esc_url( bpl_page_url( 'start-a-project' ) ); ?>"><?php esc_html_e( 'Custom Software', 'bplive' ); ?></a></li>
					<li><a href="<?php echo esc_url( bpl_page_url( 'services' ) ); ?>"><?php esc_html_e( 'All Services', 'bplive' ); ?></a></li>
				</ul>
			</div>

			<div class="footer-contact">
				<h4 class="footer-title"><?php esc_html_e( 'Get in touch', 'bplive' ); ?></h4>
				<ul>
					<?php if ( $bpl_email ) : ?>
						<li><a href="mailto:<?php echo esc_attr( antispambot( $bpl_email ) ); ?>"><i class="far fa-envelope" aria-hidden="true"></i><span><?php echo esc_html( antispambot( $bpl_email ) ); ?></span></a></li>
					<?php endif; ?>
					<?php if ( $bpl_whatsapp ) : ?>
						<li><a href="<?php echo esc_url( bpl_whatsapp_url() ); ?>" target="_blank" rel="noopener noreferrer"><i class="fab fa-whatsapp" aria-hidden="true"></i><span><?php echo esc_html( $bpl_whatsapp ); ?></span></a></li>
					<?php endif; ?>
					<li><a href="<?php echo esc_url( bpl_booking_url() ); ?>"><i class="far fa-calendar-check" aria-hidden="true"></i><span><?php esc_html_e( 'Book a free call', 'bplive' ); ?></span></a></li>
				</ul>
			</div>

		</div>
		<div class="footer-bottom">
			<span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'All rights reserved.', 'bplive' ); ?></span>
			<span><?php esc_html_e( 'No Hiring Hassle. No Micromanagement. Just Results.', 'bplive' ); ?></span>
		</div>
		<div class="footer-wordmark" aria-hidden="true">BusinessPartner</div>
	</div>
</footer>
<?php endif; ?>

<?php wp_footer(); ?>
</body>
</html>
