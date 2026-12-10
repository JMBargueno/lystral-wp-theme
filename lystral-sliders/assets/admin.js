/**
 * Photos meta box: add photos from the Media Library, reorder them by dragging or with
 * the arrows, edit captions and remove them. Every row carries its own form fields, so
 * the order on screen is the order that gets saved.
 */
( function () {
	const list = document.querySelector( '.lystral-sliders-photos' );
	const template = document.getElementById( 'lystral-sliders-row' );
	const addButton = document.querySelector( '.lystral-sliders-add' );

	if ( ! list || ! template || ! addButton ) {
		return;
	}

	const counter = document.querySelector( '.lystral-sliders-count' );
	const l10n = window.lystralSliders || {};

	const rows = () => Array.from( list.children );

	const refresh = () => {
		const total = rows().length;
		list.dataset.empty = total ? '0' : '1';
		if ( counter ) {
			counter.textContent =
				1 === total
					? l10n.countOne
					: ( l10n.count || '%d' ).replace( '%d', total );
		}
	};

	const addRow = ( attachment ) => {
		const row = template.content.firstElementChild.cloneNode( true );
		const isVideo = 'video' === attachment.type;
		const sizes = attachment.sizes || {};
		const photo = sizes.thumbnail || sizes.medium || sizes.full || {};
		// Videos carry their poster (or the generic video icon) in thumb / image.
		const thumb = isVideo
			? ( attachment.thumb || attachment.image || {} ).src ||
			  attachment.icon
			: photo.url || attachment.url;

		row.dataset.type = isVideo ? 'video' : 'image';
		row.querySelector( 'input[type="hidden"]' ).value = attachment.id;
		row.querySelector( 'input[type="text"]' ).value =
			attachment.caption || '';
		const img = row.querySelector( 'img' );
		img.src = thumb;
		img.alt = attachment.alt || ( isVideo ? attachment.title : '' );
		list.appendChild( row );
	};

	// Media Library frame, created once and reused.
	let frame;
	addButton.addEventListener( 'click', () => {
		if ( ! frame ) {
			frame = window.wp.media( {
				title: l10n.frameTitle,
				button: { text: l10n.frameButton },
				library: { type: [ 'image', 'video' ] },
				multiple: 'add',
			} );
			// Open on the library, not on the upload tab.
			frame.on( 'open', () => frame.content.mode( 'browse' ) );
			frame.on( 'select', () => {
				frame.state().get( 'selection' ).toJSON().forEach( addRow );
				// Start the next visit with an empty selection.
				frame.state().get( 'selection' ).reset();
				refresh();
			} );
		}
		frame.open();
	} );

	// Arrows and remove.
	list.addEventListener( 'click', ( event ) => {
		const button = event.target.closest( 'button' );
		const row = button && button.closest( '.lystral-sliders-photo' );
		if ( ! row ) {
			return;
		}
		if (
			button.classList.contains( 'lystral-sliders-photo__up' ) &&
			row.previousElementSibling
		) {
			list.insertBefore( row, row.previousElementSibling );
			button.focus();
		} else if (
			button.classList.contains( 'lystral-sliders-photo__down' ) &&
			row.nextElementSibling
		) {
			list.insertBefore( row.nextElementSibling, row );
			button.focus();
		} else if (
			button.classList.contains( 'lystral-sliders-photo__remove' )
		) {
			const next = row.nextElementSibling || row.previousElementSibling;
			row.remove();
			( next
				? next.querySelector( '.lystral-sliders-photo__remove' )
				: addButton
			).focus();
			refresh();
		}
	} );

	// Drag and drop. A row only becomes draggable while it is grabbed by its handle or
	// thumbnail: a draggable row would stop text in the caption field being selected.
	let dragged = null;

	list.addEventListener( 'mousedown', ( event ) => {
		const grip = event.target.closest(
			'.lystral-sliders-photo__handle, .lystral-sliders-photo__thumb'
		);
		if ( grip ) {
			grip.closest( '.lystral-sliders-photo' ).draggable = true;
		}
	} );

	document.addEventListener( 'mouseup', () => {
		rows().forEach( ( row ) => ( row.draggable = false ) );
	} );

	list.addEventListener( 'dragstart', ( event ) => {
		const row =
			event.target.closest &&
			event.target.closest( '.lystral-sliders-photo' );
		if ( ! row || ! row.draggable ) {
			event.preventDefault();
			return;
		}
		dragged = row;
		row.classList.add( 'is-dragging' );
		event.dataTransfer.effectAllowed = 'move';
		event.dataTransfer.setData( 'text/plain', '' );
	} );

	list.addEventListener( 'dragover', ( event ) => {
		if ( ! dragged ) {
			return;
		}
		event.preventDefault();
		const over = event.target.closest( '.lystral-sliders-photo' );
		if ( ! over || over === dragged ) {
			return;
		}
		const box = over.getBoundingClientRect();
		const after = event.clientY > box.top + box.height / 2;
		list.insertBefore( dragged, after ? over.nextElementSibling : over );
	} );

	const endDrag = () => {
		if ( dragged ) {
			dragged.classList.remove( 'is-dragging' );
			dragged.draggable = false;
			dragged = null;
		}
	};
	list.addEventListener( 'drop', ( event ) => {
		event.preventDefault();
		endDrag();
	} );
	list.addEventListener( 'dragend', endDrag );

	refresh();
} )();
