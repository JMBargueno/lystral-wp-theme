<?php
/**
 * Plugin Name:       Lystral Sliders
 * Plugin URI:        https://github.com/JMBargueno/lystral-wp-theme
 * Description:       Manage photo and video sliders from their own admin screen and show them anywhere with a block or a shortcode. Uses the Lystral theme's glass slider when the theme is active.
 * Version:           1.0.0
 * Requires at least: 6.7
 * Requires PHP:      8.0
 * Author:            jmbargueno
 * Author URI:        https://github.com/JMBargueno
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       lystral-sliders
 * Domain Path:       /languages
 *
 * @package LystralSliders
 */

defined( 'ABSPATH' ) || exit;

define( 'LYSTRAL_SLIDERS_VERSION', '1.0.0' );
define( 'LYSTRAL_SLIDERS_FILE', __FILE__ );
define( 'LYSTRAL_SLIDERS_DIR', plugin_dir_path( __FILE__ ) );
define( 'LYSTRAL_SLIDERS_URL', plugin_dir_url( __FILE__ ) );

require_once LYSTRAL_SLIDERS_DIR . 'inc/post-type.php';
require_once LYSTRAL_SLIDERS_DIR . 'inc/render.php';
require_once LYSTRAL_SLIDERS_DIR . 'inc/block.php';

if ( is_admin() ) {
	require_once LYSTRAL_SLIDERS_DIR . 'inc/admin.php';
}

add_action(
	'init',
	static function () {
		load_plugin_textdomain( 'lystral-sliders', false, dirname( plugin_basename( LYSTRAL_SLIDERS_FILE ) ) . '/languages' );
	},
	0
);
