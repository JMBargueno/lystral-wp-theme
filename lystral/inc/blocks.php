<?php
/**
 * Registers the theme's own blocks from build/blocks.
 *
 * @package Lystral
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	static function () {
		$languages = get_template_directory() . '/languages';

		foreach ( glob( get_template_directory() . '/build/blocks/*/block.json' ) as $metadata ) {
			$block = register_block_type( dirname( $metadata ) );

			if ( ! $block ) {
				continue;
			}

			foreach ( $block->editor_script_handles as $handle ) {
				wp_set_script_translations( $handle, 'lystral', $languages );
			}
		}
	}
);

add_filter(
	'block_categories_all',
	static function ( $categories ) {
		array_unshift(
			$categories,
			array(
				'slug'  => 'lystral',
				'title' => __( 'Lystral', 'lystral' ),
				'icon'  => null,
			)
		);

		return $categories;
	}
);

/**
 * Turns a list of CSS custom properties into an inline style string.
 *
 * @param array<string, string|null> $vars Property name => value. Empty values are skipped.
 * @return string
 */
function lystral_css_vars( array $vars ) {
	$css = '';

	foreach ( $vars as $name => $value ) {
		if ( null === $value || '' === $value ) {
			continue;
		}

		$css .= $name . ':' . $value . ';';
	}

	// Callers pass numbers and values from lystral_color_value(); escape on output with esc_attr().
	return $css;
}

/**
 * Resolves a color attribute that may hold a palette slug or a raw CSS color.
 *
 * @param string $value Palette slug or CSS color.
 * @return string CSS color value, or an empty string.
 */
function lystral_color_value( $value ) {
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
