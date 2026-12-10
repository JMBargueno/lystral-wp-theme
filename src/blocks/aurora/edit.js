import { __ } from '@wordpress/i18n';
import {
	InspectorControls,
	PanelColorSettings,
	useBlockProps,
	useInnerBlocksProps,
} from '@wordpress/block-editor';
import { PanelBody, RangeControl, ToggleControl } from '@wordpress/components';

import { colorValue } from '../../shared/color';

const TEMPLATE = [
	[
		'core/heading',
		{
			level: 2,
			textAlign: 'center',
			placeholder: __( 'Section heading', 'lystral' ),
		},
	],
	[
		'core/paragraph',
		{ align: 'center', placeholder: __( 'Section content', 'lystral' ) },
	],
];

export default function Edit( { attributes, setAttributes } ) {
	const { colorA, colorB, colorC, intensity, animate, fixed } = attributes;

	const style = { '--lystral-aurora-opacity': intensity / 100 };

	if ( colorA ) {
		style[ '--lystral-aurora-a' ] = colorValue( colorA );
	}
	if ( colorB ) {
		style[ '--lystral-aurora-b' ] = colorValue( colorB );
	}
	if ( colorC ) {
		style[ '--lystral-aurora-c' ] = colorValue( colorC );
	}

	const classes = [ animate && 'is-animated', fixed && 'is-fixed' ]
		.filter( Boolean )
		.join( ' ' );

	const blockProps = useBlockProps( {
		className: classes || undefined,
		style,
	} );
	const { children, ...innerBlocksProps } = useInnerBlocksProps( blockProps, {
		template: TEMPLATE,
	} );

	const colorSetting = ( key, value, label ) => ( {
		value: colorValue( value ),
		onChange: ( next ) => setAttributes( { [ key ]: next || '' } ),
		label,
	} );

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Aurora', 'lystral' ) }>
					<RangeControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __( 'Intensity (%)', 'lystral' ) }
						value={ intensity }
						onChange={ ( value ) =>
							setAttributes( { intensity: value } )
						}
						min={ 0 }
						max={ 100 }
					/>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __( 'Animate', 'lystral' ) }
						help={ __(
							'Orbs drift slowly. Turned off for visitors who prefer reduced motion.',
							'lystral'
						) }
						checked={ animate }
						onChange={ ( value ) =>
							setAttributes( { animate: value } )
						}
					/>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __( 'Fix to the viewport', 'lystral' ) }
						help={ __(
							'The light stays behind the whole page while it scrolls.',
							'lystral'
						) }
						checked={ fixed }
						onChange={ ( value ) =>
							setAttributes( { fixed: value } )
						}
					/>
				</PanelBody>
				<PanelColorSettings
					title={ __( 'Aurora colors', 'lystral' ) }
					initialOpen={ false }
					colorSettings={ [
						colorSetting(
							'colorA',
							colorA,
							__( 'First light', 'lystral' )
						),
						colorSetting(
							'colorB',
							colorB,
							__( 'Second light', 'lystral' )
						),
						colorSetting(
							'colorC',
							colorC,
							__( 'Third light', 'lystral' )
						),
					] }
				/>
			</InspectorControls>
			<div { ...innerBlocksProps }>
				<div
					className="wp-block-lystral-aurora__orbs"
					aria-hidden="true"
				>
					<span />
					<span />
					<span />
				</div>
				{ children }
			</div>
		</>
	);
}
