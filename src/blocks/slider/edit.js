import { __ } from '@wordpress/i18n';
import { useRef } from '@wordpress/element';
import { createBlock } from '@wordpress/blocks';
import { useDispatch } from '@wordpress/data';
import {
	BlockControls,
	InspectorControls,
	store as blockEditorStore,
	useBlockProps,
	useInnerBlocksProps,
} from '@wordpress/block-editor';
import {
	PanelBody,
	RangeControl,
	SelectControl,
	TextControl,
	ToggleControl,
	ToolbarButton,
	ToolbarGroup,
} from '@wordpress/components';

const ALLOWED = [ 'core/image', 'core/video', 'core/cover', 'core/group' ];

const TEMPLATE = [ [ 'core/image' ], [ 'core/image' ] ];

const chevron = ( d ) => (
	<svg
		viewBox="0 0 24 24"
		xmlns="http://www.w3.org/2000/svg"
		aria-hidden="true"
	>
		<path
			d={ d }
			fill="none"
			stroke="currentColor"
			strokeWidth="1.5"
			strokeLinecap="round"
			strokeLinejoin="round"
		/>
	</svg>
);

export default function Edit( { attributes, setAttributes, clientId } ) {
	const { autoplay, interval, transition, aspectRatio, arrows, dots, label } =
		attributes;

	const track = useRef();
	const { insertBlock } = useDispatch( blockEditorStore );

	const hasRatio = aspectRatio && aspectRatio !== 'auto';

	const blockProps = useBlockProps( {
		className: hasRatio ? 'has-ratio' : undefined,
		style: hasRatio
			? { '--lystral-slider-ratio': aspectRatio.replace( '/', ' / ' ) }
			: undefined,
	} );

	const innerBlocksProps = useInnerBlocksProps(
		{ ref: track, className: 'wp-block-lystral-slider__track' },
		{
			allowedBlocks: ALLOWED,
			template: TEMPLATE,
			orientation: 'horizontal',
			templateInsertUpdatesSelection: false,
		}
	);

	const scrollBy = ( direction ) =>
		track.current?.scrollBy( {
			left: direction * track.current.clientWidth,
			behavior: 'smooth',
		} );

	return (
		<>
			<BlockControls>
				<ToolbarGroup>
					<ToolbarButton
						icon={ chevron( 'M14.5 6 8.5 12l6 6' ) }
						label={ __( 'Previous slide', 'lystral' ) }
						onClick={ () => scrollBy( -1 ) }
					/>
					<ToolbarButton
						icon={ chevron( 'M9.5 6l6 6-6 6' ) }
						label={ __( 'Next slide', 'lystral' ) }
						onClick={ () => scrollBy( 1 ) }
					/>
					<ToolbarButton
						onClick={ () =>
							insertBlock(
								createBlock( 'core/image' ),
								undefined,
								clientId
							)
						}
					>
						{ __( 'Add slide', 'lystral' ) }
					</ToolbarButton>
				</ToolbarGroup>
			</BlockControls>
			<InspectorControls>
				<PanelBody title={ __( 'Slider', 'lystral' ) }>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __( 'Rotate automatically', 'lystral' ) }
						help={ __(
							'Pauses on hover, on keyboard focus and for visitors who prefer reduced motion.',
							'lystral'
						) }
						checked={ autoplay }
						onChange={ ( value ) =>
							setAttributes( { autoplay: value } )
						}
					/>
					{ autoplay && (
						<RangeControl
							__nextHasNoMarginBottom
							__next40pxDefaultSize
							label={ __( 'Seconds on each slide', 'lystral' ) }
							value={ interval }
							onChange={ ( value ) =>
								setAttributes( { interval: value } )
							}
							min={ 2 }
							max={ 15 }
						/>
					) }
					<SelectControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __( 'Transition', 'lystral' ) }
						value={ transition }
						options={ [
							{
								label: __( 'Slide', 'lystral' ),
								value: 'slide',
							},
							{ label: __( 'Fade', 'lystral' ), value: 'fade' },
						] }
						onChange={ ( value ) =>
							setAttributes( { transition: value } )
						}
					/>
					<SelectControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __( 'Shape', 'lystral' ) }
						help={ __(
							'Images and videos are cropped to fill the slide.',
							'lystral'
						) }
						value={ aspectRatio }
						options={ [
							{
								label: __( 'Widescreen 16:9', 'lystral' ),
								value: '16/9',
							},
							{
								label: __( 'Cinema 21:9', 'lystral' ),
								value: '21/9',
							},
							{
								label: __( 'Photo 3:2', 'lystral' ),
								value: '3/2',
							},
							{
								label: __( 'Classic 4:3', 'lystral' ),
								value: '4/3',
							},
							{
								label: __( 'Square 1:1', 'lystral' ),
								value: '1/1',
							},
							{
								label: __( 'Portrait 4:5', 'lystral' ),
								value: '4/5',
							},
							{
								label: __(
									'Follow the content height',
									'lystral'
								),
								value: 'auto',
							},
						] }
						onChange={ ( value ) =>
							setAttributes( { aspectRatio: value } )
						}
					/>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __( 'Show arrows', 'lystral' ) }
						checked={ arrows }
						onChange={ ( value ) =>
							setAttributes( { arrows: value } )
						}
					/>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __( 'Show dots', 'lystral' ) }
						checked={ dots }
						onChange={ ( value ) =>
							setAttributes( { dots: value } )
						}
					/>
					<TextControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __( 'Accessible name', 'lystral' ) }
						help={ __(
							'Read by screen readers. Say what the slides show.',
							'lystral'
						) }
						value={ label }
						onChange={ ( value ) =>
							setAttributes( { label: value } )
						}
					/>
				</PanelBody>
			</InspectorControls>
			<div { ...blockProps }>
				<div { ...innerBlocksProps } />
			</div>
		</>
	);
}
