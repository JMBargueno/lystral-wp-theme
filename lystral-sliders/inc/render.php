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
 * The <video> element of a video slide.
 *
 * Every mode keeps the controls, so a visitor can always pause or mute. Videos that play
 * on their own are muted, because browsers only allow muted autoplay. The theme slider's
 * script plays them when their slide is shown, pauses them when it is not, and waits for
 * a video that is playing (and not looping) to end before moving on.
 *
 * @param array $slide Slide from lystral_sliders_get_slides().
 * @return string Markup, or '' when the file is missing.
 */
function lystral_sliders_video_markup( array $slide ) {
	$url = wp_get_attachment_url( $slide['id'] );

	if ( ! $url ) {
		return '';
	}

	$attributes = array( 'controls', 'playsinline' );

	if ( 'manual' === $slide['play'] ) {
		$attributes[] = 'preload="metadata"';
	} else {
		$attributes[] = 'autoplay';
		$attributes[] = 'muted';
		$attributes[] = 'preload="auto"';

		if ( 'loop' === $slide['play'] ) {
			$attributes[] = 'loop';
		}
	}

	// A poster: the video's own featured image (WordPress sets one from embedded cover
	// art) when it has one.
	$poster = get_post_thumbnail_id( $slide['id'] );
	$poster = $poster ? wp_get_attachment_image_url( $poster, 'large' ) : '';

	if ( $poster ) {
		$attributes[] = 'poster="' . esc_url( $poster ) . '"';
	}

	$label = (string) get_post_meta( $slide['id'], '_wp_attachment_image_alt', true );

	if ( '' === $label && '' === $slide['caption'] ) {
		$label = get_the_title( $slide['id'] );
	}

	if ( '' !== $label ) {
		$attributes[] = 'aria-label="' . esc_attr( $label ) . '"';
	}

	return '<video ' . implode( ' ', $attributes ) . ' src="' . esc_url( $url ) . '"></video>';
}

/**
 * Renders a saved slider.
 *
 * @param int   $slider_id Slider post ID.
 * @param array $options   Display options (see lystral_sliders_default_options()) plus
 *                         block supports to pass through: align, className, style.
 * @return string Markup, or an empty string when the slider has no usable slides.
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
		$caption = '' !== $slide['caption']
			? '<figcaption class="wp-element-caption">' . esc_html( $slide['caption'] ) . '</figcaption>'
			: '';

		if ( 'video' === $slide['type'] ) {
			$video = lystral_sliders_video_markup( $slide );

			if ( $video ) {
				$html .= '<figure class="wp-block-video">' . $video . $caption . '</figure>';
			}
			continue;
		}

		$image = wp_get_attachment_image(
			$slide['id'],
			'large',
			false,
			array( 'class' => 'wp-image-' . $slide['id'] )
		);

		if ( $image ) {
			$html .= '<figure class="wp-block-image size-large">' . $image . $caption . '</figure>';
		}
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
