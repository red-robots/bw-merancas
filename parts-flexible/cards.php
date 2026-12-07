<?php if ( get_row_layout() == 'cards' ) {
	// A grid of cards (services, features, team highlights). The editor picks 2, 3 or 4 across.
	$title   = get_sub_field( 'title' );
	$intro   = get_sub_field( 'intro' );
	$columns = get_sub_field( 'columns' );
	$columns = ( $columns ) ? $columns : '3';
	$bg      = bellaworks_section_background(); // read section settings before looping the cards
	$cards   = get_sub_field( 'cards' );
	if ( $cards ) { ?>
	<section data-group="cards" class="repeatable repeatable--cards repeatable--cards-<?php echo (int) $ctr; ?> section <?php echo esc_attr( $bg ); ?>">
		<div class="wrapper">
			<?php if ( $title || $intro ) : ?>
				<div class="cards__header">
					<?php if ( $title ) : ?>
						<h2 class="section-title"><?php echo esc_html( $title ); ?></h2>
					<?php endif; ?>
					<?php if ( $intro ) : ?>
						<p class="cards__intro"><?php echo esc_html( $intro ); ?></p>
					<?php endif; ?>
				</div>
			<?php endif; ?>
			<div class="cards cards--<?php echo esc_attr( $columns ); ?>">
				<?php foreach ( $cards as $card ) :
					$image      = $card['image'];
					$card_title = $card['title'];
					$card_text  = $card['text'];
					$link       = $card['link']; ?>
					<div class="card">
						<?php if ( $image ) : ?>
							<div class="card__photo"><?php bellaworks_image( $image, 'bellaworks-square' ); ?></div>
						<?php endif; ?>
						<?php if ( $card_title ) : ?>
							<h3 class="card__title"><?php echo esc_html( $card_title ); ?></h3>
						<?php endif; ?>
						<?php if ( $card_text ) : ?>
							<p class="card__text"><?php echo esc_html( $card_text ); ?></p>
						<?php endif; ?>
						<?php if ( $link && ! empty( $link['url'] ) ) : ?>
							<a class="text-link card__link" href="<?php echo esc_url( $link['url'] ); ?>" target="<?php echo esc_attr( $link['target'] ? $link['target'] : '_self' ); ?>"><?php echo esc_html( $link['title'] ); ?><?php bellaworks_arrow(); ?></a>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php }
} ?>
