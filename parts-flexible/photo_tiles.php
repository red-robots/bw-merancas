<?php if ( get_row_layout() == 'photo_tiles' ) {
	// Centered title + intro, then edge-to-edge photo tiles. Each photo is shown in black and
	// white under the tile's color; a tile with a link is clickable as a whole.
	$title = get_sub_field( 'title' );
	$intro = get_sub_field( 'intro' );
	$bg    = bellaworks_section_background(); // read section settings before the tiles
	$tiles = get_sub_field( 'tiles' );
	if ( $tiles ) { ?>
	<section data-group="photo_tiles" class="repeatable repeatable--photo_tiles repeatable--photo_tiles-<?php echo (int) $ctr; ?> section photo-tiles-section <?php echo esc_attr( $bg ); ?> js-reveal">
		<?php if ( $title || $intro ) : ?>
			<div class="wrapper wrapper--narrow section-header reveal">
				<?php if ( $title ) : ?>
					<h2 class="section-title section-title--sm"><?php echo esc_html( $title ); ?></h2>
				<?php endif; ?>
				<?php if ( $intro ) : ?>
					<p class="section-intro"><?php echo esc_html( $intro ); ?></p>
				<?php endif; ?>
			</div>
		<?php endif; ?>
		<div class="photo-tiles photo-tiles--<?php echo (int) count( $tiles ); ?>">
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
				<<?php echo $tag; ?> class="photo-tile photo-tile--<?php echo esc_attr( $color ); ?> reveal reveal--far" style="--reveal-i: <?php echo (int) $i + 1; ?>"<?php echo $attrs; // escaped above ?>>
					<?php if ( ! empty( $tile['image'] ) ) : ?>
						<?php bellaworks_image( $tile['image'], 'bellaworks-tile', 'photo-tile__img' ); ?>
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
	</section>
	<?php }
} ?>
