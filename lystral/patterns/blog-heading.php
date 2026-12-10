<?php
/**
 * Title: Blog heading
 * Slug: lystral/blog-heading
 * Categories: lystral-posts
 * Description: Eyebrow, title and intro for the blog index.
 *
 * @package Lystral
 */

?>
<!-- wp:group {"align":"wide","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained","contentSize":"720px"}} -->
<div class="wp-block-group alignwide" style="margin-bottom:var(--wp--preset--spacing--60)"><!-- wp:paragraph {"align":"center","className":"is-style-pill"} -->
<p class="has-text-align-center is-style-pill"><?php esc_html_e( 'Journal', 'lystral' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"center","level":1} -->
<h1 class="wp-block-heading has-text-align-center"><?php esc_html_e( 'Notes, ideas and updates', 'lystral' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","fontSize":"large"} -->
<p class="has-text-align-center has-large-font-size"><?php esc_html_e( 'What we are learning and building, written down as we go.', 'lystral' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
