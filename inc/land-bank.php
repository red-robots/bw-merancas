<?php
/**
 * Land bank sites: map pin lookup on save, admin columns, and the data the
 * Equitable Housing sections share (parts-flexible/land_bank_sites.php, land_bank_map.php).
 *
 * Pins come from Mecklenburg County parcel data (by PID), or the U.S. Census
 * geocoder (by address) for a site without PIDs. Both are free and need no key.
 * The result is saved on the site, so the public map never calls these services.
 *
 * @package bellaworks
 */

define( 'BELLAWORKS_PARCEL_SERVICE', 'https://gis.charlottenc.gov/arcgis/rest/services/CountyData/Parcels/MapServer/0/query' );
define( 'BELLAWORKS_CENSUS_GEOCODER', 'https://geocoding.geo.census.gov/geocoder/locations/onelineaddress' );

/**
 * Center point of one or more parcels, from their PIDs. Returns array( lat, lng ) or a WP_Error.
 */
function bellaworks_parcels_center( $pids ) {
	$pids = array_filter( array_map( 'trim', preg_split( '/[\s,&;]+/', (string) $pids ) ) );
	$pids = array_values( array_filter( $pids, function ( $p ) {
		return preg_match( '/^[0-9A-Za-z]{6,12}$/', $p );
	} ) );
	if ( ! $pids ) {
		return new WP_Error( 'no_pids', 'No PIDs to look up.' );
	}
	$quoted   = array_map( function ( $p ) {
		return "'" . $p . "'";
	}, $pids );
	$response = wp_remote_get( add_query_arg( array(
		'where'          => rawurlencode( 'PID IN (' . implode( ',', $quoted ) . ')' ),
		'outFields'      => 'PID',
		'returnGeometry' => 'true',
		'outSR'          => '4326',
		'f'              => 'geojson',
	), BELLAWORKS_PARCEL_SERVICE ), array( 'timeout' => 20 ) );
	if ( is_wp_error( $response ) ) {
		return $response;
	}
	$data = json_decode( wp_remote_retrieve_body( $response ), true );
	if ( empty( $data['features'] ) ) {
		return new WP_Error( 'not_found', 'The county parcel data has no parcels with those PIDs.' );
	}

	// Center of the box around every corner of every parcel.
	$min_lat = 90;
	$max_lat = -90;
	$min_lng = 180;
	$max_lng = -180;
	$found   = array();
	foreach ( $data['features'] as $feature ) {
		$found[] = isset( $feature['properties']['PID'] ) ? $feature['properties']['PID'] : '';
		$coords  = isset( $feature['geometry']['coordinates'] ) ? $feature['geometry']['coordinates'] : array();
		$stack   = array( $coords );
		while ( $stack ) {
			$c = array_pop( $stack );
			if ( is_array( $c ) && 2 <= count( $c ) && is_numeric( $c[0] ) && is_numeric( $c[1] ) ) {
				$min_lng = min( $min_lng, $c[0] );
				$max_lng = max( $max_lng, $c[0] );
				$min_lat = min( $min_lat, $c[1] );
				$max_lat = max( $max_lat, $c[1] );
			} elseif ( is_array( $c ) ) {
				foreach ( $c as $child ) {
					$stack[] = $child;
				}
			}
		}
	}
	if ( $min_lat > $max_lat ) {
		return new WP_Error( 'no_geometry', 'The parcels came back without a location.' );
	}
	$missing = array_diff( $pids, $found );
	return array(
		'lat'     => round( ( $min_lat + $max_lat ) / 2, 6 ),
		'lng'     => round( ( $min_lng + $max_lng ) / 2, 6 ),
		'missing' => array_values( $missing ),
	);
}

/**
 * Point for a street address (U.S. Census geocoder). Returns array( lat, lng ) or a WP_Error.
 */
function bellaworks_address_point( $address ) {
	$address = trim( (string) $address );
	if ( ! $address ) {
		return new WP_Error( 'no_address', 'No address to look up.' );
	}
	$response = wp_remote_get( add_query_arg( array(
		'address'   => rawurlencode( $address ),
		'benchmark' => 'Public_AR_Current',
		'format'    => 'json',
	), BELLAWORKS_CENSUS_GEOCODER ), array( 'timeout' => 20 ) );
	if ( is_wp_error( $response ) ) {
		return $response;
	}
	$data = json_decode( wp_remote_retrieve_body( $response ), true );
	if ( empty( $data['result']['addressMatches'][0]['coordinates'] ) ) {
		return new WP_Error( 'not_found', 'The Census address lookup couldn\'t find that address.' );
	}
	$c = $data['result']['addressMatches'][0]['coordinates'];
	return array( 'lat' => round( $c['y'], 6 ), 'lng' => round( $c['x'], 6 ), 'missing' => array() );
}

/**
 * On save: look up the pin unless "Keep my pin" is on. Only calls out when the PIDs or
 * address changed since the last lookup, or there's no pin yet.
 */
function bellaworks_land_bank_lookup_on_save( $post_id ) {
	if ( 'land_bank_site' !== get_post_type( $post_id ) || wp_is_post_revision( $post_id ) || ! function_exists( 'get_field' ) ) {
		return;
	}
	if ( get_field( 'pin_lock', $post_id ) ) {
		return;
	}
	$pids    = (string) get_field( 'pids', $post_id );
	$address = (string) get_field( 'address', $post_id );
	$source  = md5( $pids . '|' . $address );
	$has_pin = get_field( 'lat', $post_id ) && get_field( 'lng', $post_id );
	if ( $has_pin && get_post_meta( $post_id, '_bw_pin_source', true ) === $source ) {
		return;
	}

	$result = ( trim( $pids ) ) ? bellaworks_parcels_center( $pids ) : new WP_Error( 'no_pids', '' );
	if ( is_wp_error( $result ) && trim( $address ) ) {
		$result = bellaworks_address_point( $address );
	}

	if ( is_wp_error( $result ) ) {
		$message = $result->get_error_message() ? $result->get_error_message() : 'Add PIDs or an address.';
		set_transient( 'bw_pin_notice_' . get_current_user_id(), array( 'error', 'Map pin not updated: ' . $message . ' The pin stays where it was; you can type a latitude and longitude instead.' ), 60 );
		return;
	}
	update_field( 'lat', $result['lat'], $post_id );
	update_field( 'lng', $result['lng'], $post_id );
	update_post_meta( $post_id, '_bw_pin_source', $source );
	$note = ( $result['missing'] ) ? ' These PIDs weren\'t found and were skipped: ' . implode( ', ', $result['missing'] ) . '.' : '';
	set_transient( 'bw_pin_notice_' . get_current_user_id(), array( ( $note ? 'warning' : 'success' ), 'Map pin placed.' . $note ), 60 );
}
add_action( 'acf/save_post', 'bellaworks_land_bank_lookup_on_save', 20 );

function bellaworks_land_bank_admin_notice() {
	$key    = 'bw_pin_notice_' . get_current_user_id();
	$notice = get_transient( $key );
	if ( ! $notice ) {
		return;
	}
	delete_transient( $key );
	printf( '<div class="notice notice-%s is-dismissible"><p>%s</p></div>', esc_attr( $notice[0] ), esc_html( $notice[1] ) );
}
add_action( 'admin_notices', 'bellaworks_land_bank_admin_notice' );

/**
 * Admin list: order number, PIDs, acres, pin status. Sorted by Order.
 */
function bellaworks_land_bank_columns( $columns ) {
	return array(
		'cb'      => $columns['cb'],
		'bw_num'  => '#',
		'title'   => $columns['title'],
		'bw_pids' => 'PIDs',
		'bw_acre' => 'Acres',
		'bw_status' => 'Status',
		'bw_pin'  => 'Map pin',
	);
}
add_filter( 'manage_land_bank_site_posts_columns', 'bellaworks_land_bank_columns' );

function bellaworks_land_bank_column_content( $column, $post_id ) {
	if ( ! function_exists( 'get_field' ) ) {
		return;
	}
	if ( 'bw_num' === $column ) {
		$sites = bellaworks_land_bank_sites();
		foreach ( $sites as $s ) {
			if ( $s['id'] === $post_id ) {
				echo (int) $s['number'];
			}
		}
	} elseif ( 'bw_pids' === $column ) {
		echo esc_html( get_field( 'pids', $post_id ) );
	} elseif ( 'bw_acre' === $column ) {
		echo esc_html( get_field( 'acres', $post_id ) );
	} elseif ( 'bw_status' === $column ) {
		echo esc_html( bellaworks_land_bank_label( ( 'granted' === get_field( 'status', $post_id ) ) ? 'granted' : 'holding' ) );
	} elseif ( 'bw_pin' === $column ) {
		echo ( get_field( 'lat', $post_id ) && get_field( 'lng', $post_id ) ) ? '&#10003;' : '<strong style="color:#b3261e">Missing</strong>';
	}
}
add_action( 'manage_land_bank_site_posts_custom_column', 'bellaworks_land_bank_column_content', 10, 2 );

function bellaworks_land_bank_admin_order( $query ) {
	if ( is_admin() && $query->is_main_query() && 'land_bank_site' === $query->get( 'post_type' ) && ! $query->get( 'orderby' ) ) {
		$query->set( 'orderby', array( 'menu_order' => 'ASC', 'title' => 'ASC' ) );
	}
}
add_action( 'pre_get_posts', 'bellaworks_land_bank_admin_order' );

/**
 * Published sites in display order, numbered 1, 2, 3… (the number on the card and the pin).
 */
function bellaworks_land_bank_sites() {
	static $sites = null;
	if ( null !== $sites ) {
		return $sites;
	}
	$sites = array();
	$posts = get_posts( array(
		'post_type'      => 'land_bank_site',
		'post_status'    => 'publish',
		'posts_per_page' => -1,
		'orderby'        => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
		'no_found_rows'  => true,
	) );
	// In Holding sites first, then Granted, each in admin order; numbered in that order so
	// the numbers read 1, 2, 3… down the page and match the map pins.
	$groups = array( 'holding' => array(), 'granted' => array() );
	foreach ( $posts as $p ) {
		$get     = function ( $name ) use ( $p ) {
			return function_exists( 'get_field' ) ? get_field( $name, $p->ID ) : '';
		};
		$status  = ( 'granted' === $get( 'status' ) ) ? 'granted' : 'holding';
		$pids    = array_values( array_filter( array_map( 'trim', preg_split( '/[,&;]+/', (string) $get( 'pids' ) ) ) ) );
		$groups[ $status ][] = array(
			'id'         => $p->ID,
			'name'       => get_the_title( $p ),
			'slug'       => $p->post_name,
			'status'     => $status,
			'granted_to' => ( 'granted' === $status ) ? trim( (string) $get( 'granted_to' ) ) : '',
			'video_url'  => trim( (string) $get( 'video_url' ) ),
			'video_text' => trim( (string) $get( 'video_text' ) ),
			'photo'      => $get( 'photo' ),
			'pids'       => $pids,
			'acres'      => (string) $get( 'acres' ),
			'lat'        => (float) $get( 'lat' ),
			'lng'        => (float) $get( 'lng' ),
		);
	}
	$n = 1;
	foreach ( array_merge( $groups['holding'], $groups['granted'] ) as $s ) {
		$s['number'] = $n++;
		$sites[]     = $s;
	}
	return $sites;
}

/**
 * Group names ("In Holding", "Granted"), editable in Global Options → Land Bank.
 */
function bellaworks_land_bank_label( $status ) {
	$defaults = array(
		'holding' => __( 'In Holding', 'bellaworks' ),
		'granted' => __( 'Granted', 'bellaworks' ),
	);
	$status = isset( $defaults[ $status ] ) ? $status : 'holding';
	$label  = trim( (string) bellaworks_option( 'land_bank_label_' . $status, '' ) );
	return ( '' !== $label ) ? $label : $defaults[ $status ];
}

/**
 * Map library, only on pages with a Land Bank Map section: Google Maps when a key is set in
 * Global Options → Maps, otherwise Leaflet with OpenStreetMap (free, no key).
 */
function bellaworks_google_maps_key() {
	return trim( (string) bellaworks_option( 'google_maps_api_key', '' ) );
}

function bellaworks_land_bank_map_assets() {
	if ( ! is_singular() || ! function_exists( 'get_field' ) ) {
		return;
	}
	$sections = get_field( 'flexible_content', get_queried_object_id() );
	$has_map  = false;
	foreach ( (array) $sections as $s ) {
		if ( isset( $s['acf_fc_layout'] ) && 'land_bank_map' === $s['acf_fc_layout'] && empty( $s['disable_section'] ) ) {
			$has_map = true;
		}
	}
	if ( ! $has_map ) {
		return;
	}
	$key = bellaworks_google_maps_key();
	if ( $key ) {
		// custom.js waits for the 'bw:google-maps' event, so the load order doesn't matter.
		wp_register_script( 'google-maps', add_query_arg( array(
			'key'      => rawurlencode( $key ),
			'loading'  => 'async',
			'callback' => 'bellaworksGoogleMapsReady',
		), 'https://maps.googleapis.com/maps/api/js' ), array(), null, array( 'strategy' => 'async', 'in_footer' => true ) );
		wp_add_inline_script( 'google-maps', 'window.bellaworksGoogleMapsReady=function(){window.bellaworksGoogleMapsLoaded=true;document.dispatchEvent(new Event("bw:google-maps"));};', 'before' );
		wp_enqueue_script( 'google-maps' );
		return;
	}
	wp_enqueue_style( 'leaflet', 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css', array(), '1.9.4' );
	wp_enqueue_script( 'leaflet', 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js', array(), '1.9.4', true );
	// custom.js runs the map; make sure Leaflet loads first.
	$custom = wp_scripts()->query( 'bellaworks-custom' );
	if ( $custom ) {
		$custom->deps[] = 'leaflet';
	}
}
add_action( 'wp_enqueue_scripts', 'bellaworks_land_bank_map_assets', 20 );
