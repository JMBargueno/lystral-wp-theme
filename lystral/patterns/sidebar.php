<?php
/**
 * Title: Sidebar
 * Slug: lystral/sidebar
 * Categories: lystral-posts
 * Description: Search, recent posts, categories and tags in glass panels.
 *
 * @package Lystral
 */

?>
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:search {"label":"<?php echo esc_attr__( 'Search', 'lystral' ); ?>","showLabel":false,"placeholder":"<?php echo esc_attr__( 'Search…', 'lystral' ); ?>","buttonText":"<?php echo esc_attr__( 'Search', 'lystral' ); ?>","buttonPosition":"button-inside","buttonUseIcon":true,"className":"is-style-glass"} /-->

<!-- wp:group {"className":"is-style-glass","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-glass" style="padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)"><!-- wp:heading {"level":2,"fontSize":"medium"} -->
<h2 class="wp-block-heading has-medium-font-size"><?php esc_html_e( 'Recent posts', 'lystral' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:latest-posts {"postsToShow":4,"displayPostDate":true,"fontSize":"small"} /--></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-glass","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-glass" style="padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)"><!-- wp:heading {"level":2,"fontSize":"medium"} -->
<h2 class="wp-block-heading has-medium-font-size"><?php esc_html_e( 'Categories', 'lystral' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:categories {"showPostCounts":true,"fontSize":"small"} /--></div>
<!-- /wp:group -->

<!-- wp:tag-cloud {"className":"is-style-glass"} /--></div>
<!-- /wp:group -->
