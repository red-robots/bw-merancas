<?php if ( get_row_layout() == 'grantee_list' ) {
	// Every published Grantee, A–Z, with a name search and Core Interest / Geography
	// dropdowns (built from the terms in use). All rows are in the HTML; custom.js filters
	// them and shows them in batches ("Show more").
	$intro    = get_sub_field( 'intro' );
	$per_page = (int) get_sub_field( 'per_page' );
	$per_page = ( $per_page > 0 ) ? $per_page : 15;
	$uid      = 'grantees-' . (int) $ctr;

	$grantees = get_posts( array(
		'post_type'      => 'grantee',
		'post_status'    => 'publish',
		'posts_per_page' => -1,
		'no_found_rows'  => true,
	) );
	$rows = array();
	foreach ( $grantees as $g ) {
		$interest = get_the_terms( $g->ID, 'core_interest' );
		$geo      = get_the_terms( $g->ID, 'geography' );
		$rows[]   = array(
			'name'     => get_the_title( $g ),
			'sort'     => strtolower( preg_replace( '/^the\s+/i', '', get_the_title( $g ) ) ),
			'url'      => function_exists( 'get_field' ) ? get_field( 'website', $g->ID ) : '',
			'note'     => function_exists( 'get_field' ) ? get_field( 'note', $g->ID ) : '',
			'interest' => ( $interest && ! is_wp_error( $interest ) ) ? $interest[0] : null,
			'geo'      => ( $geo && ! is_wp_error( $geo ) ) ? $geo[0] : null,
		);
	}
	usort( $rows, function ( $a, $b ) {
		return strnatcmp( $a['sort'], $b['sort'] );
	} );
	$interests = get_terms( array( 'taxonomy' => 'core_interest', 'hide_empty' => true ) );
	$geos      = get_terms( array( 'taxonomy' => 'geography', 'hide_empty' => true ) );

	if ( $rows ) { ?>
	<section data-group="grantee_list" class="repeatable repeatable--grantee_list repeatable--grantee_list-<?php echo (int) $ctr; ?> section grantees-section js-reveal">
		<div class="wrapper grantees-wrap">
			<div class="grantees js-grantees reveal reveal--fade" data-per-page="<?php echo (int) $per_page; ?>">
				<div class="grantees__head">
					<?php if ( $intro ) : ?>
						<p class="grantees__intro"><?php echo esc_html( $intro ); ?></p>
					<?php endif; ?>
					<div class="grantees__filters">
						<div class="grantees__field grantees__field--search">
							<label class="sr" for="<?php echo esc_attr( $uid ); ?>-search"><?php esc_html_e( 'Search organizations', 'bellaworks' ); ?></label>
							<input id="<?php echo esc_attr( $uid ); ?>-search" class="js-grantees-search" type="search" placeholder="<?php esc_attr_e( 'Organization', 'bellaworks' ); ?>" autocomplete="off">
							<span class="grantees__icon" aria-hidden="true"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><circle cx="11" cy="11" r="7"></circle><path d="M20 20l-3.5-3.5"></path></svg></span>
						</div>
						<div class="grantees__field">
							<label class="sr" for="<?php echo esc_attr( $uid ); ?>-interest"><?php esc_html_e( 'Filter by core interest', 'bellaworks' ); ?></label>
							<select id="<?php echo esc_attr( $uid ); ?>-interest" class="js-grantees-interest">
								<option value=""><?php esc_html_e( 'Core interest', 'bellaworks' ); ?></option>
								<?php foreach ( $interests as $t ) : ?>
									<option value="<?php echo esc_attr( $t->slug ); ?>"><?php echo esc_html( $t->name ); ?></option>
								<?php endforeach; ?>
							</select>
							<span class="grantees__icon" aria-hidden="true"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9l6 6 6-6"></path></svg></span>
						</div>
						<div class="grantees__field">
							<label class="sr" for="<?php echo esc_attr( $uid ); ?>-geo"><?php esc_html_e( 'Filter by geography served', 'bellaworks' ); ?></label>
							<select id="<?php echo esc_attr( $uid ); ?>-geo" class="js-grantees-geo">
								<option value=""><?php esc_html_e( 'Geography served', 'bellaworks' ); ?></option>
								<?php foreach ( $geos as $t ) : ?>
									<option value="<?php echo esc_attr( $t->slug ); ?>"><?php echo esc_html( $t->name ); ?></option>
								<?php endforeach; ?>
							</select>
							<span class="grantees__icon" aria-hidden="true"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9l6 6 6-6"></path></svg></span>
						</div>
					</div>
					<div class="grantees__clear" hidden>
						<button type="button" class="linkbtn linkbtn--caps js-grantees-clear"><?php esc_html_e( 'Clear filters', 'bellaworks' ); ?></button>
					</div>
				</div>

				<p class="sr js-grantees-status" aria-live="polite"></p>

				<ul class="grantees__rows">
					<?php foreach ( $rows as $r ) :
						$i_slug = ( $r['interest'] ) ? $r['interest']->slug : '';
						$g_slug = ( $r['geo'] ) ? $r['geo']->slug : ''; ?>
						<li class="grantee-row js-grantee" data-name="<?php echo esc_attr( strtolower( $r['name'] . ' ' . $r['note'] ) ); ?>" data-interest="<?php echo esc_attr( $i_slug ); ?>" data-geo="<?php echo esc_attr( $g_slug ); ?>">
							<span class="grantee-row__name">
								<?php if ( $r['url'] ) : ?>
									<a href="<?php echo esc_url( $r['url'] ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $r['name'] ); ?><span class="sr"> <?php esc_html_e( '(opens in a new tab)', 'bellaworks' ); ?></span></a>
								<?php else : ?>
									<?php echo esc_html( $r['name'] ); ?>
								<?php endif; ?>
								<?php if ( $r['note'] ) : ?>
									<span class="grantee-row__note"><?php echo esc_html( $r['note'] ); ?></span>
								<?php endif; ?>
							</span>
							<span class="grantee-row__interest">
								<?php if ( $r['interest'] ) : ?>
									<span class="tag tag--<?php echo esc_attr( $i_slug ); ?>"><?php echo esc_html( $r['interest']->name ); ?></span>
								<?php endif; ?>
							</span>
							<span class="grantee-row__geo"><?php echo ( $r['geo'] ) ? esc_html( $r['geo']->name ) : ''; ?></span>
						</li>
					<?php endforeach; ?>
				</ul>

				<div class="grantees__empty" hidden>
					<p class="grantees__empty-title"><?php esc_html_e( 'No grantees match your search.', 'bellaworks' ); ?></p>
					<button type="button" class="linkbtn js-grantees-clear"><?php esc_html_e( 'Clear filters', 'bellaworks' ); ?></button>
				</div>

				<div class="grantees__more" hidden>
					<button type="button" class="btn btn--primary js-grantees-more"><span class="btn__label"><?php esc_html_e( 'Show more grantees', 'bellaworks' ); ?></span><span class="btn__arrow" aria-hidden="true">&rarr;</span></button>
				</div>
			</div>
		</div>
	</section>
	<?php }
} ?>
