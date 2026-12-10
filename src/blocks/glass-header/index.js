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
		<rect
			x="2"
			y="7"
			width="20"
			height="10"
			rx="5"
			fill="none"
			stroke="currentColor"
			strokeWidth="1.5"
		/>
		<circle cx="6.5" cy="12" r="1.5" fill="currentColor" />
		<path
			d="M11 12h3M16 12h2.5"
			stroke="currentColor"
			strokeWidth="1.5"
			strokeLinecap="round"
		/>
	</svg>
);

registerBlockType( metadata.name, {
	icon,
	edit: Edit,
	save: () => <InnerBlocks.Content />,
} );
