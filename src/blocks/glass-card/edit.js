import { __ } from '@wordpress/i18n';
import {
	InspectorControls,
	PanelColorSettings,
	useBlockProps,
	useInnerBlocksProps,
} from '@wordpress/block-editor';
import {
	PanelBody,
	RangeControl,
	TextControl,
	ToggleControl,
} from '@wordpress/components';

import { colorValue } from '../../shared/color';

const TEMPLATE = [
	[
		'core/heading',
		{ level: 3, placeholder: __( 'Card title', 'lystral' ) },
	],
	[ 'core/paragraph', { placeholder: __( 'Card content', 'lystral' ) } ],
];

export default function Edit( { attributes, setAttributes } ) {
	const {
		blur,
		tint,
		tintOpacity,
		spotlight,
		lift,
		url,
		linkLabel,
		opensInNewTab,
	} = attributes;

	const style = { '--lystral-card-blur': `${ blur }px` };

	if ( tint ) {
		style[ '--lystral-tint' ] = `color-mix(in srgb, ${ colorValue(
			tint
		) } ${ tintOpacity }%, transparent)`;
	}

	const classes = [ spotlight && 'has-spotlight', lift && 'has-lift' ]
		.filter( Boolean )
		.join( ' ' );

	const blockProps = useBlockProps( {
		className: classes || undefined,
		style,
	} );
	const innerBlocksProps = useInnerBlocksProps( blockProps, {
		template: TEMPLATE,
	} );

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Glass', 'lystral' ) }>
					<RangeControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __( 'Blur (px)', 'lystral' ) }
						value={ blur }
						onChange={ ( value ) =>
							setAttributes( { blur: value } )
						}
						min={ 0 }
						max={ 40 }
					/>
					{ tint && (
						<RangeControl
							__nextHasNoMarginBottom
							__next40pxDefaultSize
							label={ __( 'Tint strength (%)', 'lystral' ) }
							value={ tintOpacity }
							onChange={ ( value ) =>
								setAttributes( { tintOpacity: value } )
							}
							min={ 0 }
							max={ 80 }
						/>
					) }
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __( 'Cursor spotlight', 'lystral' ) }
						help={ __(
							'A soft light follows the pointer across the card.',
							'lystral'
						) }
						checked={ spotlight }
						onChange={ ( value ) =>
							setAttributes( { spotlight: value } )
						}
					/>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __( 'Lift on hover', 'lystral' ) }
						checked={ lift }
						onChange={ ( value ) =>
							setAttributes( { lift: value } )
						}
					/>
				</PanelBody>
				<PanelColorSettings
					title={ __( 'Glass tint', 'lystral' ) }
					initialOpen={ false }
					colorSettings={ [
						{
							value: colorValue( tint ),
							onChange: ( value ) =>
								setAttributes( { tint: value || '' } ),
							label: __( 'Tint', 'lystral' ),
						},
					] }
				/>
				<PanelBody
					title={ __( 'Card link', 'lystral' ) }
					initialOpen={ false }
				>
					<TextControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						type="url"
						label={ __( 'URL', 'lystral' ) }
						help={ __(
							'Makes the whole card clickable.',
							'lystral'
						) }
						value={ url }
						onChange={ ( value ) =>
							setAttributes( { url: value } )
						}
					/>
					{ url && (
						<>
							<TextControl
								__nextHasNoMarginBottom
								__next40pxDefaultSize
								label={ __( 'Accessible label', 'lystral' ) }
								help={ __(
									'Read by screen readers. Describe where the link goes.',
									'lystral'
								) }
								value={ linkLabel }
								onChange={ ( value ) =>
									setAttributes( { linkLabel: value } )
								}
							/>
							<ToggleControl
								__nextHasNoMarginBottom
								label={ __( 'Open in a new tab', 'lystral' ) }
								checked={ opensInNewTab }
								onChange={ ( value ) =>
									setAttributes( { opensInNewTab: value } )
								}
							/>
						</>
					) }
				</PanelBody>
			</InspectorControls>
			<div { ...innerBlocksProps } />
		</>
	);
}
