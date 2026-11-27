<?php
/**
 * Sylvie Sorrow theme setup.
 *
 * Your text and links live in inc/site-data.php. You shouldn't need to
 * change anything in this file.
 *
 * @package Sylvie_Sorrow
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SS_VERSION', '1.0.0' );

require_once get_template_directory() . '/inc/site-data.php';
require_once get_template_directory() . '/inc/template-tags.php';

/**
 * Basic theme features.
 */
function ss_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'html5', array( 'style', 'script' ) );
	add_theme_support( 'responsive-embeds' );
}
add_action( 'after_setup_theme', 'ss_setup' );

/**
 * Google Fonts: Grenze Gotisch for display type, Jost for everything else.
 */
function ss_fonts_url() {
	return 'https://fonts.googleapis.com/css2?family=Grenze+Gotisch:wght@600;700&family=Jost:wght@400;500;600&display=swap';
}

/**
 * Styles and scripts.
 */
function ss_enqueue_assets() {
	wp_enqueue_style( 'ss-fonts', ss_fonts_url(), array(), null );
	wp_enqueue_style( 'sylvie-sorrow', get_stylesheet_uri(), array( 'ss-fonts' ), SS_VERSION );
	wp_enqueue_script( 'sylvie-sorrow', ss_asset( 'js/site.js' ), array(), SS_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'ss_enqueue_assets' );

/**
 * Keep caching/optimisation plugins (LiteSpeed Cache on Hostinger, Cloudflare)
 * from delaying the age gate script, so the "I'm 18 or older" button always works.
 *
 * @param string $tag    Script tag HTML.
 * @param string $handle Script handle.
 */
function ss_script_attributes( $tag, $handle ) {
	if ( 'sylvie-sorrow' === $handle ) {
		$tag = str_replace( '<script ', '<script data-no-optimize="1" data-no-defer="1" data-cfasync="false" ', $tag );
	}
	return $tag;
}
add_filter( 'script_loader_tag', 'ss_script_attributes', 10, 2 );

/**
 * Connect to Google Fonts early.
 *
 * @param array  $urls          URLs to print for resource hints.
 * @param string $relation_type The relation type the URLs are printed for.
 */
function ss_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = array( 'href' => 'https://fonts.googleapis.com' );
		$urls[] = array(
			'href' => 'https://fonts.gstatic.com',
			'crossorigin',
		);
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'ss_resource_hints', 10, 2 );

/**
 * Browser tab titles: "Sylvie Sorrow" on the home page, "Page – Sylvie Sorrow" elsewhere.
 *
 * @param array $parts Title parts.
 */
function ss_document_title( $parts ) {
	$brand = ss_brand();
	$pages = ss_link_pages();
	$slug  = ss_current_slug();

	if ( 'home' === $slug ) {
		return array( 'title' => $brand['name'] );
	}
	if ( isset( $pages[ $slug ] ) ) {
		$parts['title'] = $pages[ $slug ]['title'];
	}
	$parts['site'] = $brand['name'];
	unset( $parts['tagline'] );
	return $parts;
}
add_filter( 'document_title_parts', 'ss_document_title' );

/**
 * Description, adult-content labels and a favicon in the page head.
 */
function ss_head_meta() {
	$brand = ss_brand();
	$pages = ss_link_pages();
	$slug  = ss_current_slug();
	$desc  = isset( $pages[ $slug ]['description'] ) ? $pages[ $slug ]['description'] : $brand['description'];

	// Leave the description to an SEO plugin if one is active.
	if ( ! defined( 'WPSEO_VERSION' ) && ! class_exists( 'RankMath' ) ) {
		echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
	}
	// Labels that let parental-control filters and SafeSearch recognise an adult site.
	echo '<meta name="rating" content="adult">' . "\n";
	echo '<meta name="RATING" content="RTA-5042-1996-1400-1577-RTA">' . "\n";
	echo '<meta name="theme-color" content="#1b0a26">' . "\n";

	if ( ! has_site_icon() ) {
		echo '<link rel="icon" type="image/svg+xml" href="' . esc_url( ss_asset( 'favicon.svg' ) ) . '">' . "\n";
	}
}
add_action( 'wp_head', 'ss_head_meta', 1 );

/**
 * When the theme is activated, create the Social media, Content, Payments
 * and Contact pages (any that don't exist yet).
 */
function ss_create_pages() {
	foreach ( ss_link_pages() as $slug => $page ) {
		if ( get_page_by_path( $slug, OBJECT, 'page' ) ) {
			continue;
		}
		wp_insert_post(
			array(
				'post_title'     => $page['title'],
				'post_name'      => $slug,
				'post_status'    => 'publish',
				'post_type'      => 'page',
				'post_content'   => '',
				'comment_status' => 'closed',
			)
		);
	}
}

/**
 * Activation: create pages and show a one-time notice.
 */
function ss_on_activate() {
	ss_create_pages();
	set_transient( 'ss_theme_activated', 1, 5 * MINUTE_IN_SECONDS );
}
add_action( 'after_switch_theme', 'ss_on_activate' );

/**
 * One-time "you're all set" notice after activation.
 */
function ss_activation_notice() {
	if ( ! get_transient( 'ss_theme_activated' ) ) {
		return;
	}
	delete_transient( 'ss_theme_activated' );
	printf(
		'<div class="notice notice-success is-dismissible"><p>%1$s <a href="%2$s">%3$s</a></p></div>',
		esc_html__( 'The Sylvie Sorrow theme is on, and your Social media, Content, Payments and Contact pages are ready.', 'sylvie-sorrow' ),
		esc_url( home_url( '/' ) ),
		esc_html__( 'View your site', 'sylvie-sorrow' )
	);
}
add_action( 'admin_notices', 'ss_activation_notice' );
