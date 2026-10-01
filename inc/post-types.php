<?php
/**
 * Projects, Clients and Jobs – editable from the WordPress dashboard.
 *
 * @package bplive
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register post types.
 */
function bpl_register_post_types() {
	$types = array(
		'bpl_project' => array( __( 'Projects', 'bplive' ), __( 'Project', 'bplive' ), 'dashicons-portfolio', 21 ),
		'bpl_client'  => array( __( 'Clients', 'bplive' ), __( 'Client', 'bplive' ), 'dashicons-groups', 22 ),
		'bpl_job'     => array( __( 'Jobs', 'bplive' ), __( 'Job', 'bplive' ), 'dashicons-id-alt', 23 ),
	);

	foreach ( $types as $type => $t ) {
		list( $plural, $singular, $icon, $position ) = $t;
		register_post_type(
			$type,
			array(
				'labels'              => array(
					'name'               => $plural,
					'singular_name'      => $singular,
					/* translators: %s: item name */
					'add_new_item'       => sprintf( __( 'Add New %s', 'bplive' ), $singular ),
					/* translators: %s: item name */
					'edit_item'          => sprintf( __( 'Edit %s', 'bplive' ), $singular ),
					/* translators: %s: item name */
					'new_item'           => sprintf( __( 'New %s', 'bplive' ), $singular ),
					/* translators: %s: items name */
					'all_items'          => sprintf( __( 'All %s', 'bplive' ), $plural ),
					/* translators: %s: items name */
					'search_items'       => sprintf( __( 'Search %s', 'bplive' ), $plural ),
					/* translators: %s: items name */
					'not_found'          => sprintf( __( 'No %s found.', 'bplive' ), strtolower( $plural ) ),
					'featured_image'     => __( 'Card image', 'bplive' ),
					'set_featured_image' => __( 'Set card image', 'bplive' ),
				),
				'public'              => false,
				'show_ui'             => true,
				'show_in_menu'        => true,
				'show_in_nav_menus'   => false,
				'exclude_from_search' => true,
				'menu_icon'           => $icon,
				'menu_position'       => $position,
				'supports'            => ( 'bpl_job' === $type ) ? array( 'title', 'editor', 'page-attributes' ) : array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
				'show_in_rest'        => false,
			)
		);
	}
}
add_action( 'init', 'bpl_register_post_types' );

/**
 * Extra fields per post type.
 *
 * @return array
 */
function bpl_meta_fields() {
	return array(
		'bpl_project' => array(
			'badge'   => array( __( 'Badge', 'bplive' ), 'Featured' ),
			'year'    => array( __( 'Year', 'bplive' ), '2025' ),
			'country' => array( __( 'Country', 'bplive' ), 'Global' ),
			'tags'    => array( __( 'Technologies (comma separated)', 'bplive' ), 'Flutter, React, Django' ),
			'link'    => array( __( 'Project link (optional)', 'bplive' ), 'https://' ),
		),
		'bpl_client'  => array(
			'badge'   => array( __( 'Badge', 'bplive' ), 'Enterprise' ),
			'country' => array( __( 'Country', 'bplive' ), 'USA' ),
			'tags'    => array( __( 'Tags (comma separated)', 'bplive' ), 'FinTech, Cloud' ),
			'link'    => array( __( 'Website (optional)', 'bplive' ), 'https://' ),
		),
		'bpl_job'     => array(
			'location' => array( __( 'Location', 'bplive' ), 'Remote' ),
			'type'     => array( __( 'Job type', 'bplive' ), 'Full Time' ),
			'salary'   => array( __( 'Salary (optional)', 'bplive' ), 'Competitive Salary' ),
			'tags'     => array( __( 'Skills (comma separated)', 'bplive' ), 'React, Node.js' ),
			'apply'    => array( __( 'Apply link (optional – empty = email)', 'bplive' ), 'https://' ),
		),
	);
}

/**
 * Add meta boxes.
 */
function bpl_add_meta_boxes() {
	foreach ( array_keys( bpl_meta_fields() ) as $type ) {
		add_meta_box( 'bpl_details', __( 'Card Details', 'bplive' ), 'bpl_render_meta_box', $type, 'normal', 'high' );
	}
}
add_action( 'add_meta_boxes', 'bpl_add_meta_boxes' );

/**
 * Render meta box.
 *
 * @param WP_Post $post Post.
 */
function bpl_render_meta_box( $post ) {
	$fields = bpl_meta_fields();
	if ( empty( $fields[ $post->post_type ] ) ) {
		return;
	}
	wp_nonce_field( 'bpl_save_meta', 'bpl_meta_nonce' );
	echo '<p style="color:#666">' . esc_html__( 'The text in the editor above is used as the short description on the card. Use "Order" (Page Attributes) to sort cards.', 'bplive' ) . '</p>';
	echo '<table class="form-table" role="presentation"><tbody>';
	foreach ( $fields[ $post->post_type ] as $key => $f ) {
		$value = get_post_meta( $post->ID, '_bpl_' . $key, true );
		printf(
			'<tr><th scope="row"><label for="bpl_%1$s">%2$s</label></th><td><input type="text" class="regular-text" id="bpl_%1$s" name="bpl_meta[%1$s]" value="%3$s" placeholder="%4$s"></td></tr>',
			esc_attr( $key ),
			esc_html( $f[0] ),
			esc_attr( $value ),
			esc_attr( $f[1] )
		);
	}
	echo '</tbody></table>';
}

/**
 * Save meta.
 *
 * @param int $post_id Post ID.
 */
function bpl_save_meta( $post_id ) {
	if ( ! isset( $_POST['bpl_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['bpl_meta_nonce'] ) ), 'bpl_save_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$type   = get_post_type( $post_id );
	$fields = bpl_meta_fields();
	if ( empty( $fields[ $type ] ) || ! isset( $_POST['bpl_meta'] ) || ! is_array( $_POST['bpl_meta'] ) ) {
		return;
	}
	$input = wp_unslash( $_POST['bpl_meta'] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitized per field below.
	foreach ( array_keys( $fields[ $type ] ) as $key ) {
		$raw   = isset( $input[ $key ] ) ? (string) $input[ $key ] : '';
		$value = in_array( $key, array( 'link', 'apply' ), true ) ? esc_url_raw( $raw ) : sanitize_text_field( $raw );
		if ( '' === $value ) {
			delete_post_meta( $post_id, '_bpl_' . $key );
		} else {
			update_post_meta( $post_id, '_bpl_' . $key, $value );
		}
	}
}
add_action( 'save_post', 'bpl_save_meta' );

/**
 * Get cards for a post type: real entries if any exist, otherwise demo data.
 *
 * @param string $type Post type.
 * @return array[]
 */
function bpl_get_cards( $type ) {
	$query = new WP_Query(
		array(
			'post_type'      => $type,
			'post_status'    => 'publish',
			'posts_per_page' => 100,
			'orderby'        => array(
				'menu_order' => 'ASC',
				'date'       => 'DESC',
			),
			'no_found_rows'  => true,
		)
	);

	if ( ! $query->have_posts() ) {
		return bpl_demo_cards( $type );
	}

	$cards = array();
	foreach ( $query->posts as $p ) {
		$meta = array();
		foreach ( array_keys( bpl_meta_fields()[ $type ] ) as $key ) {
			$meta[ $key ] = get_post_meta( $p->ID, '_bpl_' . $key, true );
		}
		$cards[] = array_merge(
			$meta,
			array(
				'title' => get_the_title( $p ),
				'desc'  => wp_strip_all_tags( strip_shortcodes( $p->post_content ) ),
				'image' => get_the_post_thumbnail_url( $p, 'bpl-card' ),
				'tags'  => bpl_split_tags( isset( $meta['tags'] ) ? $meta['tags'] : '' ),
			)
		);
	}
	return $cards;
}
