<?php
/**
 * Title: Testimonials in glass
 * Slug: lystral/testimonials
 * Categories: lystral-content
 * Keywords: testimonials, quotes, reviews
 * Viewport Width: 1400
 * Description: Three customer quotes in glass panels.
 *
 * @package Lystral
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:group {"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained","contentSize":"720px"}} -->
<div class="wp-block-group" style="margin-bottom:var(--wp--preset--spacing--60)"><!-- wp:paragraph {"align":"center","className":"is-style-pill"} -->
<p class="has-text-align-center is-style-pill"><?php esc_html_e( 'Testimonials', 'lystral' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"center"} -->
<h2 class="wp-block-heading has-text-align-center"><?php esc_html_e( 'What clients say afterwards', 'lystral' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","fontSize":"large"} -->
<p class="has-text-align-center has-large-font-size"><?php esc_html_e( 'Real words from real people do more than any claim you can make yourself.', 'lystral' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:columns {"align":"wide"} -->
<div class="wp-block-columns alignwide"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:quote {"className":"is-style-glass"} -->
<blockquote class="wp-block-quote is-style-glass"><!-- wp:paragraph -->
<p><?php esc_html_e( 'They explained every step and finished when they said they would. We would hire them again tomorrow.', 'lystral' ); ?></p>
<!-- /wp:paragraph --><cite><?php esc_html_e( 'Laura M., homeowner', 'lystral' ); ?></cite></blockquote>
<!-- /wp:quote --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:quote {"className":"is-style-glass"} -->
<blockquote class="wp-block-quote is-style-glass"><!-- wp:paragraph -->
<p><?php esc_html_e( 'Clear pricing, tidy work and someone always answered the phone. That is rarer than it should be.', 'lystral' ); ?></p>
<!-- /wp:paragraph --><cite><?php esc_html_e( 'Daniel R., property manager', 'lystral' ); ?></cite></blockquote>
<!-- /wp:quote --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:quote {"className":"is-style-glass"} -->
<blockquote class="wp-block-quote is-style-glass"><!-- wp:paragraph -->
<p><?php esc_html_e( 'The result looks better than the plans. Our neighbours keep asking who did it.', 'lystral' ); ?></p>
<!-- /wp:paragraph --><cite><?php esc_html_e( 'Sofia P., community chair', 'lystral' ); ?></cite></blockquote>
<!-- /wp:quote --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
