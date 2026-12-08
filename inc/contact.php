<?php
/**
 * Contact page helpers: the office map pin for the Contact Form + Map section.
 *
 * The pin is looked up from the address (U.S. Census geocoder, bellaworks_address_point()
 * in inc/land-bank.php) the first time the page is shown after the address changes, then
 * saved, so the map never calls the lookup service again for that address.
 *
 * @package bellaworks
 */

/**
 * Latitude and longitude for an address, or null when it can't be found.
 */
function bellaworks_office_pin( $address ) {
	$address = trim( preg_replace( '/\s+/', ' ', (string) $address ) );
	if ( ! $address ) {
		return null;
	}
	$key   = md5( $address );
	$saved = get_option( 'bellaworks_office_pins', array() );
	if ( isset( $saved[ $key ] ) ) {
		return $saved[ $key ];
	}
	// Don't retry a failed lookup on every page view.
	if ( get_transient( 'bw_office_pin_failed_' . $key ) ) {
		return null;
	}
	$point = bellaworks_address_point( $address );
	if ( is_wp_error( $point ) ) {
		set_transient( 'bw_office_pin_failed_' . $key, 1, HOUR_IN_SECONDS );
		return null;
	}
	$saved           = array( $key => array( 'lat' => $point['lat'], 'lng' => $point['lng'] ) ); // keep only the current address
	update_option( 'bellaworks_office_pins', $saved, false );
	return $saved[ $key ];
}

/**
 * Google Maps directions link for an address (a plain link, no Google embed or key).
 */
function bellaworks_directions_url( $address ) {
	return 'https://www.google.com/maps/dir/?api=1&destination=' . rawurlencode( trim( preg_replace( '/\s+/', ' ', (string) $address ) ) );
}

/**
 * Gravity Forms required note: "* indicates required fields" (no quote marks, as in the design).
 */
function bellaworks_required_legend() {
	return '<span class="gfield_required gfield_required_asterisk">*</span> ' . esc_html__( 'indicates required fields', 'bellaworks' );
}
add_filter( 'gform_required_legend', 'bellaworks_required_legend' );
