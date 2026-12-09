<?php if ( get_row_layout() == 'people' ) {
	// Lists of names + roles side by side with a line between (About: Board of Directors, Staff).
	// A list set to 2 columns is twice as wide as a 1-column list and fills down: first half on the left. Purple by default.
	$title  = get_sub_field( 'title' );
	$bg     = bellaworks_section_background(); // read section settings before the repeater
	$groups = get_sub_field( 'groups' );
	if ( $groups ) {
		$cols = array();
		foreach ( $groups as $group ) {
			$cols[] = ( '2' === (string) $group['columns'] ) ? 2 : 1;
		}
		// desktop grid: each list's width in fr, with a 1px line between lists
		$grid = implode( ' 1px ', array_map( function ( $c ) { return 'minmax(0, ' . $c . 'fr)'; }, $cols ) ); ?>
	<section data-group="people" class="repeatable repeatable--people repeatable--people-<?php echo (int) $ctr; ?> section <?php echo esc_attr( $bg ); ?> js-reveal">
		<div class="wrapper">
			<?php if ( $title ) : ?>
				<h2 class="section-title section-title--sm people__heading reveal"><?php echo esc_html( $title ); ?></h2>
			<?php endif; ?>
			<div class="people" style="--people-grid: <?php echo esc_attr( $grid ); ?>">
				<?php foreach ( $groups as $i => $group ) : ?>
					<?php if ( $i > 0 ) : ?>
						<span class="people__rule reveal reveal--fade" style="--reveal-i: 2" aria-hidden="true"></span>
					<?php endif; ?>
					<div class="people__group reveal" style="--reveal-i: <?php echo (int) $i; ?>">
						<?php if ( $group['title'] ) : ?>
							<?php echo $title ? '<h3' : '<h2'; ?> class="people__title"><?php echo esc_html( $group['title'] ); ?><?php echo $title ? '</h3>' : '</h2>'; ?>
						<?php endif; ?>
						<?php if ( ! empty( $group['people'] ) ) : ?>
							<ul class="people__list people__list--<?php echo (int) $cols[ $i ]; ?>" style="--people-rows: <?php echo (int) ceil( count( $group['people'] ) / $cols[ $i ] ); ?>">
								<?php foreach ( $group['people'] as $person ) : ?>
									<li class="person">
										<span class="person__name"><?php echo esc_html( $person['name'] ); ?></span>
										<?php if ( $person['role'] ) : ?>
											<span class="person__role"><?php echo esc_html( $person['role'] ); ?></span>
										<?php endif; ?>
									</li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php }
} ?>
