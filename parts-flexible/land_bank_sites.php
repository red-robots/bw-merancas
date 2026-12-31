<?php if ( get_row_layout() == 'land_bank_sites' ) {
	// A card for every published Land Bank Site (inc/land-bank.php), numbered like the pins
	// on the Land Bank Map. "View on map" jumps to the map zoomed to that site (custom.js).
	// A site with a Video link also gets "Watch video", which opens in a new tab.
	// "Show" picks a group (In Holding / Granted) so the page can list them as two sections;
	// the title falls back to the group name from Global Options → Land Bank.
	$show      = get_sub_field( 'show' );
	$show      = in_array( $show, array( 'holding', 'granted' ), true ) ? $show : 'all';
	$title     = trim( (string) get_sub_field( 'title' ) );
	$title     = ( '' === $title && 'all' !== $show ) ? bellaworks_land_bank_label( $show ) : $title;
	$intro     = get_sub_field( 'text' );
	$granted   = bellaworks_land_bank_label( 'granted' );
	$sites     = array_values( array_filter( bellaworks_land_bank_sites(), function ( $s ) use ( $show ) {
		return 'all' === $show || $s['status'] === $show;
	} ) );
	$link_text = get_sub_field( 'link_text' );
	$link_text = ( $link_text ) ? $link_text : __( 'View on map', 'bellaworks' );

	if ( $sites ) { ?>
	<section data-group="land_bank_sites" class="repeatable repeatable--land_bank_sites repeatable--land_bank_sites-<?php echo (int) $ctr; ?> section lb-sites-section lb-sites-section--<?php echo esc_attr( $show ); ?> js-reveal">
		<div class="wrapper wrapper--content">
			<?php if ( $title || $intro ) : ?>
				<div class="lb-sites-head reveal">
					<?php if ( $title ) : ?>
						<h2 class="lb-sites-head__title"><?php if ( 'granted' === $show ) : ?><span class="lb-sites-head__icon" aria-hidden="true">&#10003;</span><?php endif; ?><?php echo esc_html( $title ); ?></h2>
					<?php endif; ?>
					<?php if ( $intro ) : ?>
						<p class="lb-sites-head__text"><?php echo wp_kses_post( $intro ); ?></p>
					<?php endif; ?>
				</div>
			<?php endif; ?>
			<ul class="lb-sites">
				<?php foreach ( $sites as $i => $s ) :
					$photo = $s['photo']; ?>
					<li class="lb-card<?php echo ( 'granted' === $s['status'] ) ? ' lb-card--granted' : ''; ?> reveal" style="--reveal-i: <?php echo (int) $i % 3; ?>">
						<div class="lb-card__photo">
							<?php if ( $photo ) : ?>
								<img src="<?php echo esc_url( isset( $photo['sizes']['large'] ) ? $photo['sizes']['large'] : $photo['url'] ); ?>" alt="<?php echo esc_attr( $photo['alt'] ? $photo['alt'] : sprintf( __( 'The %s site', 'bellaworks' ), $s['name'] ) ); ?>" loading="lazy" width="<?php echo (int) ( isset( $photo['sizes']['large-width'] ) ? $photo['sizes']['large-width'] : $photo['width'] ); ?>" height="<?php echo (int) ( isset( $photo['sizes']['large-height'] ) ? $photo['sizes']['large-height'] : $photo['height'] ); ?>">
							<?php else : ?>
								<span class="lb-card__placeholder" aria-hidden="true"><?php echo (int) $s['number']; ?></span>
							<?php endif; ?>
							<?php if ( 'granted' === $s['status'] ) : ?>
								<span class="lb-card__tag"><span aria-hidden="true">&#10003;</span> <?php echo esc_html( $granted ); ?></span>
							<?php endif; ?>
						</div>
						<div class="lb-card__body">
							<div class="lb-card__head">
								<h3 class="lb-card__title"><?php echo esc_html( $s['name'] ); ?></h3>
								<span class="lb-num" aria-label="<?php echo esc_attr( sprintf( __( 'Map pin %d', 'bellaworks' ), $s['number'] ) ); ?>"><?php echo (int) $s['number']; ?></span>
							</div>
							<?php if ( $s['granted_to'] ) : ?>
								<p class="lb-card__granted-to"><?php echo esc_html( $s['granted_to'] ); ?></p>
							<?php endif; ?>
							<dl class="lb-card__facts">
								<?php if ( $s['pids'] ) : ?>
									<div>
										<dt><?php echo ( 1 === count( $s['pids'] ) ) ? esc_html__( 'PID', 'bellaworks' ) : esc_html__( 'PIDs', 'bellaworks' ); ?></dt>
										<dd><?php echo esc_html( implode( ', ', $s['pids'] ) ); ?></dd>
									</div>
								<?php endif; ?>
								<?php if ( '' !== $s['acres'] ) : ?>
									<div>
										<dt><?php esc_html_e( 'Acres', 'bellaworks' ); ?></dt>
										<dd><?php echo esc_html( $s['acres'] ); ?></dd>
									</div>
								<?php endif; ?>
							</dl>
							<?php if ( $s['video_url'] || ( $s['lat'] && $s['lng'] ) ) : ?>
							<div class="lb-card__links">
								<?php if ( $s['video_url'] ) : ?>
									<a class="lb-card__link lb-card__link--video" href="<?php echo esc_url( $s['video_url'] ); ?>" target="_blank" rel="noopener"><svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="12" fill="currentColor"></circle><path d="M9.5 7.5v9l7-4.5z" fill="#fff"></path></svg> <?php echo esc_html( $s['video_text'] ? $s['video_text'] : __( 'Watch video', 'bellaworks' ) ); ?><span class="sr"> <?php echo esc_html( sprintf( __( 'about %s (opens in a new tab)', 'bellaworks' ), $s['name'] ) ); ?></span></a>
								<?php endif; ?>
								<?php if ( $s['lat'] && $s['lng'] ) : ?>
									<a class="lb-card__link js-lb-show" href="#map" data-site="<?php echo (int) $s['number']; ?>"><?php echo esc_html( $link_text ); ?><span class="sr"> <?php echo esc_html( sprintf( __( 'for %s', 'bellaworks' ), $s['name'] ) ); ?></span> <span class="lb-card__arrow" aria-hidden="true">&rarr;</span></a>
								<?php endif; ?>
							</div>
							<?php endif; ?>
						</div>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>
	<?php }
} ?>
