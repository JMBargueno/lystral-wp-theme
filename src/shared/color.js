/**
 * Color attributes hold either a palette slug ("accent") or a raw CSS color.
 * Mirrors lystral_color_value() in inc/blocks.php.
 *
 * @param {string} value Palette slug or CSS color.
 * @return {string} CSS color value.
 */
export function colorValue( value ) {
	if ( ! value ) {
		return '';
	}

	return /^[a-z0-9-]+$/.test( value ) && ! /^[0-9a-f]{3,8}$/i.test( value )
		? `var(--wp--preset--color--${ value })`
		: value;
}
