<?php
/**
 * Theme setup, assets, menus, redirects.
 *
 * @package yarsis
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'after_setup_theme', function () {
	load_theme_textdomain( 'yarsis', YARSIS_DIR . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 96,
			'width'       => 320,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	add_image_size( 'yarsis-card', 720, 480, true );
	add_image_size( 'yarsis-portrait', 480, 600, true );

	register_nav_menus(
		array(
			'primary' => __( 'Menu Utama', 'yarsis' ),
			'footer'  => __( 'Menu Footer', 'yarsis' ),
		)
	);
} );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style(
		'yarsis-fonts',
		'https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,500;0,9..144,600;1,9..144,400;1,9..144,500&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap',
		array(),
		null
	);
	wp_enqueue_style( 'yarsis-main', YARSIS_URI . '/assets/css/main.css', array( 'yarsis-fonts' ), YARSIS_VERSION );
	wp_enqueue_script( 'yarsis-main', YARSIS_URI . '/assets/js/main.js', array(), YARSIS_VERSION, true );
	if ( is_front_page() || is_post_type_archive( 'unit' ) ) {
		wp_enqueue_script( 'yarsis-emblem-3d', YARSIS_URI . '/assets/js/emblem-3d.js', array(), YARSIS_VERSION, true );
		wp_enqueue_script( 'yarsis-unit-slider', YARSIS_URI . '/assets/js/unit-slider.js', array(), YARSIS_VERSION, true );
	}

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
} );

add_filter( 'wp_resource_hints', function ( $urls, $relation ) {
	if ( 'preconnect' === $relation ) {
		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = array(
			'href' => 'https://fonts.gstatic.com',
			'crossorigin',
		);
	}
	return $urls;
}, 10, 2 );

add_filter( 'excerpt_length', function () {
	return 22;
} );

add_filter( 'excerpt_more', function () {
	return '…';
} );

/**
 * Old Elementor URLs (e.g. /rsi-surabaya-jemursari/) → new unit pages.
 */
add_action( 'template_redirect', function () {
	if ( ! is_page() && ! is_404() ) {
		return;
	}
	$path = trim( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH ), '/' );
	if ( '' === $path || false !== strpos( $path, '/' ) ) {
		return;
	}
	$units = get_posts(
		array(
			'post_type'      => 'unit',
			'posts_per_page' => 1,
			'meta_key'       => '_yarsis_legacy_slug',
			'meta_value'     => sanitize_title( $path ),
			'fields'         => 'ids',
		)
	);
	if ( $units ) {
		wp_safe_redirect( get_permalink( $units[0] ), 301 );
		exit;
	}
} );

/**
 * Body class for pages with a dark hero so the header can adapt.
 */
add_filter( 'body_class', function ( $classes ) {
	if ( ! is_singular( 'post' ) ) {
		$classes[] = 'has-dark-hero';
	}
	return $classes;
} );

/* Favicon / app icons from the theme when no Site Icon is set in the Customizer. */
add_action( 'wp_head', 'yarsis_favicons', 2 );
add_action( 'admin_head', 'yarsis_favicons', 2 );
function yarsis_favicons() {
	if ( has_site_icon() ) {
		return;
	}
	$b = YARSIS_URI . '/assets/brand/';
	echo '<link rel="icon" type="image/png" sizes="32x32" href="' . esc_url( $b . 'icon-32.png' ) . '">' . "\n";
	echo '<link rel="icon" type="image/png" sizes="192x192" href="' . esc_url( $b . 'icon-192.png' ) . '">' . "\n";
	echo '<link rel="apple-touch-icon" href="' . esc_url( $b . 'icon-180.png' ) . '">' . "\n";
}
