<?php
/**
 * Site branding outside the templates: favicon set and the login screen.
 *
 * Drop these into /images and they are picked up automatically:
 *   favicon.svg, favicon-32.png, favicon-192.png, favicon.ico, apple-touch-icon.png (180x180)
 *   logo-login.png (login screen logo: white copy of logo-stacked.png for the purple background)
 *
 * @package bellaworks
 */

/**
 * Login screen colours (match $brand / $brand-dark in _variables.scss).
 */
function bellaworks_login_colors() {
	return array(
		'background' => '#3D1C66',
		'button'     => '#2E1550',
		'button_hover' => '#24212A',
		'link'       => '#E7DDF3',
	);
}

/**
 * Favicon set from the theme (replaces the Customizer site icon so only one set prints).
 */
function bellaworks_favicon() {
	$path  = get_template_directory() . '/images/';
	$url   = get_template_directory_uri() . '/images/';
	$icons = array(
		'favicon.svg'          => '<link rel="icon" href="%s" type="image/svg+xml">',
		'favicon-32.png'       => '<link rel="icon" href="%s" sizes="32x32" type="image/png">',
		'favicon-192.png'      => '<link rel="icon" href="%s" sizes="192x192" type="image/png">',
		'favicon.ico'          => '<link rel="icon" href="%s" sizes="48x48">',
		'apple-touch-icon.png' => '<link rel="apple-touch-icon" href="%s" sizes="180x180">',
	);
	foreach ( $icons as $file => $tag ) {
		if ( file_exists( $path . $file ) ) {
			printf( $tag . "\n", esc_url( $url . $file ) ); // phpcs:ignore -- static tag
		}
	}
}

function bellaworks_favicon_setup() {
	if ( ! file_exists( get_template_directory() . '/images/favicon-32.png' ) ) {
		return; // no theme favicons yet: leave the Customizer site icon in place
	}
	add_action( 'wp_head', 'bellaworks_favicon', 1 );
	add_action( 'login_head', 'bellaworks_favicon', 1 );
	add_action( 'admin_head', 'bellaworks_favicon', 1 );
	remove_action( 'wp_head', 'wp_site_icon', 99 );
	remove_action( 'login_head', 'wp_site_icon', 99 );
	remove_action( 'admin_head', 'wp_site_icon', 99 );
}
add_action( 'after_setup_theme', 'bellaworks_favicon_setup' );

/**
 * Login screen: client logo + colours. Printed late so it lands after core's login.css.
 */
function bellaworks_login_styles() {
	$c        = bellaworks_login_colors();
	$logo     = get_template_directory() . '/images/logo-login.png';
	$logo_url = file_exists( $logo ) ? get_template_directory_uri() . '/images/logo-login.png' : '';
	?>
	<style>
		body.login { background: <?php echo esc_html( $c['background'] ); ?>; }
		<?php if ( $logo_url ) : ?>
		.login h1 a { background-image: url('<?php echo esc_url( $logo_url ); ?>'); background-size: contain; background-position: center; width: 160px; height: 162px; margin-bottom: 28px; }
		<?php endif; ?>
		.login #backtoblog a, .login #nav a { color: <?php echo esc_html( $c['link'] ); ?>; }
		.login #backtoblog a:hover, .login #nav a:hover { color: #fff; }
		.wp-core-ui .button-primary { background: <?php echo esc_html( $c['button'] ); ?>; border-color: <?php echo esc_html( $c['button'] ); ?>; }
		.wp-core-ui .button-primary:hover, .wp-core-ui .button-primary:focus { background: <?php echo esc_html( $c['button_hover'] ); ?>; border-color: <?php echo esc_html( $c['button_hover'] ); ?>; }
	</style>
	<?php
}
add_action( 'login_head', 'bellaworks_login_styles', 99 );

function bellaworks_login_url() {
	return home_url( '/' );
}
add_filter( 'login_headerurl', 'bellaworks_login_url' );

function bellaworks_login_title() {
	return get_bloginfo( 'name' );
}
add_filter( 'login_headertext', 'bellaworks_login_title' );
