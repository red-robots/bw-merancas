<?php
/**
 * Reusable output functions. These echo; helpers that return values live in extras.php.
 *
 * @package bellaworks
 */

/**
 * Button. Variants map to .btn--{variant} in _components.scss (primary, light).
 */
function bellaworks_button( $label, $url, $variant = 'primary', $class = '' ) {
	if ( ! $label || ! $url ) {
		return;
	}
	$link    = parse_external_url( $url );
	$classes = trim( 'btn btn--' . $variant . ' ' . $class );
	$rel     = ( '_blank' === $link['target'] ) ? ' rel="noopener"' : '';
	echo '<a href="' . esc_url( $url ) . '" target="' . esc_attr( $link['target'] ) . '"' . $rel . ' class="' . esc_attr( $classes ) . '">' . '<span class="btn__label">' . esc_html( $label ) . '</span><span class="btn__arrow" aria-hidden="true">&rarr;</span></a>';
}

/**
 * Button from an ACF link field (array: title / url / target).
 */
function bellaworks_link_button( $link, $variant = 'primary', $class = '' ) {
	if ( ! $link || empty( $link['url'] ) ) {
		return;
	}
	bellaworks_button( $link['title'], $link['url'], $variant, $class );
}

/**
 * Inline arrow for text links ("Learn more →").
 */
function bellaworks_arrow() {
	echo '<svg class="icon-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 12h16"></path><path d="M14 6l6 6-6 6"></path></svg>';
}

/**
 * Phone number as a tel: link, displayed as entered.
 */
function bellaworks_phone_link( $phone, $class = '' ) {
	if ( ! $phone ) {
		return;
	}
	echo '<a href="tel:' . esc_attr( format_phone_number( $phone ) ) . '"' . ( $class ? ' class="' . esc_attr( $class ) . '"' : '' ) . '>' . esc_html( $phone ) . '</a>';
}

/**
 * Email as an obfuscated mailto: link.
 */
function bellaworks_email_link( $email, $class = '' ) {
	if ( ! $email || ! is_email( $email ) ) {
		return;
	}
	echo '<a href="mailto:' . antispambot( $email, 1 ) . '"' . ( $class ? ' class="' . esc_attr( $class ) . '"' : '' ) . '>' . antispambot( $email ) . '</a>'; // phpcs:ignore -- antispambot returns entity-encoded text
}

/**
 * Options-page value with a comp fallback, so the site looks finished before
 * content entry and never fatals without ACF.
 */
function bellaworks_option( $name, $fallback = '' ) {
	$value = function_exists( 'get_field' ) ? get_field( $name, 'option' ) : '';
	return ( $value ) ? $value : $fallback;
}

/**
 * Page field with a comp fallback (same idea as bellaworks_option, for the current post).
 */
function bellaworks_field( $name, $fallback = '', $post_id = false ) {
	$value = function_exists( 'get_field' ) ? get_field( $name, $post_id ) : '';
	return ( $value ) ? $value : $fallback;
}

/**
 * Background class for the current flexible-content section, from its "background"
 * setting (white / gray / dark). Use inside a parts-flexible/ layout.
 */
function bellaworks_section_background() {
	$bg = function_exists( 'get_sub_field' ) ? get_sub_field( 'background' ) : '';
	return ( $bg && 'white' !== $bg ) ? 'section--' . $bg : '';
}

/**
 * Inline an SVG from /images so CSS can colour it (use fill="currentColor" in the file).
 */
function bellaworks_svg( $name, $class = '' ) {
	$file = get_template_directory() . '/images/' . $name . '.svg';
	if ( ! file_exists( $file ) ) {
		return;
	}
	$svg = file_get_contents( $file );
	if ( $class ) {
		$svg = preg_replace( '/<svg /', '<svg class="' . esc_attr( $class ) . '" ', $svg, 1 );
	}
	echo $svg; // phpcs:ignore -- static theme file
}

/**
 * <img> from an ACF image array at a registered size, with alt + dimensions.
 */
function bellaworks_image( $image, $size = 'large', $class = '', $lazy = true ) {
	if ( ! $image || empty( $image['url'] ) ) {
		return;
	}
	$src    = isset( $image['sizes'][ $size ] ) ? $image['sizes'][ $size ] : $image['url'];
	$width  = isset( $image['sizes'][ $size . '-width' ] ) ? $image['sizes'][ $size . '-width' ] : $image['width'];
	$height = isset( $image['sizes'][ $size . '-height' ] ) ? $image['sizes'][ $size . '-height' ] : $image['height'];
	printf(
		'<img src="%s" alt="%s" width="%d" height="%d"%s%s>',
		esc_url( $src ),
		esc_attr( $image['alt'] ),
		(int) $width,
		(int) $height,
		$class ? ' class="' . esc_attr( $class ) . '"' : '',
		$lazy ? ' loading="lazy"' : ''
	);
}
