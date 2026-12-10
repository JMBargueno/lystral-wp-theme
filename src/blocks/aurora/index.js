import { registerBlockType } from '@wordpress/blocks';
import { InnerBlocks } from '@wordpress/block-editor';

import metadata from './block.json';
import Edit from './edit';
import './style.scss';
import './editor.scss';

const icon = (
	<svg
		viewBox="0 0 24 24"
		xmlns="http://www.w3.org/2000/svg"
		aria-hidden="true"
	>
		<circle cx="8.5" cy="9.5" r="5" fill="currentColor" opacity="0.35" />
		<circle cx="15.5" cy="11" r="5" fill="currentColor" opacity="0.55" />
		<circle cx="11.5" cy="15.5" r="4" fill="currentColor" opacity="0.8" />
	</svg>
);

registerBlockType( metadata.name, {
	icon,
	edit: Edit,
	save: () => <InnerBlocks.Content />,
} );
