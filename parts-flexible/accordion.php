<?php if ( get_row_layout() == 'accordion' ) {
	// FAQs: question buttons that open their answers (custom.js .js-accordion-toggle).
	$title = get_sub_field( 'title' );
	$bg    = bellaworks_section_background(); // read section settings before looping the items
	$items = get_sub_field( 'items' );
	if ( $items ) { ?>
	<section data-group="accordion" class="repeatable repeatable--accordion repeatable--accordion-<?php echo (int) $ctr; ?> section <?php echo esc_attr( $bg ); ?>">
		<div class="wrapper wrapper--narrow">
			<?php if ( $title ) : ?>
				<h2 class="section-title accordion__heading"><?php echo esc_html( $title ); ?></h2>
			<?php endif; ?>
			<div class="accordion">
				<?php foreach ( $items as $i => $item ) :
					$panel_id = 'faq-' . $ctr . '-' . ( $i + 1 ); ?>
					<div class="accordion__item">
						<h3 class="accordion__question">
							<button type="button" class="accordion__toggle js-accordion-toggle" aria-expanded="false" aria-controls="<?php echo esc_attr( $panel_id ); ?>"><?php echo esc_html( $item['question'] ); ?></button>
						</h3>
						<div id="<?php echo esc_attr( $panel_id ); ?>" class="accordion__panel entry-content" hidden><?php echo wp_kses_post( $item['answer'] ); ?></div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php }
} ?>
