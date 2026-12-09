<?php if ( get_row_layout() == 'text_image' ) {
	// Text beside a photo. The editor picks the photo side and shape (square, or a circle
	// with a lavender ring and dot pattern). Stacks on mobile, photo first when it's a circle.
	$title    = get_sub_field( 'title' );
	$subtitle = get_sub_field( 'subtitle' );
	$text     = get_sub_field( 'text' );
	$image    = get_sub_field( 'image' );
	$button   = get_sub_field( 'button' );
	$position = get_sub_field( 'image_position' );
	$position = ( $position ) ? $position : 'right';
	$shape    = get_sub_field( 'image_style' );
	$shape    = ( 'circle' === $shape ) ? 'circle' : 'square';
	$bg       = bellaworks_section_background();
	if ( $title || $text ) { ?>
	<section data-group="text_image" class="repeatable repeatable--text_image repeatable--text_image-<?php echo (int) $ctr; ?> section <?php echo esc_attr( $bg ); ?> js-reveal">
		<?php if ( 'circle' === $shape ) : ?>
			<div class="dot-pattern" aria-hidden="true"></div>
		<?php endif; ?>
		<div class="wrapper">
			<div class="text-image text-image--image-<?php echo esc_attr( $position ); ?> text-image--<?php echo esc_attr( $shape ); ?><?php echo ( $image ) ? '' : ' text-image--no-image'; ?>">
				<div class="text-image__text reveal" style="--reveal-i: 1">
					<?php if ( $title ) : ?>
						<h2 class="section-title text-image__title"><?php echo esc_html( $title ); ?></h2>
					<?php endif; ?>
					<?php if ( $subtitle ) : ?>
						<p class="text-image__subtitle"><?php echo esc_html( $subtitle ); ?></p>
					<?php endif; ?>
					<?php if ( $text ) : ?>
						<div class="text-image__content entry-content"><?php echo wp_kses_post( $text ); ?></div>
					<?php endif; ?>
					<?php if ( $button ) : ?>
						<p class="text-image__button"><?php bellaworks_link_button( $button, ( 'section--dark' === $bg ) ? 'light' : 'primary' ); ?></p>
					<?php endif; ?>
				</div>
				<?php if ( $image ) : ?>
					<div class="text-image__photo reveal reveal--from-side"><?php bellaworks_image( $image, 'bellaworks-square' ); ?></div>
				<?php endif; ?>
			</div>
		</div>
	</section>
	<?php }
} ?>
