<?php
/**
 * Build4U theme setup.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

define( 'BUILD4U_VERSION', '1.2.0' );

require_once get_template_directory() . '/inc/pages.php';
require_once get_template_directory() . '/inc/setup.php';
require_once get_template_directory() . '/inc/seo.php';
require_once get_template_directory() . '/inc/admin-bar.php';
require_once get_template_directory() . '/inc/menus.php';
require_once get_template_directory() . '/inc/icons.php';


/**
 * Register theme features.
 */
function build4u_theme_setup() {
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'script', 'style' ) );
	add_theme_support( 'post-thumbnails' );
}
add_action( 'after_setup_theme', 'build4u_theme_setup' );
