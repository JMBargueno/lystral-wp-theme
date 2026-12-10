<?php
/**
 * Turns a saved slider into markup.
 *
 * With the Lystral theme active, the slides are handed to its `lystral/slider` block, so
 * the slider gets the theme's glass controls, script and styles. Without it, the slides
 * fall back to a plain horizontally scrolling strip.
 *
 * @package LystralSliders
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	static function () {
		wp_register_style(
			'lystral-sliders-fallback',
			LYSTRAL_SLIDERS_URL . 'assets/fallback.css',
			array(),
			LYSTRAL_SLIDERS_VERSION
		);
	}
);

/**
 * Display options a slider accepts, with their defaults. They mirror the theme slider's.
 *
 * @return array<string, mixed>
 */
function lystral_sliders_default_options() {
	return array(
		'autoplay'    => true,
		'interval'    => 5,
		'transition'  => 'slide',
		'aspectRatio' => '16/9',
		'arrows'      => true,
		'dots'        => true,
	);
}

/**
 * Renders a saved slider.
 *
 * @param int   $slider_id Slider post ID.
 * @param array $options   Display options (see lystral_sliders_default_options()) plus
 *                         block supports to pass through: align, className, style.
 * @return string Markup, or an empty string when the slider has no usable photos.
 */
function lystral_sliders_render( $slider_id, array $options = array() ) {
	$slider = get_post( (int) $slider_id );

	if ( ! $slider || 'lystral_slider' !== $slider->post_type || 'publish' !== $slider->post_status ) {
		return '';
	}

	$slides = lystral_sliders_get_slides( $slider->ID );

	if ( ! $slides ) {
		return '';
	}

	$options = array_merge( lystral_sliders_default_options(), $options );
	$html    = '';

	foreach ( $slides as $slide ) {
		$image = wp_get_attachment_image(
			$slide['id'],
			'large',
			false,
			array( 'class' => 'wp-image-' . $slide['id'] )
		);

		if ( ! $image ) {
			continue;
		}

		$caption = '' !== $slide['caption']
			? '<figcaption class="wp-element-caption">' . esc_html( $slide['caption'] ) . '</figcaption>'
			: '';

		$html .= '<figure class="wp-block-image size-large">' . $image . $caption . '</figure>';
	}

	if ( '' === $html ) {
		return '';
	}

	if ( WP_Block_Type_Registry::get_instance()->is_registered( 'lystral/slider' ) ) {
		$attributes = array(
			'autoplay'    => (bool) $options['autoplay'],
			'interval'    => (int) $options['interval'],
			'transition'  => 'fade' === $options['transition'] ? 'fade' : 'slide',
			'aspectRatio' => (string) $options['aspectRatio'],
			'arrows'      => (bool) $options['arrows'],
			'dots'        => (bool) $options['dots'],
			'label'       => $slider->post_title,
		);

		foreach ( array( 'align', 'className', 'style' ) as $support ) {
			if ( ! empty( $options[ $support ] ) ) {
				$attributes[ $support ] = $options[ $support ];
			}
		}

		return render_block(
			array(
				'blockName'    => 'lystral/slider',
				'attrs'        => $attributes,
				'innerBlocks'  => array(),
				'innerHTML'    => $html,
				'innerContent' => array( $html ),
			)
		);
	}

	wp_enqueue_style( 'lystral-sliders-fallback' );

	$classes = array( 'lystral-sliders-fallback' );

	if ( ! empty( $options['align'] ) && in_array( $options['align'], array( 'wide', 'full' ), true ) ) {
		$classes[] = 'align' . $options['align'];
	}

	return sprintf(
		'<div class="%1$s" role="region" aria-label="%2$s" tabindex="0">%3$s</div>',
		esc_attr( implode( ' ', $classes ) ),
		esc_attr( $slider->post_title ),
		$html
	);
}
