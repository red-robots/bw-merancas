<?php if ( get_row_layout() == 'page_header' ) {
	// Purple band with the page title (and an optional line under it). As the first
	// section it is the page's <h1>.
	$title = get_sub_field( 'title' );
	$title = ( $title ) ? $title : get_the_title();
	$text  = get_sub_field( 'text' );
	$tag   = ( 1 === $ctr ) ? 'h1' : 'h2'; ?>
	<section data-group="page_header" class="repeatable repeatable--page_header repeatable--page_header-<?php echo (int) $ctr; ?> page-band">
		<div class="dot-pattern dot-pattern--light" aria-hidden="true"></div>
		<div class="page-band__inner">
			<<?php echo $tag; ?> class="page-band__title"><?php echo esc_html( $title ); ?></<?php echo $tag; ?>>
			<?php if ( $text ) : ?>
				<p class="page-band__text"><?php echo nl2br( esc_html( $text ) ); ?></p>
			<?php endif; ?>
		</div>
	</section>
<?php } ?>
