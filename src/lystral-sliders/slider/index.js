import { registerBlockType } from '@wordpress/blocks';

import metadata from './block.json';
import Edit from './edit';

const icon = (
	<svg
		viewBox="0 0 24 24"
		xmlns="http://www.w3.org/2000/svg"
		aria-hidden="true"
	>
		<rect
			x="5"
			y="5"
			width="14"
			height="11"
			rx="3"
			fill="none"
			stroke="currentColor"
			strokeWidth="1.5"
		/>
		<path
			d="M8 13l2.5-3 2 2.2L14 10.5l2 2.5"
			fill="none"
			stroke="currentColor"
			strokeWidth="1.5"
			strokeLinecap="round"
			strokeLinejoin="round"
		/>
		<circle cx="9" cy="19.5" r="1" fill="currentColor" />
		<circle cx="12" cy="19.5" r="1" fill="currentColor" />
		<circle cx="15" cy="19.5" r="1" fill="currentColor" />
	</svg>
);

registerBlockType( metadata.name, {
	icon,
	edit: Edit,
	save: () => null,
} );
