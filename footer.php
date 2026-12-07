<?php
/**
 * Footer. Name, address, phone, email, hours and social links come from
 * Global Options (ACF); the placeholders are the fallback until those are filled in.
 *
 * NAP rule: the name, address and phone here must match the Google Business
 * Profile exactly, character for character.
 *
 * @package bellaworks
 */

$address = bellaworks_option( 'address', "123 Main Street\nCharlotte, NC 28202" );
$phone   = bellaworks_option( 'phone', '(704) 555-0100' );
$email   = bellaworks_option( 'email', '' );
$hours   = bellaworks_option( 'hours', '' );
$social  = bellaworks_option( 'social_media_links', array() );
?>

	</div><!-- #content -->

	<footer id="colophon" class="site-footer">
		<div class="wrapper">
			<div class="site-footer__row">
				<div class="site-footer__brand">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" class="site-footer__logo" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
						<?php bellaworks_svg( 'logo', 'site-footer__logo-svg' ); ?>
					</a>
				</div>

				<div class="site-footer__col">
					<h2 class="site-footer__title"><?php esc_html_e( 'Contact', 'bellaworks' ); ?></h2>
					<p class="site-footer__address"><?php echo nl2br( esc_html( $address ) ); ?></p>
					<p><?php bellaworks_phone_link( $phone ); ?></p>
					<?php if ( $email ) : ?>
						<p><?php bellaworks_email_link( $email ); ?></p>
					<?php endif; ?>
					<?php if ( $hours ) : ?>
						<p class="site-footer__hours"><?php echo nl2br( esc_html( $hours ) ); ?></p>
					<?php endif; ?>
				</div>

				<?php if ( $social ) : ?>
					<div class="site-footer__col">
						<h2 class="site-footer__title"><?php esc_html_e( 'Follow', 'bellaworks' ); ?></h2>
						<ul class="site-footer__links">
							<?php foreach ( $social as $s ) :
								$url   = ( isset( $s['link'] ) && $s['link'] ) ? $s['link'] : '';
								$label = ( isset( $s['label'] ) && $s['label'] ) ? $s['label'] : '';
								if ( ! $url ) {
									continue;
								}
								if ( ! $label ) {
									// "Facebook" / "Instagram" / "Linkedin" from the host name.
									$host  = preg_replace( '/^www\./', '', (string) wp_parse_url( $url, PHP_URL_HOST ) );
									$label = ucfirst( strtok( $host, '.' ) );
								} ?>
								<li><a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $label ); ?></a></li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php endif; ?>

				<?php if ( has_nav_menu( 'footer' ) || get_privacy_policy_url() ) : ?>
					<div class="site-footer__col">
						<h2 class="site-footer__title"><?php esc_html_e( 'Links', 'bellaworks' ); ?></h2>
						<?php
						wp_nav_menu( array(
							'theme_location' => 'footer',
							'container'      => false,
							'menu_class'     => 'site-footer__links',
							'fallback_cb'    => 'bellaworks_footer_menu_fallback',
							'depth'          => 1,
						) );
						?>
					</div>
				<?php endif; ?>
			</div>

			<div class="site-footer__legal">
				<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( get_bloginfo( 'name' ) ); ?>. <?php esc_html_e( 'All rights reserved.', 'bellaworks' ); ?></p>
				<p class="site-footer__credit"><?php esc_html_e( 'Site by', 'bellaworks' ); ?> <a href="https://bellaworksweb.com/" target="_blank" rel="noopener">Bellaworks</a></p>
			</div>
		</div>
	</footer>
</div><!-- #page -->

<?php wp_footer(); ?>
</body>
</html>
