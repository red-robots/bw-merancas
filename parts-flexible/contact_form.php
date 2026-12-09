<?php if ( get_row_layout() == 'contact_form' ) {
	// A Gravity Form in a cream panel. Beside it: a cream box with Our Office (address) beside
	// phone + email stacked, from Global Options (inc/contact.php), then a Google map of the office.
	$title        = get_sub_field( 'title' );
	$form_id      = (int) get_sub_field( 'gravityForm' );
	$show_details = get_sub_field( 'show_details' );
	$show_map     = get_sub_field( 'show_map' );
	$address      = get_sub_field( 'map_address' );
	$address      = ( $address ) ? $address : bellaworks_option( 'address', '' );
	$has_map      = ( $show_map && trim( $address ) );
	$has_aside    = ( $has_map || $show_details );
	if ( $form_id && function_exists( 'gravity_form' ) ) { ?>
	<section data-group="contact_form" class="repeatable repeatable--contact_form repeatable--contact_form-<?php echo (int) $ctr; ?> section contact-form-section js-reveal">
		<div class="wrapper wrapper--content">
			<div class="contact-form<?php echo $has_aside ? '' : ' contact-form--no-map'; ?>">
				<div class="contact-form__panel reveal">
					<?php if ( $title ) : ?>
						<h2 class="contact-form__title"><?php echo esc_html( $title ); ?></h2>
					<?php endif; ?>
					<?php gravity_form( $form_id, false, false, false, null, true ); ?>
				</div>
				<?php if ( $has_aside ) : ?>
					<div class="contact-form__aside reveal" style="--reveal-i: 2">
						<?php if ( $show_details ) : ?>
							<div class="contact-form__details"><?php bellaworks_contact_details( false, 'contact-info__list--aside', true ); ?></div>
						<?php endif; ?>
						<?php if ( $has_map ) : ?>
							<div class="contact-form__map">
								<iframe class="contact-form__canvas" src="<?php echo esc_url( bellaworks_google_map_embed_url( $address ) ); ?>" title="<?php esc_attr_e( 'Google map of our office', 'bellaworks' ); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
							</div>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</section>
	<?php }
} ?>
