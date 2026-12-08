<?php
/**
 * Custom Post Types + Taxonomies.
 *
 * Add an entry to the $post_types / $taxonomies arrays — don't write
 * register_post_type() inline. Dashicons: https://developer.wordpress.org/resource/dashicons/
 *
 * @package bellaworks
 */

function bellaworks_post_types() {
	$post_types = array(
		// Grantees: listed on the Grantees page (Grantee List section). No page of their own;
		// each one links out to the organization's website.
		array(
			'post_type'     => 'grantee',
			'menu_name'     => 'Grantees',
			'plural'        => 'Grantees',
			'single'        => 'Grantee',
			'menu_icon'     => 'dashicons-heart',
			'supports'      => array( 'title' ),
			'public'        => false,
			'menu_position' => 21,
		),
		// Land bank sites: cards + numbered pins on the Equitable Housing page. The map pin is
		// looked up from the PIDs (or address) when a site is saved (inc/land-bank.php).
		// Drag to reorder (Order field); the order is the number on the card and the pin.
		array(
			'post_type'     => 'land_bank_site',
			'menu_name'     => 'Land Bank',
			'plural'        => 'Land Bank Sites',
			'single'        => 'Land Bank Site',
			'menu_icon'     => 'dashicons-location-alt',
			'supports'      => array( 'title', 'page-attributes' ),
			'public'        => false,
			'menu_position' => 22,
		),
		// Example — uncomment and edit:
		// array(
		// 	'post_type'   => 'team',
		// 	'menu_name'   => 'Team',
		// 	'plural'      => 'Team Members',
		// 	'single'      => 'Team Member',
		// 	'menu_icon'   => 'dashicons-groups',
		// 	'supports'    => array( 'title', 'page-attributes' ),
		// 	'has_archive' => false,                         // optional
		// 	'rewrite'     => array( 'slug' => 'our-team' ), // optional
		// ),
	);

	foreach ( $post_types as $p ) {
		$p_type = ( isset( $p['post_type'] ) && $p['post_type'] ) ? $p['post_type'] : '';
		if ( ! $p_type ) {
			continue;
		}
		$single_name   = ( isset( $p['single'] ) && $p['single'] ) ? $p['single'] : 'Custom Post';
		$plural_name   = ( isset( $p['plural'] ) && $p['plural'] ) ? $p['plural'] : 'Custom Posts';
		$menu_name     = ( isset( $p['menu_name'] ) && $p['menu_name'] ) ? $p['menu_name'] : $plural_name;
		$menu_icon     = ( isset( $p['menu_icon'] ) && $p['menu_icon'] ) ? $p['menu_icon'] : 'dashicons-admin-post';
		$supports      = ( isset( $p['supports'] ) && $p['supports'] ) ? $p['supports'] : array( 'title', 'editor', 'custom-fields', 'thumbnail' );
		$menu_position = ( isset( $p['menu_position'] ) && $p['menu_position'] ) ? $p['menu_position'] : 20;

		$labels = array(
			'name'               => $plural_name,
			'singular_name'      => $single_name,
			'add_new'            => 'Add New',
			'add_new_item'       => 'Add New ' . $single_name,
			'edit_item'          => 'Edit ' . $single_name,
			'new_item'           => 'New ' . $single_name,
			'view_item'          => 'View ' . $single_name,
			'search_items'       => 'Search ' . $plural_name,
			'not_found'          => 'No ' . $plural_name . ' found',
			'not_found_in_trash' => 'No ' . $plural_name . ' found in Trash',
			'menu_name'          => $menu_name,
		);

		register_post_type( $p_type, array(
			'labels'             => $labels,
			'public'             => ( isset( $p['public'] ) ) ? $p['public'] : true,
			'publicly_queryable' => ( isset( $p['public'] ) ) ? $p['public'] : true,
			'show_ui'            => true,
			'show_in_menu'       => true,
			'show_in_rest'       => true,
			'query_var'          => true,
			'rewrite'            => ( isset( $p['rewrite'] ) && $p['rewrite'] ) ? $p['rewrite'] : true,
			'capability_type'    => 'post',
			'has_archive'        => ( isset( $p['has_archive'] ) ) ? $p['has_archive'] : false,
			'hierarchical'       => false, // false acts like posts, true acts like pages
			'menu_position'      => $menu_position,
			'menu_icon'          => $menu_icon,
			'supports'           => $supports,
		) );
	}
}
add_action( 'init', 'bellaworks_post_types', 1 );

/**
 * Hierarchical taxonomies (like categories).
 */
function bellaworks_taxonomies() {
	$taxonomies = array(
		// Grantee filters. The Grantee List section builds its dropdowns from these terms.
		array(
			'post_type' => array( 'grantee' ),
			'menu_name' => 'Core Interests',
			'plural'    => 'Core Interests',
			'single'    => 'Core Interest',
			'taxonomy'  => 'core_interest',
			'public'    => false,
		),
		array(
			'post_type' => array( 'grantee' ),
			'menu_name' => 'Geographies',
			'plural'    => 'Geographies Served',
			'single'    => 'Geography Served',
			'taxonomy'  => 'geography',
			'public'    => false,
		),
		// Example — uncomment and edit:
		// array(
		// 	'post_type' => array( 'team' ),
		// 	'menu_name' => 'Departments',
		// 	'plural'    => 'Departments',
		// 	'single'    => 'Department',
		// 	'taxonomy'  => 'department',
		// ),
	);

	foreach ( $taxonomies as $t ) {
		$taxonomy = ( isset( $t['taxonomy'] ) && $t['taxonomy'] ) ? $t['taxonomy'] : '';
		if ( ! $taxonomy ) {
			continue;
		}
		$single_name = ( isset( $t['single'] ) && $t['single'] ) ? $t['single'] : 'Category';
		$plural_name = ( isset( $t['plural'] ) && $t['plural'] ) ? $t['plural'] : 'Categories';
		$menu_name   = ( isset( $t['menu_name'] ) && $t['menu_name'] ) ? $t['menu_name'] : $plural_name;
		$rewrite     = ( isset( $t['rewrite'] ) && $t['rewrite'] ) ? $t['rewrite'] : $taxonomy;

		register_taxonomy( $taxonomy, $t['post_type'], array(
			'hierarchical'      => true,
			'labels'            => array(
				'name'          => $menu_name,
				'singular_name' => $single_name,
				'search_items'  => 'Search ' . $plural_name,
				'all_items'     => 'All ' . $plural_name,
				'edit_item'     => 'Edit ' . $single_name,
				'update_item'   => 'Update ' . $single_name,
				'add_new_item'  => 'Add New ' . $single_name,
				'new_item_name' => 'New ' . $single_name,
			),
			'show_admin_column' => ( isset( $t['show_admin_column'] ) ) ? $t['show_admin_column'] : true,
			'query_var'         => true,
			'show_ui'           => true,
			'show_in_rest'      => true,
			'public'            => ( isset( $t['public'] ) ) ? $t['public'] : true,
			'rewrite'           => array( 'slug' => $rewrite ),
		) );
	}
}
add_action( 'init', 'bellaworks_taxonomies', 0 );

/**
 * Photo column in the admin list for post types that have an ACF image field.
 * Map post type => ACF image field name.
 */
function bellaworks_photo_column_fields() {
	return array(
		// 'team' => 'photo',
	);
}

function bellaworks_photo_columns( $columns ) {
	$screen = get_current_screen();
	$fields = bellaworks_photo_column_fields();
	if ( ! $screen || ! isset( $fields[ $screen->post_type ] ) ) {
		return $columns;
	}
	$new = array();
	foreach ( $columns as $key => $label ) {
		$new[ $key ] = $label;
		if ( 'title' === $key ) {
			$new['bw_photo'] = __( 'Photo', 'bellaworks' );
		}
	}
	return $new;
}
add_filter( 'manage_posts_columns', 'bellaworks_photo_columns' );

function bellaworks_photo_column_content( $column, $post_id ) {
	if ( 'bw_photo' !== $column || ! function_exists( 'get_field' ) ) {
		return;
	}
	$fields = bellaworks_photo_column_fields();
	$type   = get_post_type( $post_id );
	$img    = isset( $fields[ $type ] ) ? get_field( $fields[ $type ], $post_id ) : '';
	if ( $img ) {
		echo '<img src="' . esc_url( $img['sizes']['thumbnail'] ) . '" alt="" width="50" height="50" style="object-fit:cover;border-radius:2px">';
	} else {
		echo '<span class="dashicons dashicons-format-image" style="opacity:.3"></span>';
	}
}
add_action( 'manage_posts_custom_column', 'bellaworks_photo_column_content', 10, 2 );
