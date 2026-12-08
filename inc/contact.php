<?php
/**
 * Contact page helpers.
 *
 * @package bellaworks
 */

/**
 * Google Maps embed URL for an address. This is Google's keyless embed (the same map
 * as "Share → Embed a map"), so there's no API key or billing account to manage.
 */
function bellaworks_google_map_embed_url( $address, $zoom = 15 ) {
	$address = trim( preg_replace( '/\s+/', ' ', (string) $address ) );
	return 'https://maps.google.com/maps?q=' . rawurlencode( $address ) . '&z=' . (int) $zoom . '&output=embed';
}

/**
 * Gravity Forms required note: "* indicates required fields" (no quote marks, as in the design).
 */
function bellaworks_required_legend() {
	return '<span class="gfield_required gfield_required_asterisk">*</span> ' . esc_html__( 'indicates required fields', 'bellaworks' );
}
add_filter( 'gform_required_legend', 'bellaworks_required_legend' );
