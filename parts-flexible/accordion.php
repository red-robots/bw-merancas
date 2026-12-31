<?php if ( get_row_layout() == 'accordion' ) {
	// FAQs: question buttons that open their answers (custom.js .js-accordion-toggle).
	// Each answer can have up to 2 buttons under it.
	$title      = get_sub_field( 'title' );
	$open_first = get_sub_field( 'open_first' );
	$bg         = bellaworks_section_background(); // read section settings before looping the items
	$items      = get_sub_field( 'items' );
	if ( $items ) { ?>
	<section data-group="accordion" class="repeatable repeatable--accordion repeatable--accordion-<?php echo (int) $ctr; ?> section <?php echo esc_attr( $bg ); ?> js-reveal">
		<div class="wrapper accordion-wrap">
			<?php if ( $title ) : ?>
				<h2 class="section-title accordion__heading reveal"><?php echo esc_html( $title ); ?></h2>
			<?php endif; ?>
			<div class="accordion reveal reveal--fade" style="--reveal-i: 1">
				<?php foreach ( $items as $i => $item ) :
					$panel_id = 'faq-' . $ctr . '-' . ( $i + 1 );
					$open     = ( $open_first && 0 === $i ); ?>
					<div class="accordion__item">
						<h3 class="accordion__question">
							<button type="button" class="accordion__toggle js-accordion-toggle" aria-expanded="<?php echo $open ? 'true' : 'false'; ?>" aria-controls="<?php echo esc_attr( $panel_id ); ?>">
								<span class="accordion__q"><?php echo esc_html( $item['question'] ); ?></span>
								<span class="accordion__icon" aria-hidden="true"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path class="accordion__v" d="M12 5v14"></path><path d="M5 12h14"></path></svg></span>
							</button>
						</h3>
						<div id="<?php echo esc_attr( $panel_id ); ?>" class="accordion__panel"<?php echo $open ? '' : ' hidden'; ?>>
							<?php echo wp_kses_post( $item['answer'] ); ?>
							<?php if ( ! empty( $item['buttons'] ) ) : ?>
								<div class="accordion__buttons">
									<?php foreach ( $item['buttons'] as $n => $row ) : ?>
										<?php bellaworks_link_button( $row['link'], ( 0 === $n ) ? 'solid' : 'primary' ); ?>
									<?php endforeach; ?>
								</div>
							<?php endif; ?>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php }
} ?>
