<?php if ( get_row_layout() == 'columns' ) {
	// Centered title + intro, then 2–3 columns (label, title, subtitle, text, button)
	// with a thin line between them. Purple by default (How to Apply).
	$title = get_sub_field( 'title' );
	$intro = get_sub_field( 'intro' );
	$bg    = bellaworks_section_background(); // read section settings before the columns
	$items = get_sub_field( 'items' );
	$btn   = ( 'section--dark' === $bg ) ? 'light' : 'primary';
	if ( $items ) { ?>
	<section data-group="columns" class="repeatable repeatable--columns repeatable--columns-<?php echo (int) $ctr; ?> section <?php echo esc_attr( $bg ); ?> js-reveal">
		<div class="wrapper wrapper--content">
			<?php if ( $title || $intro ) : ?>
				<div class="section-header section-header--wide reveal">
					<?php if ( $title ) : ?>
						<h2 class="section-title section-title--sm"><?php echo esc_html( $title ); ?></h2>
					<?php endif; ?>
					<?php if ( $intro ) : ?>
						<p class="section-intro"><?php echo esc_html( $intro ); ?></p>
					<?php endif; ?>
				</div>
			<?php endif; ?>
			<div class="columns columns--<?php echo (int) count( $items ); ?>">
				<?php foreach ( $items as $i => $item ) : ?>
					<article class="columns__item reveal" style="--reveal-i: <?php echo (int) $i + 1; ?>">
						<?php if ( $item['eyebrow'] ) : ?>
							<p class="eyebrow columns__eyebrow"><?php echo esc_html( $item['eyebrow'] ); ?></p>
						<?php endif; ?>
						<?php if ( $item['title'] ) : ?>
							<h3 class="columns__title"><?php echo esc_html( $item['title'] ); ?></h3>
						<?php endif; ?>
						<?php if ( $item['subtitle'] ) : ?>
							<p class="columns__subtitle"><?php echo esc_html( $item['subtitle'] ); ?></p>
						<?php endif; ?>
						<?php if ( $item['text'] ) : ?>
							<p class="columns__text"><?php echo nl2br( esc_html( $item['text'] ) ); ?></p>
						<?php endif; ?>
						<?php bellaworks_link_button( $item['button'], $btn, 'columns__button' ); ?>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php }
} ?>
