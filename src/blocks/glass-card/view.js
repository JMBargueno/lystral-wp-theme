/**
 * Cursor spotlight: feeds the pointer position to cards that opted in.
 */
if ( window.matchMedia( '(hover: hover) and (pointer: fine)' ).matches ) {
	document.addEventListener(
		'pointermove',
		( event ) => {
			const card = event.target?.closest?.(
				'.wp-block-lystral-glass-card.has-spotlight'
			);

			if ( ! card ) {
				return;
			}

			const rect = card.getBoundingClientRect();
			card.style.setProperty(
				'--lystral-mx',
				`${ event.clientX - rect.left }px`
			);
			card.style.setProperty(
				'--lystral-my',
				`${ event.clientY - rect.top }px`
			);
		},
		{ passive: true }
	);
}
