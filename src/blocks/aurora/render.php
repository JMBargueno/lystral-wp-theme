<?php
/**
 * Aurora backdrop block markup.
 *
 * @package Lystral
 *
 * @var array  $attributes Block attributes.
 * @var string $content    Inner blocks markup.
 */

defined( 'ABSPATH' ) || exit;

$lystral_intensity = max( 0, min( 100, (int) ( $attributes['intensity'] ?? 55 ) ) );

$lystral_classes = array_filter(
	array(
		! isset( $attributes['animate'] ) || $attributes['animate'] ? 'is-animated' : '',
		! empty( $attributes['fixed'] ) ? 'is-fixed' : '',
	)
);

$lystral_wrapper = get_block_wrapper_attributes(
	array(
		'class' => implode( ' ', $lystral_classes ),
		'style' => lystral_css_vars(
			array(
				'--lystral-aurora-opacity' => (string) ( $lystral_intensity / 100 ),
				'--lystral-aurora-a'       => lystral_color_value( $attributes['colorA'] ?? '' ),
				'--lystral-aurora-b'       => lystral_color_value( $attributes['colorB'] ?? '' ),
				'--lystral-aurora-c'       => lystral_color_value( $attributes['colorC'] ?? '' ),
			)
		),
	)
);
?>
<div <?php echo $lystral_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?>>
	<div class="wp-block-lystral-aurora__orbs" aria-hidden="true"><span></span><span></span><span></span></div>
	<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Rendered inner blocks. ?>
</div>
