<?php
/**
 * Title: Minimal footer
 * Slug: lystral/footer-minimal
 * Categories: footer
 * Block Types: core/template-part/footer
 * Description: A single line with the site title and a short note.
 *
 * @package Lystral
 */

?>
<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:group {"align":"wide","textColor":"contrast-3","fontSize":"small","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide has-contrast-3-color has-text-color has-small-font-size"><!-- wp:site-title {"level":0,"fontSize":"medium"} /-->

<!-- wp:paragraph -->
<p>© <?php echo esc_html( gmdate( 'Y' ) ); ?> · <?php esc_html_e( 'All rights reserved.', 'lystral' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
