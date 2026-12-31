<?php if ( get_row_layout() == 'history' ) {
	// Design: design/our-history-section.html (2026-12-31). Left: title, intro and a list of
	// milestones (year, text, optional logo). Right: photo with a purple quote under it, as tall
	// as the left column. An optional full story (titled parts, dates) can follow underneath.
	$title      = get_sub_field( 'title' );
	$text       = get_sub_field( 'text' );
	$photo      = get_sub_field( 'photo' );
	$quote      = get_sub_field( 'quote' );
	$quote_name = get_sub_field( 'quote_name' );
	$bg         = bellaworks_section_background(); // read section settings before the repeaters
	$milestones = get_sub_field( 'milestones' );
	$story      = get_sub_field( 'story' );
	$has_side   = ( $photo || $quote );
	if ( $title || $text || $milestones || $has_side || $story ) { ?>
	<section data-group="history" class="repeatable repeatable--history repeatable--history-<?php echo (int) $ctr; ?> section <?php echo esc_attr( $bg ); ?> js-reveal">
		<div class="wrapper wrapper--content">
			<div class="history-feature<?php echo $has_side ? '' : ' history-feature--single'; ?>">
				<div class="history-feature__story reveal">
					<?php if ( $title ) : ?>
						<h2 class="section-title section-title--sm"><?php echo esc_html( $title ); ?></h2>
					<?php endif; ?>
					<?php if ( $text ) : ?>
						<p class="history-feature__intro"><?php echo esc_html( $text ); ?></p>
					<?php endif; ?>
					<?php if ( $milestones ) : ?>
						<?php foreach ( $milestones as $milestone ) : ?>
							<div class="history-feature__item">
								<?php if ( $milestone['year'] ) : ?>
									<h3 class="history-feature__year"><?php echo esc_html( $milestone['year'] ); ?></h3>
								<?php endif; ?>
								<p><?php echo nl2br( esc_html( $milestone['text'] ) ); ?></p>
								<?php if ( ! empty( $milestone['logo'] ) ) : ?>
									<?php echo wp_get_attachment_image( $milestone['logo']['ID'], 'medium_large', false, array( 'class' => 'history-feature__logo', 'loading' => 'lazy' ) ); ?>
								<?php endif; ?>
							</div>
						<?php endforeach; ?>
					<?php endif; ?>
				</div>
				<?php if ( $has_side ) : ?>
					<div class="history-feature__side reveal" style="--reveal-i: 2">
						<?php if ( $photo ) : ?>
							<div class="history-feature__photo">
								<?php echo wp_get_attachment_image( $photo['ID'], 'large', false, array( 'loading' => 'lazy', 'sizes' => '(min-width: 960px) 840px, 100vw' ) ); ?>
							</div>
						<?php endif; ?>
						<?php if ( $quote ) : ?>
							<figure class="history-feature__quote">
								<blockquote><p><?php echo nl2br( esc_html( $quote ) ); ?></p></blockquote>
								<?php if ( $quote_name ) : ?>
									<figcaption><?php echo esc_html( $quote_name ); ?></figcaption>
								<?php endif; ?>
							</figure>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</div>
			<?php if ( $story ) : ?>
				<div class="history__story reveal reveal--fade" style="--reveal-i: 4">
					<?php foreach ( $story as $part ) : ?>
						<div class="story-part">
							<?php if ( $part['title'] ) : ?>
								<h3 class="story-part__title"><?php echo esc_html( $part['title'] ); ?></h3>
							<?php endif; ?>
							<div class="story-part__body">
								<?php echo wp_kses_post( $part['text'] ); ?>
								<?php if ( ! empty( $part['story_dates'] ) ) : ?>
									<ul class="story-dates">
										<?php foreach ( $part['story_dates'] as $date ) : ?>
											<li><span class="story-dates__year"><?php echo esc_html( $date['year'] ); ?></span> <span><?php echo esc_html( $date['text'] ); ?></span></li>
										<?php endforeach; ?>
									</ul>
								<?php endif; ?>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</section>
	<?php }
} ?>
