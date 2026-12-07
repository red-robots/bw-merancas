<?php
/**
 * Site-specific features. Client-only code goes here (or in its own inc/ file
 * required from functions.php when it grows past a screen or two).
 *
 * @package bellaworks
 */

/**
 * Allow SVG uploads (logos, badges). Admins only — SVGs can carry scripts.
 */
function bellaworks_mime_types( $mimes ) {
	if ( current_user_can( 'manage_options' ) ) {
		$mimes['svg'] = 'image/svg+xml';
	}
	return $mimes;
}
add_filter( 'upload_mimes', 'bellaworks_mime_types' );

/**
 * Header menu fallbacks, used until menus are assigned in Appearance → Menus.
 * Links point at the current merancas.org pages while only the homepage is built.
 */
function bellaworks_menu_fallback_items( $items, $args ) {
	$class = ( isset( $args['menu_class'] ) && $args['menu_class'] ) ? $args['menu_class'] : 'menu';
	echo '<ul class="' . esc_attr( $class ) . '">';
	foreach ( $items as $label => $item ) {
		$url      = is_array( $item ) ? $item['url'] : $item;
		$children = is_array( $item ) ? $item['children'] : array();
		echo '<li class="menu-item' . ( $children ? ' menu-item-has-children' : '' ) . '"><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a>';
		if ( $children ) {
			echo '<ul class="sub-menu">';
			foreach ( $children as $child_label => $child_url ) {
				echo '<li class="menu-item"><a href="' . esc_url( $child_url ) . '">' . esc_html( $child_label ) . '</a></li>';
			}
			echo '</ul>';
		}
		echo '</li>';
	}
	echo '</ul>';
}

function bellaworks_menu_fallback_left( $args = array() ) {
	bellaworks_menu_fallback_items( array(
		'About'    => 'https://merancas.org/about/',
		'Our Work' => array(
			'url'      => 'https://merancas.org/our-work/',
			'children' => array(
				'Grantees'          => 'https://merancas.org/grantees/',
				'Equitable Housing' => 'https://merancas.org/equitable-housing/',
			),
		),
	), $args );
}

function bellaworks_menu_fallback_right( $args = array() ) {
	bellaworks_menu_fallback_items( array(
		'FAQs'    => 'https://merancas.org/faq/',
		'Contact' => 'https://merancas.org/contact/',
	), $args );
}

/**
 * Footer menu fallback.
 */
function bellaworks_footer_menu_fallback( $args = array() ) {
	$items = array();
	$privacy = get_privacy_policy_url();
	if ( $privacy ) {
		$items['Privacy Policy'] = $privacy;
	}
	if ( ! $items ) {
		return;
	}
	$class = ( isset( $args['menu_class'] ) && $args['menu_class'] ) ? $args['menu_class'] : 'menu';
	echo '<ul class=\"' . esc_attr( $class ) . '\">';
	foreach ( $items as $label => $url ) {
		echo '<li class=\"menu-item\"><a href=\"' . esc_url( $url ) . '\">' . esc_html( $label ) . '</a></li>';
	}
	echo '</ul>';
}

/**
 * Gravity Forms: drop the plugin stylesheets; forms are styled by the theme
 * (assets/sass/_forms.scss) against the stable gform_* / gfield_* classes.
 */
add_filter( 'gform_disable_css', '__return_true' );
