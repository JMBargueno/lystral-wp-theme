<?php
/**
 * Glass slider block markup.
 *
 * Without JavaScript the track is a plain horizontally scrolling strip; the script
 * reveals the controls and takes over from there.
 *
 * @package Lystral
 *
 * @var array  $attributes Block attributes.
 * @var string $content    Inner blocks markup.
 */

defined( 'ABSPATH' ) || exit;

$lystral_ratio = isset( $attributes['aspectRatio'] ) ? (string) $attributes['aspectRatio'] : '16/9';
$lystral_ratio = preg_match( '/^\d{1,3}\/\d{1,3}$/', $lystral_ratio ) ? str_replace( '/', ' / ', $lystral_ratio ) : '';

$lystral_autoplay = ! isset( $attributes['autoplay'] ) || $attributes['autoplay'];
$lystral_interval = max( 2, min( 60, (int) ( $attributes['interval'] ?? 5 ) ) );
$lystral_fade     = isset( $attributes['transition'] ) && 'fade' === $attributes['transition'];
$lystral_arrows   = ! isset( $attributes['arrows'] ) || $attributes['arrows'];
$lystral_dots     = ! isset( $attributes['dots'] ) || $attributes['dots'];
$lystral_label    = ! empty( $attributes['label'] ) ? $attributes['label'] : __( 'Slides', 'lystral' );

$lystral_wrapper = get_block_wrapper_attributes(
	array(
		'class' => '' !== $lystral_ratio ? 'has-ratio' : '',
		'style' => lystral_css_vars( array( '--lystral-slider-ratio' => $lystral_ratio ) ),
	)
);
?>
<div
	<?php echo $lystral_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?>
	role="region"
	aria-roledescription="<?php esc_attr_e( 'carousel', 'lystral' ); ?>"
	aria-label="<?php echo esc_attr( $lystral_label ); ?>"
	data-autoplay="<?php echo $lystral_autoplay ? '1' : '0'; ?>"
	data-interval="<?php echo esc_attr( (string) $lystral_interval ); ?>"
	data-transition="<?php echo $lystral_fade ? 'fade' : 'slide'; ?>"
	data-label-slide="<?php /* translators: 1: slide number, 2: total slides. */ esc_attr_e( 'Slide %1$d of %2$d', 'lystral' ); ?>"
	data-label-goto="<?php /* translators: %d: slide number. */ esc_attr_e( 'Go to slide %d', 'lystral' ); ?>"
	data-label-role="<?php esc_attr_e( 'slide', 'lystral' ); ?>"
	data-label-play="<?php esc_attr_e( 'Start rotation', 'lystral' ); ?>"
	data-label-pause="<?php esc_attr_e( 'Pause rotation', 'lystral' ); ?>"
>
	<div class="wp-block-lystral-slider__track">
		<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Rendered inner blocks. ?>
	</div>
	<?php if ( $lystral_arrows ) : ?>
		<button type="button" class="wp-block-lystral-slider__arrow is-prev" aria-label="<?php esc_attr_e( 'Previous slide', 'lystral' ); ?>" hidden>
			<svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" focusable="false"><path d="M14.5 6 8.5 12l6 6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
		</button>
		<button type="button" class="wp-block-lystral-slider__arrow is-next" aria-label="<?php esc_attr_e( 'Next slide', 'lystral' ); ?>" hidden>
			<svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" focusable="false"><path d="M9.5 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
		</button>
	<?php endif; ?>
	<?php if ( $lystral_dots || $lystral_autoplay ) : ?>
		<div class="wp-block-lystral-slider__bar" hidden>
			<?php if ( $lystral_dots ) : ?>
				<div class="wp-block-lystral-slider__dots"></div>
			<?php endif; ?>
			<?php if ( $lystral_autoplay ) : ?>
				<button type="button" class="wp-block-lystral-slider__toggle" aria-label="<?php esc_attr_e( 'Pause rotation', 'lystral' ); ?>">
					<svg class="is-pause" viewBox="0 0 24 24" width="14" height="14" aria-hidden="true" focusable="false"><path d="M8 5v14M16 5v14" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/></svg>
					<svg class="is-play" viewBox="0 0 24 24" width="14" height="14" aria-hidden="true" focusable="false"><path d="M8 5.5v13l11-6.5z" fill="currentColor"/></svg>
				</button>
			<?php endif; ?>
		</div>
	<?php endif; ?>
</div>
