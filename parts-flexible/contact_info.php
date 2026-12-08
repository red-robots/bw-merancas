<?php if ( get_row_layout() == 'contact_info' ) {
	// Cream strip: address, phone, email and the Questions link, from Global Options
	// (the same details the footer shows, so they're edited in one place). inc/contact.php ?>
	<section data-group="contact_info" class="repeatable repeatable--contact_info repeatable--contact_info-<?php echo (int) $ctr; ?> contact-info">
		<div class="wrapper">
			<?php bellaworks_contact_details( true ); ?>
		</div>
	</section>
<?php } ?>
