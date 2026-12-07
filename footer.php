<?php
/**
 * Footer: stacked logo | "Get in touch" + button | address, phone | email, questions link.
 * Everything here is edited in Global Options; the fallbacks are the comp's content.
 *
 * NAP rule: the name, address and phone here must match the Google Business
 * Profile exactly, character for character.
 *
 * @package bellaworks
 */

$address   = bellaworks_option( 'address', "400 E Trade St., Suite 300\nCharlotte, NC 28202" );
$phone     = bellaworks_option( 'phone', '980.237.1386' );
$email     = bellaworks_option( 'email', 'info@merancas.org' );
$f_title   = bellaworks_option( 'footer_title', 'Get in touch' );
$f_text    = bellaworks_option( 'footer_text', 'Questions about our work or the application process? We are glad to help.' );
$f_button  = bellaworks_option( 'footer_button', array(
	'title'  => 'Send us a message',
	'url'    => 'https://merancas.org/contact/',
	'target' => '',
) );
$questions = bellaworks_option( 'footer_questions_link', array(
	'title'  => 'Read the FAQ',
	'url'    => 'https://merancas.org/faq/',
	'target' => '',
) );
$social    = bellaworks_option( 'social_media_links', array() );
$site_name = get_bloginfo( 'name' );
?>

	</div><!-- #content -->

	<footer id="colophon" class="site-footer">
		<div class="site-footer__inner">
			<div class="site-footer__cols">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" class="site-footer__logo">
					<img src="<?php echo esc_url( get_template_directory_uri() . '/images/logo-stacked.png' ); ?>" alt="<?php echo esc_attr( $site_name ); ?>" width="356" height="360" loading="lazy">
				</a>

				<div class="site-footer__intro">
					<?php if ( $f_title ) : ?>
						<h2 class="site-footer__title"><?php echo esc_html( $f_title ); ?></h2>
					<?php endif; ?>
					<?php if ( $f_text ) : ?>
						<p class="site-footer__text"><?php echo esc_html( $f_text ); ?></p>
					<?php endif; ?>
					<?php bellaworks_link_button( $f_button, 'primary', 'site-footer__button' ); ?>
				</div>

				<div class="site-footer__col">
					<?php if ( $address ) : ?>
						<div class="site-footer__item">
							<p class="eyebrow"><?php esc_html_e( 'Address', 'bellaworks' ); ?></p>
							<p class="site-footer__value"><?php echo nl2br( esc_html( $address ) ); ?></p>
						</div>
					<?php endif; ?>
					<?php if ( $phone ) : ?>
						<div class="site-footer__item">
							<p class="eyebrow"><?php esc_html_e( 'Phone', 'bellaworks' ); ?></p>
							<p class="site-footer__value"><?php bellaworks_phone_link( $phone ); ?></p>
						</div>
					<?php endif; ?>
				</div>

				<div class="site-footer__col">
					<?php if ( $email ) : ?>
						<div class="site-footer__item">
							<p class="eyebrow"><?php esc_html_e( 'Email', 'bellaworks' ); ?></p>
							<p class="site-footer__value"><?php bellaworks_email_link( $email ); ?></p>
						</div>
					<?php endif; ?>
					<?php if ( $questions && ! empty( $questions['url'] ) ) : ?>
						<div class="site-footer__item">
							<p class="eyebrow"><?php esc_html_e( 'Questions', 'bellaworks' ); ?></p>
							<p class="site-footer__value"><a href="<?php echo esc_url( $questions['url'] ); ?>"<?php echo ( $questions['target'] ) ? ' target="_blank" rel="noopener"' : ''; ?>><?php echo esc_html( $questions['title'] ); ?> &rarr;</a></p>
						</div>
					<?php endif; ?>
					<?php if ( $social ) : ?>
						<div class="site-footer__item">
							<p class="eyebrow"><?php esc_html_e( 'Follow', 'bellaworks' ); ?></p>
							<ul class="site-footer__social">
								<?php foreach ( $social as $s ) :
									$url   = ( isset( $s['link'] ) && $s['link'] ) ? $s['link'] : '';
									$label = ( isset( $s['label'] ) && $s['label'] ) ? $s['label'] : '';
									if ( ! $url ) {
										continue;
									}
									if ( ! $label ) {
										$host  = preg_replace( '/^www\./', '', (string) wp_parse_url( $url, PHP_URL_HOST ) );
										$label = ucfirst( strtok( $host, '.' ) );
									} ?>
									<li><a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $label ); ?></a></li>
								<?php endforeach; ?>
							</ul>
						</div>
					<?php endif; ?>
				</div>
			</div>

			<div class="site-footer__legal">
				<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( $site_name ); ?></p>
				<?php
				if ( has_nav_menu( 'footer' ) || get_privacy_policy_url() ) {
					wp_nav_menu( array(
						'theme_location' => 'footer',
						'container'      => false,
						'menu_class'     => 'site-footer__links',
						'fallback_cb'    => 'bellaworks_footer_menu_fallback',
						'depth'          => 1,
					) );
				}
				?>
			</div>
		</div>
	</footer>
</div><!-- #page -->

<?php wp_footer(); ?>
</body>
</html>
