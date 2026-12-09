<?php if ( get_row_layout() == 'values_tiles' ) {
	// Two columns: a title over labeled statements (Mission, Vision, Values) on the left,
	// and a title + intro over a 2 × 2 square of photo tiles on the right (About).
	// The tiles share their look with Photo Tiles. Stacks on tablet and phone.
	$title       = get_sub_field( 'title' );
	$tiles_title = get_sub_field( 'tiles_title' );
	$tiles_intro = get_sub_field( 'tiles_intro' );
	$bg          = bellaworks_section_background(); // read section settings before the repeaters
	$statements  = get_sub_field( 'statements' );
	$tiles       = get_sub_field( 'tiles' );
	if ( $statements || $tiles ) { ?>
	<section data-group="values_tiles" class="repeatable repeatable--values_tiles repeatable--values_tiles-<?php echo (int) $ctr; ?> section <?php echo esc_attr( $bg ); ?> js-reveal">
		<div class="wrapper values-tiles<?php echo ( $statements && $tiles ) ? '' : ' values-tiles--single'; ?>">
			<?php if ( $statements || $title ) : ?>
				<div class="values-tiles__statements">
					<?php if ( $title ) : ?>
						<h2 class="section-title section-title--sm values-tiles__title reveal"><?php echo esc_html( $title ); ?></h2>
					<?php endif; ?>
					<?php if ( $statements ) : ?>
						<?php foreach ( $statements as $i => $statement ) : ?>
							<div class="statement reveal" style="--reveal-i: <?php echo (int) $i + 1; ?>">
								<?php if ( $statement['label'] ) : ?>
									<h3 class="statement__label"><?php echo esc_html( $statement['label'] ); ?></h3>
								<?php endif; ?>
								<?php if ( $statement['text'] ) : ?>
									<div class="statement__text"><?php echo wp_kses_post( $statement['text'] ); ?></div>
								<?php endif; ?>
							</div>
						<?php endforeach; ?>
					<?php endif; ?>
				</div>
			<?php endif; ?>
			<?php if ( $tiles ) : ?>
				<div class="values-tiles__tiles">
					<?php if ( $tiles_title || $tiles_intro ) : ?>
						<div class="values-tiles__tiles-header reveal reveal--fade">
							<?php if ( $tiles_title ) : ?>
								<h2 class="section-title section-title--sm"><?php echo esc_html( $tiles_title ); ?></h2>
							<?php endif; ?>
							<?php if ( $tiles_intro ) : ?>
								<p class="values-tiles__intro"><?php echo esc_html( $tiles_intro ); ?></p>
							<?php endif; ?>
						</div>
					<?php endif; ?>
					<div class="square-tiles">
						<?php foreach ( $tiles as $i => $tile ) :
							$color = ( ! empty( $tile['color'] ) ) ? $tile['color'] : 'purple';
							$link  = ( ! empty( $tile['link'] ) && ! empty( $tile['link']['url'] ) ) ? $tile['link'] : null;
							$tag   = ( $link ) ? 'a' : 'div';
							$attrs = '';
							if ( $link ) {
								$attrs = ' href="' . esc_url( $link['url'] ) . '"';
								if ( $link['target'] ) {
									$attrs .= ' target="_blank" rel="noopener"';
								}
							} ?>
							<<?php echo $tag; ?> class="photo-tile photo-tile--square photo-tile--<?php echo esc_attr( $color ); ?> reveal reveal--far" style="--reveal-i: <?php echo (int) $i + 1; ?>"<?php echo $attrs; // escaped above ?>>
								<?php if ( ! empty( $tile['image'] ) ) : ?>
									<?php bellaworks_image( $tile['image'], 'bellaworks-square', 'photo-tile__img' ); ?>
								<?php endif; ?>
								<span class="photo-tile__tint" aria-hidden="true"></span>
								<span class="photo-tile__body">
									<?php if ( $tile['title'] ) : ?>
										<h3 class="photo-tile__title"><?php echo esc_html( $tile['title'] ); ?></h3>
									<?php endif; ?>
									<?php if ( $tile['text'] ) : ?>
										<span class="photo-tile__text"><?php echo esc_html( $tile['text'] ); ?></span>
									<?php endif; ?>
								</span>
							</<?php echo $tag; ?>>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</section>
	<?php }
} ?>
