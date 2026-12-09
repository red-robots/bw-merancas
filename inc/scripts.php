<?php
/**
 * Enqueue scripts and styles. Every enqueue for the theme lives here.
 *
 * @package bellaworks
 */

function bellaworks_scripts() {
	$dir = get_template_directory_uri();

	// Cache-bust compiled assets by modification time (no stale CSS/JS while building).
	$css_file = get_stylesheet_directory() . '/style.css';
	$js_file  = get_template_directory() . '/assets/js/custom.min.js';
	$ver_css  = file_exists( $css_file ) ? filemtime( $css_file ) : null;
	$ver_js   = file_exists( $js_file ) ? filemtime( $js_file ) : null;

	// Google Fonts (keep in sync with $font_display / $font_body in _variables.scss).
	wp_enqueue_style( 'bellaworks-fonts', 'https://fonts.googleapis.com/css2?family=Source+Serif+4:ital,opsz,wght@0,8..60,400..700;1,8..60,400..700&family=Source+Sans+3:wght@400;500;600;700&display=swap', array(), null );
	wp_enqueue_style( 'bellaworks-style', get_stylesheet_uri(), array( 'bellaworks-fonts' ), $ver_css );

	// jQuery from the CDN, in the head (custom.js and plugins depend on it).
	wp_deregister_script( 'jquery' );
	wp_register_script( 'jquery', 'https://code.jquery.com/jquery-3.7.1.min.js', false, '3.7.1', false );
	wp_enqueue_script( 'jquery' );

	wp_enqueue_script( 'bellaworks-custom', $dir . '/assets/js/custom.min.js', array( 'jquery' ), $ver_js, true );

	wp_localize_script( 'bellaworks-custom', 'frontajax', array(
		'ajaxurl' => admin_url( 'admin-ajax.php' ),
	) );
}
add_action( 'wp_enqueue_scripts', 'bellaworks_scripts' );

/**
 * Scroll reveal (.js-reveal sections, .reveal items; custom.js shows them in view).
 * Flags <html> before the page paints so items start hidden instead of flashing.
 * Skipped for visitors who ask for reduced motion and for old browsers.
 */
function bellaworks_reveal_flag() {
	echo "<script>if(window.IntersectionObserver&&!(window.matchMedia&&matchMedia('(prefers-reduced-motion: reduce)').matches)){document.documentElement.className+=' has-reveal';}</script>\n";
}
add_action( 'wp_head', 'bellaworks_reveal_flag', 1 );

/**
 * Preconnect to Google Fonts so the font CSS starts downloading sooner.
 */
function bellaworks_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'bellaworks_resource_hints', 10, 2 );
