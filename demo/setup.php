<?php
/**
 * Demo content for local testing in WordPress Playground. Not part of the theme.
 */

$demo = __DIR__;

update_option( 'blogname', 'Lystral' );
update_option( 'blogdescription', 'Liquid glass block theme' );

// Remove the sample content WordPress ships with so the menu only lists the demo.
wp_delete_post( 2, true );

$pages = array(
	'home'         => array( 'Home', 'page-landing' ),
	'kitchen-sink' => array( 'Kitchen sink', '' ),
	'patterns'     => array( 'Patterns', 'page-landing' ),
);

$ids = array();

foreach ( $pages as $slug => $page ) {
	$ids[ $slug ] = wp_insert_post(
		array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_name'    => $slug,
			'post_title'   => $page[0],
			'post_content' => file_get_contents( "$demo/$slug.html" ),
		)
	);

	if ( $page[1] ) {
		update_post_meta( $ids[ $slug ], '_wp_page_template', $page[1] );
	}
}

$blog = wp_insert_post(
	array(
		'post_type'   => 'page',
		'post_status' => 'publish',
		'post_name'   => 'blog',
		'post_title'  => 'Blog',
	)
);

update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $ids['home'] );
update_option( 'page_for_posts', $blog );

$titles = array(
	'Designing with light instead of lines',
	'Why blur needs color behind it',
	'A field guide to translucent interfaces',
	'Small details that make glass feel real',
	'Shipping a block theme without a build step',
);

foreach ( $titles as $i => $title ) {
	wp_insert_post(
		array(
			'post_type'     => 'post',
			'post_status'   => 'publish',
			'post_title'    => $title,
			'post_date'     => gmdate( 'Y-m-d H:i:s', time() - $i * DAY_IN_SECONDS ),
			'post_content'  => "<!-- wp:paragraph -->\n<p>Glass only reads as glass when there is something behind it. This post is placeholder copy used to test the single post template, its typography and the spacing between blocks.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">A second level heading</h2>\n<!-- /wp:heading -->\n\n<!-- wp:paragraph -->\n<p>Translucent surfaces borrow their color from the page, so the same component looks different in every context. That is the point, and also the reason contrast has to be checked wherever the component is used.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:quote -->\n<blockquote class=\"wp-block-quote\"><!-- wp:paragraph -->\n<p>Light is the material. Everything else is a mask.</p>\n<!-- /wp:paragraph --><cite>Someone sensible</cite></blockquote>\n<!-- /wp:quote -->",
			'tags_input'    => array( 'glass', 'design', 'blocks' ),
		)
	);
}

wp_insert_comment(
	array(
		'comment_post_ID'  => 1,
		'comment_author'   => 'Ada',
		'comment_content'  => 'Testing the glass comment panels.',
		'comment_approved' => 1,
	)
);

// A saved slider for the Lystral Sliders plugin. The demo has no photos, so it draws a few
// gradients with GD and adds them to the Media Library.
if ( post_type_exists( 'lystral_slider' ) && function_exists( 'imagecreatetruecolor' ) ) {
	require_once ABSPATH . 'wp-admin/includes/image.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';

	$uploads = wp_upload_dir();
	$colors  = array(
		'Dawn'    => array( array( 255, 154, 98 ), array( 116, 64, 196 ) ),
		'Lagoon'  => array( array( 46, 196, 182 ), array( 23, 52, 120 ) ),
		'Ember'   => array( array( 230, 184, 102 ), array( 120, 30, 40 ) ),
		'Glacier' => array( array( 190, 220, 255 ), array( 60, 80, 150 ) ),
	);
	$slides  = array();

	foreach ( $colors as $name => $pair ) {
		$image = imagecreatetruecolor( 1600, 900 );

		for ( $x = 0; $x < 1600; $x++ ) {
			$t     = $x / 1599;
			$color = imagecolorallocate(
				$image,
				(int) ( $pair[0][0] + ( $pair[1][0] - $pair[0][0] ) * $t ),
				(int) ( $pair[0][1] + ( $pair[1][1] - $pair[0][1] ) * $t ),
				(int) ( $pair[0][2] + ( $pair[1][2] - $pair[0][2] ) * $t )
			);
			imageline( $image, $x, 0, $x, 899, $color );
		}

		$file = $uploads['path'] . '/demo-' . strtolower( $name ) . '.jpg';
		imagejpeg( $image, $file, 85 );
		imagedestroy( $image );

		$attachment = wp_insert_attachment(
			array(
				'post_title'     => $name,
				'post_mime_type' => 'image/jpeg',
				'post_status'    => 'inherit',
			),
			$file
		);
		wp_update_attachment_metadata( $attachment, wp_generate_attachment_metadata( $attachment, $file ) );
		update_post_meta( $attachment, '_wp_attachment_image_alt', "$name gradient" );

		$slides[] = array(
			'id'      => $attachment,
			'caption' => $name,
		);
	}

	// A short generated clip, shown second, that plays on its own.
	$clip = $uploads['path'] . '/demo-video.mp4';

	if ( copy( __DIR__ . '/media/demo-video.mp4', $clip ) ) {
		$video = wp_insert_attachment(
			array(
				'post_title'     => 'Moving gradient',
				'post_mime_type' => 'video/mp4',
				'post_status'    => 'inherit',
			),
			$clip
		);
		wp_update_attachment_metadata( $video, wp_generate_attachment_metadata( $video, $clip ) );

		array_splice(
			$slides,
			1,
			0,
			array(
				array(
					'id'      => $video,
					'caption' => 'Video',
					'play'    => 'autoplay',
				),
			)
		);
	}

	$slider = wp_insert_post(
		array(
			'post_type'   => 'lystral_slider',
			'post_status' => 'publish',
			'post_title'  => 'Demo slider',
		)
	);
	update_post_meta( $slider, '_lystral_slides', $slides );

	wp_insert_post(
		array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_name'    => 'saved-slider',
			'post_title'   => 'Saved slider',
			'post_content' => "<!-- wp:paragraph -->\n<p>The block:</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:lystral-sliders/slider {\"sliderId\":$slider,\"align\":\"wide\"} /-->\n\n<!-- wp:paragraph -->\n<p>The shortcode, with a fade and a square shape:</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:shortcode -->\n[lystral_slider id=\"$slider\" transition=\"fade\" ratio=\"1/1\"]\n<!-- /wp:shortcode -->",
		)
	);
}

// A page for the Lystral Compare plugin: two generated photos, "before" in cool greys and
// "after" in warm light, shown with the block in two shapes.
if ( WP_Block_Type_Registry::get_instance()->is_registered( 'lystral-compare/before-after' ) && function_exists( 'imagecreatetruecolor' ) ) {
	require_once ABSPATH . 'wp-admin/includes/image.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';

	$uploads = wp_upload_dir();
	$compare = array();

	foreach ( array(
		'before' => array( array( 40, 46, 58 ), array( 92, 100, 116 ), 'Before: a grey room' ),
		'after'  => array( array( 255, 196, 120 ), array( 196, 70, 120 ), 'After: the same room in warm light' ),
	) as $side => $look ) {
		$image = imagecreatetruecolor( 1200, 1500 );

		for ( $y = 0; $y < 1500; $y++ ) {
			$t     = $y / 1499;
			$color = imagecolorallocate(
				$image,
				(int) ( $look[0][0] + ( $look[1][0] - $look[0][0] ) * $t ),
				(int) ( $look[0][1] + ( $look[1][1] - $look[0][1] ) * $t ),
				(int) ( $look[0][2] + ( $look[1][2] - $look[0][2] ) * $t )
			);
			imageline( $image, 0, $y, 1199, $y, $color );
		}

		// A shape in the middle, so the divider has something to cut across.
		imagefilledellipse( $image, 600, 700, 620, 620, imagecolorallocatealpha( $image, 255, 255, 255, 'after' === $side ? 70 : 105 ) );

		$file = $uploads['path'] . "/demo-compare-$side.jpg";
		imagejpeg( $image, $file, 85 );
		imagedestroy( $image );

		$attachment = wp_insert_attachment(
			array(
				'post_title'     => ucfirst( $side ),
				'post_mime_type' => 'image/jpeg',
				'post_status'    => 'inherit',
			),
			$file
		);
		wp_update_attachment_metadata( $attachment, wp_generate_attachment_metadata( $attachment, $file ) );

		$compare[ $side ] = array(
			'id'  => $attachment,
			'url' => wp_get_attachment_image_url( $attachment, 'large' ),
			'alt' => $look[2],
		);
	}

	$block = static fn( array $extra ) => '<!-- wp:lystral-compare/before-after ' . wp_json_encode(
		array_merge(
			array(
				'beforeId'  => $compare['before']['id'],
				'beforeUrl' => $compare['before']['url'],
				'beforeAlt' => $compare['before']['alt'],
				'afterId'   => $compare['after']['id'],
				'afterUrl'  => $compare['after']['url'],
				'afterAlt'  => $compare['after']['alt'],
			),
			$extra
		),
		JSON_UNESCAPED_SLASHES
	) . ' /-->';

	wp_insert_post(
		array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_name'    => 'before-and-after',
			'post_title'   => 'Before and after',
			'post_content' => "<!-- wp:columns {\"align\":\"wide\"} -->
<div class=\"wp-block-columns alignwide\"><!-- wp:column -->
<div class=\"wp-block-column\">" . $block( array() ) . "</div>
<!-- /wp:column -->

<!-- wp:column -->
<div class=\"wp-block-column\">" . $block( array( 'position' => 30 ) ) . "</div>
<!-- /wp:column -->

<!-- wp:column -->
<div class=\"wp-block-column\">" . $block( array( 'beforeLabel' => 'Week 1', 'afterLabel' => 'Week 16', 'position' => 70, 'accentColor' => '#c4f82a' ) ) . "</div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

" . $block( array( 'aspectRatio' => '16/9', 'align' => 'wide' ) ),
		)
	);
}

// Optional private pages that are not part of the repository.
if ( file_exists( "$demo/local/setup.php" ) ) {
	require "$demo/local/setup.php";
}

global $wp_rewrite;
$wp_rewrite->set_permalink_structure( '/%postname%/' );
$wp_rewrite->flush_rules();
