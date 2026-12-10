<?php
/**
 * Theme setup: translations, editor styles and global stylesheets.
 *
 * @package Lystral
 */

defined( 'ABSPATH' ) || exit;

/**
 * Global stylesheets shared by the front end and the editor.
 *
 * @return string[] Paths relative to the theme root.
 */
function lystral_global_stylesheets() {
	return array(
		'assets/css/base.css',
		'assets/css/glass.css',
	);
}

add_action(
	'after_setup_theme',
	static function () {
		load_theme_textdomain( 'lystral', get_template_directory() . '/languages' );

		add_theme_support( 'editor-styles' );
		add_editor_style( lystral_global_stylesheets() );
	}
);

add_action(
	'wp_enqueue_scripts',
	static function () {
		foreach ( lystral_global_stylesheets() as $path ) {
			wp_enqueue_style(
				'lystral-' . basename( $path, '.css' ),
				get_theme_file_uri( $path ),
				array(),
				LYSTRAL_VERSION
			);
		}
	}
);
