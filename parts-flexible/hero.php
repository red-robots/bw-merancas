<?php if ( get_row_layout() == 'hero' ) {
	// Full-width photo with headline, text and one button. As the first section it is the page's <h1>
	// and the header sits over it (see bellaworks_has_hero()).
	$image   = get_sub_field( 'image' );
	$title   = get_sub_field( 'title' );
	$text    = get_sub_field( 'text' );
	$button  = get_sub_field( 'button' );
	$img_src = ( $image ) ? $image['sizes']['bellaworks-banner'] : '';
	$tag     = ( 1 === $ctr ) ? 'h1' : 'h2';
	if ( $title ) { ?>
	<section data-group="hero" class="repeatable repeatable--hero repeatable--hero-<?php echo (int) $ctr; ?> hero"<?php echo ( $img_src ) ? ' style="background-image:url(\'' . esc_url( $img_src ) . '\')"' : ''; ?>>
		<div class="wrapper hero__inner">
			<<?php echo $tag; ?> class="hero__title"><?php echo nl2br( esc_html( $title ) ); ?></<?php echo $tag; ?>>
			<?php if ( $text ) : ?>
				<p class="hero__text"><?php echo esc_html( $text ); ?></p>
			<?php endif; ?>
			<?php bellaworks_link_button( $button, 'light' ); ?>
		</div>
	</section>
	<?php }
} ?>
