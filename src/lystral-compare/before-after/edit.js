import { __ } from '@wordpress/i18n';
import { useRef, useState } from '@wordpress/element';
import {
	BlockControls,
	InspectorControls,
	MediaPlaceholder,
	MediaReplaceFlow,
	PanelColorSettings,
	useBlockProps,
} from '@wordpress/block-editor';
import {
	PanelBody,
	RangeControl,
	SelectControl,
	TextControl,
	TextareaControl,
	ToggleControl,
} from '@wordpress/components';

const ALLOWED = [ 'image' ];

// A palette slug ("accent") or a raw color. Mirrors lystral_compare_color_value().
const colorValue = ( value ) => {
	if ( ! value ) {
		return '';
	}
	return /^[a-z0-9-]+$/.test( value ) && ! /^[0-9a-f]{3,8}$/i.test( value )
		? `var(--wp--preset--color--${ value })`
		: value;
};

const RATIOS = [
	{ label: __( 'Portrait 4:5', 'lystral-compare' ), value: '4/5' },
	{ label: __( 'Portrait 3:4', 'lystral-compare' ), value: '3/4' },
	{ label: __( 'Square 1:1', 'lystral-compare' ), value: '1/1' },
	{ label: __( 'Classic 4:3', 'lystral-compare' ), value: '4/3' },
	{ label: __( 'Photo 3:2', 'lystral-compare' ), value: '3/2' },
	{ label: __( 'Widescreen 16:9', 'lystral-compare' ), value: '16/9' },
	{
		label: __( 'Same as the "after" photo', 'lystral-compare' ),
		value: 'auto',
	},
];

const fromMedia = ( media ) => ( {
	id: media?.id || 0,
	url: media?.sizes?.large?.url || media?.url || '',
	alt: media?.alt || '',
} );

const Arrows = () => (
	<svg
		viewBox="0 0 24 24"
		width="16"
		height="16"
		fill="none"
		stroke="currentColor"
		strokeWidth="2"
		strokeLinecap="round"
		strokeLinejoin="round"
		aria-hidden="true"
		focusable="false"
	>
		<path d="m18 8 4 4-4 4" />
		<path d="M2 12h20" />
		<path d="m6 8-4 4 4 4" />
	</svg>
);

export default function Edit( { attributes, setAttributes, isSelected } ) {
	const {
		beforeId,
		beforeUrl,
		beforeAlt,
		afterId,
		afterUrl,
		afterAlt,
		beforeLabel,
		afterLabel,
		showLabels,
		position,
		aspectRatio,
		accentColor,
	} = attributes;

	const frame = useRef();
	const [ dragging, setDragging ] = useState( false );
	// A ref as well as state: moves arrive before React re-renders with the new state.
	const grabbed = useRef( false );

	const before = __( 'Before', 'lystral-compare' );
	const after = __( 'After', 'lystral-compare' );
	const shownBefore = beforeLabel ?? before;
	const shownAfter = afterLabel ?? after;

	const setBefore = ( media ) => {
		const { id, url, alt } = fromMedia( media );
		setAttributes( { beforeId: id, beforeUrl: url, beforeAlt: alt } );
	};
	const setAfter = ( media ) => {
		const { id, url, alt } = fromMedia( media );
		setAttributes( { afterId: id, afterUrl: url, afterAlt: alt } );
	};

	const hasRatio = aspectRatio !== 'auto';
	const ready = beforeUrl && afterUrl;

	const blockProps = useBlockProps(
		ready
			? {
					ref: frame,
					className: [
						hasRatio ? 'has-ratio' : 'is-ratio-auto',
						dragging ? 'is-dragging' : '',
					]
						.filter( Boolean )
						.join( ' ' ),
					style: {
						'--lystral-compare-position': `${ position }%`,
						'--lystral-compare-accent':
							colorValue( accentColor ) || undefined,
						aspectRatio: hasRatio
							? aspectRatio.replace( '/', ' / ' )
							: undefined,
					},
			  }
			: { className: 'lystral-compare-setup' }
	);

	// In the editor, dragging the selected block sets where the divider starts.
	const fromPointer = ( event ) => {
		const box = frame.current?.getBoundingClientRect();
		if ( box?.width ) {
			const value = ( ( event.clientX - box.left ) / box.width ) * 100;
			setAttributes( {
				position: Math.round( Math.min( 100, Math.max( 0, value ) ) ),
			} );
		}
	};

	const dragProps = isSelected
		? {
				onPointerDown: ( event ) => {
					try {
						event.currentTarget.setPointerCapture(
							event.pointerId
						);
					} catch {
						// The pointer is already gone; the drag still works inside the block.
					}
					grabbed.current = true;
					setDragging( true );
					fromPointer( event );
				},
				onPointerMove: ( event ) =>
					grabbed.current && fromPointer( event ),
				onPointerUp: ( event ) => {
					if ( grabbed.current ) {
						fromPointer( event );
					}
					grabbed.current = false;
					setDragging( false );
				},
				onPointerCancel: () => {
					grabbed.current = false;
					setDragging( false );
				},
		  }
		: {};

	const inspector = (
		<InspectorControls>
			<PanelBody title={ __( 'Comparison', 'lystral-compare' ) }>
				<SelectControl
					__nextHasNoMarginBottom
					__next40pxDefaultSize
					label={ __( 'Shape', 'lystral-compare' ) }
					help={ __(
						'Both photos are cropped to fill the frame.',
						'lystral-compare'
					) }
					value={ aspectRatio }
					options={ RATIOS }
					onChange={ ( value ) =>
						setAttributes( { aspectRatio: value } )
					}
				/>
				<RangeControl
					__nextHasNoMarginBottom
					__next40pxDefaultSize
					label={ __( 'Divider starts at (%)', 'lystral-compare' ) }
					help={ __(
						'You can also drag the divider on the selected block.',
						'lystral-compare'
					) }
					value={ position }
					onChange={ ( value ) =>
						setAttributes( { position: value ?? 50 } )
					}
					min={ 0 }
					max={ 100 }
				/>
				<ToggleControl
					__nextHasNoMarginBottom
					label={ __( 'Show labels', 'lystral-compare' ) }
					checked={ showLabels }
					onChange={ ( value ) =>
						setAttributes( { showLabels: value } )
					}
				/>
				{ showLabels && (
					<>
						<TextControl
							__nextHasNoMarginBottom
							__next40pxDefaultSize
							label={ __( '"Before" label', 'lystral-compare' ) }
							value={ shownBefore }
							onChange={ ( value ) =>
								setAttributes( { beforeLabel: value } )
							}
						/>
						<TextControl
							__nextHasNoMarginBottom
							__next40pxDefaultSize
							label={ __( '"After" label', 'lystral-compare' ) }
							value={ shownAfter }
							onChange={ ( value ) =>
								setAttributes( { afterLabel: value } )
							}
						/>
					</>
				) }
			</PanelBody>
			<PanelColorSettings
				title={ __( 'Color', 'lystral-compare' ) }
				initialOpen={ false }
				colorSettings={ [
					{
						value: colorValue( accentColor ),
						onChange: ( value ) =>
							setAttributes( { accentColor: value || '' } ),
						label: __( 'Accent', 'lystral-compare' ),
					},
				] }
			>
				<p className="components-base-control__help">
					{ __(
						'Colors the "after" label, the arrows on the divider and the keyboard focus ring. Empty uses the accent color of the theme.',
						'lystral-compare'
					) }
				</p>
			</PanelColorSettings>
			<PanelBody
				title={ __( 'Alternative text', 'lystral-compare' ) }
				initialOpen={ false }
			>
				<TextareaControl
					__nextHasNoMarginBottom
					label={ __( '"Before" photo', 'lystral-compare' ) }
					help={ __(
						'Describe the photo for people who cannot see it.',
						'lystral-compare'
					) }
					value={ beforeAlt }
					onChange={ ( value ) =>
						setAttributes( { beforeAlt: value } )
					}
				/>
				<TextareaControl
					__nextHasNoMarginBottom
					label={ __( '"After" photo', 'lystral-compare' ) }
					value={ afterAlt }
					onChange={ ( value ) =>
						setAttributes( { afterAlt: value } )
					}
				/>
			</PanelBody>
		</InspectorControls>
	);

	if ( ! ready ) {
		return (
			<div { ...blockProps }>
				{ inspector }
				<div className="lystral-compare-setup__grid">
					{ [
						[ before, beforeUrl, beforeId, setBefore ],
						[ after, afterUrl, afterId, setAfter ],
					].map( ( [ label, url, id, onSelect ] ) =>
						url ? (
							<figure
								key={ label }
								className="lystral-compare-setup__chosen"
							>
								<img src={ url } alt="" />
								<figcaption>
									<span>{ label }</span>
									<MediaReplaceFlow
										mediaId={ id }
										mediaURL={ url }
										allowedTypes={ ALLOWED }
										accept="image/*"
										onSelect={ onSelect }
										name={ __(
											'Replace',
											'lystral-compare'
										) }
									/>
								</figcaption>
							</figure>
						) : (
							<MediaPlaceholder
								key={ label }
								icon="format-image"
								labels={ {
									title: label,
									instructions: __(
										'Upload a photo or pick one from the Media Library.',
										'lystral-compare'
									),
								} }
								allowedTypes={ ALLOWED }
								accept="image/*"
								onSelect={ onSelect }
							/>
						)
					) }
				</div>
			</div>
		);
	}

	return (
		<>
			{ inspector }
			<BlockControls group="other">
				<MediaReplaceFlow
					mediaId={ beforeId }
					mediaURL={ beforeUrl }
					allowedTypes={ ALLOWED }
					accept="image/*"
					onSelect={ setBefore }
					name={ __( 'Replace "before"', 'lystral-compare' ) }
				/>
				<MediaReplaceFlow
					mediaId={ afterId }
					mediaURL={ afterUrl }
					allowedTypes={ ALLOWED }
					accept="image/*"
					onSelect={ setAfter }
					name={ __( 'Replace "after"', 'lystral-compare' ) }
				/>
			</BlockControls>
			<div { ...blockProps } { ...dragProps }>
				<img
					className="lystral-compare__after"
					src={ afterUrl }
					alt={ afterAlt }
					draggable="false"
				/>
				<div className="lystral-compare__before">
					<img
						className="lystral-compare__before-image"
						src={ beforeUrl }
						alt={ beforeAlt }
						draggable="false"
					/>
				</div>
				{ showLabels && shownBefore.trim() && (
					<span className="lystral-compare__label is-before">
						{ shownBefore }
					</span>
				) }
				{ showLabels && shownAfter.trim() && (
					<span className="lystral-compare__label is-after">
						{ shownAfter }
					</span>
				) }
				<div className="lystral-compare__divider" aria-hidden="true" />
				<span className="lystral-compare__knob" aria-hidden="true">
					<Arrows />
				</span>
			</div>
		</>
	);
}
