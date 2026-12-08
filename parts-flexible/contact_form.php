<?php if ( get_row_layout() == 'contact_form' ) {
	// A Gravity Form in a cream panel, with a map pinned at the office beside it
	// (Leaflet, run by custom.js .js-office-map; pin from inc/contact.php).
	$title    = get_sub_field( 'title' );
	$form_id  = (int) get_sub_field( 'gravityForm' );
	$show_map = get_sub_field( 'show_map' );
	$address  = get_sub_field( 'map_address' );
	$address  = ( $address ) ? $address : bellaworks_option( 'address', '' );
	$pin      = ( $show_map ) ? bellaworks_office_pin( $address ) : null;
	$name     = bellaworks_option( 'company_name', get_bloginfo( 'name' ) );
	$name     = preg_replace( '/,?\s*Inc\.?$/', '', wp_strip_all_tags( $name ) );
	if ( $form_id && function_exists( 'gravity_form' ) ) { ?>
	<section data-group="contact_form" class="repeatable repeatable--contact_form repeatable--contact_form-<?php echo (int) $ctr; ?> section contact-form-section">
		<div class="wrapper">
			<div class="contact-form<?php echo $pin ? '' : ' contact-form--no-map'; ?>">
				<div class="contact-form__panel">
					<?php if ( $title ) : ?>
						<h2 class="contact-form__title"><?php echo esc_html( $title ); ?></h2>
					<?php endif; ?>
					<?php gravity_form( $form_id, false, false, false, null, true ); ?>
				</div>
				<?php if ( $pin ) : ?>
					<div class="contact-form__map">
						<div class="contact-form__canvas js-office-map" role="region" aria-label="<?php esc_attr_e( 'Map of our office', 'bellaworks' ); ?>"
							data-lat="<?php echo esc_attr( $pin['lat'] ); ?>"
							data-lng="<?php echo esc_attr( $pin['lng'] ); ?>"
							data-name="<?php echo esc_attr( $name ); ?>"
							data-address="<?php echo esc_attr( $address ); ?>"
							data-directions="<?php echo esc_url( bellaworks_directions_url( $address ) ); ?>"></div>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</section>
	<?php }
} ?>
