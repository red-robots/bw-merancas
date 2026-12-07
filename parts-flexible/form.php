<?php if ( get_row_layout() == 'form' ) {
	// Text beside a Gravity Form. The editor picks the form from a dropdown (the "gravityForm"
	// select is filled with the site's forms in inc/extras.php).
	$title   = get_sub_field( 'title' );
	$text    = get_sub_field( 'text' );
	$form_id = get_sub_field( 'gravityForm' );
	if ( $form_id && function_exists( 'gravity_form' ) ) { ?>
	<section data-group="form" class="repeatable repeatable--form repeatable--form-<?php echo (int) $ctr; ?> section <?php echo esc_attr( bellaworks_section_background() ); ?>">
		<div class="wrapper">
			<div class="form-section<?php echo ( $title || $text ) ? '' : ' form-section--form-only'; ?>">
				<?php if ( $title || $text ) : ?>
					<div class="form-section__text">
						<?php if ( $title ) : ?>
							<h2 class="section-title"><?php echo esc_html( $title ); ?></h2>
						<?php endif; ?>
						<?php if ( $text ) : ?>
							<div class="entry-content"><?php echo wp_kses_post( $text ); ?></div>
						<?php endif; ?>
					</div>
				<?php endif; ?>
				<div class="form-section__form">
					<?php gravity_form( (int) $form_id, false, false, false, null, true ); ?>
				</div>
			</div>
		</div>
	</section>
	<?php }
} ?>
