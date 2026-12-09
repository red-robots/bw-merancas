<?php if ( get_row_layout() == 'page_header' ) {
	// Purple band with the page title, an optional gold eyebrow above it, a line under it
	// and a button. As the first section it is the page's <h1>.
	$eyebrow = get_sub_field( 'eyebrow' );
	$eyebrow_link = get_sub_field( 'eyebrow_link' ); // optional: the gold line links somewhere (Step 1 · How to Apply)
	$title   = get_sub_field( 'title' );
	$title   = ( $title ) ? $title : get_the_title();
	$text    = get_sub_field( 'text' );
	$button  = get_sub_field( 'button' );
	$tag     = ( 1 === $ctr ) ? 'h1' : 'h2'; ?>
	<section data-group="page_header" class="repeatable repeatable--page_header repeatable--page_header-<?php echo (int) $ctr; ?> page-band js-reveal">
		<div class="dot-pattern dot-pattern--light" aria-hidden="true"></div>
		<div class="page-band__inner">
			<?php if ( $eyebrow ) : ?>
				<p class="page-band__eyebrow reveal reveal--slow"><?php if ( $eyebrow_link ) : ?><a href="<?php echo esc_url( $eyebrow_link ); ?>"><?php echo esc_html( $eyebrow ); ?></a><?php else : ?><?php echo esc_html( $eyebrow ); ?><?php endif; ?></p>
			<?php endif; ?>
			<<?php echo $tag; ?> class="page-band__title reveal reveal--slow"><?php echo esc_html( $title ); ?></<?php echo $tag; ?>>
			<?php if ( $text ) : ?>
				<div class="page-band__text reveal reveal--slow" style="--reveal-i: 1"><?php echo wp_kses_post( $text ); ?></div>
			<?php endif; ?>
			<?php if ( $button ) : ?>
				<div class="page-band__button reveal reveal--slow" style="--reveal-i: 2"><?php bellaworks_link_button( $button, 'light' ); ?></div>
			<?php endif; ?>
		</div>
	</section>
<?php } ?>
