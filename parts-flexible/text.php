<?php if ( get_row_layout() == 'text' ) {
	// A block of rich text at reading width (50–75 characters a line).
	$title = get_sub_field( 'title' );
	$text  = get_sub_field( 'text' );
	if ( $title || $text ) { ?>
	<section data-group="text" class="repeatable repeatable--text repeatable--text-<?php echo (int) $ctr; ?> section <?php echo esc_attr( bellaworks_section_background() ); ?>">
		<div class="wrapper wrapper--narrow">
			<?php if ( $title ) : ?>
				<h2 class="section-title"><?php echo esc_html( $title ); ?></h2>
			<?php endif; ?>
			<?php if ( $text ) : ?>
				<div class="entry-content"><?php echo wp_kses_post( $text ); ?></div>
			<?php endif; ?>
		</div>
	</section>
	<?php }
} ?>
