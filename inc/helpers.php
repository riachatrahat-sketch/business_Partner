<?php
/**
 * Helper functions.
 *
 * @package bplive
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Default values for all theme options (Appearance → Customize → Business Partner Settings).
 *
 * @return array
 */
function bpl_defaults() {
	return array(
		'logo_url'        => 'https://image2url.com/r2/default/images/1770664271184-babfca64-10da-4e94-bcb4-323be09d75a8.png',
		'booking_url'     => 'https://calendly.com/businesspartner-live/30min',
		'header_cta_text' => 'Book a call',
		'email'           => 'info@businesspartner.live',
		'careers_email'   => 'info@businesspartner.live',
		'whatsapp'        => '+8801604555494',
		'facebook'        => 'https://www.facebook.com/share/1BNT1zKeu5/',
		'instagram'       => '',
		'linkedin'        => '',
		'tiktok'          => '',
		'youtube'         => '',
		'footer_desc'     => 'Hire managed employees and grow your business. We hire, train and manage video editors, appointment setters, closers and more, so you can focus on running your business.',
		'address'         => "Bangladesh\nServing clients worldwide",
		'hours'           => "Mon - Fri: 9:00 - 18:00\nWeekend: By appointment",
		'newsletter_url'  => '',
		'testimonial_video' => 'mSmJM0OWTL0',
		'plan_people'          => '8',
		'plan_starter_price'   => '$300',
		'plan_starter_hours'   => '2',
		'plan_expansion_price' => '$600',
		'plan_expansion_hours' => '4',
		'plan_growth_price'    => '$900',
		'plan_growth_hours'    => '8',
		'price_web'            => '$1,000',
		'price_app'            => '$5,000',
		'price_software'       => '$10,000',
	);
}

/**
 * Get a theme option.
 *
 * @param string $key Option key.
 * @return string
 */
function bpl_opt( $key ) {
	$defaults = bpl_defaults();
	$default  = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
	return (string) get_theme_mod( 'bpl_' . $key, $default );
}

/**
 * Booking (Calendly) URL.
 *
 * @return string
 */
function bpl_booking_url() {
	return bpl_opt( 'booking_url' );
}

/**
 * WhatsApp chat URL.
 *
 * @return string
 */
function bpl_whatsapp_url() {
	$digits = preg_replace( '/\D+/', '', bpl_opt( 'whatsapp' ) );
	return $digits ? 'https://wa.me/' . $digits : '';
}

/**
 * Logo URL: Customizer "Site Logo" first, then the default hosted logo.
 *
 * @return string
 */
function bpl_logo_url() {
	$logo_id = get_theme_mod( 'custom_logo' );
	if ( $logo_id ) {
		$src = wp_get_attachment_image_url( $logo_id, 'full' );
		if ( $src ) {
			return $src;
		}
	}
	return bpl_opt( 'logo_url' );
}

/**
 * Permalink of a page by slug (falls back to /slug/).
 *
 * @param string $slug Page slug.
 * @return string
 */
function bpl_page_url( $slug ) {
	$page = get_page_by_path( $slug );
	if ( $page && 'publish' === $page->post_status ) {
		return get_permalink( $page );
	}
	return home_url( '/' . $slug . '/' );
}

/**
 * Social networks list (only the ones that have a URL).
 *
 * @return array[] { key, url, icon, label }
 */
function bpl_socials() {
	$networks = array(
		'facebook'  => array( 'fab fa-facebook-f', 'Facebook' ),
		'instagram' => array( 'fab fa-instagram', 'Instagram' ),
		'linkedin'  => array( 'fab fa-linkedin-in', 'LinkedIn' ),
		'whatsapp'  => array( 'fab fa-whatsapp', 'WhatsApp' ),
		'tiktok'    => array( 'fab fa-tiktok', 'TikTok' ),
		'youtube'   => array( 'fab fa-youtube', 'YouTube' ),
	);
	$out = array();
	foreach ( $networks as $key => $meta ) {
		$url = ( 'whatsapp' === $key ) ? bpl_whatsapp_url() : bpl_opt( $key );
		if ( $url ) {
			$out[] = array(
				'key'   => $key,
				'url'   => $url,
				'icon'  => $meta[0],
				'label' => $meta[1],
			);
		}
	}
	return $out;
}

/**
 * Split a multi-line option into lines.
 *
 * @param string $key Option key.
 * @return string[]
 */
function bpl_lines( $key ) {
	return array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', bpl_opt( $key ) ) ) ) );
}

/**
 * Newsletter button URL.
 *
 * @return string
 */
function bpl_newsletter_url() {
	$url = bpl_opt( 'newsletter_url' );
	if ( $url ) {
		return $url;
	}
	return 'mailto:' . bpl_opt( 'email' ) . '?subject=' . rawurlencode( 'Newsletter subscription' );
}

/**
 * Print the Calendly inline booking widget.
 *
 * @param string $title Heading text.
 */
function bpl_calendly_section( $title = 'Book your free discovery call', $sub = 'Pick a time that suits you. 30 minutes, no obligation.' ) {
	?>
	<section class="bp-calendly-section" id="book">
		<div data-reveal>
			<span class="eyebrow"><?php esc_html_e( 'Free consultation', 'bplive' ); ?></span>
			<h2 style="margin-top:18px"><?php echo esc_html( $title ); ?></h2>
			<p class="calendly-sub"><?php echo esc_html( $sub ); ?></p>
		</div>
		<div class="bp-calendly-frame" data-reveal="scale">
			<div class="calendly-inline-widget" data-url="<?php echo esc_url( bpl_booking_url() ); ?>"></div>
		</div>
		<noscript><p><a class="bp-btn" href="<?php echo esc_url( bpl_booking_url() ); ?>"><?php esc_html_e( 'Book a call', 'bplive' ); ?></a></p></noscript>
	</section>
	<?php
}

/**
 * YouTube video ID from an ID or any YouTube URL (watch, youtu.be, shorts, embed).
 *
 * @param string $value ID or URL.
 * @return string
 */
function bpl_youtube_id( $value ) {
	$value = trim( (string) $value );
	if ( preg_match( '~(?:youtu\.be/|youtube\.com/(?:watch\?(?:.*&)?v=|shorts/|embed/|live/))([A-Za-z0-9_-]{6,})~', $value, $m ) ) {
		return $m[1];
	}
	return preg_match( '~^[A-Za-z0-9_-]{6,}$~', $value ) ? $value : '';
}

/**
 * Split comma separated tags into an array.
 *
 * @param string $tags Tags string.
 * @return string[]
 */
function bpl_split_tags( $tags ) {
	return array_values( array_filter( array_map( 'trim', explode( ',', (string) $tags ) ) ) );
}

/**
 * Header menu fallback (used until a menu is assigned).
 */
function bpl_primary_menu_fallback() {
	$items = array(
		bpl_page_url( 'services' ) => __( 'Services', 'bplive' ),
		bpl_page_url( 'hire-us' )  => __( 'Pricing', 'bplive' ),
		bpl_page_url( 'about-us' ) => __( 'About', 'bplive' ),
		bpl_page_url( 'contact' )  => __( 'Contact', 'bplive' ),
	);
	echo '<ul class="bp-nav-menu">';
	foreach ( $items as $url => $label ) {
		echo '<li><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
	}
	echo '</ul>';
}

/**
 * Footer menu fallback.
 */
function bpl_footer_menu_fallback() {
	$items = array(
		'about-us' => __( 'About Us', 'bplive' ),
		'projects' => __( 'Projects', 'bplive' ),
		'clients'  => __( 'Clients', 'bplive' ),
		'careers'  => __( 'Careers', 'bplive' ),
		'contact'  => __( 'Contact', 'bplive' ),
	);
	echo '<ul>';
	foreach ( $items as $slug => $label ) {
		echo '<li><a href="' . esc_url( bpl_page_url( $slug ) ) . '">' . esc_html( $label ) . '</a></li>';
	}
	echo '</ul>';
}
