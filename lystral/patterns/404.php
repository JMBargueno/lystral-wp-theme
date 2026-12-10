<?php
/**
 * Title: 404
 * Slug: lystral/404
 * Categories: lystral
 * Inserter: no
 * Description: Message, search and a way home for missing pages.
 *
 * @package Lystral
 */

?>
<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained","contentSize":"560px"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:heading {"textAlign":"center","level":1,"className":"is-style-gradient","fontSize":"display"} -->
<h1 class="wp-block-heading has-text-align-center is-style-gradient has-display-font-size">404</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","fontSize":"large"} -->
<p class="has-text-align-center has-large-font-size"><?php esc_html_e( 'This page slipped through the glass. Try a search or head back home.', 'lystral' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:search {"label":"<?php echo esc_attr__( 'Search', 'lystral' ); ?>","showLabel":false,"placeholder":"<?php echo esc_attr__( 'Search…', 'lystral' ); ?>","buttonText":"<?php echo esc_attr__( 'Search', 'lystral' ); ?>","buttonPosition":"button-inside","className":"is-style-glass"} /-->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-glass"} -->
<div class="wp-block-button is-style-glass"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to home', 'lystral' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
