<?php if ( get_row_layout() == 'land_bank_sites' ) {
	// A card for every published Land Bank Site (inc/land-bank.php), numbered like the pins
	// on the Land Bank Map. "View on map" jumps to the map zoomed to that site (custom.js).
	$sites     = bellaworks_land_bank_sites();
	$link_text = get_sub_field( 'link_text' );
	$link_text = ( $link_text ) ? $link_text : __( 'View on map', 'bellaworks' );

	if ( $sites ) { ?>
	<section data-group="land_bank_sites" class="repeatable repeatable--land_bank_sites repeatable--land_bank_sites-<?php echo (int) $ctr; ?> section lb-sites-section js-reveal">
		<div class="wrapper wrapper--content">
			<ul class="lb-sites">
				<?php foreach ( $sites as $i => $s ) :
					$photo = $s['photo']; ?>
					<li class="lb-card reveal" style="--reveal-i: <?php echo (int) $i % 3; ?>">
						<div class="lb-card__photo">
							<?php if ( $photo ) : ?>
								<img src="<?php echo esc_url( isset( $photo['sizes']['large'] ) ? $photo['sizes']['large'] : $photo['url'] ); ?>" alt="<?php echo esc_attr( $photo['alt'] ? $photo['alt'] : sprintf( __( 'The %s site', 'bellaworks' ), $s['name'] ) ); ?>" loading="lazy" width="<?php echo (int) ( isset( $photo['sizes']['large-width'] ) ? $photo['sizes']['large-width'] : $photo['width'] ); ?>" height="<?php echo (int) ( isset( $photo['sizes']['large-height'] ) ? $photo['sizes']['large-height'] : $photo['height'] ); ?>">
							<?php else : ?>
								<span class="lb-card__placeholder" aria-hidden="true"><?php echo (int) $s['number']; ?></span>
							<?php endif; ?>
						</div>
						<div class="lb-card__body">
							<div class="lb-card__head">
								<h3 class="lb-card__title"><?php echo esc_html( $s['name'] ); ?></h3>
								<span class="lb-num" aria-label="<?php echo esc_attr( sprintf( __( 'Map pin %d', 'bellaworks' ), $s['number'] ) ); ?>"><?php echo (int) $s['number']; ?></span>
							</div>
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
							<?php if ( $s['lat'] && $s['lng'] ) : ?>
								<a class="lb-card__link js-lb-show" href="#map" data-site="<?php echo (int) $s['number']; ?>"><?php echo esc_html( $link_text ); ?><span class="sr"> <?php echo esc_html( sprintf( __( 'for %s', 'bellaworks' ), $s['name'] ) ); ?></span> <span class="lb-card__arrow" aria-hidden="true">&rarr;</span></a>
							<?php endif; ?>
						</div>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>
	<?php }
} ?>
