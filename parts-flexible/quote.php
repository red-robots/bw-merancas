<?php if ( get_row_layout() == 'quote' ) {
	// Dark purple band with a large centered quote, gold quotation mark and the speaker's name
	// between two gold lines. Design: design/homepage-founder-quote.html (Home, 2026-12-31).
	$quote = trim( (string) get_sub_field( 'quote' ) );
	$name  = trim( (string) get_sub_field( 'name' ) );
	if ( $quote ) { ?>
	<section data-group="quote" class="repeatable repeatable--quote repeatable--quote-<?php echo (int) $ctr; ?> section section--dark quote-band js-reveal">
		<div class="quote-band__dots" aria-hidden="true"></div>
		<div class="wrapper">
			<figure class="quote-band__figure reveal reveal--slow">
				<span class="quote-band__mark" aria-hidden="true">&ldquo;</span>
				<blockquote class="quote-band__quote"><p><?php echo nl2br( esc_html( $quote ) ); ?></p></blockquote>
				<?php if ( $name ) : ?>
					<figcaption class="quote-band__name"><?php echo esc_html( $name ); ?></figcaption>
				<?php endif; ?>
			</figure>
		</div>
	</section>
	<?php }
} ?>
