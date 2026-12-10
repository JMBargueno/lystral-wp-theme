<?php
/**
 * Lystral theme bootstrap.
 *
 * @package Lystral
 */

defined( 'ABSPATH' ) || exit;

define( 'LYSTRAL_VERSION', wp_get_theme( get_template() )->get( 'Version' ) );

require_once get_template_directory() . '/inc/setup.php';
require_once get_template_directory() . '/inc/block-styles.php';
require_once get_template_directory() . '/inc/blocks.php';
require_once get_template_directory() . '/inc/patterns.php';
