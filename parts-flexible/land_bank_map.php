<?php if ( get_row_layout() == 'land_bank_map' ) {
	// Text on the left, a map with a numbered pin per Land Bank Site on the right
	// (Leaflet, loaded only on pages with this section: inc/land-bank.php; run by custom.js).
	// The section is #map, so "View all sites on the map" and the card links land here.
	$title  = get_sub_field( 'title' );
	$text   = get_sub_field( 'text' );
	$small  = get_sub_field( 'small_text' );
	$button = get_sub_field( 'button' );
	$pins   = array();
	foreach ( bellaworks_land_bank_sites() as $s ) {
		if ( $s['lat'] && $s['lng'] ) {
			$pins[] = array(
				'n'     => $s['number'],
				'name'  => $s['name'],
				'acres' => $s['acres'],
				'pids'  => implode( ', ', $s['pids'] ),
				'pidLabel' => ( 1 === count( $s['pids'] ) ) ? 'PID' : 'PIDs',
				'lat'   => $s['lat'],
				'lng'   => $s['lng'],
				'granted' => ( 'granted' === $s['status'] ) ? bellaworks_land_bank_label( 'granted' ) : '',
			);
		}
	}
	$has_granted = (bool) array_filter( wp_list_pluck( $pins, 'granted' ) );
	// Only the first map section on the page gets id="map".
	$id = empty( $GLOBALS['bellaworks_map_id_used'] ) ? ' id="map"' : '';
	$GLOBALS['bellaworks_map_id_used'] = true; ?>
	<section<?php echo $id; ?> data-group="land_bank_map" class="repeatable repeatable--land_bank_map repeatable--land_bank_map-<?php echo (int) $ctr; ?> section section--dark lb-map-section js-reveal">
		<div class="wrapper wrapper--content lb-map-wrap">
			<div class="lb-map-text reveal">
				<?php if ( $title || $text ) : ?>
					<div class="lb-map-text__main">
						<?php if ( $title ) : ?>
							<h2 class="lb-map-text__title"><?php echo esc_html( $title ); ?></h2>
						<?php endif; ?>
						<?php if ( $text ) : ?>
							<div class="lb-map-text__body"><?php echo wp_kses_post( $text ); ?></div>
						<?php endif; ?>
					</div>
				<?php endif; ?>
				<?php if ( $small || $button ) : ?>
					<div class="lb-map-text__foot">
						<?php if ( $small ) : ?>
							<p class="lb-map-text__small"><?php echo nl2br( esc_html( $small ) ); ?></p>
						<?php endif; ?>
						<?php bellaworks_link_button( $button, 'light' ); ?>
					</div>
				<?php endif; ?>
			</div>
			<div class="lb-map-col">
			<div class="lb-map reveal reveal--fade" style="--reveal-i: 2">
				<div class="lb-map__canvas js-lb-map" data-provider="<?php echo bellaworks_google_maps_key() ? 'google' : 'osm'; ?>" data-sites="<?php echo esc_attr( wp_json_encode( $pins ) ); ?>" role="region" aria-label="<?php echo esc_attr( sprintf( _n( 'Map of %d land bank site', 'Map of all %d land bank sites', count( $pins ), 'bellaworks' ), count( $pins ) ) ); ?>"></div>
				<button type="button" class="lb-map__all js-lb-all" hidden><?php esc_html_e( 'Show all sites', 'bellaworks' ); ?></button>
				<noscript><p class="lb-map__noscript"><?php esc_html_e( 'Turn on JavaScript to see the map.', 'bellaworks' ); ?></p></noscript>
			</div>
			<?php if ( $has_granted ) : // Key for the two pin colors ?>
				<ul class="lb-map-key reveal reveal--fade" style="--reveal-i: 3">
					<li><span class="lb-map-key__dot" aria-hidden="true"></span><?php echo esc_html( bellaworks_land_bank_label( 'holding' ) ); ?></li>
					<li><span class="lb-map-key__dot lb-map-key__dot--granted" aria-hidden="true"></span><?php echo esc_html( bellaworks_land_bank_label( 'granted' ) ); ?></li>
				</ul>
			<?php endif; ?>
			</div>
		</div>
	</section>
<?php } ?>
