<?php
/**
 * Header: logo, primary nav, primary CTA. On .has-hero pages it sits over the hero photo.
 *
 * @package bellaworks
 */

$header_cta = bellaworks_option( 'header_button', array(
	'title'  => 'Contact Us',
	'url'    => home_url( '/contact/' ),
	'target' => '',
) );
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page" class="site">
	<a class="skip-link sr" href="#main"><?php esc_html_e( 'Skip to content', 'bellaworks' ); ?></a>

	<header id="masthead" class="site-header">
		<div class="site-header__row">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-logo" rel="home" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
				<?php bellaworks_svg( 'logo', 'site-logo__svg' ); // fill="currentColor": dark on the white bar, white over hero photos (_header.scss) ?>
			</a>

			<button type="button" class="menu-toggle" aria-controls="site-navigation" aria-expanded="false" aria-label="<?php esc_attr_e( 'Menu', 'bellaworks' ); ?>">
				<span></span><span></span><span></span>
			</button>

			<nav id="site-navigation" class="site-nav" aria-label="<?php esc_attr_e( 'Primary', 'bellaworks' ); ?>">
				<?php
				wp_nav_menu( array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'site-nav__links',
					'fallback_cb'    => 'bellaworks_menu_fallback',
					'depth'          => 1,
				) );
				?>
			</nav>

			<?php bellaworks_link_button( $header_cta, 'primary', 'site-header__cta' ); ?>
		</div>
	</header>

	<div id="content" class="site-content">
