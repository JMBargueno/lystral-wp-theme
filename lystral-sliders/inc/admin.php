<?php
/**
 * Admin screens: the photos meta box, saving, and the columns in the slider list.
 *
 * @package LystralSliders
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'add_meta_boxes_lystral_slider',
	static function () {
		add_meta_box(
			'lystral-sliders-photos',
			__( 'Photos and videos', 'lystral-sliders' ),
			'lystral_sliders_photos_box',
			'lystral_slider',
			'normal',
			'high'
		);

		add_meta_box(
			'lystral-sliders-usage',
			__( 'How to show it', 'lystral-sliders' ),
			'lystral_sliders_usage_box',
			'lystral_slider',
			'side'
		);
	}
);

add_action(
	'admin_enqueue_scripts',
	static function ( $hook ) {
		$screen = get_current_screen();

		if ( ! $screen || 'lystral_slider' !== $screen->post_type ) {
			return;
		}

		wp_enqueue_style( 'lystral-sliders-admin', LYSTRAL_SLIDERS_URL . 'assets/admin.css', array(), LYSTRAL_SLIDERS_VERSION );

		if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
			return;
		}

		wp_enqueue_media();
		wp_enqueue_script( 'lystral-sliders-admin', LYSTRAL_SLIDERS_URL . 'assets/admin.js', array(), LYSTRAL_SLIDERS_VERSION, true );
		wp_add_inline_script(
			'lystral-sliders-admin',
			'window.lystralSliders = ' . wp_json_encode(
				array(
					'frameTitle'  => __( 'Add photos or videos to the slider', 'lystral-sliders' ),
					'frameButton' => __( 'Add to slider', 'lystral-sliders' ),
					'caption'     => __( 'Caption (optional)', 'lystral-sliders' ),
					'moveUp'      => __( 'Move up', 'lystral-sliders' ),
					'moveDown'    => __( 'Move down', 'lystral-sliders' ),
					'remove'      => __( 'Remove from slider', 'lystral-sliders' ),
					'drag'        => __( 'Drag to reorder', 'lystral-sliders' ),
					/* translators: %d: number of slides (photos and videos). */
					'count'       => __( '%d slides', 'lystral-sliders' ),
					'countOne'    => __( '1 slide', 'lystral-sliders' ),
				)
			) . ';',
			'before'
		);
	}
);

/**
 * Thumbnail of a slide for the admin list: the photo, or for a video its poster or the
 * generic video icon.
 *
 * @param int $id Attachment ID.
 * @return array{0: string, 1: string} URL and alt text.
 */
function lystral_sliders_slide_thumbnail( $id ) {
	$source = wp_attachment_is_image( $id ) ? $id : (int) get_post_thumbnail_id( $id );
	$thumb  = $source ? wp_get_attachment_image_src( $source, 'thumbnail' ) : false;
	$alt    = (string) get_post_meta( $id, '_wp_attachment_image_alt', true );

	if ( $thumb ) {
		return array( $thumb[0], $alt );
	}

	return array( (string) wp_mime_type_icon( $id ), '' !== $alt ? $alt : get_the_title( $id ) );
}

/**
 * One row of the slide list. Also used as the template the script clones.
 *
 * @param array $slide Slide (id, type, caption, play), or an empty array for the template.
 */
function lystral_sliders_photo_row( array $slide = array() ) {
	$slide = array_merge(
		array(
			'id'      => 0,
			'type'    => 'image',
			'caption' => '',
			'play'    => 'manual',
		),
		$slide
	);

	list( $thumbnail, $alt ) = $slide['id'] ? lystral_sliders_slide_thumbnail( $slide['id'] ) : array( '', '' );

	$modes = array(
		'manual'   => __( 'With controls: the visitor presses play', 'lystral-sliders' ),
		'autoplay' => __( 'Plays on its own, muted, then the slider moves on', 'lystral-sliders' ),
		'loop'     => __( 'Plays on its own, muted, in a loop', 'lystral-sliders' ),
	);
	?>
	<li class="lystral-sliders-photo" data-type="<?php echo esc_attr( $slide['type'] ); ?>">
		<span class="lystral-sliders-photo__handle" aria-hidden="true" title="<?php esc_attr_e( 'Drag to reorder', 'lystral-sliders' ); ?>"></span>
		<span class="lystral-sliders-photo__media">
			<img class="lystral-sliders-photo__thumb" src="<?php echo esc_url( $thumbnail ); ?>" alt="<?php echo esc_attr( $alt ); ?>" width="96" height="64" />
			<span class="lystral-sliders-photo__badge"><?php esc_html_e( 'Video', 'lystral-sliders' ); ?></span>
		</span>
		<input type="hidden" name="lystral_slides[id][]" value="<?php echo esc_attr( (string) $slide['id'] ); ?>" />
		<span class="lystral-sliders-photo__fields">
			<label class="lystral-sliders-photo__caption">
				<span class="screen-reader-text"><?php esc_html_e( 'Caption (optional)', 'lystral-sliders' ); ?></span>
				<input type="text" class="widefat" name="lystral_slides[caption][]" value="<?php echo esc_attr( $slide['caption'] ); ?>" placeholder="<?php esc_attr_e( 'Caption (optional)', 'lystral-sliders' ); ?>" />
			</label>
			<label class="lystral-sliders-photo__play">
				<span class="screen-reader-text"><?php esc_html_e( 'Playback', 'lystral-sliders' ); ?></span>
				<select name="lystral_slides[play][]">
					<?php foreach ( $modes as $value => $label ) : ?>
						<option value="<?php echo esc_attr( $value ); ?>" <?php selected( $slide['play'], $value ); ?>><?php echo esc_html( $label ); ?></option>
					<?php endforeach; ?>
				</select>
			</label>
		</span>
		<span class="lystral-sliders-photo__actions">
			<button type="button" class="button-link lystral-sliders-photo__up" aria-label="<?php esc_attr_e( 'Move up', 'lystral-sliders' ); ?>"><span class="dashicons dashicons-arrow-up-alt2" aria-hidden="true"></span></button>
			<button type="button" class="button-link lystral-sliders-photo__down" aria-label="<?php esc_attr_e( 'Move down', 'lystral-sliders' ); ?>"><span class="dashicons dashicons-arrow-down-alt2" aria-hidden="true"></span></button>
			<button type="button" class="button-link lystral-sliders-photo__remove" aria-label="<?php esc_attr_e( 'Remove from slider', 'lystral-sliders' ); ?>"><span class="dashicons dashicons-no-alt" aria-hidden="true"></span></button>
		</span>
	</li>
	<?php
}

/**
 * The slides meta box.
 *
 * @param WP_Post $post Slider being edited.
 */
function lystral_sliders_photos_box( $post ) {
	wp_nonce_field( 'lystral_sliders_save', 'lystral_sliders_nonce' );

	$slides = lystral_sliders_get_slides( $post->ID );
	?>
	<p class="description">
		<?php esc_html_e( 'Pick several photos and videos at once from the Media Library. Drag them, or use the arrows, to change the order: the first one is shown first. Keep videos short and compressed, so the page stays fast.', 'lystral-sliders' ); ?>
	</p>
	<ul class="lystral-sliders-photos" data-empty="<?php echo $slides ? '0' : '1'; ?>">
		<?php
		foreach ( $slides as $slide ) {
			lystral_sliders_photo_row( $slide );
		}
		?>
	</ul>
	<p class="lystral-sliders-empty"><?php esc_html_e( 'This slider has no photos or videos yet.', 'lystral-sliders' ); ?></p>
	<p class="lystral-sliders-toolbar">
		<button type="button" class="button button-primary lystral-sliders-add">
			<span class="dashicons dashicons-format-gallery" aria-hidden="true"></span>
			<?php esc_html_e( 'Add photos or videos', 'lystral-sliders' ); ?>
		</button>
		<span class="lystral-sliders-count" aria-live="polite"></span>
	</p>
	<template id="lystral-sliders-row">
		<?php lystral_sliders_photo_row(); ?>
	</template>
	<?php
}

/**
 * The usage meta box: the shortcode and a pointer to the block.
 *
 * @param WP_Post $post Slider being edited.
 */
function lystral_sliders_usage_box( $post ) {
	if ( 'auto-draft' === $post->post_status ) {
		echo '<p>' . esc_html__( 'Save the slider to get its shortcode.', 'lystral-sliders' ) . '</p>';
		return;
	}

	$shortcode = sprintf( '[lystral_slider id="%d"]', $post->ID );
	?>
	<p><?php esc_html_e( 'In the editor, add the "Saved slider" block and choose this slider.', 'lystral-sliders' ); ?></p>
	<p><?php esc_html_e( 'Or paste this shortcode:', 'lystral-sliders' ); ?></p>
	<p><input type="text" class="widefat code" readonly value="<?php echo esc_attr( $shortcode ); ?>" onfocus="this.select();" aria-label="<?php esc_attr_e( 'Shortcode', 'lystral-sliders' ); ?>" /></p>
	<?php if ( 'publish' !== $post->post_status ) : ?>
		<p class="description"><?php esc_html_e( 'Drafts are not shown on the site. Publish the slider to show it.', 'lystral-sliders' ); ?></p>
	<?php endif; ?>
	<?php
}

add_action(
	'save_post_lystral_slider',
	static function ( $post_id ) {
		if ( ! isset( $_POST['lystral_sliders_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['lystral_sliders_nonce'] ) ), 'lystral_sliders_save' ) ) {
			return;
		}

		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Sanitized in lystral_sliders_sanitize_slides().
		$input    = isset( $_POST['lystral_slides'] ) && is_array( $_POST['lystral_slides'] ) ? wp_unslash( $_POST['lystral_slides'] ) : array();
		$ids      = isset( $input['id'] ) && is_array( $input['id'] ) ? $input['id'] : array();
		$captions = isset( $input['caption'] ) && is_array( $input['caption'] ) ? $input['caption'] : array();
		$plays    = isset( $input['play'] ) && is_array( $input['play'] ) ? $input['play'] : array();

		// update_post_meta() unslashes its value; slash it so backslashes in captions survive.
		update_post_meta( $post_id, LYSTRAL_SLIDERS_META, wp_slash( lystral_sliders_sanitize_slides( $ids, $captions, $plays ) ) );
	}
);

add_filter(
	'manage_lystral_slider_posts_columns',
	static function ( $columns ) {
		$date = $columns['date'] ?? null;
		unset( $columns['date'] );

		$columns = array_merge(
			array_slice( $columns, 0, 1, true ),
			array( 'lystral_preview' => '<span class="screen-reader-text">' . esc_html__( 'Preview', 'lystral-sliders' ) . '</span>' ),
			array_slice( $columns, 1, null, true ),
			array(
				'lystral_photos'    => __( 'Slides', 'lystral-sliders' ),
				'lystral_shortcode' => __( 'Shortcode', 'lystral-sliders' ),
			)
		);

		if ( $date ) {
			$columns['date'] = $date;
		}

		return $columns;
	}
);

add_action(
	'manage_lystral_slider_posts_custom_column',
	static function ( $column, $post_id ) {
		$slides = lystral_sliders_get_slides( $post_id );

		if ( 'lystral_preview' === $column ) {
			if ( $slides ) {
				list( $thumbnail, $alt ) = lystral_sliders_slide_thumbnail( $slides[0]['id'] );
				printf( '<img class="lystral-sliders-column-thumb" src="%s" alt="%s" width="80" height="54" />', esc_url( $thumbnail ), esc_attr( $alt ) );
			}
		} elseif ( 'lystral_photos' === $column ) {
			echo esc_html( number_format_i18n( count( $slides ) ) );
		} elseif ( 'lystral_shortcode' === $column ) {
			printf( '<code>[lystral_slider id="%d"]</code>', (int) $post_id );
		}
	},
	10,
	2
);

// Without these the edit screen says "Post published" and links to a front-end view the
// slider does not have.
add_filter(
	'post_updated_messages',
	static function ( $messages ) {
		$messages['lystral_slider'] = array(
			1  => __( 'Slider updated.', 'lystral-sliders' ),
			4  => __( 'Slider updated.', 'lystral-sliders' ),
			6  => __( 'Slider saved.', 'lystral-sliders' ),
			7  => __( 'Slider saved.', 'lystral-sliders' ),
			8  => __( 'Slider submitted.', 'lystral-sliders' ),
			10 => __( 'Slider draft updated.', 'lystral-sliders' ),
		);

		return $messages;
	}
);
