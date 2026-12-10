<?php
/**
 * Glass card block markup.
 *
 * @package Lystral
 *
 * @var array  $attributes Block attributes.
 * @var string $content    Inner blocks markup.
 */

defined( 'ABSPATH' ) || exit;

$lystral_vars = array(
	'--lystral-card-blur' => (int) ( $attributes['blur'] ?? 16 ) . 'px',
);

$lystral_tint = lystral_color_value( $attributes['tint'] ?? '' );

if ( '' !== $lystral_tint ) {
	$lystral_vars['--lystral-tint'] = sprintf(
		'color-mix(in srgb, %s %d%%, transparent)',
		$lystral_tint,
		max( 0, min( 100, (int) ( $attributes['tintOpacity'] ?? 20 ) ) )
	);
}

$lystral_url = isset( $attributes['url'] ) ? trim( $attributes['url'] ) : '';

$lystral_classes = array_filter(
	array(
		! empty( $attributes['spotlight'] ) ? 'has-spotlight' : '',
		! empty( $attributes['lift'] ) ? 'has-lift' : '',
		'' !== $lystral_url ? 'has-link' : '',
	)
);

$lystral_wrapper = get_block_wrapper_attributes(
	array(
		'class' => implode( ' ', $lystral_classes ),
		'style' => lystral_css_vars( $lystral_vars ),
	)
);
?>
<div <?php echo $lystral_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?>>
	<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Rendered inner blocks. ?>
	<?php if ( '' !== $lystral_url ) : ?>
		<a
			class="wp-block-lystral-glass-card__link"
			href="<?php echo esc_url( $lystral_url ); ?>"
			<?php if ( ! empty( $attributes['opensInNewTab'] ) ) : ?>
				target="_blank" rel="noopener"
			<?php endif; ?>
			aria-label="<?php echo esc_attr( ! empty( $attributes['linkLabel'] ) ? $attributes['linkLabel'] : __( 'Open', 'lystral' ) ); ?>"
		></a>
	<?php endif; ?>
</div>
