import { registerBlockType } from '@wordpress/blocks';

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
			x="4"
			y="5"
			width="16"
			height="14"
			rx="3"
			fill="none"
			stroke="currentColor"
			strokeWidth="1.5"
		/>
		<path
			d="M4 8a3 3 0 0 1 3-3h5v14H7a3 3 0 0 1-3-3z"
			fill="currentColor"
			opacity="0.35"
		/>
		<path d="M12 3v18" stroke="currentColor" strokeWidth="1.5" />
		<circle cx="12" cy="12" r="2.5" fill="currentColor" />
	</svg>
);

registerBlockType( metadata.name, {
	icon,
	edit: Edit,
	save: () => null,
} );
