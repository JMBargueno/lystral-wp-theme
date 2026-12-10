/**
 * Toggles .is-at-top on shrinking glass headers.
 *
 * Without JavaScript the header simply stays in its glass state, which is always readable.
 */
const headers = document.querySelectorAll(
	'.wp-block-lystral-glass-header.has-shrink'
);

if ( headers.length ) {
	let ticking = false;

	const update = () => {
		const atTop = window.scrollY <= 8;
		headers.forEach( ( header ) =>
			header.classList.toggle( 'is-at-top', atTop )
		);
		ticking = false;
	};

	update();

	// Enable transitions only after the first paint so the header does not animate on load.
	window.requestAnimationFrame( () =>
		window.requestAnimationFrame( () =>
			headers.forEach( ( header ) => header.classList.add( 'is-ready' ) )
		)
	);

	window.addEventListener(
		'scroll',
		() => {
			if ( ! ticking ) {
				ticking = true;
				window.requestAnimationFrame( update );
			}
		},
		{ passive: true }
	);
}
