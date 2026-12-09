<?php
/**
 * Theme setup: supports, menus, image sizes, content width.
 *
 * @package bellaworks
 */

if ( ! function_exists( 'bellaworks_setup' ) ) :
function bellaworks_setup() {
	load_theme_textdomain( 'bellaworks', get_template_directory() . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );

	register_nav_menus( array(
		'primary_left'  => esc_html__( 'Header, left of logo', 'bellaworks' ),  // About, Our Work (+ dropdown)
		'primary_right' => esc_html__( 'Header, right of logo', 'bellaworks' ), // FAQs, Contact (Apply button is in Global Options)
		'footer'  => esc_html__( 'Footer', 'bellaworks' ),  // footer: Privacy Policy, Accessibility...
	) );

	add_theme_support( 'html5', array(
		'search-form',
		'gallery',
		'caption',
		'style',
		'script',
	) );

	// Name image sizes after their job, not their dimensions.
	add_image_size( 'bellaworks-square', 900, 900, true );   // text + photo rows, cards
	add_image_size( 'bellaworks-banner', 2400, 0, false );   // full-width heroes and photo bands (no crop)
	add_image_size( 'bellaworks-tile', 720, 1200, true );    // Photo Tiles (portrait)
}
endif;
add_action( 'after_setup_theme', 'bellaworks_setup' );

/**
 * Content width.
 */
function bellaworks_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'bellaworks_content_width', 1200 );
}
add_action( 'after_setup_theme', 'bellaworks_content_width', 0 );

/**
 * Pages whose first visible section is a Hero or a Page Title Band: that section's
 * title is the page's <h1>, so page.php doesn't print its own.
 */
function bellaworks_has_hero( $post_id = null ) {
	if ( ! is_singular() || ! function_exists( 'get_field' ) ) {
		return false;
	}
	$post_id  = ( $post_id ) ? $post_id : get_queried_object_id();
	$sections = get_field( 'flexible_content', $post_id );
	if ( ! $sections ) {
		return false;
	}
	foreach ( $sections as $section ) {
		if ( ! empty( $section['disable_section'] ) ) {
			continue;
		}
		if ( 'page_header' === $section['acf_fc_layout'] ) {
			return true; // falls back to the page title
		}
		if ( 'columns' === $section['acf_fc_layout'] && ! empty( $section['title'] ) ) {
			return true; // its title is the page's h1 (Apply)
		}
		return ( 'hero' === $section['acf_fc_layout'] && ! empty( $section['title'] ) );
	}
	return false;
}

function bellaworks_body_classes_hero( $classes ) {
	$classes[] = bellaworks_has_hero() ? 'has-hero' : 'no-hero';
	return $classes;
}
add_filter( 'body_class', 'bellaworks_body_classes_hero' );
