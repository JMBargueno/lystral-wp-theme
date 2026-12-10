<?php
/**
 * Block style variations and per-block stylesheets.
 *
 * @package Lystral
 */

defined( 'ABSPATH' ) || exit;

/**
 * Block styles registered by the theme, keyed by block name.
 *
 * @return array<string, array<string, string>> Block name => ( style slug => label ).
 */
function lystral_block_styles() {
	$glass   = __( 'Glass', 'lystral' );
	$tinted  = __( 'Tinted glass', 'lystral' );
	$outline = __( 'Glass outline', 'lystral' );

	return array(
		'core/group'            => array(
			'glass'         => $glass,
			'glass-tinted'  => $tinted,
			'glass-outline' => $outline,
		),
		'core/columns'          => array( 'glass' => $glass ),
		'core/column'           => array(
			'glass'         => $glass,
			'glass-tinted'  => $tinted,
			'glass-outline' => $outline,
		),
		'core/button'           => array(
			'glass'        => $glass,
			'glass-tinted' => $tinted,
		),
		'core/navigation'       => array( 'glass' => $glass ),
		'core/cover'            => array( 'glass' => __( 'Glass panel', 'lystral' ) ),
		'core/image'            => array( 'glass' => __( 'Glass frame', 'lystral' ) ),
		'core/quote'            => array( 'glass' => $glass ),
		'core/pullquote'        => array( 'glass' => $glass ),
		'core/details'          => array( 'glass' => $glass ),
		'core/table'            => array( 'glass' => $glass ),
		'core/search'           => array( 'glass' => $glass ),
		'core/media-text'       => array( 'glass' => $glass ),
		'core/social-links'     => array( 'glass' => $glass ),
		'core/post-template'    => array( 'glass' => __( 'Glass cards', 'lystral' ) ),
		'core/code'             => array( 'glass' => $glass ),
		'core/preformatted'     => array( 'glass' => $glass ),
		'core/list'             => array(
			'glass'  => $glass,
			'checks' => __( 'Checkmarks', 'lystral' ),
			'plain'  => __( 'Plain', 'lystral' ),
		),
		'core/separator'        => array( 'glow' => __( 'Glow', 'lystral' ) ),
		'core/query-pagination' => array( 'glass' => $glass ),
		'core/paragraph'        => array( 'pill' => __( 'Glass pill', 'lystral' ) ),
		'core/heading'          => array( 'gradient' => __( 'Gradient text', 'lystral' ) ),
		'core/tag-cloud'        => array( 'glass' => __( 'Glass pills', 'lystral' ) ),
		'core/post-terms'       => array( 'glass' => __( 'Glass pills', 'lystral' ) ),
	);
}

add_action(
	'init',
	static function () {
		foreach ( lystral_block_styles() as $block => $styles ) {
			foreach ( $styles as $slug => $label ) {
				register_block_style(
					$block,
					array(
						'name'  => $slug,
						'label' => $label,
					)
				);
			}
		}

		// One stylesheet per block, only loaded when the block is on the page.
		foreach ( glob( get_template_directory() . '/assets/css/blocks/*.css' ) as $file ) {
			$slug = basename( $file, '.css' );

			wp_enqueue_block_style(
				'core/' . $slug,
				array(
					'handle' => 'lystral-block-' . $slug,
					'src'    => get_theme_file_uri( 'assets/css/blocks/' . $slug . '.css' ),
					'path'   => $file,
					'ver'    => LYSTRAL_VERSION,
				)
			);
		}
	}
);
