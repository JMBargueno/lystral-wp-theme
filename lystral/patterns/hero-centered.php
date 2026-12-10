<?php
/**
 * Title: Hero, centered on aurora
 * Slug: lystral/hero-centered
 * Categories: lystral-heroes, featured
 * Keywords: hero, landing, header, glass
 * Viewport Width: 1400
 * Description: Eyebrow, large headline, two calls to action and a glass panel of highlights over an aurora backdrop.
 *
 * @package Lystral
 */

?>
<!-- wp:lystral/aurora {"style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}}} -->
<!-- wp:paragraph {"align":"center","className":"is-style-pill"} -->
<p class="has-text-align-center is-style-pill"><?php esc_html_e( 'New: version 1.0 is here', 'lystral' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"center","level":1,"align":"wide","fontSize":"display"} -->
<h1 class="wp-block-heading alignwide has-text-align-center has-display-font-size"><?php esc_html_e( 'Clear ideas, beautifully framed', 'lystral' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","fontSize":"large"} -->
<p class="has-text-align-center has-large-font-size"><?php esc_html_e( 'A short supporting sentence that says who this is for and what they get, in plain words.', 'lystral' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Get started', 'lystral' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-glass"} -->
<div class="wp-block-button is-style-glass"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'See how it works', 'lystral' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:lystral/glass-card {"align":"wide","spotlight":true,"style":{"spacing":{"margin":{"top":"var:preset|spacing|60"}}}} -->
<!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php esc_html_e( 'Fast by default', 'lystral' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php esc_html_e( 'No page builder, no heavy scripts. Styles load only for the blocks on the page.', 'lystral' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php esc_html_e( 'Yours to edit', 'lystral' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php esc_html_e( 'Every section is made of standard blocks you can change in the site editor.', 'lystral' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php esc_html_e( 'Readable everywhere', 'lystral' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php esc_html_e( 'Glass falls back to solid surfaces when a browser or a visitor needs it to.', 'lystral' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
<!-- /wp:lystral/glass-card -->
<!-- /wp:lystral/aurora -->
