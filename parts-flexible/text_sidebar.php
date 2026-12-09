<?php if ( get_row_layout() == 'text_sidebar' ) {
	// A title + longer text on the left (optional arrow link, buttons and a highlighted note), and a
	// cream box on the right with its own title, text (bullets get purple dots), optional date tiles
	// (then an optional title + text under a thin line, e.g. Grant Proposal Important Information)
	// and the phone and email from Global Options, then an optional "wrong page?" line under the box
	// linking to the sibling page. Apply: Guidelines + Overview; Grant Proposal:
	// details + Annual Deadlines; Are We A Match: details + Please Note. The box goes under the text
	// on tablet and phone. With buttons or date tiles the box is a little wider.
	$title           = get_sub_field( 'title' );
	$text            = get_sub_field( 'text' );
	$sidebar_title   = get_sub_field( 'sidebar_title' );
	$sidebar_text    = get_sub_field( 'sidebar_text' );
	$sidebar_contact = get_sub_field( 'sidebar_contact' );
	$note            = get_sub_field( 'note' );
	$note_title      = get_sub_field( 'note_title' );
	$text_link       = get_sub_field( 'text_link' );
	$aside_lead      = get_sub_field( 'aside_lead' );
	$aside_link      = get_sub_field( 'aside_link' );
	$bg              = bellaworks_section_background(); // read section settings before the repeaters
	$buttons         = get_sub_field( 'buttons' );
	$dates           = get_sub_field( 'dates' );
	$more_title      = get_sub_field( 'sidebar_more_title' );
	$more            = get_sub_field( 'sidebar_more' );
	$phone           = ( $sidebar_contact ) ? bellaworks_option( 'phone', '' ) : '';
	$email           = ( $sidebar_contact ) ? bellaworks_option( 'email', '' ) : '';
	$has_sidebar     = ( $sidebar_title || $sidebar_text || $dates || $more || $phone || $email );
	$classes         = ( $has_sidebar ) ? '' : ' text-sidebar--single';
	$classes        .= ( $dates || $buttons ) ? ' text-sidebar--wide-box' : ''; // matches the Grant Proposal / AWM designs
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
				<?php if ( ! empty( $text_link['url'] ) ) :
					$link = parse_external_url( $text_link['url'] ); ?>
					<p class="text-sidebar__link"><a class="arrow-link" href="<?php echo esc_url( $text_link['url'] ); ?>" target="<?php echo esc_attr( $link['target'] ); ?>"<?php echo ( '_blank' === $link['target'] ) ? ' rel="noopener"' : ''; ?>><?php echo esc_html( $text_link['title'] ); ?> <span class="arrow-link__arrow" aria-hidden="true">&rarr;</span></a></p>
				<?php endif; ?>
				<?php if ( $buttons ) : ?>
					<div class="text-sidebar__buttons">
						<?php foreach ( $buttons as $i => $row ) : ?>
							<?php bellaworks_link_button( $row['link'], ( 0 === $i ) ? 'solid' : 'primary', 'text-sidebar__button' ); ?>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
				<?php if ( $note ) : ?>
					<div class="text-sidebar__note">
						<?php if ( $note_title ) : ?><h3 class="text-sidebar__note-title"><?php echo esc_html( $note_title ); ?></h3><?php endif; ?>
						<p><?php echo nl2br( esc_html( $note ) ); ?></p>
					</div>
				<?php endif; ?>
			</div>
			<?php if ( $has_sidebar || ! empty( $aside_link['url'] ) ) : ?>
			<div class="text-sidebar__side">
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
					<?php if ( $more_title || $more ) : ?>
						<div class="text-sidebar__box-more">
							<?php if ( $more_title ) : ?><h3 class="text-sidebar__box-more-title"><?php echo esc_html( $more_title ); ?></h3><?php endif; ?>
							<?php if ( $more ) : ?><div class="text-sidebar__box-text"><?php echo wp_kses_post( $more ); ?></div><?php endif; ?>
						</div>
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
				<?php if ( ! empty( $aside_link['url'] ) ) :
					$link = parse_external_url( $aside_link['url'] ); ?>
					<p class="text-sidebar__aside-link reveal" style="--reveal-i: 3">
						<?php if ( $aside_lead ) : ?><span><?php echo esc_html( $aside_lead ); ?></span> <?php endif; ?>
						<a class="arrow-link" href="<?php echo esc_url( $aside_link['url'] ); ?>" target="<?php echo esc_attr( $link['target'] ); ?>"<?php echo ( '_blank' === $link['target'] ) ? ' rel="noopener"' : ''; ?>><?php echo esc_html( $aside_link['title'] ); ?> <span class="arrow-link__arrow" aria-hidden="true">&rarr;</span></a>
					</p>
				<?php endif; ?>
			</div>
			<?php endif; ?>
		</div>
	</section>
	<?php }
} ?>
