<?php
/**
 * Title: Slider with section heading
 * Slug: lystral/slider
 * Categories: lystral-content, gallery, featured
 * Keywords: slider, carousel, gallery, slideshow
 * Viewport Width: 1400
 * Description: A section heading followed by a glass slider. Swap the slides for your own images, videos or covers.
 *
 * @package Lystral
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:group {"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained","contentSize":"720px"}} -->
<div class="wp-block-group" style="margin-bottom:var(--wp--preset--spacing--60)"><!-- wp:paragraph {"align":"center","className":"is-style-pill"} -->
<p class="has-text-align-center is-style-pill"><?php esc_html_e( 'Gallery', 'lystral' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"center"} -->
<h2 class="wp-block-heading has-text-align-center"><?php esc_html_e( 'Show your work in motion', 'lystral' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","fontSize":"large"} -->
<p class="has-text-align-center has-large-font-size"><?php esc_html_e( 'Each slide is a regular block: drop in images, videos or covers with text on top.', 'lystral' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:lystral/slider {"align":"wide","aspectRatio":"21/9"} -->
<!-- wp:cover {"gradient":"aurora","layout":{"type":"constrained"}} -->
<div class="wp-block-cover"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 has-background-dim has-background-gradient has-aurora-gradient-background"></span><div class="wp-block-cover__inner-container"><!-- wp:heading {"textAlign":"center","textColor":"on-accent"} -->
<h2 class="wp-block-heading has-text-align-center has-on-accent-color has-text-color"><?php esc_html_e( 'Images, videos or covers', 'lystral' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","textColor":"on-accent","fontSize":"large"} -->
<p class="has-text-align-center has-on-accent-color has-text-color has-large-font-size"><?php esc_html_e( 'Pick them from the media library, one block per slide.', 'lystral' ); ?></p>
<!-- /wp:paragraph --></div></div>
<!-- /wp:cover -->

<!-- wp:cover {"gradient":"accent","layout":{"type":"constrained"}} -->
<div class="wp-block-cover"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 has-background-dim has-background-gradient has-accent-gradient-background"></span><div class="wp-block-cover__inner-container"><!-- wp:heading {"textAlign":"center","textColor":"on-accent"} -->
<h2 class="wp-block-heading has-text-align-center has-on-accent-color has-text-color"><?php esc_html_e( 'Rotates on its own', 'lystral' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","textColor":"on-accent","fontSize":"large"} -->
<p class="has-text-align-center has-on-accent-color has-text-color has-large-font-size"><?php esc_html_e( 'And pauses on hover, on focus and for reduced motion.', 'lystral' ); ?></p>
<!-- /wp:paragraph --></div></div>
<!-- /wp:cover -->

<!-- wp:cover {"gradient":"accent-cool","layout":{"type":"constrained"}} -->
<div class="wp-block-cover"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 has-background-dim has-background-gradient has-accent-cool-gradient-background"></span><div class="wp-block-cover__inner-container"><!-- wp:heading {"textAlign":"center","textColor":"on-accent"} -->
<h2 class="wp-block-heading has-text-align-center has-on-accent-color has-text-color"><?php esc_html_e( 'Glass arrows and dots', 'lystral' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","textColor":"on-accent","fontSize":"large"} -->
<p class="has-text-align-center has-on-accent-color has-text-color has-large-font-size"><?php esc_html_e( 'Swipe, click or use the arrow keys.', 'lystral' ); ?></p>
<!-- /wp:paragraph --></div></div>
<!-- /wp:cover -->
<!-- /wp:lystral/slider --></div>
<!-- /wp:group -->
