<?php
/**
 * Page sections: loops the page's "flexible_content" field (ACF field group
 * "Page Sections", acf-json/group_bw_page_sections.json) and includes
 * parts-flexible/{layout}.php for each row, in the order the editor arranged them.
 *
 * Each layout file starts with `if ( get_row_layout() == '<layout>' )` and can use
 * $ctr (1 = first section on the page). Sections ticked "Hide this section" are skipped.
 *
 * Args: post_id (optional, defaults to the current post).
 *
 * @package bellaworks
 */

$post_id = ( isset( $args['post_id'] ) && $args['post_id'] ) ? $args['post_id'] : get_the_ID();

if ( ! function_exists( 'have_rows' ) || ! have_rows( 'flexible_content', $post_id ) ) {
	return;
}
?>
<div class="flexible-content-wrapper">
	<?php
	$ctr = 1;
	while ( have_rows( 'flexible_content', $post_id ) ) : the_row();
		if ( ! get_sub_field( 'disable_section' ) ) {
			$layout_file = locate_template( 'parts-flexible/' . get_row_layout() . '.php' );
			if ( $layout_file ) {
				include $layout_file;
			}
			$ctr++;
		}
	endwhile;
	?>
</div>
