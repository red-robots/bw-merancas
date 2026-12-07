<?php if ( get_row_layout() == 'cta' ) {
	// Call to action band: one line and one button, optional photo above it.
	$text    = get_sub_field( 'text' );
	$button  = get_sub_field( 'button' );
	$image   = get_sub_field( 'image' );
	$img_src = ( $image ) ? $image['sizes']['bellaworks-banner'] : '';
	if ( $text || $button ) { ?>
	<section data-group="cta" class="repeatable repeatable--cta repeatable--cta-<?php echo (int) $ctr; ?> cta-band">
		<?php if ( $img_src ) : ?>
			<div class="cta-band__photo" style="background-image:url('<?php echo esc_url( $img_src ); ?>')"></div>
		<?php endif; ?>
		<div class="cta-band__bar">
			<div class="wrapper cta-band__row">
				<?php if ( $text ) : ?>
					<h2 class="cta-band__text"><?php echo esc_html( $text ); ?></h2>
				<?php endif; ?>
				<?php bellaworks_link_button( $button, 'light' ); ?>
			</div>
		</div>
	</section>
	<?php }
} ?>
