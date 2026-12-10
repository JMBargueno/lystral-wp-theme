<?php
/**
 * Saved slider block markup.
 *
 * @package LystralSliders
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$lystral_sliders_options = array_intersect_key(
	$attributes,
	array_flip( array( 'autoplay', 'interval', 'transition', 'aspectRatio', 'arrows', 'dots', 'align', 'className', 'style' ) )
);

$lystral_sliders_options['interval'] = max( 2, min( 60, (int) ( $attributes['interval'] ?? 5 ) ) );

echo lystral_sliders_render( (int) ( $attributes['sliderId'] ?? 0 ), $lystral_sliders_options ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in lystral_sliders_render().
