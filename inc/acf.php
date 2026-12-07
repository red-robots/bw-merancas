<?php
/**
 * ACF: options page + Local JSON save/load points.
 *
 * @package bellaworks
 */

/**
 * Global Options: footer address + phone, social links, anything site-wide.
 */
function bellaworks_acf_options_page() {
	if ( ! function_exists( 'acf_add_options_page' ) ) {
		return;
	}
	acf_add_options_page( array(
		'page_title' => 'Global Options',
		'menu_title' => 'Global Options',
		'menu_slug'  => 'acf-options',
		'capability' => 'manage_options',
		'redirect'   => false,
	) );
}
add_action( 'acf/init', 'bellaworks_acf_options_page' );

/**
 * Local JSON: field groups edited in the admin write to /acf-json (commit it).
 */
function bellaworks_acf_json_save_point( $path ) {
	return get_stylesheet_directory() . '/acf-json';
}
add_filter( 'acf/settings/save_json', 'bellaworks_acf_json_save_point' );

function bellaworks_acf_json_load_point( $paths ) {
	unset( $paths[0] );
	$paths[] = get_stylesheet_directory() . '/acf-json';
	return $paths;
}
add_filter( 'acf/settings/load_json', 'bellaworks_acf_json_load_point' );
