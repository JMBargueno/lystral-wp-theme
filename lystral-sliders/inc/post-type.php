<?php
/**
 * The slider post type and the list of slides it stores.
 *
 * @package LystralSliders
 */

defined( 'ABSPATH' ) || exit;

/**
 * Meta key holding the slides: a list of array( 'id' => attachment ID, 'caption' => string ).
 */
const LYSTRAL_SLIDERS_META = '_lystral_slides';

add_action(
	'init',
	static function () {
		register_post_type(
			'lystral_slider',
			array(
				'labels'          => array(
					'name'               => __( 'Sliders', 'lystral-sliders' ),
					'singular_name'      => __( 'Slider', 'lystral-sliders' ),
					'menu_name'          => __( 'Sliders', 'lystral-sliders' ),
					'all_items'          => __( 'All sliders', 'lystral-sliders' ),
					'add_new'            => __( 'Add slider', 'lystral-sliders' ),
					'add_new_item'       => __( 'Add slider', 'lystral-sliders' ),
					'edit_item'          => __( 'Edit slider', 'lystral-sliders' ),
					'new_item'           => __( 'New slider', 'lystral-sliders' ),
					'search_items'       => __( 'Search sliders', 'lystral-sliders' ),
					'not_found'          => __( 'No sliders found.', 'lystral-sliders' ),
					'not_found_in_trash' => __( 'No sliders found in Trash.', 'lystral-sliders' ),
					'item_updated'       => __( 'Slider updated.', 'lystral-sliders' ),
					'item_published'     => __( 'Slider saved.', 'lystral-sliders' ),
				),
				'public'          => false,
				'show_ui'         => true,
				'show_in_menu'    => true,
				'menu_position'   => 21,
				'menu_icon'       => 'dashicons-images-alt2',
				// Only a title: the photos live in a meta box, so the screen stays a simple form
				// instead of opening the block editor.
				'supports'        => array( 'title' ),
				// Listed over REST so the block can offer the sliders in a dropdown.
				'show_in_rest'    => true,
				'rest_base'       => 'lystral-sliders',
				'capability_type' => 'post',
				'map_meta_cap'    => true,
			)
		);
	}
);

/**
 * Kind of slide an attachment can be.
 *
 * @param int $id Attachment ID.
 * @return string 'image', 'video', or '' when it cannot be a slide.
 */
function lystral_sliders_slide_type( $id ) {
	if ( wp_attachment_is_image( $id ) ) {
		return 'image';
	}

	return wp_attachment_is( 'video', $id ) ? 'video' : '';
}

/**
 * How a video slide plays. Every mode keeps the player's controls.
 *
 * - manual:   the visitor presses play; the slider waits while it plays.
 * - autoplay: starts muted when its slide is shown; the slider moves on when it ends.
 * - loop:     plays muted over and over, like a moving photo.
 *
 * @return string[]
 */
function lystral_sliders_play_modes() {
	return array( 'manual', 'autoplay', 'loop' );
}

/**
 * Slides of a slider, skipping attachments that were deleted or are no longer an image
 * or a video.
 *
 * @param int $slider_id Slider post ID.
 * @return array<int, array{id: int, type: string, caption: string, play: string}>
 */
function lystral_sliders_get_slides( $slider_id ) {
	$slides = get_post_meta( (int) $slider_id, LYSTRAL_SLIDERS_META, true );

	if ( ! is_array( $slides ) ) {
		return array();
	}

	$clean = array();

	foreach ( $slides as $slide ) {
		$id   = isset( $slide['id'] ) ? absint( $slide['id'] ) : 0;
		$type = $id ? lystral_sliders_slide_type( $id ) : '';

		if ( ! $type ) {
			continue;
		}

		$play = isset( $slide['play'] ) && in_array( $slide['play'], lystral_sliders_play_modes(), true ) ? $slide['play'] : 'manual';

		$clean[] = array(
			'id'      => $id,
			'type'    => $type,
			'caption' => isset( $slide['caption'] ) ? (string) $slide['caption'] : '',
			'play'    => $play,
		);
	}

	return $clean;
}

/**
 * Sanitizes slides coming from the edit form, already unslashed. The three lists are
 * parallel: one entry per row of the form, in order.
 *
 * @param array $ids      Attachment IDs.
 * @param array $captions Captions.
 * @param array $plays    Playback modes (only used by videos).
 * @return array<int, array{id: int, caption: string, play?: string}>
 */
function lystral_sliders_sanitize_slides( array $ids, array $captions, array $plays = array() ) {
	$slides   = array();
	$captions = array_values( $captions );
	$plays    = array_values( $plays );

	foreach ( array_values( $ids ) as $index => $id ) {
		$id   = absint( $id );
		$type = $id ? lystral_sliders_slide_type( $id ) : '';

		if ( ! $type ) {
			continue;
		}

		$slide = array(
			'id'      => $id,
			'caption' => isset( $captions[ $index ] ) ? sanitize_text_field( (string) $captions[ $index ] ) : '',
		);

		if ( 'video' === $type ) {
			$play          = isset( $plays[ $index ] ) ? (string) $plays[ $index ] : '';
			$slide['play'] = in_array( $play, lystral_sliders_play_modes(), true ) ? $play : 'manual';
		}

		$slides[] = $slide;
	}

	return $slides;
}
