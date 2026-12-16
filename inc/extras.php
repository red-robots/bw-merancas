<?php
/**
 * Helpers that act independently of the templates (these return values;
 * functions that echo markup live in template-tags.php).
 *
 * @package bellaworks
 */

define( 'THEMEURI', get_template_directory_uri() . '/' );

/**
 * Body classes: homepage/subpage + browser flags.
 */
function bellaworks_body_classes( $classes ) {
	if ( ! is_singular() ) {
		$classes[] = 'hfeed';
	}

	$classes[] = ( is_front_page() || is_home() ) ? 'homepage' : 'subpage';

	// Page slug, for page-only style tweaks that survive a database move (e.g. page-slug-about).
	if ( is_page() ) {
		$classes[] = 'page-slug-' . sanitize_html_class( get_post_field( 'post_name', get_queried_object_id() ) );
	}

	$browsers  = array( 'is_iphone', 'is_chrome', 'is_safari', 'is_opera', 'is_gecko', 'is_IE', 'is_edge' );
	$classes[] = join( ' ', array_filter( $browsers, function ( $browser ) {
		return ! empty( $GLOBALS[ $browser ] );
	} ) );

	return $classes;
}
add_filter( 'body_class', 'bellaworks_body_classes' );

/**
 * ?pg= for custom pagination.
 */
function bellaworks_query_vars( $vars ) {
	$vars[] = 'pg';
	return $vars;
}
add_filter( 'query_vars', 'bellaworks_query_vars' );

/**
 * Shorten at the next $break after $limit characters.
 */
function shortenText( $string, $limit, $break = '.', $pad = '...' ) {
	if ( strlen( $string ) <= $limit ) {
		return $string;
	}
	if ( false !== ( $breakpoint = strpos( $string, $break, $limit ) ) ) {
		if ( $breakpoint < strlen( $string ) - 1 ) {
			$string = substr( $string, 0, $breakpoint ) . $pad;
		}
	}
	return $string;
}

/**
 * Shorten to $max characters on a word boundary.
 */
function shortenText2( $text, $max = 50, $append = '…' ) {
	if ( strlen( $text ) <= $max ) {
		return $text;
	}
	$return = substr( $text, 0, $max );
	if ( strpos( $text, ' ' ) === false ) {
		return $return . $append;
	}
	return preg_replace( '/\w+$/', '', $return ) . $append;
}

/**
 * First page using a given template file (without .php), e.g. get_page_id_by_template('page-contact').
 */
function get_page_id_by_template( $fileName ) {
	if ( ! $fileName ) {
		return 0;
	}
	$pages = get_pages( array(
		'post_type'  => 'page',
		'meta_key'   => '_wp_page_template',
		'meta_value' => $fileName . '.php',
	) );
	return ( $pages ) ? $pages[0]->ID : 0;
}

/**
 * "Some Label!" -> "somelabel" (for IDs / class names).
 */
function string_cleaner( $str ) {
	if ( ! $str ) {
		return '';
	}
	$str = preg_replace( '/\s+/', '', $str );
	$str = preg_replace( '/[^A-Za-z0-9\-]/', '', $str );
	return strtolower( trim( $str ) );
}

/**
 * "(704) 555-0100" -> "7045550100" for tel: links (keeps a leading +).
 */
function format_phone_number( $string ) {
	if ( empty( $string ) ) {
		return '';
	}
	$prefix = ( strpos( $string, '+' ) !== false ) ? '+' : '';
	return $prefix . preg_replace( '/[^0-9]/', '', $string );
}

/**
 * Internal vs external link: returns class, target and url.
 */
function parse_external_url( $url = '', $internal_class = 'internal-link', $external_class = 'external-link' ) {
	$url = trim( (string) $url );
	if ( empty( $url ) ) {
		return false;
	}

	$home_url = wp_parse_url( home_url() );
	$target   = '_self';
	$class    = $internal_class;

	if ( '#' !== $url && filter_var( $url, FILTER_VALIDATE_URL ) ) {
		$link_url = wp_parse_url( $url );
		if ( ! empty( $link_url['host'] ) && $link_url['host'] !== $home_url['host'] ) {
			$target = '_blank';
			$class  = $external_class;
		}
	}

	return array(
		'class'  => $class,
		'target' => $target,
		'url'    => $url,
	);
}

/**
 * URL of a file in the theme's /images folder.
 */
function get_images_dir( $fileName = null ) {
	return get_template_directory_uri() . '/images/' . $fileName;
}

/**
 * ACF select fields named in $gravity_form_fields list the site's active Gravity Forms,
 * so editors pick a form instead of pasting a shortcode.
 */
function acf_load_gravity_form_choices( $field ) {
	$field['choices'] = array();
	$forms            = getGravityFormList();
	if ( $forms && is_array( $forms ) ) {
		foreach ( $forms as $form ) {
			$field['choices'][ $form->id ] = $form->title;
		}
	}
	return $field;
}
$gravity_form_fields = array( 'gravityForm', 'global_the_form' );
foreach ( $gravity_form_fields as $fieldname ) {
	add_filter( 'acf/load_field/name=' . $fieldname, 'acf_load_gravity_form_choices' );
}

function getGravityFormList() {
	global $wpdb;
	$table = $wpdb->prefix . 'gf_form';
	if ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table ) ) !== $table ) {
		return '';
	}
	$result = $wpdb->get_results( "SELECT id, title FROM {$table} WHERE is_active=1 AND is_trash=0 ORDER BY title ASC" ); // phpcs:ignore
	return ( $result ) ? $result : '';
}

/**
 * Gravity Forms init scripts in the footer (avoids jQuery-not-loaded conflicts).
 */
add_filter( 'gform_init_scripts_footer', '__return_true' );

/**
 * Excerpts.
 */
function bellaworks_excerpt_more( $more ) {
	return '...';
}
add_filter( 'excerpt_more', 'bellaworks_excerpt_more' );

function bellaworks_excerpt_length( $length ) {
	return 150;
}
add_filter( 'excerpt_length', 'bellaworks_excerpt_length', 999 );

/**
 * Word-limited excerpt of the current post's content (keeps <p> and <a>).
 */
function get_excerpt( $text = '', $limit = 100 ) {
	$text = ( $text ) ? $text : get_the_content( '' );
	$text = apply_filters( 'the_content', $text );
	$text = str_replace( ']]>', ']]&gt;', $text );
	$text = preg_replace( '@<script[^>]*?>.*?</script>@si', '', $text );
	$text = preg_replace( '/<p[^>]*>(?:\s|&nbsp;)*<\/p>/', '', $text ); // empty <p>s
	$text = preg_replace( '/<img[^>]+\>/i', '', $text );
	$text = strip_tags( $text, '<p><a>' );

	$words = explode( ' ', $text, $limit + 1 );
	if ( count( $words ) > $limit ) {
		array_pop( $words );
		$words[] = '...';
		$text    = force_balance_tags( implode( ' ', $words ) );
	}
	return $text;
}
