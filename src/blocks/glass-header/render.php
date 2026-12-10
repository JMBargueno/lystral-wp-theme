<?php
/**
 * Glass header block markup.
 *
 * @package Lystral
 *
 * @var array  $attributes Block attributes.
 * @var string $content    Inner blocks markup.
 */

defined( 'ABSPATH' ) || exit;

$lystral_shrink = ! isset( $attributes['shrink'] ) || $attributes['shrink'];

$lystral_wrapper = get_block_wrapper_attributes(
	array(
		'class' => $lystral_shrink ? 'has-shrink' : '',
		'style' => lystral_css_vars(
			array(
				'--lystral-header-max'    => (int) ( $attributes['maxWidth'] ?? 1280 ) . 'px',
				'--lystral-header-shrunk' => (int) ( $attributes['shrunkWidth'] ?? 980 ) . 'px',
				'--lystral-header-top'    => (int) ( $attributes['topOffset'] ?? 12 ) . 'px',
				'--lystral-header-blur'   => (int) ( $attributes['blur'] ?? 14 ) . 'px',
			)
		),
	)
);
?>
<div <?php echo $lystral_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?>>
	<div class="wp-block-lystral-glass-header__bar">
		<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Rendered inner blocks. ?>
	</div>
</div>
