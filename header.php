<?php
/**
 * Header: menu | centered logo | menu + Apply button (desktop).
 * Below 1200px: logo + menu button, with a drop-down panel holding both menus and Apply.
 * Menus: Appearance → Menus ("Header, left of logo" / "Header, right of logo").
 * Apply button: Global Options → Header button.
 *
 * @package bellaworks
 */

$header_cta = bellaworks_option( 'header_button', array(
	'title'  => 'Apply',
	'url'    => 'https://merancas.org/apply/',
	'target' => '',
) );
$logo_url  = get_template_directory_uri() . '/images/logo.png';
$site_name = get_bloginfo( 'name' );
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
			<nav class="site-nav site-nav--left" aria-label="<?php esc_attr_e( 'Main, left', 'bellaworks' ); ?>">
				<?php
				wp_nav_menu( array(
					'theme_location' => 'primary_left',
					'container'      => false,
					'menu_class'     => 'site-nav__links',
					'fallback_cb'    => 'bellaworks_menu_fallback_left',
					'depth'          => 2,
				) );
				?>
			</nav>

			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-logo" rel="home">
				<img class="site-logo__img" src="<?php echo esc_url( $logo_url ); ?>" alt="<?php echo esc_attr( $site_name ); ?>" width="1176" height="187">
			</a>

			<nav class="site-nav site-nav--right" aria-label="<?php esc_attr_e( 'Main, right', 'bellaworks' ); ?>">
				<?php
				wp_nav_menu( array(
					'theme_location' => 'primary_right',
					'container'      => false,
					'menu_class'     => 'site-nav__links',
					'fallback_cb'    => 'bellaworks_menu_fallback_right',
					'depth'          => 1,
				) );
				?>
				<?php bellaworks_link_button( $header_cta, 'solid', 'site-header__cta' ); ?>
			</nav>

			<button type="button" class="menu-toggle" aria-controls="mobile-navigation" aria-expanded="false" aria-label="<?php esc_attr_e( 'Menu', 'bellaworks' ); ?>">
				<span></span><span></span><span></span>
			</button>
		</div>

		<nav id="mobile-navigation" class="mobile-nav" aria-label="<?php esc_attr_e( 'Main', 'bellaworks' ); ?>">
			<?php
			wp_nav_menu( array(
				'theme_location' => 'primary_left',
				'container'      => false,
				'menu_class'     => 'mobile-nav__links',
				'fallback_cb'    => 'bellaworks_menu_fallback_left',
				'depth'          => 2,
			) );
			wp_nav_menu( array(
				'theme_location' => 'primary_right',
				'container'      => false,
				'menu_class'     => 'mobile-nav__links',
				'fallback_cb'    => 'bellaworks_menu_fallback_right',
				'depth'          => 1,
			) );
			?>
			<?php bellaworks_link_button( $header_cta, 'solid', 'mobile-nav__cta' ); ?>
		</nav>
	</header>

	<div id="content" class="site-content">
