<?php if ( get_row_layout() == 'text_sidebar' ) {
	// A title + longer text on the left (optional buttons and a highlighted note under it), and a
	// cream box on the right with its own title, text, optional date tiles and the phone and email
	// from Global Options (Apply: Guidelines + Overview; Grant Proposal: details + Annual Deadlines).
	// The box goes under the text on tablet and phone. With date tiles the box is a little wider.
	$title           = get_sub_field( 'title' );
	$text            = get_sub_field( 'text' );
	$sidebar_title   = get_sub_field( 'sidebar_title' );
	$sidebar_text    = get_sub_field( 'sidebar_text' );
	$sidebar_contact = get_sub_field( 'sidebar_contact' );
	$note            = get_sub_field( 'note' );
	$bg              = bellaworks_section_background(); // read section settings before the repeaters
	$buttons         = get_sub_field( 'buttons' );
	$dates           = get_sub_field( 'dates' );
	$phone           = ( $sidebar_contact ) ? bellaworks_option( 'phone', '' ) : '';
	$email           = ( $sidebar_contact ) ? bellaworks_option( 'email', '' ) : '';
	$has_sidebar     = ( $sidebar_title || $sidebar_text || $dates || $phone || $email );
	$classes         = ( $has_sidebar ) ? '' : ' text-sidebar--single';
	$classes        .= ( $dates ) ? ' text-sidebar--wide-box' : '';
	if ( $title || $text ) { ?>
	<section data-group="text_sidebar" class="repeatable repeatable--text_sidebar repeatable--text_sidebar-<?php echo (int) $ctr; ?> section <?php echo esc_attr( $bg ); ?> js-reveal">
		<div class="wrapper wrapper--content text-sidebar<?php echo esc_attr( $classes ); ?>">
			<div class="text-sidebar__main reveal">
				<?php if ( $title ) : ?>
					<h2 class="section-title section-title--sm text-sidebar__title"><?php echo esc_html( $title ); ?></h2>
				<?php endif; ?>
				<?php if ( $text ) : ?>
					<div class="text-sidebar__text"><?php echo wp_kses_post( $text ); ?></div>
				<?php endif; ?>
				<?php if ( $buttons ) : ?>
					<div class="text-sidebar__buttons">
						<?php foreach ( $buttons as $i => $row ) : ?>
							<?php bellaworks_link_button( $row['link'], ( 0 === $i ) ? 'solid' : 'primary', 'text-sidebar__button' ); ?>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
				<?php if ( $note ) : ?>
					<p class="text-sidebar__note"><?php echo nl2br( esc_html( $note ) ); ?></p>
				<?php endif; ?>
			</div>
			<?php if ( $has_sidebar ) : ?>
				<aside class="text-sidebar__box reveal" style="--reveal-i: 2">
					<?php if ( $sidebar_title ) : ?>
						<h2 class="text-sidebar__box-title"><?php echo esc_html( $sidebar_title ); ?></h2>
					<?php endif; ?>
					<?php if ( $sidebar_text ) : ?>
						<div class="text-sidebar__box-text"><?php echo wp_kses_post( $sidebar_text ); ?></div>
					<?php endif; ?>
					<?php if ( $dates ) : ?>
						<ul class="text-sidebar__dates">
							<?php foreach ( $dates as $date ) : ?>
								<li>
									<span class="text-sidebar__date-label"><?php echo esc_html( $date['label'] ); ?></span>
									<span class="text-sidebar__date"><?php echo esc_html( $date['date'] ); ?></span>
								</li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
					<?php if ( $phone || $email ) : ?>
						<dl class="text-sidebar__contact">
							<?php if ( $phone ) : ?>
								<div><dt><?php esc_html_e( 'Phone', 'bellaworks' ); ?></dt><dd><?php bellaworks_phone_link( $phone ); ?></dd></div>
							<?php endif; ?>
							<?php if ( $email ) : ?>
								<div><dt><?php esc_html_e( 'Email', 'bellaworks' ); ?></dt><dd><?php bellaworks_email_link( $email ); ?></dd></div>
							<?php endif; ?>
						</dl>
					<?php endif; ?>
				</aside>
			<?php endif; ?>
		</div>
	</section>
	<?php }
} ?>
