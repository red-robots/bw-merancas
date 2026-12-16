<?php if ( get_row_layout() == 'history' ) {
	// Title + intro beside a row of milestones (year + line), then an optional "read more"
	// that opens the full story: titled parts, each with text and an optional list of dates.
	// The open/close uses the FAQ accordion (custom.js .js-accordion-toggle).
	$title      = get_sub_field( 'title' );
	$text       = get_sub_field( 'text' );
	$photo      = get_sub_field( 'photo' );
	$more_label = get_sub_field( 'more_label' );
	$more_label = ( $more_label ) ? $more_label : __( 'Read our full history', 'bellaworks' );
	$bg         = bellaworks_section_background(); // read section settings before the repeaters
	$milestones = get_sub_field( 'milestones' );
	$story      = get_sub_field( 'story' );
	$panel_id   = 'history-' . $ctr;
	if ( $title || $milestones || $story ) { ?>
	<section data-group="history" class="repeatable repeatable--history repeatable--history-<?php echo (int) $ctr; ?> section <?php echo esc_attr( $bg ); ?> js-reveal">
		<div class="wrapper history">
			<div class="history__top<?php echo ( $milestones || $photo ) ? '' : ' history__top--single'; ?><?php echo ( $photo ) ? ' history__top--photo' : ''; ?>">
				<?php if ( $title || $text ) : ?>
					<div class="history__intro reveal">
						<?php if ( $title ) : ?>
							<h2 class="section-title section-title--sm"><?php echo esc_html( $title ); ?></h2>
						<?php endif; ?>
						<?php if ( $text ) : ?>
							<p class="history__text"><?php echo esc_html( $text ); ?></p>
						<?php endif; ?>
					</div>
				<?php endif; ?>
				<?php if ( $photo || $milestones ) : ?>
				<div class="history__side">
				<?php if ( $photo ) :
					$src = isset( $photo['sizes']['large'] ) ? $photo['sizes']['large'] : $photo['url'];
					$w   = isset( $photo['sizes']['large-width'] ) ? $photo['sizes']['large-width'] : $photo['width'];
					$h   = isset( $photo['sizes']['large-height'] ) ? $photo['sizes']['large-height'] : $photo['height']; ?>
					<figure class="history__photo reveal reveal--fade" style="--reveal-i: 1">
						<img src="<?php echo esc_url( $src ); ?>" alt="<?php echo esc_attr( $photo['alt'] ); ?>" width="<?php echo (int) $w; ?>" height="<?php echo (int) $h; ?>" loading="lazy">
					</figure>
				<?php endif; ?>
				<?php if ( $milestones ) : ?>
					<ul class="milestones">
						<?php foreach ( $milestones as $i => $milestone ) : ?>
							<li class="milestone reveal" style="--reveal-i: <?php echo (int) $i + 1; ?>">
								<span class="milestone__year"><?php echo esc_html( $milestone['year'] ); ?></span>
								<span class="milestone__text"><?php echo esc_html( $milestone['text'] ); ?></span>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
				</div>
				<?php endif; ?>
			</div>
			<?php if ( $story ) : ?>
				<div class="accordion history__more reveal reveal--fade" style="--reveal-i: 4">
					<div class="accordion__item">
						<h3 class="accordion__question">
							<button type="button" class="accordion__toggle js-accordion-toggle" aria-expanded="false" aria-controls="<?php echo esc_attr( $panel_id ); ?>">
								<span class="accordion__q"><?php echo esc_html( $more_label ); ?></span>
								<span class="accordion__icon" aria-hidden="true"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path class="accordion__v" d="M12 5v14"></path><path d="M5 12h14"></path></svg></span>
							</button>
						</h3>
						<div id="<?php echo esc_attr( $panel_id ); ?>" class="accordion__panel history__story" hidden>
							<?php foreach ( $story as $part ) : ?>
								<div class="story-part">
									<?php if ( $part['title'] ) : ?>
										<h4 class="story-part__title"><?php echo esc_html( $part['title'] ); ?></h4>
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
					</div>
				</div>
			<?php endif; ?>
		</div>
	</section>
	<?php }
} ?>
