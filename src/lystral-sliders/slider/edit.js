import { __ } from '@wordpress/i18n';
import { useSelect } from '@wordpress/data';
import { store as coreStore } from '@wordpress/core-data';
import { decodeEntities } from '@wordpress/html-entities';
import {
	BlockControls,
	InspectorControls,
	useBlockProps,
} from '@wordpress/block-editor';
import {
	Disabled,
	ExternalLink,
	PanelBody,
	Placeholder,
	RangeControl,
	SelectControl,
	Spinner,
	ToggleControl,
	ToolbarButton,
	ToolbarGroup,
} from '@wordpress/components';
import ServerSideRender from '@wordpress/server-side-render';

const MANAGE_URL = 'edit.php?post_type=lystral_slider';
const NEW_URL = 'post-new.php?post_type=lystral_slider';
const editUrl = ( id ) => `post.php?post=${ id }&action=edit`;

function SliderPicker( { sliders, value, onChange } ) {
	return (
		<SelectControl
			__nextHasNoMarginBottom
			__next40pxDefaultSize
			label={ __( 'Slider', 'lystral-sliders' ) }
			value={ value || '' }
			options={ [
				{
					label: __( 'Choose a slider', 'lystral-sliders' ),
					value: '',
				},
				...sliders.map( ( slider ) => ( {
					label:
						decodeEntities( slider.title?.rendered || '' ) ||
						__( '(no title)', 'lystral-sliders' ),
					value: String( slider.id ),
				} ) ),
			] }
			onChange={ ( id ) => onChange( Number( id ) || 0 ) }
		/>
	);
}

export default function Edit( { attributes, setAttributes } ) {
	const {
		sliderId,
		autoplay,
		interval,
		transition,
		aspectRatio,
		arrows,
		dots,
	} = attributes;

	const blockProps = useBlockProps();

	const sliders = useSelect(
		( select ) =>
			select( coreStore ).getEntityRecords(
				'postType',
				'lystral_slider',
				{
					per_page: -1,
					orderby: 'title',
					order: 'asc',
					_fields: 'id,title',
				}
			),
		[]
	);

	const exists = sliders?.some( ( slider ) => slider.id === sliderId );

	if ( ! sliders ) {
		return (
			<div { ...blockProps }>
				<Placeholder label={ __( 'Saved slider', 'lystral-sliders' ) }>
					<Spinner />
				</Placeholder>
			</div>
		);
	}

	if ( ! sliderId || ! exists ) {
		return (
			<div { ...blockProps }>
				<Placeholder
					label={ __( 'Saved slider', 'lystral-sliders' ) }
					instructions={
						sliders.length
							? __(
									'Choose one of the sliders managed in Sliders, in the admin menu.',
									'lystral-sliders'
							  )
							: __(
									'There are no sliders yet. Create one in Sliders, in the admin menu, and come back.',
									'lystral-sliders'
							  )
					}
				>
					{ sliders.length > 0 && (
						<SliderPicker
							sliders={ sliders }
							value={ sliderId }
							onChange={ ( id ) =>
								setAttributes( { sliderId: id } )
							}
						/>
					) }
					<ExternalLink
						href={ sliders.length ? MANAGE_URL : NEW_URL }
					>
						{ sliders.length
							? __( 'Manage sliders', 'lystral-sliders' )
							: __( 'Create a slider', 'lystral-sliders' ) }
					</ExternalLink>
				</Placeholder>
			</div>
		);
	}

	return (
		<>
			<BlockControls>
				<ToolbarGroup>
					<ToolbarButton
						href={ editUrl( sliderId ) }
						target="_blank"
						rel="noopener noreferrer"
					>
						{ __( 'Edit slides', 'lystral-sliders' ) }
					</ToolbarButton>
				</ToolbarGroup>
			</BlockControls>
			<InspectorControls>
				<PanelBody title={ __( 'Slider', 'lystral-sliders' ) }>
					<SliderPicker
						sliders={ sliders }
						value={ sliderId }
						onChange={ ( id ) => setAttributes( { sliderId: id } ) }
					/>
					<p>
						<ExternalLink href={ editUrl( sliderId ) }>
							{ __(
								'Edit the photos and videos of this slider',
								'lystral-sliders'
							) }
						</ExternalLink>
					</p>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __(
							'Rotate automatically',
							'lystral-sliders'
						) }
						help={ __(
							'Pauses on hover, on keyboard focus and for visitors who prefer reduced motion.',
							'lystral-sliders'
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
							label={ __(
								'Seconds on each slide',
								'lystral-sliders'
							) }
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
						label={ __( 'Transition', 'lystral-sliders' ) }
						value={ transition }
						options={ [
							{
								label: __( 'Slide', 'lystral-sliders' ),
								value: 'slide',
							},
							{
								label: __( 'Fade', 'lystral-sliders' ),
								value: 'fade',
							},
						] }
						onChange={ ( value ) =>
							setAttributes( { transition: value } )
						}
					/>
					<SelectControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __( 'Shape', 'lystral-sliders' ) }
						help={ __(
							'Photos and videos are cropped to fill the slide.',
							'lystral-sliders'
						) }
						value={ aspectRatio }
						options={ [
							{
								label: __(
									'Widescreen 16:9',
									'lystral-sliders'
								),
								value: '16/9',
							},
							{
								label: __( 'Cinema 21:9', 'lystral-sliders' ),
								value: '21/9',
							},
							{
								label: __( 'Photo 3:2', 'lystral-sliders' ),
								value: '3/2',
							},
							{
								label: __( 'Classic 4:3', 'lystral-sliders' ),
								value: '4/3',
							},
							{
								label: __( 'Square 1:1', 'lystral-sliders' ),
								value: '1/1',
							},
							{
								label: __( 'Portrait 4:5', 'lystral-sliders' ),
								value: '4/5',
							},
							{
								label: __(
									'Follow the height of each slide',
									'lystral-sliders'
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
						label={ __( 'Show arrows', 'lystral-sliders' ) }
						checked={ arrows }
						onChange={ ( value ) =>
							setAttributes( { arrows: value } )
						}
					/>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __( 'Show dots', 'lystral-sliders' ) }
						checked={ dots }
						onChange={ ( value ) =>
							setAttributes( { dots: value } )
						}
					/>
				</PanelBody>
			</InspectorControls>
			<div { ...blockProps }>
				<Disabled>
					<ServerSideRender
						block="lystral-sliders/slider"
						attributes={ {
							sliderId,
							autoplay,
							interval,
							transition,
							aspectRatio,
							arrows,
							dots,
						} }
						EmptyResponsePlaceholder={ () => (
							<Placeholder
								label={ __(
									'Saved slider',
									'lystral-sliders'
								) }
							>
								{ __(
									'This slider has no photos or videos yet. Add some and publish it.',
									'lystral-sliders'
								) }
							</Placeholder>
						) }
					/>
				</Disabled>
			</div>
		</>
	);
}
