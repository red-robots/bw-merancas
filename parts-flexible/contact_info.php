<?php if ( get_row_layout() == 'contact_info' ) {
	// Cream strip: address, phone, email and the Questions link, from Global Options
	// (the same details the footer shows, so they're edited in one place).
	$address   = bellaworks_option( 'address', '' );
	$phone     = bellaworks_option( 'phone', '' );
	$email     = bellaworks_option( 'email', '' );
	$questions = bellaworks_option( 'footer_questions_link', array() );
	$icons     = array(
		'address'   => '<path d="M12 21s-7-6.2-7-11.5A7 7 0 0 1 19 9.5C19 14.8 12 21 12 21z"></path><circle cx="12" cy="9.5" r="2.5"></circle>',
		'phone'     => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"></path>',
		'email'     => '<rect x="3" y="5" width="18" height="14" rx="2"></rect><path d="M3 7l9 6 9-6"></path>',
		'questions' => '<circle cx="12" cy="12" r="9"></circle><path d="M9.5 9a2.5 2.5 0 1 1 3.5 2.3c-.6.3-1 .9-1 1.6V14"></path><path d="M12 17h.01"></path>',
	);
	$items = array();
	if ( $address ) {
		$items['address'] = array( __( 'Address', 'bellaworks' ), nl2br( esc_html( $address ) ) );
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
	if ( ! empty( $questions['url'] ) ) {
		$items['questions'] = array( __( 'Questions', 'bellaworks' ), '<a href="' . esc_url( $questions['url'] ) . '">' . esc_html( $questions['title'] ? $questions['title'] : __( 'Read the FAQ', 'bellaworks' ) ) . ' <span aria-hidden="true">&rarr;</span></a>' );
	}
	if ( $items ) { ?>
	<section data-group="contact_info" class="repeatable repeatable--contact_info repeatable--contact_info-<?php echo (int) $ctr; ?> contact-info">
		<div class="wrapper">
			<ul class="contact-info__list">
				<?php foreach ( $items as $key => $item ) : ?>
					<li class="contact-info__item">
						<span class="contact-info__icon" aria-hidden="true"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><?php echo $icons[ $key ]; // fixed SVG paths above ?></svg></span>
						<div class="contact-info__text">
							<p class="contact-info__label"><?php echo esc_html( $item[0] ); ?></p>
							<p class="contact-info__value"><?php echo $item[1]; // escaped above ?></p>
						</div>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>
	<?php }
} ?>
