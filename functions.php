<?php
/**
 * Theme functions. This file only requires files from inc/ — put code there, not here.
 *
 * @package bellaworks
 */

/**
 * Theme supports, menus, image sizes.
 */
require get_template_directory() . '/inc/theme-setup.php';

/**
 * Enqueue scripts and styles.
 */
require get_template_directory() . '/inc/scripts.php';

/**
 * Custom Post Types + taxonomies (data-array loop).
 */
require get_template_directory() . '/inc/post-types.php';

/**
 * ACF options page + Local JSON.
 */
require get_template_directory() . '/inc/acf.php';

/**
 * Reusable output functions (buttons, phone links, SVGs...).
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Helpers that act independently of the templates.
 */
require get_template_directory() . '/inc/extras.php';

/**
 * Obfuscate email addresses in post content.
 */
require get_template_directory() . '/inc/anti-email-spam.php';

/**
 * Favicon + login screen branding.
 */
require get_template_directory() . '/inc/branding.php';

/**
 * GA4 key events (click-to-call, Gravity Forms leads). Production only.
 */
require get_template_directory() . '/inc/analytics.php';

/**
 * Site-specific features for this client.
 */
require get_template_directory() . '/inc/theme.php';

/**
 * Land bank sites: map pin lookup, admin columns, Equitable Housing data.
 */
require get_template_directory() . '/inc/land-bank.php';
require get_template_directory() . '/inc/contact.php';

/**
 * Block & disable all new user registrations & comments completely. Always keep.
 */
require get_template_directory() . '/inc/block-all-registration-and-comments.php';
