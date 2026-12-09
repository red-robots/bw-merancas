<?php
/**
 * Contact page helpers.
 *
 * @package bellaworks
 */

/**
 * Google Maps embed URL for an address. This is Google's keyless embed (the same map
 * as "Share → Embed a map"), so there's no API key or billing account to manage.
 */
function bellaworks_google_map_embed_url( $address, $zoom = 15 ) {
	$address = trim( preg_replace( '/\s+/', ' ', (string) $address ) );
	return 'https://maps.google.com/maps?q=' . rawurlencode( $address ) . '&z=' . (int) $zoom . '&output=embed';
}

/**
 * Gravity Forms required note: "* indicates required fields" (no quote marks, as in the design).
 */
function bellaworks_required_legend() {
	return '<span class="gfield_required gfield_required_asterisk">*</span> ' . esc_html__( 'indicates required fields', 'bellaworks' );
}
add_filter( 'gform_required_legend', 'bellaworks_required_legend' );

/**
 * Address, phone, email (and optionally the FAQ link) from Global Options, as a list
 * with round icons. Used by the Contact Info Strip and the Contact Form + Map sections.
 *
 * @param bool   $questions Include the Questions link (Global Options → Footer).
 * @param string $modifier  Extra class on the list, e.g. 'contact-info__list--aside'.
 * @param bool   $office    "Our Office" as the address label, with the suite on its own line
 *                          (Contact page box, designer 2026-12-09).
 */
function bellaworks_contact_details( $questions = true, $modifier = '', $office = false ) {
	$address = bellaworks_option( 'address', '' );
	$phone   = bellaworks_option( 'phone', '' );
	$email   = bellaworks_option( 'email', '' );
	$faq     = ( $questions ) ? bellaworks_option( 'footer_questions_link', array() ) : array();
	$icons   = array(
		'address'   => '<path d="M12 21s-7-6.2-7-11.5A7 7 0 0 1 19 9.5C19 14.8 12 21 12 21z"></path><circle cx="12" cy="9.5" r="2.5"></circle>',
		'phone'     => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"></path>',
		'email'     => '<rect x="3" y="5" width="18" height="14" rx="2"></rect><path d="M3 7l9 6 9-6"></path>',
		'questions' => '<circle cx="12" cy="12" r="9"></circle><path d="M9.5 9a2.5 2.5 0 1 1 3.5 2.3c-.6.3-1 .9-1 1.6V14"></path><path d="M12 17h.01"></path>',
	);
	$items = array();
	if ( $address ) {
		if ( $office ) {
			$address = preg_replace( '/,\s*(Suite|Ste\.?|Unit|#)/i', "\n$1", $address ); // "400 E Trade St., Suite 300" → two lines
		}
		$items['address'] = array( $office ? __( 'Our Office', 'bellaworks' ) : __( 'Address', 'bellaworks' ), nl2br( esc_html( $address ) ) );
	}
	if ( $phone ) {
		ob_start();
		bellaworks_phone_link( $phone );
		$items['phone'] = array( __( 'Phone', 'bellaworks' ), ob_get_clean() );
	}
	if ( $email ) {
		ob_start();
		bellaworks_email_link( $email );
		$items['email'] = array( __( 'Email', 'bellaworks' ), ob_get_clean() );
	}
	if ( ! empty( $faq['url'] ) ) {
		$items['questions'] = array( __( 'Questions', 'bellaworks' ), '<a href="' . esc_url( $faq['url'] ) . '">' . esc_html( $faq['title'] ? $faq['title'] : __( 'Read the FAQ', 'bellaworks' ) ) . ' <span aria-hidden="true">&rarr;</span></a>' );
	}
	if ( ! $items ) {
		return;
	}
	echo '<ul class="contact-info__list' . ( $modifier ? ' ' . esc_attr( $modifier ) : '' ) . '">';
	foreach ( $items as $key => $item ) {
		echo '<li class="contact-info__item contact-info__item--' . esc_attr( $key ) . '">';
		echo '<span class="contact-info__icon" aria-hidden="true"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">' . $icons[ $key ] . '</svg></span>'; // fixed SVG paths above
		echo '<div class="contact-info__text"><p class="contact-info__label">' . esc_html( $item[0] ) . '</p><p class="contact-info__value">' . $item[1] . '</p></div>'; // values escaped above
		echo '</li>';
	}
	echo '</ul>';
}

/**
 * Gravity Forms submit button: the site's standard button (white pill, purple outline,
 * arrow slides in on hover), the same as bellaworks_button( ..., 'primary' ).
 */
function bellaworks_gform_submit_button( $button ) {
	$button = preg_replace( '/class=([\'"])/', 'class=$1btn btn--primary ', $button, 1 );
	// <button>: wrap the label and add the arrow. (An <input> can't hold them; it just gets the classes.)
	return preg_replace( '#>([^<]+)</button>#', '><span class="btn__label">$1</span><span class="btn__arrow" aria-hidden="true">&rarr;</span></button>', $button, 1 );
}
add_filter( 'gform_submit_button', 'bellaworks_gform_submit_button' );
