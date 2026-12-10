<?php
/**
 * The "Saved slider" block and the [lystral_slider] shortcode.
 *
 * @package LystralSliders
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	static function () {
		$block = register_block_type( LYSTRAL_SLIDERS_DIR . 'build/slider' );

		if ( $block ) {
			foreach ( $block->editor_script_handles as $handle ) {
				wp_set_script_translations( $handle, 'lystral-sliders', LYSTRAL_SLIDERS_DIR . 'languages' );
			}
		}

		add_shortcode( 'lystral_slider', 'lystral_sliders_shortcode' );
	}
);

/**
 * [lystral_slider id="12"], with optional autoplay="0", interval="7", transition="fade",
 * ratio="4/3" (or "auto"), arrows="0" and dots="0".
 *
 * @param array|string $atts Shortcode attributes.
 * @return string
 */
function lystral_sliders_shortcode( $atts ) {
	$defaults = lystral_sliders_default_options();

	$atts = shortcode_atts(
		array(
			'id'         => 0,
			'autoplay'   => '1',
			'interval'   => (string) $defaults['interval'],
			'transition' => $defaults['transition'],
			'ratio'      => $defaults['aspectRatio'],
			'arrows'     => '1',
			'dots'       => '1',
			'align'      => '',
		),
		$atts,
		'lystral_slider'
	);

	$on = static fn( $value ) => ! in_array( strtolower( (string) $value ), array( '0', 'false', 'no', 'off' ), true );

	return lystral_sliders_render(
		absint( $atts['id'] ),
		array(
			'autoplay'    => $on( $atts['autoplay'] ),
			'interval'    => max( 2, min( 60, (int) $atts['interval'] ) ),
			'transition'  => 'fade' === $atts['transition'] ? 'fade' : 'slide',
			'aspectRatio' => preg_match( '/^(auto|\d{1,3}\/\d{1,3})$/', $atts['ratio'] ) ? $atts['ratio'] : $defaults['aspectRatio'],
			'arrows'      => $on( $atts['arrows'] ),
			'dots'        => $on( $atts['dots'] ),
			'align'       => in_array( $atts['align'], array( 'wide', 'full' ), true ) ? $atts['align'] : '',
		)
	);
}
