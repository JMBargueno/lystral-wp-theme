<?php
/**
 * Title: Contact with glass details card
 * Slug: lystral/contact
 * Categories: lystral-content, contact
 * Keywords: contact, address, phone, email
 * Viewport Width: 1400
 * Description: An invitation to get in touch beside a glass card with contact details.
 *
 * @package Lystral
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:columns {"align":"wide"} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"55%"} -->
<div class="wp-block-column" style="flex-basis:55%"><!-- wp:paragraph {"className":"is-style-pill"} -->
<p class="is-style-pill"><?php esc_html_e( 'Contact', 'lystral' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Let us talk about your project', 'lystral' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"large"} -->
<p class="has-large-font-size"><?php esc_html_e( 'Write, call or visit. A real person answers, usually the same day.', 'lystral' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"is-style-checks"} -->
<ul class="wp-block-list is-style-checks"><!-- wp:list-item -->
<li><?php esc_html_e( 'Free first visit and assessment', 'lystral' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'No obligation proposal', 'lystral' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Answer within one working day', 'lystral' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"45%"} -->
<div class="wp-block-column" style="flex-basis:45%"><!-- wp:lystral/glass-card {"spotlight":true} -->
<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php esc_html_e( 'Contact details', 'lystral' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"contrast-3","fontSize":"small"} -->
<p class="has-contrast-3-color has-text-color has-small-font-size"><?php esc_html_e( 'Email', 'lystral' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="mailto:hello@example.com">hello@example.com</a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"contrast-3","fontSize":"small"} -->
<p class="has-contrast-3-color has-text-color has-small-font-size"><?php esc_html_e( 'Phone', 'lystral' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="tel:+34000000000">+34 000 000 000</a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"contrast-3","fontSize":"small"} -->
<p class="has-contrast-3-color has-text-color has-small-font-size"><?php esc_html_e( 'Opening hours', 'lystral' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Monday to Friday, 9:00 to 18:00', 'lystral' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"width":100} -->
<div class="wp-block-button has-custom-width wp-block-button__width-100"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Send a message', 'lystral' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<!-- /wp:lystral/glass-card --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
