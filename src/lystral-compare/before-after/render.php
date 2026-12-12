<?php
/**
 * Before and after block markup.
 *
 * The "after" photo fills the frame and the "before" photo sits on top, clipped at the
 * divider. The view script turns the frame into a slider; without it the comparison
 * still shows, split at the starting position.
 *
 * @package LystralCompare
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$lystral_compare_after = lystral_compare_image(
	(int) ( $attributes['afterId'] ?? 0 ),
	(string) ( $attributes['afterUrl'] ?? '' ),
	(string) ( $attributes['afterAlt'] ?? '' ),
	'lystral-compare__after'
);

$lystral_compare_before = lystral_compare_image(
	(int) ( $attributes['beforeId'] ?? 0 ),
	(string) ( $attributes['beforeUrl'] ?? '' ),
	(string) ( $attributes['beforeAlt'] ?? '' ),
	'lystral-compare__before-image'
);

// Both photos are needed for a comparison.
if ( ! $lystral_compare_after || ! $lystral_compare_before ) {
	return;
}

$lystral_compare_position = max( 0, min( 100, (int) ( $attributes['position'] ?? 50 ) ) );
$lystral_compare_ratio    = (string) ( $attributes['aspectRatio'] ?? '4/5' );

if ( ! in_array( $lystral_compare_ratio, lystral_compare_ratios(), true ) ) {
	$lystral_compare_ratio = '4/5';
}

$lystral_compare_style = '--lystral-compare-position:' . $lystral_compare_position . '%;';

$lystral_compare_accent = lystral_compare_color_value( $attributes['accentColor'] ?? '' );

if ( '' !== $lystral_compare_accent ) {
	$lystral_compare_style .= '--lystral-compare-accent:' . $lystral_compare_accent . ';';
}

if ( 'auto' !== $lystral_compare_ratio ) {
	$lystral_compare_style .= 'aspect-ratio:' . str_replace( '/', ' / ', $lystral_compare_ratio ) . ';';
}

$lystral_compare_labels = array(
	'before' => $attributes['beforeLabel'] ?? __( 'Before', 'lystral-compare' ),
	'after'  => $attributes['afterLabel'] ?? __( 'After', 'lystral-compare' ),
);

$lystral_compare_wrapper = get_block_wrapper_attributes(
	array(
		'class'         => 'auto' === $lystral_compare_ratio ? 'is-ratio-auto' : 'has-ratio',
		'style'         => $lystral_compare_style,
		'data-position' => (string) $lystral_compare_position,
		'data-label'    => __( 'Before and after comparison', 'lystral-compare' ),
		/* translators: %d: how much of the "before" photo is shown, in percent. */
		'data-valuetext' => __( '%d%% before', 'lystral-compare' ),
	)
);
?>
<div <?php echo $lystral_compare_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?>>
	<?php echo $lystral_compare_after; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in lystral_compare_image(). ?>
	<div class="lystral-compare__before">
		<?php echo $lystral_compare_before; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in lystral_compare_image(). ?>
	</div>
	<?php if ( ! empty( $attributes['showLabels'] ?? true ) ) : ?>
		<?php foreach ( $lystral_compare_labels as $lystral_compare_side => $lystral_compare_label ) : ?>
			<?php if ( '' !== trim( (string) $lystral_compare_label ) ) : ?>
				<span class="lystral-compare__label is-<?php echo esc_attr( $lystral_compare_side ); ?>"><?php echo esc_html( $lystral_compare_label ); ?></span>
			<?php endif; ?>
		<?php endforeach; ?>
	<?php endif; ?>
	<div class="lystral-compare__divider" aria-hidden="true"></div>
	<span class="lystral-compare__knob" aria-hidden="true">
		<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" focusable="false"><path d="m18 8 4 4-4 4"/><path d="M2 12h20"/><path d="m6 8-4 4 4 4"/></svg>
	</span>
</div>
