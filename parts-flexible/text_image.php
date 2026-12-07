<?php if ( get_row_layout() == 'text_image' ) {
	// Text beside a photo; the editor picks which side the photo is on. Stacks on mobile (text first).
	$title    = get_sub_field( 'title' );
	$text     = get_sub_field( 'text' );
	$image    = get_sub_field( 'image' );
	$button   = get_sub_field( 'button' );
	$position = get_sub_field( 'image_position' );
	$position = ( $position ) ? $position : 'right';
	if ( $title || $text ) { ?>
	<section data-group="text_image" class="repeatable repeatable--text_image repeatable--text_image-<?php echo (int) $ctr; ?> section <?php echo esc_attr( bellaworks_section_background() ); ?>">
		<div class="wrapper">
			<div class="text-image text-image--image-<?php echo esc_attr( $position ); ?><?php echo ( $image ) ? '' : ' text-image--no-image'; ?>">
				<div class="text-image__text">
					<?php if ( $title ) : ?>
						<h2 class="section-title text-image__title"><?php echo esc_html( $title ); ?></h2>
					<?php endif; ?>
					<?php if ( $text ) : ?>
						<div class="text-image__content entry-content"><?php echo wp_kses_post( $text ); ?></div>
					<?php endif; ?>
					<?php if ( $button ) : ?>
						<p class="text-image__button"><?php bellaworks_link_button( $button ); ?></p>
					<?php endif; ?>
				</div>
				<?php if ( $image ) : ?>
					<div class="text-image__photo"><?php bellaworks_image( $image, 'bellaworks-square' ); ?></div>
				<?php endif; ?>
			</div>
		</div>
	</section>
	<?php }
} ?>
