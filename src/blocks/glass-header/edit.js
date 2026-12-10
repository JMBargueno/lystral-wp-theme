import { __ } from '@wordpress/i18n';
import {
	InspectorControls,
	useBlockProps,
	useInnerBlocksProps,
} from '@wordpress/block-editor';
import { PanelBody, RangeControl, ToggleControl } from '@wordpress/components';

const TEMPLATE = [
	[ 'core/site-title', { level: 0 } ],
	[ 'core/navigation', { overlayMenu: 'mobile' } ],
	[
		'core/buttons',
		{},
		[ [ 'core/button', { text: __( 'Get started', 'lystral' ) } ] ],
	],
];

export default function Edit( { attributes, setAttributes } ) {
	const { maxWidth, shrunkWidth, topOffset, shrink, blur } = attributes;

	const blockProps = useBlockProps( {
		className: shrink ? 'has-shrink' : undefined,
		style: {
			'--lystral-header-max': `${ maxWidth }px`,
			'--lystral-header-shrunk': `${ shrunkWidth }px`,
			'--lystral-header-top': `${ topOffset }px`,
			'--lystral-header-blur': `${ blur }px`,
		},
	} );

	const innerBlocksProps = useInnerBlocksProps(
		{ className: 'wp-block-lystral-glass-header__bar' },
		{ template: TEMPLATE, orientation: 'horizontal' }
	);

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Glass header', 'lystral' ) }>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __( 'Shrink on scroll', 'lystral' ) }
						help={ __(
							'Starts wide and transparent, then narrows into a glass pill once the page scrolls.',
							'lystral'
						) }
						checked={ shrink }
						onChange={ ( value ) =>
							setAttributes( { shrink: value } )
						}
					/>
					{ shrink && (
						<RangeControl
							__nextHasNoMarginBottom
							__next40pxDefaultSize
							label={ __( 'Width at the top (px)', 'lystral' ) }
							value={ maxWidth }
							onChange={ ( value ) =>
								setAttributes( { maxWidth: value } )
							}
							min={ 640 }
							max={ 1920 }
							step={ 10 }
						/>
					) }
					<RangeControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __( 'Glass pill width (px)', 'lystral' ) }
						value={ shrunkWidth }
						onChange={ ( value ) =>
							setAttributes( { shrunkWidth: value } )
						}
						min={ 480 }
						max={ 1920 }
						step={ 10 }
					/>
					<RangeControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __( 'Distance from the top (px)', 'lystral' ) }
						value={ topOffset }
						onChange={ ( value ) =>
							setAttributes( { topOffset: value } )
						}
						min={ 0 }
						max={ 48 }
					/>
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
				</PanelBody>
			</InspectorControls>
			<div { ...blockProps }>
				<div { ...innerBlocksProps } />
			</div>
		</>
	);
}
