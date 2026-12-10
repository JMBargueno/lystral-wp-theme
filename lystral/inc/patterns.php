<?php
/**
 * Pattern categories.
 *
 * @package Lystral
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	static function () {
		$categories = array(
			'lystral'         => __( 'Lystral', 'lystral' ),
			'lystral-heroes'  => __( 'Lystral: heroes', 'lystral' ),
			'lystral-content' => __( 'Lystral: sections', 'lystral' ),
			'lystral-posts'   => __( 'Lystral: posts', 'lystral' ),
		);

		foreach ( $categories as $slug => $label ) {
			register_block_pattern_category( $slug, array( 'label' => $label ) );
		}
	}
);
