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
 * Primary menu fallback while no menu is assigned: the sitemap's top-level pages.
 * SET ME per client so the header looks right before menus are built.
 */
function bellaworks_menu_fallback( $args = array() ) {
	$items = array(
		'About'    => home_url( '/about/' ),
		'Services' => home_url( '/services/' ),
		'Contact'  => home_url( '/contact/' ),
	);
	$class = ( isset( $args['menu_class'] ) && $args['menu_class'] ) ? $args['menu_class'] : 'menu';
	echo '<ul class="' . esc_attr( $class ) . '">';
	foreach ( $items as $label => $url ) {
		echo '<li class="menu-item"><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
	}
	echo '</ul>';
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
	echo '<ul class="' . esc_attr( $class ) . '">';
	foreach ( $items as $label => $url ) {
		echo '<li class="menu-item"><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
	}
	echo '</ul>';
}

/**
 * Gravity Forms: drop the plugin stylesheets; forms are styled by the theme
 * (assets/sass/_forms.scss) against the stable gform_* / gfield_* classes.
 */
add_filter( 'gform_disable_css', '__return_true' );
