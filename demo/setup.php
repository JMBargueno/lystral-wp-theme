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

// Optional private pages that are not part of the repository.
if ( file_exists( "$demo/local/setup.php" ) ) {
	require "$demo/local/setup.php";
}

global $wp_rewrite;
$wp_rewrite->set_permalink_structure( '/%postname%/' );
$wp_rewrite->flush_rules();
