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
 * Returns the slides of a slider, dropping any whose image has been deleted.
 *
 * @param int $slider_id Slider post ID.
 * @return array<int, array{id: int, caption: string}>
 */
function lystral_sliders_get_slides( $slider_id ) {
	$slides = get_post_meta( (int) $slider_id, LYSTRAL_SLIDERS_META, true );

	if ( ! is_array( $slides ) ) {
		return array();
	}

	$clean = array();

	foreach ( $slides as $slide ) {
		$id = isset( $slide['id'] ) ? absint( $slide['id'] ) : 0;

		if ( ! $id || ! wp_attachment_is_image( $id ) ) {
			continue;
		}

		$clean[] = array(
			'id'      => $id,
			'caption' => isset( $slide['caption'] ) ? (string) $slide['caption'] : '',
		);
	}

	return $clean;
}

/**
 * Sanitizes slides coming from the edit form, already unslashed.
 *
 * @param array $ids      Attachment IDs, in order.
 * @param array $captions Captions, in the same order.
 * @return array<int, array{id: int, caption: string}>
 */
function lystral_sliders_sanitize_slides( array $ids, array $captions ) {
	$slides = array();

	foreach ( array_values( $ids ) as $index => $id ) {
		$id = absint( $id );

		if ( ! $id || ! wp_attachment_is_image( $id ) ) {
			continue;
		}

		$caption = isset( $captions[ $index ] ) ? sanitize_text_field( (string) $captions[ $index ] ) : '';

		$slides[] = array(
			'id'      => $id,
			'caption' => $caption,
		);
	}

	return $slides;
}
