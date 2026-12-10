<?php
/**
 * Title: Call to action on aurora
 * Slug: lystral/cta
 * Categories: lystral-content, call-to-action, featured
 * Keywords: cta, call to action, contact
 * Viewport Width: 1400
 * Description: A glass card with one message and two buttons over an aurora backdrop.
 *
 * @package Lystral
 */

?>
<!-- wp:lystral/aurora {"intensity":70,"style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}}} -->
<!-- wp:lystral/glass-card {"align":"wide","spotlight":true,"style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}}}} -->
<!-- wp:heading {"textAlign":"center"} -->
<h2 class="wp-block-heading has-text-align-center"><?php esc_html_e( 'Ready when you are', 'lystral' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","fontSize":"large"} -->
<p class="has-text-align-center has-large-font-size"><?php esc_html_e( 'Tell us about your project and get a clear answer within one working day.', 'lystral' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Request a quote', 'lystral' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-glass"} -->
<div class="wp-block-button is-style-glass"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Call us', 'lystral' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<!-- /wp:lystral/glass-card -->
<!-- /wp:lystral/aurora -->
