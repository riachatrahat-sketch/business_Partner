<?php
/**
 * One-time setup on theme activation:
 * creates all pages with the right template, sets Home + Blog,
 * and builds the header & footer menus.
 * Existing pages / menus are never overwritten.
 *
 * @package bplive
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Pages the theme needs. slug => [ title, template ].
 *
 * @return array
 */
function bpl_required_pages() {
	return array(
		'home'          => array( 'Home', '' ),
		'blog'          => array( 'Blog', '' ),
		'about-us'      => array( 'About Us', 'page-templates/template-about.php' ),
		'services'      => array( 'Services', 'page-templates/template-services.php' ),
		'start-a-project' => array( 'Start a Project', 'page-templates/template-start-project.php' ),
		'hire-us'       => array( 'Hire Us', 'page-templates/template-hire-us.php' ),
		'hire-team'     => array( 'Hire Team', 'page-templates/template-hire-team.php' ),
		'projects'      => array( 'Projects', 'page-templates/template-projects.php' ),
		'clients'       => array( 'Clients', 'page-templates/template-clients.php' ),
		'careers'       => array( 'Careers', 'page-templates/template-careers.php' ),
		'contact'       => array( 'Contact', 'page-templates/template-contact.php' ),
	);
}

/**
 * Run setup.
 */
function bpl_setup_content() {
	bpl_register_post_types();
	flush_rewrite_rules();

	if ( get_option( 'bpl_setup_done' ) ) {
		return;
	}

	$ids = array();
	foreach ( bpl_required_pages() as $slug => $info ) {
		list( $title, $template ) = $info;
		$page = get_page_by_path( $slug );

		if ( $page ) {
			$id = $page->ID;
			if ( 'publish' !== $page->post_status ) {
				wp_update_post(
					array(
						'ID'          => $id,
						'post_status' => 'publish',
					)
				);
			}
			// Only set a template if the page is still using the default one.
			$current = get_post_meta( $id, '_wp_page_template', true );
			if ( $template && ( ! $current || 'default' === $current ) ) {
				update_post_meta( $id, '_wp_page_template', $template );
			}
		} else {
			$id = wp_insert_post(
				array(
					'post_title'   => $title,
					'post_name'    => $slug,
					'post_status'  => 'publish',
					'post_type'    => 'page',
					'post_content' => '',
				)
			);
			if ( $id && ! is_wp_error( $id ) && $template ) {
				update_post_meta( $id, '_wp_page_template', $template );
			}
		}
		if ( $id && ! is_wp_error( $id ) ) {
			$ids[ $slug ] = (int) $id;
		}
	}

	// Static front page + posts page (only if the site still shows latest posts on the front).
	if ( 'page' !== get_option( 'show_on_front' ) || ! get_option( 'page_on_front' ) ) {
		if ( isset( $ids['home'], $ids['blog'] ) ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $ids['home'] );
			update_option( 'page_for_posts', $ids['blog'] );
		}
	}

	$locations = get_theme_mod( 'nav_menu_locations', array() );

	// Header menu.
	if ( empty( $locations['primary'] ) ) {
		$menu_id = bpl_create_menu( 'Header Menu', bpl_header_menu_items(), $ids );
		if ( $menu_id ) {
			$locations['primary'] = $menu_id;
		}
	}

	// Footer quick links.
	if ( empty( $locations['footer'] ) ) {
		$menu_id = bpl_create_menu( 'Footer Quick Links', array( 'about-us', 'projects', 'clients', 'careers', 'contact' ), $ids );
		if ( $menu_id ) {
			$locations['footer'] = $menu_id;
		}
	}

	set_theme_mod( 'nav_menu_locations', $locations );
	update_option( 'bpl_setup_done', 1 );
}
add_action( 'after_switch_theme', 'bpl_setup_content' );

/**
 * Create a menu from page slugs (re-uses a menu with the same name).
 *
 * @param string $name  Menu name.
 * @param array  $slugs Page slugs.
 * @param array  $ids   Slug => page id.
 * @return int Menu id or 0.
 */
function bpl_create_menu( $name, $slugs, $ids ) {
	$existing = wp_get_nav_menu_object( $name );
	if ( $existing ) {
		return (int) $existing->term_id;
	}
	$menu_id = wp_create_nav_menu( $name );
	if ( is_wp_error( $menu_id ) ) {
		return 0;
	}
	foreach ( $slugs as $key => $slug ) {
		$title = is_string( $key ) ? $slug : '';
		$slug  = is_string( $key ) ? $key : $slug;
		if ( empty( $ids[ $slug ] ) ) {
			continue;
		}
		wp_update_nav_menu_item(
			$menu_id,
			0,
			array(
				'menu-item-title'     => $title ? $title : get_the_title( $ids[ $slug ] ),
				'menu-item-object'    => 'page',
				'menu-item-object-id' => $ids[ $slug ],
				'menu-item-type'      => 'post_type',
				'menu-item-status'    => 'publish',
			)
		);
	}
	return (int) $menu_id;
}

/**
 * Header menu items (slug => label).
 *
 * @return array
 */
function bpl_header_menu_items() {
	return array(
		'home'     => 'Home',
		'services' => 'Services',
		'hire-us'  => 'Pricing',
		'about-us' => 'About',
		'contact'  => 'Contact',
	);
}

/**
 * v2 upgrade: if the header menu is still the one v1 created (Home, Blog, Careers),
 * replace it with the new menu. Menus you edited yourself are left alone.
 */
function bpl_upgrade_v2_menu() {
	if ( get_option( 'bpl_v2_menu_done' ) ) {
		return;
	}
	update_option( 'bpl_v2_menu_done', 1 );

	$locations = get_theme_mod( 'nav_menu_locations', array() );
	if ( empty( $locations['primary'] ) ) {
		return;
	}
	$items  = wp_get_nav_menu_items( $locations['primary'] );
	$titles = $items ? wp_list_pluck( $items, 'title' ) : array();
	if ( array( 'Home', 'Blog', 'Careers' ) !== array_values( $titles ) ) {
		return;
	}
	foreach ( $items as $item ) {
		wp_delete_post( $item->ID, true );
	}
	$ids = array();
	foreach ( array_keys( bpl_header_menu_items() ) as $slug ) {
		$page = get_page_by_path( $slug );
		if ( $page ) {
			$ids[ $slug ] = $page->ID;
		}
	}
	foreach ( bpl_header_menu_items() as $slug => $title ) {
		if ( empty( $ids[ $slug ] ) ) {
			continue;
		}
		wp_update_nav_menu_item(
			(int) $locations['primary'],
			0,
			array(
				'menu-item-title'     => $title,
				'menu-item-object'    => 'page',
				'menu-item-object-id' => $ids[ $slug ],
				'menu-item-type'      => 'post_type',
				'menu-item-status'    => 'publish',
			)
		);
	}
}
add_action( 'admin_init', 'bpl_upgrade_v2_menu' );
add_action( 'after_switch_theme', 'bpl_upgrade_v2_menu', 20 );

/**
 * Admin notice after activation.
 */
function bpl_admin_notice() {
	if ( ! current_user_can( 'edit_theme_options' ) || get_option( 'bpl_notice_dismissed' ) ) {
		return;
	}
	if ( isset( $_GET['bpl_dismiss'] ) && check_admin_referer( 'bpl_dismiss' ) ) {
		update_option( 'bpl_notice_dismissed', 1 );
		return;
	}
	$dismiss = wp_nonce_url( add_query_arg( 'bpl_dismiss', 1 ), 'bpl_dismiss' );
	?>
	<div class="notice notice-success">
		<p><strong>Business Partner Live theme is ready.</strong> All pages and menus were created automatically.</p>
		<p>
			<a class="button button-primary" href="<?php echo esc_url( admin_url( 'customize.php?autofocus[panel]=bpl_panel' ) ); ?>">Edit contact info &amp; social links</a>
			<a class="button" href="<?php echo esc_url( admin_url( 'edit.php?post_type=bpl_project' ) ); ?>">Add your Projects</a>
			<a class="button" href="<?php echo esc_url( admin_url( 'edit.php?post_type=bpl_client' ) ); ?>">Add your Clients</a>
			<a class="button" href="<?php echo esc_url( admin_url( 'edit.php?post_type=bpl_job' ) ); ?>">Add Jobs</a>
			<a href="<?php echo esc_url( $dismiss ); ?>" style="margin-left:10px">Dismiss</a>
		</p>
	</div>
	<?php
}
add_action( 'admin_notices', 'bpl_admin_notice' );

/**
 * v2.3: remove "Blog" from the header and footer menus (once).
 * Blog posts stay published and reachable by their links.
 */
function bpl_remove_blog_from_menus() {
	if ( get_option( 'bpl_v23_blog_menu_done' ) ) {
		return;
	}
	update_option( 'bpl_v23_blog_menu_done', 1 );

	$posts_page = (int) get_option( 'page_for_posts' );
	$blog_page  = get_page_by_path( 'blog' );
	$blog_ids   = array_filter( array( $posts_page, $blog_page ? (int) $blog_page->ID : 0 ) );
	$blog_url   = $posts_page ? untrailingslashit( get_permalink( $posts_page ) ) : '';

	$locations = get_theme_mod( 'nav_menu_locations', array() );
	foreach ( array( 'primary', 'footer' ) as $loc ) {
		if ( empty( $locations[ $loc ] ) ) {
			continue;
		}
		$items = wp_get_nav_menu_items( $locations[ $loc ] );
		if ( ! $items ) {
			continue;
		}
		foreach ( $items as $item ) {
			$is_blog = ( 'page' === $item->object && in_array( (int) $item->object_id, $blog_ids, true ) )
				|| ( $blog_url && untrailingslashit( $item->url ) === $blog_url )
				|| 'blog' === strtolower( trim( $item->title ) );
			if ( $is_blog ) {
				wp_delete_post( $item->ID, true );
			}
		}
	}
}
add_action( 'admin_init', 'bpl_remove_blog_from_menus', 20 );
add_action( 'after_switch_theme', 'bpl_remove_blog_from_menus', 40 );
