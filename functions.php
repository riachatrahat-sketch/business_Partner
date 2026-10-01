<?php
/**
 * Business Partner Live theme functions.
 *
 * @package bplive
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'BPL_VERSION', '2.4.2' );
define( 'BPL_DIR', get_template_directory() );
define( 'BPL_URI', get_template_directory_uri() );

require BPL_DIR . '/inc/helpers.php';
require BPL_DIR . '/inc/content.php';
require BPL_DIR . '/inc/customizer.php';
require BPL_DIR . '/inc/post-types.php';
require BPL_DIR . '/inc/demo-data.php';
require BPL_DIR . '/inc/setup-content.php';
require BPL_DIR . '/inc/elementor.php';
require BPL_DIR . '/inc/industries.php';

/**
 * Theme supports & menus.
 */
function bpl_setup() {
	load_theme_textdomain( 'bplive', BPL_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' )
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 120,
			'width'       => 300,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	add_image_size( 'bpl-card', 800, 450, true );

	register_nav_menus(
		array(
			'primary' => __( 'Header Menu', 'bplive' ),
			'footer'  => __( 'Footer Quick Links', 'bplive' ),
		)
	);
}
add_action( 'after_setup_theme', 'bpl_setup' );

/**
 * Content width for embeds.
 */
function bpl_content_width() {
	$GLOBALS['content_width'] = 900;
}
add_action( 'after_setup_theme', 'bpl_content_width', 0 );

/**
 * Adds "bp-js" class to <html> as early as possible so fade-in content
 * is only hidden when JavaScript is available.
 */
function bpl_js_class() {
	// bp-js + light/dark mode before first paint (saved choice, else the device setting).
	echo "<script>(function(d){d.classList.add('bp-js');var t;try{t=localStorage.getItem('bpl-theme')}catch(e){}if(t!=='light'&&t!=='dark'){t=window.matchMedia&&matchMedia('(prefers-color-scheme: dark)').matches?'dark':'light'}d.setAttribute('data-theme',t);try{if(sessionStorage.getItem('bpl-nav')){sessionStorage.removeItem('bpl-nav');if(!(window.matchMedia&&matchMedia('(prefers-reduced-motion: reduce)').matches))d.classList.add('bp-entering')}}catch(e){}})(document.documentElement);</script>\n";
	echo '<meta name="theme-color" content="#0a1711">' . "\n";
}
add_action( 'wp_head', 'bpl_js_class', 0 );

/**
 * Page transition overlay (logo + thin progress line). Shown only while moving between pages.
 */
function bpl_page_loader() {
	if ( isset( $_GET['elementor-preview'] ) || is_customize_preview() ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return;
	}
	$logo = bpl_logo_url();
	?>
	<div class="bp-loader" aria-hidden="true">
		<div class="bp-loader-inner">
			<?php if ( $logo ) : ?>
				<img src="<?php echo esc_url( $logo ); ?>" alt="" width="160" height="64" decoding="async">
			<?php else : ?>
				<span class="bp-loader-name"><?php bloginfo( 'name' ); ?></span>
			<?php endif; ?>
			<span class="bp-loader-bar"></span>
		</div>
	</div>
	<?php
}
add_action( 'wp_body_open', 'bpl_page_loader', 1 );

/**
 * Which theme page template is being displayed (slug without folder / .php).
 *
 * @return string
 */
function bpl_current_template() {
	if ( is_singular() && function_exists( 'bpl_is_elementor_page' ) && bpl_is_elementor_page() ) {
		return 'elementor';
	}
	if ( is_front_page() ) {
		return 'home';
	}
	if ( is_page() ) {
		$tpl = get_page_template_slug();
		if ( $tpl && 0 === strpos( $tpl, 'page-templates/template-' ) ) {
			return str_replace( array( 'page-templates/template-', '.php' ), '', $tpl );
		}
		return 'page';
	}
	if ( is_home() || is_archive() || is_search() || is_singular( 'post' ) ) {
		return 'blog';
	}
	return 'default';
}

/**
 * Styles & scripts.
 */
function bpl_assets() {
	$ver = BPL_VERSION;

	wp_enqueue_style(
		'bpl-fonts',
		'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Sora:wght@500;600;700;800&display=swap',
		array(),
		null
	);
	wp_enqueue_style( 'bpl-fontawesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css', array(), '6.5.1' );
	wp_enqueue_style( 'bpl-main', get_stylesheet_uri(), array( 'bpl-fonts', 'bpl-fontawesome' ), $ver );
	wp_enqueue_style( 'bpl-pages', BPL_URI . '/assets/css/pages.css', array( 'bpl-main' ), $ver );
	wp_enqueue_script( 'bpl-main', BPL_URI . '/assets/js/main.js', array(), $ver, true );

	$tpl = bpl_current_template();

	if ( 'home' === $tpl ) {
		wp_enqueue_script( 'bpl-home', BPL_URI . '/assets/js/home.js', array(), $ver, true );
	}
	if ( in_array( $tpl, array( 'careers', 'clients', 'projects' ), true ) ) {
		wp_enqueue_script( 'bpl-live-search', BPL_URI . '/assets/js/live-search.js', array(), $ver, true );
	}
	if ( in_array( $tpl, array( 'hire-us', 'hire-team', 'start-project', 'contact' ), true ) ) {
		wp_enqueue_script(
			'calendly-widget',
			'https://assets.calendly.com/assets/external/widget.js',
			array(),
			null,
			array(
				'in_footer' => true,
				'strategy'  => 'async',
			)
		);
	}

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'bpl_assets' );

/**
 * Preconnect to font / icon CDNs for faster first paint.
 *
 * @param array  $urls          URLs.
 * @param string $relation_type Relation.
 * @return array
 */
function bpl_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = array(
			'href' => 'https://fonts.gstatic.com',
			'crossorigin',
		);
		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = 'https://cdnjs.cloudflare.com';
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'bpl_resource_hints', 10, 2 );

/**
 * Nicer excerpt ending.
 *
 * @return string
 */
function bpl_excerpt_more() {
	return '&hellip;';
}
add_filter( 'excerpt_more', 'bpl_excerpt_more' );

/**
 * Show 9 posts per blog page by default (fits the 3-column grid) –
 * only if the site owner has not changed the default of 10.
 *
 * @param WP_Query $query Query.
 */
function bpl_posts_per_page( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}
	if ( ( $query->is_home() || $query->is_archive() || $query->is_search() ) && 10 === (int) get_option( 'posts_per_page' ) ) {
		$query->set( 'posts_per_page', 9 );
	}
	if ( $query->is_search() ) {
		$query->set( 'post_type', 'post' );
	}
}
add_action( 'pre_get_posts', 'bpl_posts_per_page' );
