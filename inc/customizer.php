<?php
/**
 * Customizer settings: Appearance → Customize → Business Partner Settings.
 *
 * @package bplive
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register settings.
 *
 * @param WP_Customize_Manager $wp_customize Manager.
 */
function bpl_customize_register( $wp_customize ) {
	$defaults = bpl_defaults();

	$wp_customize->add_panel(
		'bpl_panel',
		array(
			'title'    => __( 'Business Partner Settings', 'bplive' ),
			'priority' => 30,
		)
	);

	$sections = array(
		'bpl_general' => __( 'Booking & Header', 'bplive' ),
		'bpl_contact' => __( 'Contact Info', 'bplive' ),
		'bpl_social'  => __( 'Social Links', 'bplive' ),
		'bpl_pricing' => __( 'Plans & Prices', 'bplive' ),
		'bpl_pages'   => __( 'Page Content', 'bplive' ),
	);
	foreach ( $sections as $id => $title ) {
		$wp_customize->add_section(
			$id,
			array(
				'title' => $title,
				'panel' => 'bpl_panel',
			)
		);
	}

	// key => [ section, label, type, description ].
	$fields = array(
		'booking_url'       => array( 'bpl_general', __( 'Booking link (Calendly)', 'bplive' ), 'url', __( 'Used by every "Book a call" / "Book Now" button and the booking calendar.', 'bplive' ) ),
		'header_cta_text'   => array( 'bpl_general', __( 'Header button text', 'bplive' ), 'text', '' ),
		'logo_url'          => array( 'bpl_general', __( 'Logo image URL (fallback)', 'bplive' ), 'url', __( 'Used only when no Site Logo is set under "Site Identity".', 'bplive' ) ),
		'email'             => array( 'bpl_contact', __( 'Email', 'bplive' ), 'email', '' ),
		'careers_email'     => array( 'bpl_contact', __( 'Careers email (job applications)', 'bplive' ), 'email', '' ),
		'whatsapp'          => array( 'bpl_contact', __( 'Phone / WhatsApp number', 'bplive' ), 'text', __( 'With country code, e.g. +8801604555494', 'bplive' ) ),
		'address'           => array( 'bpl_contact', __( 'Office address (Contact page)', 'bplive' ), 'textarea', __( 'One line per row.', 'bplive' ) ),
		'hours'             => array( 'bpl_contact', __( 'Business hours (Contact page)', 'bplive' ), 'textarea', __( 'One line per row.', 'bplive' ) ),
		'footer_desc'       => array( 'bpl_contact', __( 'Footer description', 'bplive' ), 'textarea', '' ),
		'facebook'          => array( 'bpl_social', 'Facebook URL', 'url', __( 'Leave a field empty to hide that icon.', 'bplive' ) ),
		'instagram'         => array( 'bpl_social', 'Instagram URL', 'url', '' ),
		'linkedin'          => array( 'bpl_social', 'LinkedIn URL', 'url', '' ),
		'tiktok'            => array( 'bpl_social', 'TikTok URL', 'url', '' ),
		'youtube'           => array( 'bpl_social', 'YouTube URL', 'url', '' ),
		'testimonial_video' => array( 'bpl_pages', __( 'Home: testimonial YouTube video ID or URL', 'bplive' ), 'text', '' ),
		'plan_people'          => array( 'bpl_pricing', __( 'Team size (people in every plan)', 'bplive' ), 'text', '' ),
		'plan_starter_price'   => array( 'bpl_pricing', __( 'Starter: price per month', 'bplive' ), 'text', '' ),
		'plan_starter_hours'   => array( 'bpl_pricing', __( 'Starter: hours per day', 'bplive' ), 'text', '' ),
		'plan_expansion_price' => array( 'bpl_pricing', __( 'Expansion: price per month', 'bplive' ), 'text', '' ),
		'plan_expansion_hours' => array( 'bpl_pricing', __( 'Expansion: hours per day', 'bplive' ), 'text', '' ),
		'plan_growth_price'    => array( 'bpl_pricing', __( 'Growth: price per month', 'bplive' ), 'text', '' ),
		'plan_growth_hours'    => array( 'bpl_pricing', __( 'Growth: hours per day', 'bplive' ), 'text', '' ),
		'price_web'            => array( 'bpl_pricing', __( 'Website: starting price', 'bplive' ), 'text', '' ),
		'price_app'            => array( 'bpl_pricing', __( 'App: starting price', 'bplive' ), 'text', '' ),
		'price_software'       => array( 'bpl_pricing', __( 'Custom software: starting price', 'bplive' ), 'text', '' ),
		'newsletter_url'    => array( 'bpl_pages', __( 'Blog: "Subscribe Now" link', 'bplive' ), 'url', __( 'Empty = opens an email to you.', 'bplive' ) ),
	);

	foreach ( $fields as $key => $f ) {
		list( $section, $label, $type, $desc ) = $f;

		switch ( $type ) {
			case 'url':
				$sanitize = 'esc_url_raw';
				break;
			case 'email':
				$sanitize = 'sanitize_email';
				break;
			case 'textarea':
				$sanitize = 'sanitize_textarea_field';
				break;
			default:
				$sanitize = 'sanitize_text_field';
		}

		$wp_customize->add_setting(
			'bpl_' . $key,
			array(
				'default'           => $defaults[ $key ],
				'sanitize_callback' => $sanitize,
				'transport'         => 'refresh',
			)
		);
		$wp_customize->add_control(
			'bpl_' . $key,
			array(
				'label'       => $label,
				'description' => $desc,
				'section'     => $section,
				'type'        => $type,
			)
		);
	}
}
add_action( 'customize_register', 'bpl_customize_register' );
