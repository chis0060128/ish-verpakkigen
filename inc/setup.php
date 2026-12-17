<?php
/**
 * Theme supports, menus, image sizes and head cleanup.
 *
 * @package ISH
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'after_setup_theme',
	function () {
		load_theme_textdomain( 'ish', ISH_DIR . '/languages' );

		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
		add_theme_support(
			'custom-logo',
			array(
				'height'      => 128,
				'width'       => 140,
				'flex-height' => true,
				'flex-width'  => true,
			)
		);
		add_theme_support( 'editor-styles' );
		add_theme_support( 'align-wide' );

		add_theme_support(
			'woocommerce',
			array(
				'thumbnail_image_width' => 480,
				'single_image_width'    => 800,
				'product_grid'          => array(
					'default_rows'    => 6,
					'min_rows'        => 2,
					'default_columns' => 4,
					'min_columns'     => 2,
					'max_columns'     => 5,
				),
			)
		);
		add_theme_support( 'wc-product-gallery-lightbox' );
		add_theme_support( 'wc-product-gallery-slider' );

		register_nav_menus(
			array(
				'primary'        => __( 'Main bar (next to “All categories”)', 'ish' ),
				'footer_service' => __( 'Footer: customer service', 'ish' ),
				'footer_about'   => __( 'Footer: about ISH and legal', 'ish' ),
			)
		);

		add_image_size( 'ish-hero', 1400, 700, true );
		add_image_size( 'ish-tile', 360, 360, false );
	}
);

/**
 * Lean <head>: no emoji script, no oEmbed discovery, no generator tag.
 */
add_action(
	'init',
	function () {
		remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
		remove_action( 'wp_print_styles', 'print_emoji_styles' );
		remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
		remove_action( 'admin_print_styles', 'print_emoji_styles' );
		remove_action( 'wp_head', 'wp_generator' );
		remove_action( 'wp_head', 'wlwmanifest_link' );
		remove_action( 'wp_head', 'rsd_link' );
		remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
		remove_action( 'wp_head', 'wp_shortlink_wp_head' );
	}
);

add_filter( 'the_generator', '__return_empty_string' );

/**
 * Body classes the CSS relies on.
 */
add_filter(
	'body_class',
	function ( $classes ) {
		$classes[] = 'ish';
		if ( is_front_page() ) {
			$classes[] = 'ish-home';
		}
		return $classes;
	}
);

/**
 * Page title separator.
 */
add_filter(
	'document_title_separator',
	function () {
		return '|';
	}
);

/**
 * Logo markup: custom logo or the bundled ISH logo.
 */
function ish_logo() {
	$name = get_bloginfo( 'name' );
	echo '<a class="logo" href="' . esc_url( home_url( '/' ) ) . '" rel="home" aria-label="' . esc_attr( $name ) . '">';
	$id = get_theme_mod( 'custom_logo' );
	if ( $id ) {
		echo wp_get_attachment_image( $id, 'full', false, array( 'alt' => $name, 'fetchpriority' => 'high', 'loading' => 'eager' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
	} else {
		echo '<img src="' . esc_url( ISH_URI . '/assets/img/logo.png' ) . '" width="69" height="64" alt="' . esc_attr( $name ) . '" fetchpriority="high">';
	}
	echo '</a>';
}

/**
 * Fallback for footer menus when none is assigned: link the core pages
 * that exist (created by Appearance > ISH setup).
 *
 * @param array $args wp_nav_menu args.
 */
function ish_menu_fallback( $args ) {
	$loc   = $args['theme_location'] ?? '';
	$slugs = 'footer_about' === $loc
		? array( 'over-ons', 'algemene-voorwaarden', 'privacybeleid', 'cookiebeleid', 'herroepingsrecht' )
		: array( 'veelgestelde-vragen', 'levering-verzending', 'prijsgarantie', 'zakelijk', 'bedrukken-met-logo', 'contact' );
	echo '<ul class="menu">';
	foreach ( $slugs as $slug ) {
		$page = get_page_by_path( $slug );
		if ( $page ) {
			printf( '<li><a href="%s">%s</a></li>', esc_url( get_permalink( $page ) ), esc_html( get_the_title( $page ) ) );
		}
	}
	if ( 'footer_service' === $loc && function_exists( 'wc_get_page_permalink' ) ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( wc_get_page_permalink( 'myaccount' ) ), esc_html__( 'My account', 'ish' ) );
	}
	echo '</ul>';
}
