<?php if ( get_row_layout() == 'hero' ) {
	// Full-width photo with a purple wash and the headline on one side. As the first section
	// the title is the page's <h1>.
	$image  = get_sub_field( 'image' );
	$title  = get_sub_field( 'title' );
	$text   = get_sub_field( 'text' );
	$button = get_sub_field( 'button' );
	$side   = get_sub_field( 'text_side' );
	$side   = ( 'left' === $side ) ? 'left' : 'right';
	$tag    = ( 1 === $ctr ) ? 'h1' : 'h2';
	if ( $title ) { ?>
	<section data-group="hero" class="repeatable repeatable--hero repeatable--hero-<?php echo (int) $ctr; ?> hero hero--text-<?php echo esc_attr( $side ); ?> js-reveal">
		<?php if ( $image ) : ?>
			<?php bellaworks_image( $image, 'bellaworks-banner', 'hero__img', ( 1 !== $ctr ) ); ?>
		<?php endif; ?>
		<div class="hero__wash" aria-hidden="true"></div>
		<div class="hero__inner">
			<div class="hero__content reveal reveal--slow">
				<<?php echo $tag; ?> class="hero__title"><?php echo nl2br( esc_html( $title ) ); ?></<?php echo $tag; ?>>
				<?php if ( $text ) : ?>
					<p class="hero__text"><?php echo esc_html( $text ); ?></p>
				<?php endif; ?>
				<?php bellaworks_link_button( $button, 'light', 'hero__button' ); ?>
			</div>
		</div>
	</section>
	<?php }
} ?>
