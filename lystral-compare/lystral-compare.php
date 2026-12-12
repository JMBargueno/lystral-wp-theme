<?php
/**
 * Plugin Name:       Lystral Compare
 * Plugin URI:        https://github.com/JMBargueno/lystral-wp-theme
 * Description:       A before and after block: pick two photos and drag the divider to reveal one or the other. Styled to match the Lystral theme, and works with any theme.
 * Version:           1.0.0
 * Requires at least: 6.7
 * Requires PHP:      8.0
 * Author:            jmbargueno
 * Author URI:        https://github.com/JMBargueno
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       lystral-compare
 * Domain Path:       /languages
 *
 * @package LystralCompare
 */

defined( 'ABSPATH' ) || exit;

define( 'LYSTRAL_COMPARE_VERSION', '1.0.0' );
define( 'LYSTRAL_COMPARE_FILE', __FILE__ );
define( 'LYSTRAL_COMPARE_DIR', plugin_dir_path( __FILE__ ) );

add_action(
	'init',
	static function () {
		load_plugin_textdomain( 'lystral-compare', false, dirname( plugin_basename( LYSTRAL_COMPARE_FILE ) ) . '/languages' );

		$block = register_block_type( LYSTRAL_COMPARE_DIR . 'build/before-after' );

		if ( $block ) {
			foreach ( $block->editor_script_handles as $handle ) {
				wp_set_script_translations( $handle, 'lystral-compare', LYSTRAL_COMPARE_DIR . 'languages' );
			}
		}
	}
);

/**
 * Aspect ratios the block offers. 'auto' follows the "after" photo.
 *
 * @return string[]
 */
function lystral_compare_ratios() {
	return array( 'auto', '4/5', '3/4', '1/1', '4/3', '3/2', '16/9' );
}

/**
 * CSS value of a color attribute: a palette slug ("accent") or a raw color picked in the
 * editor. Mirrors colorValue() in the block's edit.js.
 *
 * @param string $value Palette slug or CSS color.
 * @return string CSS color, or '' when empty or not a safe color.
 */
function lystral_compare_color_value( $value ) {
	$value = trim( (string) $value );

	if ( '' === $value ) {
		return '';
	}

	if ( preg_match( '/^[a-z0-9-]+$/', $value ) && ! preg_match( '/^[0-9a-f]{3,8}$/i', $value ) ) {
		return 'var(--wp--preset--color--' . $value . ')';
	}

	// Raw colors: hex, rgb(), hsl(), var(). Reject anything that could break out of the declaration.
	if ( preg_match( '/^(#[0-9a-f]{3,8}|(rgb|hsl)a?\([0-9.,%\s\/a-z-]+\)|var\(--[a-z0-9-]+\))$/i', $value ) ) {
		return $value;
	}

	return '';
}

/**
 * One photo of the comparison: the attachment at a responsive size when it still exists,
 * otherwise the URL saved in the block.
 *
 * @param int    $id    Attachment ID.
 * @param string $url   Fallback URL.
 * @param string $alt   Alternative text.
 * @param string $class Class for the <img>.
 * @return string Markup, or '' when there is no photo.
 */
function lystral_compare_image( $id, $url, $alt, $class ) {
	$attributes = array(
		'class'     => $class,
		'draggable' => 'false',
		'loading'   => 'lazy',
	);

	// An empty alt in the block falls back to the one in the Media Library.
	if ( '' !== trim( $alt ) ) {
		$attributes['alt'] = $alt;
	}

	if ( $id && wp_attachment_is_image( $id ) ) {
		return wp_get_attachment_image( $id, 'large', false, $attributes );
	}

	if ( ! $url ) {
		return '';
	}

	return sprintf(
		'<img class="%1$s" src="%2$s" alt="%3$s" draggable="false" loading="lazy" />',
		esc_attr( $class ),
		esc_url( $url ),
		esc_attr( $alt )
	);
}
